<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\DataStructure\Behavioral\IterableCollection;
use KaririCode\Contract\DataStructure\Behavioral\Sortable;
use KaririCode\Contract\DataStructure\Structural\Collection;

/** A small list reference fixture for examples of collection capabilities. */
final class ListFixture implements Collection, Sortable, IterableCollection, \IteratorAggregate
{
    /** @var list<mixed> */
    private array $items = [];
    #[\Override]
    public function add(mixed $element): void
    {
        $this->items[] = $element;
    }
    #[\Override]
    public function remove(mixed $element): bool
    {
        $index = array_search($element, $this->items, true);
        if ($index === false) {
            return false;
        } array_splice($this->items, $index, 1);
        return true;
    }
    #[\Override]
    public function clear(): void
    {
        $this->items = [];
    }
    #[\Override]
    public function size(): int
    {
        return count($this->items);
    }
    #[\Override]
    public function get(mixed $index): mixed
    {
        return $this->items[$index] ?? null;
    }
    #[\Override]
    public function set(mixed $index, mixed $element): void
    {
        if (!is_int($index) || !array_key_exists($index, $this->items)) {
            throw new \OutOfBoundsException();
        } $this->items[$index] = $element;
    }
    #[\Override]
    public function contains(mixed $element): bool
    {
        return in_array($element, $this->items, true);
    }
    #[\Override]
    public function find(mixed $element): mixed
    {
        return $this->contains($element) ? $element : null;
    }
    #[\Override]
    public function sort(): void
    {
        sort($this->items);
    }
    #[\Override]
    public function addAll(Collection $collection): void
    {
        foreach ($collection->getItems() as $value) {
            $this->add($value);
        }
    }
    #[\Override]
    public function getItems(): array
    {
        return $this->items;
    }
    #[\Override]
    public function getIterator(): \Iterator
    {
        return new \ArrayIterator($this->items);
    }
}
