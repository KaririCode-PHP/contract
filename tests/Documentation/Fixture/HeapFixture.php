<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\DataStructure\Heap;

/** Sorted-list priority queue: reference behavior only, not a heap performance claim. */
final class HeapFixture implements Heap
{
    /** @var list<mixed> */
    private array $items = [];
    #[\Override]
    public function add(mixed $element): void
    {
        $this->items[] = $element;
        sort($this->items);
    }
    #[\Override]
    public function insert(int $index, mixed $element): void
    {
        array_splice($this->items, $index, 0, [$element]);
        sort($this->items);
    }
    #[\Override]
    public function poll(): mixed
    {
        return array_shift($this->items);
    }
    #[\Override]
    public function remove(mixed $element): bool
    {
        $i = array_search($element, $this->items, true);
        if ($i === false) {
            return false;
        } array_splice($this->items, $i, 1);
        return true;
    }
    #[\Override]
    public function peek(): mixed
    {
        return $this->items[0] ?? null;
    }
}
