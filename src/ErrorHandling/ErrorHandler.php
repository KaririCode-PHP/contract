<?php

declare(strict_types=1);

namespace KaririCode\Contract\ErrorHandling;

use Throwable;

/**
 * The process-level net of KaririCode Specification ADR-001, decision 6:
 * once installed, it takes what no edge caught, an uncaught Throwable, a
 * PHP error or a fatal error, and reports each failure once. An edge that
 * answered a failure itself, such as the request bracket of a runtime,
 * hands it to report(), so the failure is reported once, under one
 * correlation ID, whoever saw it first.
 *
 * Preconditions: install() may run any number of times; after the first
 * it does nothing. report() reports a Throwable once however often it
 * arrives and returns the same incident each time; it answers nothing,
 * since the caller already has, and it does not throw.
 *
 * Thread-safety: one per process, used from the thread that installed it.
 *
 * Side effects: install() replaces PHP's error and exception handlers and
 * registers a shutdown function; report() writes the failure where the
 * implementation reports.
 *
 * Example:
 *
 *     $errors->install();                     // once, before serving
 *     try {
 *         $response = $handler->handle($request);
 *     } catch (\Throwable $failure) {
 *         $response = $this->serverError($errors->report($failure)->correlationId);
 *     }
 *
 * Runnable example (with a test fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Unit\ErrorHandling\Fixture\RecordingErrorHandler;
 *
 * $errors = new RecordingErrorHandler('req-42');
 * $errors->install();
 * $errors->install();
 * assert($errors->installations === 1);
 * $failure = new LogicException('Internal error');
 * assert($errors->report($failure) === $errors->report($failure));
 * ```
 *
 * References: ADR-012; KaririCode Specification ADR-001 (decision 6).
 * kariricode/error-handling implements it; kariricode/runtime installs it
 * and reports each failed request through it.
 *
 * @api
 * @see https://www.php.net/manual/en/function.set-exception-handler.php
 */
interface ErrorHandler
{
    /** Takes over PHP's error and exception handlers and the shutdown check; again, it does nothing. */
    public function install(): void;

    /** Reports, once, a failure the caller answered itself, and returns its incident. */
    public function report(Throwable $error): Incident;
}
