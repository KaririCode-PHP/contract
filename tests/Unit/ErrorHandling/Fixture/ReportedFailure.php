<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\ErrorHandling\Fixture;

use KaririCode\Contract\ErrorHandling\Incident;

/**
 * Minimal Incident: a readonly property satisfies the read-only one of the
 * contract.
 *
 * Example: `new ReportedFailure('req-42')`
 */
final readonly class ReportedFailure implements Incident
{
    public function __construct(public string $correlationId) {}
}
