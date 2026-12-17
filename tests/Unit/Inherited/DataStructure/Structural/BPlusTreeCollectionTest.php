<?php

declare(strict_types=1);

namespace KaririCode\Tests\Contract\DataStructure\Structural;

use KaririCode\Contract\DataStructure\Structural\BPlusTreeCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class BPlusTreeCollectionTest extends TestCase
{
    #[Test]
    public function addTakesAnElement(): void
    {
        $mock = $this->createMock(BPlusTreeCollection::class);
        $mock->expects($this->once())
            ->method('add')
            ->with('element');

        $mock->add('element');
    }

    #[Test]
    public function addAllTakesAnotherCollection(): void
    {
        $collectionMock = $this->createMock(BPlusTreeCollection::class);
        $mock = $this->createMock(BPlusTreeCollection::class);
        $mock->expects($this->once())
            ->method('addAll')
            ->with($collectionMock);

        $mock->addAll($collectionMock);
    }

    #[Test]
    public function removeTellsWhetherTheElementWasRemoved(): void
    {
        $mock = $this->createMock(BPlusTreeCollection::class);
        $mock->method('remove')
            ->with('element')
            ->willReturn(true);

        $this->assertTrue($mock->remove('element'));
    }

    #[Test]
    public function containsTellsWhetherAnElementIsPresent(): void
    {
        $mock = $this->createMock(BPlusTreeCollection::class);
        $mock->method('contains')
            ->with('element')
            ->willReturn(true);

        $this->assertTrue($mock->contains('element'));
    }

    #[Test]
    public function clearTakesNoArgument(): void
    {
        $mock = $this->createMock(BPlusTreeCollection::class);
        $mock->expects($this->once())
            ->method('clear');

        $mock->clear();
    }

    #[Test]
    public function sizeReturnsTheNumberOfElements(): void
    {
        $mock = $this->createMock(BPlusTreeCollection::class);
        $mock->method('size')
            ->willReturn(3);

        $this->assertSame(3, $mock->size());
    }

    #[Test]
    public function getItemsReturnsEveryItem(): void
    {
        $mock = $this->createMock(BPlusTreeCollection::class);
        $mock->method('getItems')
            ->willReturn(['item1', 'item2']);

        $this->assertSame(['item1', 'item2'], $mock->getItems());
    }

    #[Test]
    public function getOrderReturnsTheOrderOfTheTree(): void
    {
        $mock = $this->createMock(BPlusTreeCollection::class);
        $mock->method('getOrder')
            ->willReturn(4);

        $this->assertSame(4, $mock->getOrder());
    }

    #[Test]
    public function rangeSearchReturnsTheElementsBetweenTwoBounds(): void
    {
        $mock = $this->createMock(BPlusTreeCollection::class);
        $mock->method('rangeSearch')
            ->with(10, 20)
            ->willReturn([10, 15, 20]);

        $this->assertSame([10, 15, 20], $mock->rangeSearch(10, 20));
    }

    #[Test]
    public function getMinimumReturnsTheSmallestElement(): void
    {
        $mock = $this->createMock(BPlusTreeCollection::class);
        $mock->method('getMinimum')
            ->willReturn(1);

        $this->assertSame(1, $mock->getMinimum());
    }

    #[Test]
    public function getMaximumReturnsTheLargestElement(): void
    {
        $mock = $this->createMock(BPlusTreeCollection::class);
        $mock->method('getMaximum')
            ->willReturn(100);

        $this->assertSame(100, $mock->getMaximum());
    }

    #[Test]
    public function balanceTakesNoArgument(): void
    {
        $mock = $this->createMock(BPlusTreeCollection::class);
        $mock->expects($this->once())
            ->method('balance');

        $mock->balance();
    }

    #[Test]
    public function sortTakesNoArgument(): void
    {
        $mock = $this->createMock(BPlusTreeCollection::class);
        $mock->expects($this->once())
            ->method('sort');

        $mock->sort();
    }
}
