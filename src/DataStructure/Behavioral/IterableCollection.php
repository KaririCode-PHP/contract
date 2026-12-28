<?php

declare(strict_types=1);

namespace KaririCode\Contract\DataStructure\Behavioral;

/**
 * Exposes an iterator for traversing a collection.
 * Provides the ability to iterate over a collection.
 * Preconditions: Use the returned iterator according to its traversal contract; mutation during traversal is implementation-specific.
 * Thread-safety: Do not assume a snapshot while the collection changes concurrently.
 * Side effects: The returned iterator permits traversal according to its own cursor semantics.
 * Example: `foreach ($collection->getIterator() as $item) { $items[] = $item; }`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\ListFixture;
 *
 * $list = new ListFixture();
 * $list->add('first');
 * $list->add('second');
 * assert(iterator_to_array($list->getIterator()) === ['first', 'second']);
 * ```
 *
 * References: Contract ADR-002; PHP Iterator interface.
 * @category  DataStructure\Behavioral
 * @api
 * @see      https://kariricode.org/
 * @extends \Traversable<mixed, mixed>
 */
interface IterableCollection extends \Traversable
{
    /**
     * Gets an iterator for the collection.
     *
     * @return \Iterator<mixed, mixed> an iterator for the collection
     */
    public function getIterator(): \Iterator;
}
