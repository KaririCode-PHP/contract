<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\Processor;

use KaririCode\Contract\Processor\ValidatableProcessor;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ValidatableProcessorTest extends TestCase
{
    #[Test]
    public function isValidReturnsTrueForAValidProcessor(): void
    {
        $processor = $this->createMock(ValidatableProcessor::class);

        $processor->expects($this->once())
            ->method('isValid')
            ->willReturn(true);

        $this->assertTrue($processor->isValid());
    }

    #[Test]
    public function isValidReturnsFalseForAnInvalidProcessor(): void
    {
        $processor = $this->createMock(ValidatableProcessor::class);

        $processor->expects($this->once())
            ->method('isValid')
            ->willReturn(false);

        $this->assertFalse($processor->isValid());
    }

    #[Test]
    public function getErrorKeyReturnsNullForAValidProcessor(): void
    {
        $processor = $this->createMock(ValidatableProcessor::class);

        $processor->expects($this->once())
            ->method('getErrorKey')
            ->willReturn(null);

        $this->assertNull($processor->getErrorKey());
    }

    #[Test]
    public function getErrorKeyReturnsTheKeyOfAnInvalidProcessor(): void
    {
        $processor = $this->createMock(ValidatableProcessor::class);

        $errorKey = 'error_key_123';

        $processor->expects($this->once())
            ->method('getErrorKey')
            ->willReturn($errorKey);

        $this->assertSame($errorKey, $processor->getErrorKey());
    }
}
