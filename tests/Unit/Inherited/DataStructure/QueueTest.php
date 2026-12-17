<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\DataStructure;

use KaririCode\Contract\DataStructure\Queue;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class QueueTest extends TestCase
{
    #[Test]
    public function enqueueTakesAnElement(): void
    {
        $mock = $this->createMock(Queue::class);
        $mock->expects($this->once())->method('enqueue')->with('element');

        $mock->enqueue('element');
    }

    #[Test]
    public function dequeueReturnsTheFirstElement(): void
    {
        $mock = $this->createMock(Queue::class);
        $mock->method('dequeue')->willReturn('element');

        $this->assertSame('element', $mock->dequeue());
    }

    #[Test]
    public function peekReturnsTheFirstElement(): void
    {
        $mock = $this->createMock(Queue::class);
        $mock->method('peek')->willReturn('element');

        $this->assertSame('element', $mock->peek());
    }
}
