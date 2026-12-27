<?php

declare(strict_types=1);

namespace KaririCode\Contract\Processor;

/**
 * Executes a configured processing operation on input.
 * Defines the contract for a processor that can transform or validate input data.
 * Preconditions: Supply input in the processor's supported domain.
 * Thread-safety: Concurrency depends on implementation and configuration.
 * Side effects: process() executes work; purity is not part of this port.
 * Example: `$value = $processor->process($input);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\TrimFixture;
 *
 * $processor = new TrimFixture();
 * assert($processor->process(' hello ') === 'hello');
 * ```
 *
 * References: Contract ADR-001 and ADR-002.
 * @category  Processor
 * @api
 * @see       https://kariricode.org/
 */
interface Processor
{
    /**
     * Processes the provided input and returns the result.
     *
     * @param mixed $input The value to be processed
     *
     * @return mixed The result of the processing
     */
    public function process(mixed $input): mixed;
}
