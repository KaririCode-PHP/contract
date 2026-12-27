<?php

declare(strict_types=1);

namespace KaririCode\Contract\DataStructure\Behavioral;

/**
 * Finds elements or checks membership without exposing storage layout.
 * Defines the contract for searching elements in a collection.
 * Preconditions: Element comparison and missing-value results belong to the implementation.
 * Thread-safety: A lookup can become stale if the collection changes.
 * Side effects: contains() and find() query collection state.
 * Example: `$present = $collection->contains($value);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\ListFixture;
 *
 * $list = new ListFixture();
 * $list->add('first');
 * assert($list->contains('first'));
 * assert($list->find('missing') === null);
 * ```
 *
 * References: Contract ADR-002 and SPEC-001.
 * @category  DataStructure\Behavioral
 * @api
 * @see       https://kariricode.org/
 */
interface Searchable
{
    /**
     * Checks if the collection contains a specific element.
     *
     * @param mixed $element The element to check for
     *
     * @return bool True if the element is present, false otherwise
     */
    public function contains(mixed $element): bool;

    /**
     * Finds the index of a specific element in the collection.
     *
     * @param mixed $element The element to find
     *
     * @return mixed The index of the element if found, null otherwise
     */
    public function find(mixed $element): mixed;
}
