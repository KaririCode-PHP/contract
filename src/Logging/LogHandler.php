<?php

declare(strict_types=1);

namespace KaririCode\Contract\Logging;

use KaririCode\Contract\ImmutableValue;

/**
 * Checks record eligibility and routes records to a log sink.
 * Defines the contract for log handlers.
 * Log handlers are responsible for processing log records and implementing specific
 * logging behavior, such as writing log entries to files, sending them to remote servers,
 * or displaying them on the console.
 * Implementations of this interface should focus on the `handle` method, which
 * processes a single log record represented as an array.
 * Preconditions: Pass the supported immutable record type and apply configured security policy.
 * Thread-safety: The implementation owns shared sink synchronization.
 * Side effects: isHandling() checks eligibility; handle() may write the sink.
 * Example: `if ($handler->isHandling($record)) { $handler->handle($record); }`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\HandlerFixture;
 *
 * use KaririCode\Contract\Tests\Documentation\Fixture\RecordFixture;
 *
 * $handler = new HandlerFixture();
 * $record = new RecordFixture('hello');
 * assert($handler->isHandling($record));
 * $handler->handle($record);
 * assert($handler->records === [$record]);
 * ```
 *
 * References: Contract ADR-002; Specification §23.6.
 * @category  Logging
 * @deprecated 2.18.0 Use Logging-owned Handler and LogEntry; removed in Contract 3.0.
 * @api
 * @see      https://kariricode.org/
 */
interface LogHandler
{
    /**
     * Processes a log record.
     *
     * This method is responsible for handling the log record, performing tasks such as
     * writing it to a file, sending it over the network, or any other logging behavior.
     *
     * @param ImmutableValue $record the log record to be processed, represented as an associative array
     */
    public function handle(ImmutableValue $record): void;

    /**
     * Checks whether the handler is handling the given log level.
     *
     * @param ImmutableValue $record the log record to be processed, represented as an associative array
     */
    public function isHandling(ImmutableValue $record): bool;
}
