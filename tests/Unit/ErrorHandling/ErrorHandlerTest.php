<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\ErrorHandling;

use KaririCode\Contract\ErrorHandling\ErrorHandler;
use KaririCode\Contract\ErrorHandling\Incident;
use KaririCode\Contract\Tests\Unit\ErrorHandling\Fixture\RecordingErrorHandler;
use KaririCode\Contract\Tests\Unit\ErrorHandling\Fixture\ReportedFailure;
use LogicException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionProperty;
use RuntimeException;
use Throwable;

final class ErrorHandlerTest extends TestCase
{
    #[Test]
    public function installingAgainDoesNothing(): void
    {
        $errors = new RecordingErrorHandler();

        $errors->install();
        $errors->install();

        self::assertSame(1, $errors->installations);
    }

    #[Test]
    public function aFailureIsReportedOnceHoweverOftenItArrives(): void
    {
        $errors = new RecordingErrorHandler('req-42');
        $failure = new LogicException('Ledger 7 has no owner.');

        $first = $errors->report($failure);
        $again = $errors->report($failure);

        self::assertSame($first, $again, 'the same incident each time');
        self::assertSame(['req-42 LogicException: Ledger 7 has no owner.'], $errors->records);
    }

    #[Test]
    public function eachFailureGetsItsOwnIncident(): void
    {
        $errors = new RecordingErrorHandler();

        $first = $errors->report(new LogicException('first'));
        $second = $errors->report(new RuntimeException('second'));

        self::assertNotSame($first->correlationId, $second->correlationId);
        self::assertCount(2, $errors->records);
    }

    #[Test]
    public function anEdgeQuotesTheCorrelationIdKnowingOnlyThePort(): void
    {
        $edge = static function (ErrorHandler $errors, Throwable $failure): string {
            return 'The server could not complete the request. Correlation ID: ' . $errors->report($failure)->correlationId;
        };

        self::assertSame(
            'The server could not complete the request. Correlation ID: req-42',
            $edge(new RecordingErrorHandler('req-42'), new RuntimeException('connection to db.internal refused')),
        );
    }

    #[Test]
    public function aReadonlyClassSatisfiesTheIncidentWithoutHooks(): void
    {
        $declared = new ReflectionProperty(Incident::class, 'correlationId');
        $implemented = new ReflectionProperty(ReportedFailure::class, 'correlationId');

        self::assertTrue($declared->isAbstract());
        self::assertSame(['get'], array_keys($declared->getHooks()));
        self::assertTrue($implemented->isReadOnly());
        self::assertFalse($implemented->hasHooks());
        self::assertCount(1, (new ReflectionClass(Incident::class))->getProperties());
        self::assertSame('req-42', (new ReportedFailure('req-42'))->correlationId);
    }
}
