<?php

declare(strict_types=1);

namespace KaririCode\Contract\DataStructure;

/**
 * Holds elements in last-in-first-out order.
 * Defines the contract for stack data structures, which follow the LIFO (Last-In-First-Out) principle.
 * Preconditions: Empty-stack behavior depends on the implementation.
 * Thread-safety: Coordinate concurrent pushes and pops.
 * Side effects: push() and pop() change the stack; peek() reads its top.
 * Example: `$stack->push($item);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\StackFixture;
 *
 * $stack = new StackFixture();
 * $stack->push('first');
 * $stack->push('second');
 * assert($stack->pop() === 'second');
 * ```
 *
 * References: Contract ADR-002 and SPEC-001.
 * @category  DataStructure
 * @api
 * @see       https://kariricode.org/
 */
interface Stack
{
    /**
     * Pushes an element onto the stack.
     *
     * @param mixed $element the element to push
     */
    public function push(mixed $element): void;

    /**
     * Pops an element from the stack.
     *
     * @return mixed the popped element
     */
    public function pop(): mixed;

    /**
     * Peeks at the top element of the stack without removing it.
     *
     * @return mixed the top element
     */
    public function peek(): mixed;
}
