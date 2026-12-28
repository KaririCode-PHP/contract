<?php

declare(strict_types=1);

namespace KaririCode\Contract\DataStructure;

use KaririCode\Contract\DataStructure\Behavioral\Modifiable;
use KaririCode\Contract\DataStructure\Behavioral\Searchable;

/**
 * Represents distinct elements and combines sets.
 * Defines the contract for set data structures, which do not allow duplicate elements.
 * Preconditions: Use elements with equality defined by the implementation; operations accept another Set.
 * Thread-safety: Do not assume a snapshot when an operand changes.
 * Side effects: The operations return Set values; sharing and mutation semantics belong to the implementation.
 * Example: `$common = $left->intersection($right);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\SetFixture;
 *
 * $left = new SetFixture();
 * $right = new SetFixture();
 * $left->add('a');
 * $left->add('b');
 * $right->add('b');
 * assert(iterator_to_array($left->intersection($right)) === ['b']);
 * ```
 *
 * References: Contract ADR-002 and SPEC-001.
 * @category  DataStructure
 * @api
 * @see       https://kariricode.org/
 * @template TValue The type of the values the set holds.
 * @extends \Traversable<int, TValue>
 */
interface Set extends Modifiable, Searchable, \Traversable
{
    /**
     * Returns the union of this set and another: the values that are in either set.
     *
     * @param Set<TValue> $other the other set of the union
     *
     * @return Set<TValue> the set that results from the union
     */
    public function union(Set $other): Set;

    /**
     * Returns the intersection of this set and another: the values that are in both sets.
     *
     * @param Set<TValue> $other the other set of the intersection
     *
     * @return Set<TValue> the set that results from the intersection
     */
    public function intersection(Set $other): Set;

    /**
     * Returns the difference of this set and another: the values of this set that are not in the other.
     *
     * @param Set<TValue> $other the set whose values are left out
     *
     * @return Set<TValue> the set that results from the difference
     */
    public function difference(Set $other): Set;
}
