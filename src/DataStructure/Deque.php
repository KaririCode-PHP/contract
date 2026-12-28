<?php

declare(strict_types=1);

namespace KaririCode\Contract\DataStructure;

/**
 * Adds and removes queue elements at both ends.
 * Extends the Queue interface to define the contract for double-ended queue data structures,
 * which allow elements to be added and removed from both ends.
 * Preconditions: Behavior on an empty deque is implementation-defined.
 * Thread-safety: Concurrent modifications require implementation coordination.
 * Side effects: addFirst() and removeLast() change the deque; peekLast() reads the last value.
 * Example: `$deque->addFirst($job);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\QueueFixture;
 *
 * $queue = new QueueFixture();
 * $queue->enqueue('normal');
 * $queue->addFirst('urgent');
 * assert($queue->removeLast() === 'normal');
 * assert($queue->dequeue() === 'urgent');
 * ```
 *
 * References: Contract ADR-002 and SPEC-001.
 * @category  DataStructure
 * @api
 * @see       https://kariricode.org/
 */
interface Deque extends Queue
{
    /**
     * Adds an element to the front of the deque.
     *
     * @param mixed $element the element to add
     */
    public function addFirst(mixed $element): void;

    /**
     * Removes and returns the element at the end of the deque.
     *
     * @return mixed the removed element or null if the deque is empty
     */
    public function removeLast(): mixed;

    /**
     * Returns the element at the end of the deque without removing it.
     *
     * @return mixed the last element or null if the deque is empty
     */
    public function peekLast(): mixed;
}
