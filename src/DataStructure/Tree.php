<?php

declare(strict_types=1);

namespace KaririCode\Contract\DataStructure;

use KaririCode\Contract\DataStructure\Behavioral\Modifiable;
use KaririCode\Contract\DataStructure\Behavioral\Searchable;

/**
 * Inserts values into a tree without exposing node storage.
 * Defines the contract for tree data structures.
 * Preconditions: Pass an index supported by the tree implementation.
 * Thread-safety: Coordinate concurrent insertion with readers.
 * Side effects: insert() changes stored contents.
 * Example: `$tree->insert($index, $value);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\TreeFixture;
 *
 * $tree = new TreeFixture();
 * $tree->insert(10, 'ten');
 * assert($tree->contains('ten'));
 * ```
 *
 * References: Contract ADR-002 and SPEC-001.
 * @category  DataStructure
 * @api
 * @see       https://kariricode.org/
 */
interface Tree extends Modifiable, Searchable
{
    /**
     * Inserts a value into the tree at the specified position.
     *
     * @param int $index the index at which to insert the value
     * @param mixed $value the value to insert
     */
    public function insert(int $index, mixed $value): void;
}
