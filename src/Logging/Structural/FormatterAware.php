<?php

declare(strict_types=1);

namespace KaririCode\Contract\Logging\Structural;

use KaririCode\Contract\ImmutableValue;

/**
 * Lets an application choose the text form of a logger's records, such as
 * one line for a person or JSON for a collector.
 * Formatters are responsible for formatting log records into strings.
 * Obs.:
 * ```
 * class MyFormatter implements ImmutableValue {
 *     // Implementation details
 * }
 * ```
 * Preconditions: Provide a formatter supported by the implementing logger.
 * Thread-safety: Coordinate formatter replacement with emission.
 * Side effects: setFormatter() changes the configured formatter; getFormatter() queries it.
 * Example: `$logger = $logger->setFormatter($formatter);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\LoggerFixture;
 *
 * use KaririCode\Contract\Tests\Documentation\Fixture\RecordFixture;
 *
 * $logger = new LoggerFixture();
 * $formatter = new RecordFixture('format');
 * $logger->setFormatter($formatter);
 * assert($logger->getFormatter() === $formatter);
 * ```
 *
 * References: Contract ADR-002 and ADR-009.
 * @category  Logging
 * @deprecated 2.18.0 Use constructor-injected logging-owned Formatter; removed in Contract 3.0.
 * @api
 * @see       https://kariricode.org/
 */
interface FormatterAware
{
    /**
     * Sets the formatter for the current instance.
     *
     * @param ImmutableValue $formatter the formatter to set
     *
     * @return FormatterAware returns the current instance to allow method chaining
     */
    public function setFormatter(ImmutableValue $formatter): FormatterAware;

    /**
     * Retrieves the current formatter.
     *
     * @return ImmutableValue the current formatter
     */
    public function getFormatter(): ImmutableValue;
}
