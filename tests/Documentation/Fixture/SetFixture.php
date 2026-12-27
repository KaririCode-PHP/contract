<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\DataStructure\Set;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class SetFixture implements Set, \IteratorAggregate
{
    /** @var list<mixed> */
    private array $items = [];
    #[\Override]
    public function add(mixed $element): void
    {
        if (!$this->contains($element)) {
            $this->items[] = $element;
        }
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
    public function getIterator(): \Iterator
    {
        return new \ArrayIterator($this->items);
    }
    #[\Override]
    public function union(Set $other): Set
    {
        $result = clone $this;
        foreach ($other as $value) {
            $result->add($value);
        } return $result;
    }
    #[\Override]
    public function intersection(Set $other): Set
    {
        $result = new self();
        foreach ($this->items as $value) {
            if ($other->contains($value)) {
                $result->add($value);
            }
        } return $result;
    }
    #[\Override]
    public function difference(Set $other): Set
    {
        $result = new self();
        foreach ($this->items as $value) {
            if (!$other->contains($value)) {
                $result->add($value);
            }
        } return $result;
    }
}
