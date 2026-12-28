<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\DataStructure\Stack;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class StackFixture implements Stack
{
    /** @var list<mixed> */
    private array $items = [];
    #[\Override]
    public function push(mixed $element): void
    {
        $this->items[] = $element;
    }
    #[\Override]
    public function pop(): mixed
    {
        return array_pop($this->items);
    }
    #[\Override]
    public function peek(): mixed
    {
        return $this->items[array_key_last($this->items)] ?? null;
    }
}
