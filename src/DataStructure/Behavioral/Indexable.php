<?php

declare(strict_types=1);

namespace KaririCode\Contract\DataStructure\Behavioral;

/**
 * Reads and writes values addressed by an index.
 * Defines the contract for indexed access to elements.
 * Preconditions: Use an index in the implementation's supported domain; absence behavior is implementation-specific.
 * Thread-safety: Coordinate concurrent reads and writes under the implementation's guarantees.
 * Side effects: get() reads a slot; set() changes its value.
 * Example: `$value = $indexed->get($index);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\ListFixture;
 *
 * $list = new ListFixture();
 * $list->add('first');
 * $list->set(0, 'second');
 * assert($list->get(0) === 'second');
 * ```
 *
 * References: Contract ADR-002 and SPEC-001.
 * @category  DataStructure\Behavioral
 * @api
 * @see       https://kariricode.org/
 */
interface Indexable
{
    /**
     * Retrieves an element at the specified index.
     *
     * @param mixed $index The index of the element to retrieve
     *
     * @return mixed The element at the specified index
     */
    public function get(mixed $index): mixed;

    /**
     * Sets an element at the specified index.
     *
     * @param int $index The index where the element should be set
     * @param mixed $element The element to set
     */
    public function set(mixed $index, mixed $element): void;
}
