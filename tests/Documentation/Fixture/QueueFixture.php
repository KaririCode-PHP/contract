<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\DataStructure\Deque;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class QueueFixture implements Deque
{
    /** @var list<mixed> */
    private array $items = [];
    #[\Override]
    public function add(mixed $element): void
    {
        $this->enqueue($element);
    }
    #[\Override]
    public function enqueue(mixed $element): void
    {
        $this->items[] = $element;
    }
    #[\Override]
    public function addFirst(mixed $element): void
    {
        array_unshift($this->items, $element);
    }
    #[\Override]
    public function dequeue(): mixed
    {
        return array_shift($this->items);
    }
    #[\Override]
    public function removeLast(): mixed
    {
        return array_pop($this->items);
    }
    #[\Override]
    public function peek(): mixed
    {
        return $this->items[0] ?? null;
    }
    #[\Override]
    public function peekLast(): mixed
    {
        return $this->items[array_key_last($this->items)] ?? null;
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
    public function clear(): void
    {
        $this->items = [];
    }
}
