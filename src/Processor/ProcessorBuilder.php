<?php

declare(strict_types=1);

namespace KaririCode\Contract\Processor;

/**
 * Constructs processors and pipelines from context and specifications.
 * Defines the contract for a builder that constructs processors and processor pipelines.
 * This builder allows for the creation of individual processors and the assembly of
 * multiple processors into a pipeline, based on given specifications and contexts.
 * Preconditions: Use a registered context and processor name with compatible configuration.
 * Thread-safety: Concurrent building and registry updates are not inherently safe.
 * Side effects: Building may allocate and configure processors.
 * Example: `$processor = $builder->build('validation', 'required');`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\BuilderFixture;
 *
 * use KaririCode\Contract\Tests\Documentation\Fixture\RegistryFixture;
 * use KaririCode\Contract\Tests\Documentation\Fixture\TrimFixture;
 *
 * $registry = new RegistryFixture();
 * $registry->register('sanitize', 'trim', new TrimFixture());
 * $builder = new BuilderFixture($registry);
 * assert($builder->build('sanitize', 'trim')->process(' hi ') === 'hi');
 * ```
 *
 * References: Contract ADR-002 and ADR-009.
 * @category  ProcessorPipeline
 * @api
 * @see       https://kariricode.org/
 */
interface ProcessorBuilder
{
    /**
     * Builds a single processor.
     *
     * This method constructs and configures a processor based on the provided
     * context, name, and configuration options.
     *
     * @param string $context The context in which the processor is being built
     * @param string $name The name of the processor to build
     * @param array<array-key, mixed> $processorConfig Configuration options for the processor
     *
     * @throws \RuntimeException If the processor cannot be built or configured
     *
     * @return Processor The constructed processor instance
     */
    public function build(string $context, string $name, array $processorConfig = []): Processor;

    /**
     * Builds a pipeline of processors.
     *
     * This method constructs a pipeline by building and assembling multiple
     * processors based on the provided specifications and context.
     *
     * @param string $context The context in which the pipeline is being built
     * @param array<array-key, mixed> $processorSpecs An array of processor specifications
     *
     * @throws \RuntimeException If the pipeline cannot be built or if any processor fails to construct
     *
     * @return Pipeline The constructed pipeline instance containing the specified processors
     */
    public function buildPipeline(string $context, array $processorSpecs): Pipeline;
}
