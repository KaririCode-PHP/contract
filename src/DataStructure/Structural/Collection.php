<?php

declare(strict_types=1);

namespace KaririCode\Contract\DataStructure\Structural;

use KaririCode\Contract\DataStructure\Behavioral\Countable;
use KaririCode\Contract\DataStructure\Behavioral\Indexable;
use KaririCode\Contract\DataStructure\Behavioral\Modifiable;
use KaririCode\Contract\DataStructure\Behavioral\Searchable;

/**
 * Groups elements for bulk addition and retrieval.
 * Defines the contract for a collection of elements.
 * Preconditions: Use elements and collections accepted by the implementation.
 * Thread-safety: Do not assume returned items remain a snapshot under concurrent mutation.
 * Side effects: addAll() changes membership; getItems() reads elements.
 * Example: `$collection->addAll($other);`
 * References: Contract ADR-002 and SPEC-001.
 * @category  DataStructure\Structural
 * @api
 * @see       https://kariricode.org/
 */
interface Collection extends Countable, Indexable, Modifiable, Searchable
{
    /**
     * Adds all elements from another collection to this collection.
     *
     * @param Collection $collection The collection whose elements are to be added
     */
    public function addAll(Collection $collection): void;

    /**
     * Returns an array containing all elements in the collection.
     *
     * @return array<array-key, mixed> The elements in the collection
     */
    public function getItems(): array;
}
