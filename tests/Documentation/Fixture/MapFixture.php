<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\DataStructure\Map;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class MapFixture implements Map, \IteratorAggregate
{
    /** @var array<array-key, mixed> */
    private array $items = [];
    #[\Override]
    public function put(mixed $key, mixed $value): void
    {
        $this->items[$key] = $value;
    }
    #[\Override]
    public function get(mixed $key): mixed
    {
        return $this->items[$key] ?? null;
    }
    #[\Override]
    public function remove(mixed $key): bool
    {
        if (!$this->containsKey($key)) {
            return false;
        } unset($this->items[$key]);
        return true;
    }
    #[\Override]
    public function containsKey(mixed $key): bool
    {
        return array_key_exists($key, $this->items);
    }
    #[\Override]
    public function keys(): array
    {
        return array_keys($this->items);
    }
    #[\Override]
    public function values(): array
    {
        return array_values($this->items);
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
    public function getIterator(): \Iterator
    {
        return new \ArrayIterator($this->items);
    }
}
