<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\DataStructure;

use KaririCode\Contract\DataStructure\Heap;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class HeapTest extends TestCase
{
    #[Test]
    public function addTakesAnElement(): void
    {
        $mock = $this->createMock(Heap::class);
        $mock->expects($this->once())->method('add')->with('element');

        $mock->add('element');
    }

    #[Test]
    public function insertTakesAnIndexAndAnElement(): void
    {
        $mock = $this->createMock(Heap::class);
        $mock->expects($this->once())->method('insert')->with(0, 'element');

        $mock->insert(0, 'element');
    }

    #[Test]
    public function pollReturnsTheRoot(): void
    {
        $mock = $this->createMock(Heap::class);
        $mock->method('poll')->willReturn('rootElement');

        $this->assertSame('rootElement', $mock->poll());
    }

    #[Test]
    public function removeTellsWhetherTheElementWasRemoved(): void
    {
        $mock = $this->createMock(Heap::class);
        $mock->method('remove')->with('element')->willReturn(true);

        $this->assertTrue($mock->remove('element'));
    }

    #[Test]
    public function peekReturnsTheRoot(): void
    {
        $mock = $this->createMock(Heap::class);
        $mock->method('peek')->willReturn('rootElement');

        $this->assertSame('rootElement', $mock->peek());
    }
}
