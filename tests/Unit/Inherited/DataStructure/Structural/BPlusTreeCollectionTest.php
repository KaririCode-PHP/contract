<?php

declare(strict_types=1);

namespace KaririCode\Tests\Contract\DataStructure\Structural;

use KaririCode\Contract\DataStructure\Structural\BPlusTreeCollection;
use KaririCode\Contract\Tests\Documentation\Fixture\TreeFixture;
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
    public function itemsReturnsEveryItem(): void
    {
        $mock = $this->createMock(BPlusTreeCollection::class);
        $mock->method('items')
            ->willReturn(['item1', 'item2']);

        $this->assertSame(['item1', 'item2'], $mock->items());
    }

    #[Test]
    public function orderExposesTheOrderOfTheTree(): void
    {
        $tree = new TreeFixture();

        $this->assertSame(4, $tree->order);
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
    public function minimumReturnsTheSmallestElement(): void
    {
        $mock = $this->createMock(BPlusTreeCollection::class);
        $mock->method('minimum')
            ->willReturn(1);

        $this->assertSame(1, $mock->minimum());
    }

    #[Test]
    public function maximumReturnsTheLargestElement(): void
    {
        $mock = $this->createMock(BPlusTreeCollection::class);
        $mock->method('maximum')
            ->willReturn(100);

        $this->assertSame(100, $mock->maximum());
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
