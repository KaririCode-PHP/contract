<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\Logging\Structural;

use KaririCode\Contract\Logging\Structural\ContextAware;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ContextAwareTest extends TestCase
{
    #[Test]
    public function withContextReturnsTheSameInstance(): void
    {
        $context = ['key' => 'value'];
        $contextAwareMock = $this->createMock(ContextAware::class);

        $contextAwareMock->expects($this->once())
            ->method('withContext')
            ->with($this->equalTo($context))
            ->willReturnSelf();

        $this->assertSame($contextAwareMock, $contextAwareMock->withContext($context));
    }

    #[Test]
    public function getContextReturnsTheContext(): void
    {
        $context = ['key' => 'value'];
        $contextAwareMock = $this->createMock(ContextAware::class);

        $contextAwareMock->expects($this->once())
            ->method('getContext')
            ->willReturn($context);

        $this->assertSame($context, $contextAwareMock->getContext());
    }
}
