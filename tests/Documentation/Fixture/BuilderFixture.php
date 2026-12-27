<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\Processor\ConfigurableProcessor;
use KaririCode\Contract\Processor\Pipeline;
use KaririCode\Contract\Processor\Processor;
use KaririCode\Contract\Processor\ProcessorBuilder;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class BuilderFixture implements ProcessorBuilder
{
    public function __construct(private readonly RegistryFixture $registry) {}
    #[\Override]
    public function build(string $context, string $name, array $processorConfig = []): Processor
    {
        $value = clone $this->registry->get($context, $name);
        if ($value instanceof ConfigurableProcessor) {
            $value->configure($processorConfig);
        } return $value;
    }
    #[\Override]
    public function buildPipeline(string $context, array $processorSpecs): Pipeline
    {
        $pipeline = new PipelineFixture();
        foreach ($processorSpecs as $name => $config) {
            $pipeline->addProcessor($this->build($context, $name, $config));
        } return $pipeline;
    }
}
