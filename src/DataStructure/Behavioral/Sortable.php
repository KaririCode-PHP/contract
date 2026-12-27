<?php

declare(strict_types=1);

namespace KaririCode\Contract\DataStructure\Behavioral;

/**
 * Sorts a structure according to its implementation's ordering.
 * Defines the contract for classes that can be sorted.
 * Classes implementing this interface should provide an implementation
 * for the sort method to allow sorting of their elements.
 * Preconditions: Use values whose ordering the implementation defines.
 * Thread-safety: Coordinate sorting with concurrent readers and writers.
 * Side effects: sort() reorders the collection.
 * Example: `$collection->sort();`
 * References: Contract ADR-002 and SPEC-001.
 * @category  DataStructure\Behavioral
 * @api
 * @see       https://kariricode.org/
 */
interface Sortable
{
    /**
     * Sorts the elements of the class.
     */
    public function sort(): void;
}
