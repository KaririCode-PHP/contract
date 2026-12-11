<?php

declare(strict_types=1);

namespace KaririCode\Contract\DataStructure\Behavioral;

/**
 * Interface IterableCollection.
 *
 * Provides the ability to iterate over a collection.
 *
 * @category  DataStructure\Behavioral
 *
 * @api
 * @see      https://kariricode.org/
 *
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
