<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\DataStructure\Map;
use KaririCode\Contract\Processor\Processor;
use KaririCode\Contract\Processor\ProcessorRegistry;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class RegistryFixture implements ProcessorRegistry
{
    /** @var array<string, MapFixture> */
    private array $contexts = [];
    #[\Override]
    public function register(string $context, string $name, Processor $processor): self
    {
        $this->contexts[$context] ??= new MapFixture();
        $this->contexts[$context]->put($name, $processor);
        return $this;
    }
    #[\Override]
    public function get(string $context, string $name): Processor
    {
        $value = $this->getContextProcessors($context)->get($name);
        if (!$value instanceof Processor) {
            throw new \RuntimeException('Not registered');
        } return $value;
    }
    #[\Override]
    public function getContextProcessors(string $context): Map
    {
        return $this->contexts[$context] ?? throw new \RuntimeException('Unknown context');
    }
}
