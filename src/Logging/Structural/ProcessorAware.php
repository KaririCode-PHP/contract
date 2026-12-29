<?php

declare(strict_types=1);

namespace KaririCode\Contract\Logging\Structural;

use KaririCode\Contract\Logging\LogProcessor;

/**
 * Lets an application enrich or redact a logger's records before any
 * handler writes them.
 * Processors can modify or augment log records.
 * Preconditions: Use processors compatible with the supported record model.
 * Thread-safety: Coordinate processor-list changes with logging.
 * Side effects: addProcessor() changes configuration; getProcessors() reads it.
 * Example: `$logger = $logger->addProcessor($processor);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\LoggerFixture;
 *
 * use KaririCode\Contract\Tests\Documentation\Fixture\LogProcessorFixture;
 *
 * $logger = new LoggerFixture();
 * $processor = new LogProcessorFixture();
 * $logger->addProcessor($processor);
 * assert($logger->getProcessors() === [$processor]);
 * ```
 *
 * References: Contract ADR-002 and ADR-009.
 * @category  Logging
 * @deprecated 2.18.0 Use immutable ChannelConfig and logging-owned Processor; removed in Contract 3.0.
 * @api
 * @see       https://kariricode.org/
 */
interface ProcessorAware
{
    /**
     * Adds a log processor to the logger.
     *
     * @param LogProcessor $processor the log processor instance
     *
     * @return ProcessorAware returns the current instance to allow method chaining
     */
    public function addProcessor(LogProcessor $processor): ProcessorAware;

    /**
     * Retrieves all log processors.
     *
     * @return LogProcessor[] an array of log processor instances
     */
    public function getProcessors(): array;
}
