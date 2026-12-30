<?php

declare(strict_types=1);

namespace KaririCode\Contract\DataStructure\Structural;

use KaririCode\Contract\DataStructure\Behavioral\Sortable;
use KaririCode\Contract\DataStructure\Tree;

/**
 * Supports ordered range queries and balancing for a B+ tree collection.
 * Defines the contract for B+ Tree data structures.
 * Preconditions: Use bounds comparable under the tree's ordering; empty-range treatment is implementation-specific.
 * Thread-safety: Coordinate balancing and mutation with readers.
 * Side effects: balance() changes tree structure; range and extremum operations query it.
 * Example: `$range = $tree->rangeSearch($start, $end);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\TreeFixture;
 *
 * // Ordered-map reference fixture; no B+ tree complexity claim.
 * $tree = new TreeFixture();
 * $tree->insert(10, 'ten');
 * $tree->insert(20, 'twenty');
 * $tree->insert(30, 'thirty');
 * assert($tree->rangeSearch(10, 20) === [10 => 'ten', 20 => 'twenty']);
 * ```
 *
 * References: Contract ADR-002 and SPEC-001.
 * @category  DataStructure\Structural
 * @api
 * @see       https://kariricode.org/
 */
interface BPlusTreeCollection extends Collection, Tree, Sortable
{
    /**
     * Retrieves the order (maximum number of children) of the B+ Tree.
     *
     * @return int The order of the B+ Tree
     *
     * @deprecated 2.18.0 Use the read-only $order property in Contract 3.0.
     */
    public function getOrder(): int;

    /**
     * Performs a range search in the B+ Tree.
     *
     * @param mixed $start The start of the range (inclusive)
     * @param mixed $end The end of the range (inclusive)
     *
     * @return array<array-key, mixed> An array of values within the specified range
     */
    public function rangeSearch(mixed $start, mixed $end): array;

    /**
     * Retrieves the minimum value in the B+ Tree.
     *
     * @return mixed The minimum value
     *
     * @deprecated 2.18.0 Use minimum() in Contract 3.0.
     */
    public function getMinimum(): mixed;

    /**
     * Retrieves the maximum value in the B+ Tree.
     *
     * @return mixed The maximum value
     *
     * @deprecated 2.18.0 Use maximum() in Contract 3.0.
     */
    public function getMaximum(): mixed;

    /**
     * Balances the B+ Tree to maintain its properties.
     */
    public function balance(): void;
}
