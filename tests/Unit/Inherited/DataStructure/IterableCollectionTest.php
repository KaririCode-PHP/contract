<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\DataStructure;

use KaririCode\Contract\DataStructure\Behavioral\IterableCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class IterableCollectionTest extends TestCase
{
    #[Test]
    public function getIteratorReturnsAnIterator(): void
    {
        $iteratorMock = $this->createMock(\Iterator::class);
        $mock = $this->createMock(IterableCollection::class);
        $mock->method('getIterator')->willReturn($iteratorMock);

        $this->assertSame($iteratorMock, $mock->getIterator());
    }
}
