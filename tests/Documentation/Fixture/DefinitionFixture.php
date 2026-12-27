<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\DI\Definition;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class DefinitionFixture implements Definition
{
    public function __construct(private readonly string $concrete, private readonly array $parameters = [], private readonly array $tags = []) {}
    #[\Override]
    public function getConcrete(): mixed
    {
        return $this->concrete;
    }
    #[\Override]
    public function getParameters(): array
    {
        return $this->parameters;
    }
    #[\Override]
    public function getTags(): array
    {
        return $this->tags;
    }
    #[\Override]
    public function isSingleton(): bool
    {
        return false;
    }
    #[\Override]
    public function isFactory(): bool
    {
        return true;
    }
}
