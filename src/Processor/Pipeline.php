<?php

declare(strict_types=1);

namespace KaririCode\Contract\Processor;

/**
 * Composes processors into an ordered processing chain.
 * Defines the contract for a pipeline that can execute a series of processors.
 * Preconditions: Register compatible processors before processing input.
 * Thread-safety: Concurrent changes or execution require guarantees from the pipeline and its processors.
 * Side effects: addProcessor() changes the pipeline; process() invokes configured processors.
 * Example: `$result = $pipeline->addProcessor($processor)->process($input);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\PipelineFixture;
 *
 * use KaririCode\Contract\Tests\Documentation\Fixture\TrimFixture;
 *
 * $pipeline = new PipelineFixture();
 * $pipeline->addProcessor(new TrimFixture());
 * assert($pipeline->process(' hello ') === 'hello');
 * ```
 *
 * References: Contract ADR-002; ARFA §3.3.
 * @category  Processor
 * @api
 * @see       https://kariricode.org/
 */
interface Pipeline
{
    /**
     * Adds a processor to the pipeline.
     *
     * @param Processor $processor The processor to be added
     */
    public function addProcessor(Processor $processor): self;

    /**
     * Executes the processing pipeline on the provided input.
     *
     * @param mixed $input The value to be processed by the pipeline
     *
     * @return mixed The final result after passing through all processors
     */
    public function process(mixed $input): mixed;
}
