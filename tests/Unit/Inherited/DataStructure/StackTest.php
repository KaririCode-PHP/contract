<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\DataStructure;

use KaririCode\Contract\DataStructure\Stack;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class StackTest extends TestCase
{
    #[Test]
    public function pushTakesAnElement(): void
    {
        $mock = $this->createMock(Stack::class);
        $mock->expects($this->once())->method('push')->with('element');

        $mock->push('element');
    }

    #[Test]
    public function popReturnsTheTopElement(): void
    {
        $mock = $this->createMock(Stack::class);
        $mock->method('pop')->willReturn('element');

        $this->assertSame('element', $mock->pop());
    }

    #[Test]
    public function peekReturnsTheTopElement(): void
    {
        $mock = $this->createMock(Stack::class);
        $mock->method('peek')->willReturn('element');

        $this->assertSame('element', $mock->peek());
    }
}
