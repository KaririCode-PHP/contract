<?php

declare(strict_types=1);

namespace KaririCode\Contract\DataStructure\Behavioral;

/**
 * Traverses a structure by checking availability and taking the next element.
 * Defines the contract for iterating over a collection of elements.
 * Preconditions: Check hasNext() before next(); exhaustion behavior belongs to the implementation.
 * Thread-safety: Do not assume a shared cursor permits independent concurrent traversal.
 * Side effects: next() advances traversal; hasNext() checks availability.
 * Example: `if ($iterator->hasNext()) { $item = $iterator->next(); }`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * $iterator = new class implements \KaririCode\Contract\DataStructure\Behavioral\Iterator {
 *     private array $values = ['first', 'second'];
 *     public function hasNext(): bool { return $this->values !== []; }
 *     public function next(): mixed { return array_shift($this->values); }
 * };
 * assert($iterator->hasNext());
 * assert($iterator->next() === 'first');
 * assert($iterator->next() === 'second');
 * assert(!$iterator->hasNext());
 * ```
 *
 * References: Contract ADR-002 and SPEC-001.
 * @category  DataStructure\Behavioral
 * @api
 * @see       https://kariricode.org/
 */
interface Iterator
{
    /**
     * Returns the next element in the iteration.
     *
     * @return mixed The next element
     */
    public function next(): mixed;

    /**
     * Checks if the iteration has more elements.
     *
     * @return bool True if the iteration has more elements, false otherwise
     */
    public function hasNext(): bool;
}
