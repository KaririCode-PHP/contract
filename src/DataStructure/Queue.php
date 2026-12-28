<?php

declare(strict_types=1);

namespace KaririCode\Contract\DataStructure;

use KaririCode\Contract\DataStructure\Behavioral\Modifiable;

/**
 * Schedules elements in first-in-first-out order.
 * Defines the contract for queue data structures, which follow the FIFO (First-In-First-Out) principle.
 * Preconditions: Empty-queue behavior depends on the implementation.
 * Thread-safety: Concurrent producers and consumers need implementation guarantees; no atomic multi-step operation is declared.
 * Side effects: enqueue() and dequeue() change state; peek() reads the front.
 * Example: `$queue->enqueue($job);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\QueueFixture;
 *
 * $queue = new QueueFixture();
 * $queue->enqueue('first');
 * $queue->enqueue('second');
 * assert($queue->dequeue() === 'first');
 * ```
 *
 * References: Contract ADR-002 and SPEC-001.
 * @category  DataStructure
 * @api
 * @see       https://kariricode.org/
 */
interface Queue extends Modifiable
{
    /**
     * Enqueues an element into the queue.
     *
     * @param mixed $element the element to enqueue
     */
    public function enqueue(mixed $element): void;

    /**
     * Dequeues an element from the queue.
     *
     * @return mixed the dequeued element
     */
    public function dequeue(): mixed;

    /**
     * Returns the front element without removing it.
     *
     * @return mixed the front element
     */
    public function peek(): mixed;
}
