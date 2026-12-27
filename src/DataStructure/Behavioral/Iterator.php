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
