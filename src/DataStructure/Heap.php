<?php

declare(strict_types=1);

namespace KaririCode\Contract\DataStructure;

/**
 * Maintains heap-ordered values for priority-oriented access.
 * Defines the contract for heap data structures.
 * A heap is a specialized tree-based data structure that satisfies the heap property.
 * Preconditions: The implementation defines ordering, valid indices and empty-heap behavior.
 * Thread-safety: Coordinate removals and insertions when sharing the heap.
 * Side effects: Insertion and removal change heap state; peek() reads the root.
 * Example: `$next = $heap->peek();`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\HeapFixture;
 *
 * $heap = new HeapFixture();
 * $heap->add(3);
 * $heap->add(1);
 * assert($heap->poll() === 1);
 * ```
 *
 * References: Contract ADR-002 and SPEC-001.
 * @category  DataStructure
 * @api
 * @see       https://kariricode.org/
 */
interface Heap
{
    /**
     * Adds an element to the heap.
     *
     * @param mixed $element the element to add
     */
    public function add(mixed $element): void;

    /**
     * Inserts an element into the heap at the specified position.
     *
     * @param int $index the index at which to insert the element
     * @param mixed $element the element to insert
     */
    public function insert(int $index, mixed $element): void;

    /**
     * Removes and returns the root element from the heap.
     *
     * @return mixed the removed root element
     */
    public function poll(): mixed;

    /**
     * Removes a specific element from the heap.
     *
     * @param mixed $element the element to remove
     *
     * @return bool true if the element was removed, false otherwise
     */
    public function remove(mixed $element): bool;

    /**
     * Returns the root element without removing it.
     *
     * @return mixed the root element
     */
    public function peek(): mixed;
}
