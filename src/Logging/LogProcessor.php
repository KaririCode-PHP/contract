<?php

declare(strict_types=1);

namespace KaririCode\Contract\Logging;

use KaririCode\Contract\ImmutableValue;

/**
 * Transforms immutable log records before they reach handlers.
 * Defines the contract for log processors.
 * Log processors are responsible for processing log records before they are handled.
 * This can include adding additional information, modifying existing information,
 * or filtering out certain log records.
 * Preconditions: Use a supported record type and keep secrets out of resulting records.
 * Thread-safety: Share processors under implementation statelessness or synchronization guarantees.
 * Side effects: process() returns an immutable record value; external effects depend on implementation.
 * Example: `$processed = $processor->process($record);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\LogProcessorFixture;
 *
 * use KaririCode\Contract\Tests\Documentation\Fixture\RecordFixture;
 *
 * $processor = new LogProcessorFixture();
 * $record = new RecordFixture(' hello ');
 * $processed = $processor->process($record);
 * assert($processed->message === 'hello');
 * assert($record->message === ' hello ');
 * ```
 *
 * References: Contract ADR-002; Specification §23.6.
 * @category  Logging
 * @deprecated 2.18.0 Use Logging-owned Processor and LogEntry; removed in Contract 3.0.
 * @api
 * @see       https://kariricode.org/
 */
interface LogProcessor
{
    /**
     * Processes a log record.
     *
     * This method is responsible for processing the log record, performing tasks such as
     * adding additional information, modifying existing information, or filtering out
     * certain log records.
     *
     * @param ImmutableValue $record the log record to be processed
     *
     * @return ImmutableValue the processed log record
     */
    public function process(ImmutableValue $record): ImmutableValue;
}
