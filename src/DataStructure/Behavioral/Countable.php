<?php

declare(strict_types=1);

namespace KaririCode\Contract\DataStructure\Behavioral;

/**
 * Reports the number of elements in a structure.
 * Defines the contract for counting elements.
 * Preconditions: Interpret size() at the time it is read, not as a reservation for a later operation.
 * Thread-safety: A mutable collection can change between reads.
 * Side effects: The method reads the count.
 * Example: `$isEmpty = $collection->size() === 0;`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\ListFixture;
 *
 * $list = new ListFixture();
 * $list->add('first');
 * assert($list->size() === 1);
 * ```
 *
 * References: Contract ADR-002 and SPEC-001.
 * @category  DataStructure\Behavioral
 * @api
 * @see       https://kariricode.org/
 */
interface Countable
{
    /**
     * Counts the elements.
     *
     * @return int The number of elements
     */
    public function size(): int;
}
