<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\Processor\Pipeline;
use KaririCode\Contract\Processor\Processor;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class PipelineFixture implements Pipeline
{
    /** @var list<Processor> */
    private array $steps = [];
    #[\Override]
    public function addProcessor(Processor $processor): self
    {
        $this->steps[] = $processor;
        return $this;
    }
    #[\Override]
    public function process(mixed $input): mixed
    {
        foreach ($this->steps as $processor) {
            $input = $processor->process($input);
        } return $input;
    }
}
