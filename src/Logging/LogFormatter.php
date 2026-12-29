<?php

declare(strict_types=1);

namespace KaririCode\Contract\Logging;

use KaririCode\Contract\ImmutableValue;

/**
 * Renders immutable log records into the sink's representation.
 * Defines the contract for log formatters.
 * Log formatters are responsible for formatting log records into a specific string format.
 * Preconditions: Pass values compatible with the formatter's expected record model.
 * Thread-safety: Share only under implementation concurrency guarantees.
 * Side effects: Formatting creates strings; the port does not require writing a sink.
 * Example: `$text = $formatter->format($record);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\FormatterFixture;
 *
 * use KaririCode\Contract\Tests\Documentation\Fixture\RecordFixture;
 *
 * $formatter = new FormatterFixture();
 * assert($formatter->format(new RecordFixture('hello')) === 'hello');
 * ```
 *
 * References: Contract ADR-002; Specification §20.2.
 * @category  Logging
 * @deprecated 2.18.0 Use Logging-owned Formatter and LogEntry; removed in Contract 3.0.
 * @api
 * @see       https://kariricode.org/
 */
interface LogFormatter
{
    /**
     * Formats a log record.
     *
     * This method is responsible for formatting the log record into a specific string format.
     *
     * @param ImmutableValue $record the log record to be formatted
     *
     * @return string the formatted log record as a string
     */
    public function format(ImmutableValue $record): string;

    /**
     * Formats a set of log records.
     *
     * @param ImmutableValue[] $records
     *
     * @return string The formatted log records
     */
    public function formatBatch(array $records): string;
}
