<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\DataStructure\Structural\BPlusTreeCollection;
use KaririCode\Contract\DataStructure\Structural\Collection;

/** Ordered-map reference for range behavior; not a B+ tree runtime or complexity claim. */
final class TreeFixture implements BPlusTreeCollection, Collection
{
    /** @var array<int, mixed> */
    private array $items = [];
    #[\Override]
    public function add(mixed $element): void
    {
        $this->items[] = $element;
    }
    #[\Override]
    public function insert(int $index, mixed $value): void
    {
        $this->items[$index] = $value;
    }
    #[\Override]
    public function remove(mixed $element): bool
    {
        $i = array_search($element, $this->items, true);
        if ($i === false) {
            return false;
        } unset($this->items[$i]);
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
        if (!is_int($index)) {
            throw new \InvalidArgumentException();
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
        ksort($this->items);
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
    public function getOrder(): int
    {
        return 4;
    }
    #[\Override]
    public function rangeSearch(mixed $start, mixed $end): array
    {
        $items = $this->items;
        ksort($items);
        return array_filter($items, static fn(int $key): bool => $key >= $start && $key <= $end, ARRAY_FILTER_USE_KEY);
    }
    #[\Override]
    public function getMinimum(): mixed
    {
        return $this->items === [] ? null : $this->items[min(array_keys($this->items))];
    }
    #[\Override]
    public function getMaximum(): mixed
    {
        return $this->items === [] ? null : $this->items[max(array_keys($this->items))];
    }
    #[\Override]
    public function balance(): void
    {
        $this->sort();
    }
}
