<?php

declare(strict_types=1);

namespace KaririCode\Contract\DataStructure\Behavioral;

/**
 * Adds, removes and clears elements in a mutable collection.
 * Defines the contract for modifying elements in a collection.
 * Preconditions: Use supported values and read remove() to distinguish success from absence.
 * Thread-safety: Concurrent modifications require coordination.
 * Side effects: add(), remove() and clear() change membership.
 * Example: `$removed = $collection->remove($value);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\ListFixture;
 *
 * $list = new ListFixture();
 * $list->add('first');
 * assert($list->remove('first'));
 * assert($list->size() === 0);
 * ```
 *
 * References: Contract ADR-002 and SPEC-001.
 * @category  DataStructure\Behavioral
 * @api
 * @see       https://kariricode.org/
 */
interface Modifiable
{
    /**
     * Adds an element to the collection.
     *
     * @param mixed $element The element to add
     */
    public function add(mixed $element): void;

    /**
     * Removes an element from the collection.
     *
     * @param mixed $element The element to remove
     *
     * @return bool True if the element was removed, false otherwise
     */
    public function remove(mixed $element): bool;

    /**
     * Clears all elements from the collection.
     */
    public function clear(): void;
}
