<?php

declare(strict_types=1);

namespace KaririCode\Contract\ErrorHandling;

/**
 * A failure the process-level net reported, as an edge sees it: the
 * correlation ID the edge quotes in its answer, so a caller who quotes it
 * back leads to the one record of the failure.
 *
 * Preconditions: the ID is safe to show and to log: 1 to 128 letters,
 * digits, dots, underscores and hyphens. It is the caller's request or
 * trace ID when that was safe, and a new one otherwise; it never changes.
 *
 * Thread-safety: implementations are immutable.
 *
 * Side effects: none; reading the ID only reads it.
 *
 * Example:
 *
 *     $incident = $errors->report($failure);
 *     header('X-Correlation-ID: ' . $incident->correlationId);
 *
 * Runnable example (with a test fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Unit\ErrorHandling\Fixture\RecordingErrorHandler;
 *
 * $errors = new RecordingErrorHandler('req-42');
 * $incident = $errors->report(new LogicException('Internal error'));
 * assert($incident->correlationId !== '');
 * ```
 *
 * References: ADR-012; W3C Trace Context, trace-id.
 *
 * @api
 * @see https://www.w3.org/TR/trace-context/#trace-id
 */
interface Incident
{
    public string $correlationId { get; }
}
