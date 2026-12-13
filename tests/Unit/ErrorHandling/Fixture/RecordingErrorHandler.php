<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\ErrorHandling\Fixture;

use KaririCode\Contract\ErrorHandling\ErrorHandler;
use KaririCode\Contract\ErrorHandling\Incident;
use Override;
use Throwable;
use WeakMap;

/**
 * Minimal ErrorHandler: it counts installations instead of replacing PHP's
 * handlers, keeps one incident per Throwable (a WeakMap, so a failure that
 * is gone takes its incident with it) and records each report once.
 *
 * Example: `$errors = new RecordingErrorHandler('req-42');`
 */
final class RecordingErrorHandler implements ErrorHandler
{
    public private(set) int $installations = 0;

    /** @var list<string> */
    public private(set) array $records = [];

    /** @var WeakMap<Throwable, Incident> */
    private WeakMap $incidents;

    private int $issued = 0;

    public function __construct(private readonly ?string $requestId = null)
    {
        /** @var WeakMap<Throwable, Incident> $incidents */
        $incidents = new WeakMap();
        $this->incidents = $incidents;
    }

    #[Override]
    public function install(): void
    {
        if ($this->installations === 0) {
            $this->installations = 1;
        }
    }

    #[Override]
    public function report(Throwable $error): Incident
    {
        $known = $this->incidents[$error] ?? null;

        if ($known !== null) {
            return $known;
        }

        $incident = new ReportedFailure($this->requestId ?? 'incident-' . ++$this->issued);
        $this->incidents[$error] = $incident;
        $this->records[] = $incident->correlationId . ' ' . $error::class . ': ' . $error->getMessage();

        return $incident;
    }
}
