<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\DataStructure;

use KaririCode\Contract\DataStructure\Deque;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class DequeTest extends TestCase
{
    #[Test]
    public function enqueueTakesAnElement(): void
    {
        $mock = $this->createMock(Deque::class);
        $mock->expects($this->once())->method('enqueue')->with('element');

        $mock->enqueue('element');
    }

    #[Test]
    public function dequeueReturnsTheFirstElement(): void
    {
        $mock = $this->createMock(Deque::class);
        $mock->method('dequeue')->willReturn('element');

        $this->assertSame('element', $mock->dequeue());
    }

    #[Test]
    public function peekReturnsTheFirstElement(): void
    {
        $mock = $this->createMock(Deque::class);
        $mock->method('peek')->willReturn('element');

        $this->assertSame('element', $mock->peek());
    }

    #[Test]
    public function addFirstTakesAnElement(): void
    {
        $mock = $this->createMock(Deque::class);
        $mock->expects($this->once())->method('addFirst')->with('element');

        $mock->addFirst('element');
    }

    #[Test]
    public function removeLastReturnsTheLastElement(): void
    {
        $mock = $this->createMock(Deque::class);
        $mock->method('removeLast')->willReturn('element');

        $this->assertSame('element', $mock->removeLast());
    }

    #[Test]
    public function peekLastReturnsTheLastElement(): void
    {
        $mock = $this->createMock(Deque::class);
        $mock->method('peekLast')->willReturn('element');

        $this->assertSame('element', $mock->peekLast());
    }
}
