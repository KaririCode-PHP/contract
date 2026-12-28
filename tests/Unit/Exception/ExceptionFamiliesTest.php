<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Exception;

use KaririCode\Contract\Exception\ClientSafe;
use KaririCode\Contract\Exception\Configuration;
use KaririCode\Contract\Exception\Conflict;
use KaririCode\Contract\Exception\ContainerFailure;
use KaririCode\Contract\Exception\DeadlineExceeded;
use KaririCode\Contract\Exception\ExceptionInterface;
use KaririCode\Contract\Exception\NotFound;
use KaririCode\Contract\Exception\PermissionDenied;
use KaririCode\Contract\Exception\Protocol;
use KaririCode\Contract\Exception\ResourceExhausted;
use KaririCode\Contract\Exception\Runtime;
use KaririCode\Contract\Exception\Unauthenticated;
use KaririCode\Contract\Exception\Validation;
use KaririCode\Contract\Resilience\CallNotPermittedException;
use KaririCode\Contract\Tests\Unit\Exception\Fixture\CircularDependency;
use KaririCode\Contract\Tests\Unit\Exception\Fixture\InvalidEmail;
use KaririCode\Contract\Tests\Unit\Exception\Fixture\InvalidQuota;
use KaririCode\Contract\Tests\Unit\Exception\Fixture\LedgerTimedOut;
use KaririCode\Contract\Tests\Unit\Exception\Fixture\MalformedFrame;
use KaririCode\Contract\Tests\Unit\Exception\Fixture\QuotaUsedUp;
use KaririCode\Contract\Tests\Unit\Exception\Fixture\StaleVersion;
use KaririCode\Contract\Tests\Unit\Exception\Fixture\StoreDown;
use KaririCode\Contract\Tests\Unit\Exception\Fixture\TenantMissing;
use KaririCode\Contract\Tests\Unit\Exception\Fixture\TenantSuspended;
use KaririCode\Contract\Tests\Unit\Exception\Fixture\TokenExpired;
use KaririCode\Contract\Tests\Unit\Resilience\Fixture\CallRejected;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Throwable;

/**
 * The families carry no transport data; two edges that know only the
 * families give each failure one answer per protocol, the one Specification
 * ADR-001 sets.
 */
final class ExceptionFamiliesTest extends TestCase
{
    private const array FAMILIES = [
        Validation::class,
        NotFound::class,
        Protocol::class,
        Unauthenticated::class,
        PermissionDenied::class,
        Configuration::class,
        ContainerFailure::class,
        Runtime::class,
    ];

    private const array RUNTIME_SUBFAMILIES = [Conflict::class, ResourceExhausted::class, DeadlineExceeded::class];

    /**
     * @return iterable<string, array{Throwable, int, string}>
     */
    public static function failures(): iterable
    {
        yield 'validation' => [new InvalidEmail('not an e-mail'), 422, 'INVALID_ARGUMENT'];
        yield 'not found' => [new TenantMissing('tenant 42'), 404, 'NOT_FOUND'];
        yield 'protocol' => [new MalformedFrame('bad frame'), 400, 'INVALID_ARGUMENT'];
        yield 'unauthenticated' => [new TokenExpired('signature checked against an expired key'), 401, 'UNAUTHENTICATED'];
        yield 'permission denied' => [new TenantSuspended('tenant is suspended'), 403, 'PERMISSION_DENIED'];
        yield 'conflict' => [new StaleVersion('version 3 expected, 4 found'), 409, 'ABORTED'];
        yield 'resource exhausted' => [new QuotaUsedUp(12), 429, 'RESOURCE_EXHAUSTED'];
        yield 'deadline exceeded' => [new LedgerTimedOut('ledger took 5 s'), 504, 'DEADLINE_EXCEEDED'];
        yield 'configuration' => [new InvalidQuota('limit 0'), 500, 'INTERNAL'];
        yield 'container' => [new CircularDependency('a -> b -> a'), 500, 'INTERNAL'];
        yield 'runtime' => [new StoreDown('redis down'), 500, 'UNAVAILABLE'];
        yield 'open circuit' => [new CallRejected(30), 503, 'UNAVAILABLE'];
        yield 'open circuit, delay unknown' => [new CallRejected(null), 500, 'UNAVAILABLE'];
        yield 'foreign' => [new \RuntimeException('not ours'), 500, 'INTERNAL'];
    }

    #[Test]
    #[DataProvider('failures')]
    public function anEdgeMapsEachFamilyWithoutKnowingTheComponent(Throwable $failure, int $status, string $code): void
    {
        self::assertSame($status, self::statusOf($failure));
    }

    #[Test]
    #[DataProvider('failures')]
    public function aSecondProtocolMapsTheSameFailureOnItsOwn(Throwable $failure, int $status, string $code): void
    {
        self::assertSame($code, self::grpcCodeOf($failure));
    }

    #[Test]
    #[DataProvider('failures')]
    public function anEcosystemExceptionBelongsToExactlyOneFamily(Throwable $failure, int $status, string $code): void
    {
        $families = array_values(array_filter(self::FAMILIES, static fn(string $family): bool => $failure instanceof $family));

        self::assertCount($failure instanceof ExceptionInterface ? 1 : 0, $families);
    }

    #[Test]
    public function anOpenCircuitIsARuntimeFaultThatKeepsItsDelay(): void
    {
        $rejection = new CallRejected(30);

        self::assertInstanceOf(Runtime::class, $rejection);
        self::assertInstanceOf(ExceptionInterface::class, $rejection);
        self::assertSame(30, $rejection->retryAfterSeconds);
    }

    #[Test]
    public function theSubfamiliesAreRuntimeFaultsThatACatchOfRuntimeStillCatches(): void
    {
        $caught = [];

        foreach ([new StaleVersion('x'), new QuotaUsedUp(null), new LedgerTimedOut('x')] as $failure) {
            try {
                throw $failure;
            } catch (Runtime $runtime) {
                $caught[] = array_values(array_filter(self::RUNTIME_SUBFAMILIES, static fn(string $subfamily): bool => $runtime instanceof $subfamily));
            }
        }

        self::assertSame([[Conflict::class], [ResourceExhausted::class], [DeadlineExceeded::class]], $caught);
    }

    #[Test]
    public function anExhaustedQuotaKeepsItsDelayOrSaysItIsUnknown(): void
    {
        self::assertSame(12, (new QuotaUsedUp(12))->retryAfterSeconds);
        self::assertNull((new QuotaUsedUp(null))->retryAfterSeconds);
    }

    #[Test]
    #[Group('fail-closed')]
    public function aClientSafeExceptionKeepsTheTextForTheCallerApartFromTheLogMessage(): void
    {
        $failure = new TokenExpired('signature checked against key k1, which expired');

        self::assertInstanceOf(ClientSafe::class, $failure);
        self::assertSame('The access token has expired.', $failure->clientMessage());
        self::assertSame($failure->clientMessage(), $failure->clientMessage());
        self::assertStringNotContainsString('k1', $failure->clientMessage());
        self::assertStringContainsString('k1', $failure->getMessage());
    }

    #[Test]
    #[Group('fail-closed')]
    public function aClientSafeTextReplacesTheGenericOneOnlyWhereTheModelAllowsIt(): void
    {
        self::assertSame('The access token has expired.', self::callerText(new TokenExpired('internal detail')));
        self::assertSame('The request is not authenticated.', self::callerText(new class ('internal detail') extends \RuntimeException implements Unauthenticated {}));
        self::assertSame('The server could not complete the request.', self::callerText(new class ('internal detail') extends \RuntimeException implements Runtime, ClientSafe {
            #[\Override]
            public function clientMessage(): string
            {
                return 'Shown only where the model allows it.';
            }
        }));
    }

    #[Test]
    public function theRootCatchesEveryFamily(): void
    {
        $caught = 0;
        $failures = [
            new InvalidEmail('x'), new TenantMissing('x'), new InvalidQuota('x'), new MalformedFrame('x'), new CircularDependency('x'), new StoreDown('x'),
            new TokenExpired('x'), new TenantSuspended('x'), new StaleVersion('x'), new QuotaUsedUp(1), new LedgerTimedOut('x'),
        ];

        foreach ($failures as $failure) {
            try {
                throw $failure;
            } catch (ExceptionInterface) {
                ++$caught;
            }
        }

        self::assertSame(11, $caught);
    }

    /** The mapping an HTTP edge applies (Specification ADR-001, RFC 9110); the contract itself carries no transport data. */
    private static function statusOf(Throwable $failure): int
    {
        return match (true) {
            $failure instanceof CallNotPermittedException => $failure->retryAfterSeconds === null ? 500 : 503,
            $failure instanceof Conflict => 409,
            $failure instanceof ResourceExhausted => 429,
            $failure instanceof DeadlineExceeded => 504,
            $failure instanceof Validation => 422,
            $failure instanceof NotFound => 404,
            $failure instanceof Protocol => 400,
            $failure instanceof Unauthenticated => 401,
            $failure instanceof PermissionDenied => 403,
            default => 500,
        };
    }

    /** The mapping a gRPC edge applies (Specification ADR-001, gRPC status codes), from the same families. */
    private static function grpcCodeOf(Throwable $failure): string
    {
        return match (true) {
            $failure instanceof Conflict => 'ABORTED',
            $failure instanceof ResourceExhausted => 'RESOURCE_EXHAUSTED',
            $failure instanceof DeadlineExceeded => 'DEADLINE_EXCEEDED',
            $failure instanceof Runtime => 'UNAVAILABLE',
            $failure instanceof Validation, $failure instanceof Protocol => 'INVALID_ARGUMENT',
            $failure instanceof NotFound => 'NOT_FOUND',
            $failure instanceof Unauthenticated => 'UNAUTHENTICATED',
            $failure instanceof PermissionDenied => 'PERMISSION_DENIED',
            default => 'INTERNAL',
        };
    }

    /** Decision 3 of Specification ADR-001: a ClientSafe text is shown, except for Runtime itself, Configuration and ContainerFailure. */
    private static function callerText(Throwable $failure): string
    {
        $serverFault = ($failure instanceof Runtime && !$failure instanceof Conflict && !$failure instanceof ResourceExhausted && !$failure instanceof DeadlineExceeded)
            || $failure instanceof Configuration
            || $failure instanceof ContainerFailure
            || !$failure instanceof ExceptionInterface;

        if (!$serverFault && $failure instanceof ClientSafe) {
            return $failure->clientMessage();
        }

        return match (true) {
            $failure instanceof Unauthenticated => 'The request is not authenticated.',
            default => 'The server could not complete the request.',
        };
    }
}
