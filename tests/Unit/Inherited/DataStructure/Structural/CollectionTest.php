<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\DataStructure\Structural;

use KaririCode\Contract\DataStructure\Structural\Collection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class CollectionTest extends TestCase
{
    #[Test]
    public function addTakesAnElement(): void
    {
        $mock = $this->createMock(Collection::class);
        $mock->expects($this->once())
            ->method('add')
            ->with('element');

        $mock->add('element');
    }

    #[Test]
    public function addAllTakesAnotherCollection(): void
    {
        $collectionMock = $this->createMock(Collection::class);
        $mock = $this->createMock(Collection::class);
        $mock->expects($this->once())
            ->method('addAll')
            ->with($collectionMock);

        $mock->addAll($collectionMock);
    }

    #[Test]
    public function removeTellsWhetherTheElementWasRemoved(): void
    {
        $mock = $this->createMock(Collection::class);
        $mock->method('remove')
            ->with('element')
            ->willReturn(true);

        $this->assertTrue($mock->remove('element'));
    }

    #[Test]
    public function containsTellsWhetherAnElementIsPresent(): void
    {
        $mock = $this->createMock(Collection::class);
        $mock->method('contains')
            ->with('element')
            ->willReturn(true);

        $this->assertTrue($mock->contains('element'));
    }

    #[Test]
    public function clearTakesNoArgument(): void
    {
        $mock = $this->createMock(Collection::class);
        $mock->expects($this->once())
            ->method('clear');

        $mock->clear();
    }

    #[Test]
    public function sizeReturnsTheNumberOfElements(): void
    {
        $mock = $this->createMock(Collection::class);
        $mock->method('size')
            ->willReturn(3);

        $this->assertSame(3, $mock->size());
    }

    #[Test]
    public function getItemsReturnsEveryItem(): void
    {
        $mock = $this->createMock(Collection::class);
        $mock->method('getItems')
            ->willReturn(['item1', 'item2']);

        $this->assertSame(['item1', 'item2'], $mock->getItems());
    }

    #[Test]
    public function getReturnsTheElementAtAnIndex(): void
    {
        $mock = $this->createMock(Collection::class);
        $mock->method('get')
            ->with(0)
            ->willReturn('element');

        $this->assertSame('element', $mock->get(0));
    }

    #[Test]
    public function setTakesAnIndexAndAnElement(): void
    {
        $mock = $this->createMock(Collection::class);
        $mock->expects($this->once())
            ->method('set')
            ->with(0, 'element');

        $mock->set(0, 'element');
    }
}
