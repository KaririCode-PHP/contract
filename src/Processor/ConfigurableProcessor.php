<?php

declare(strict_types=1);

namespace KaririCode\Contract\Processor;

/**
 * Configures a processor with implementation-defined options.
 * Extends the Processor interface to allow configuration of the processor.
 * Preconditions: Supply supported options before using the processor.
 * Thread-safety: Do not assume safe reconfiguration during concurrent processing.
 * Side effects: configure() changes settings; process() executes an operation.
 * Example: `$processor->configure($options);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\TrimFixture;
 *
 * $processor = new TrimFixture();
 * $processor->configure(['minimum' => 3]);
 * $processor->process('ab');
 * assert(!$processor->isValid());
 * ```
 *
 * References: Contract ADR-002 and ADR-009.
 * @category  Processor
 * @api
 * @see       https://kariricode.org/
 */
interface ConfigurableProcessor extends Processor
{
    /**
     * Configures the processor with the provided options.
     *
     * @param array<array-key, mixed> $options The configuration options
     */
    public function configure(array $options): void;
}
