<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\Processor;

use KaririCode\Contract\Processor\Processor;
use KaririCode\Contract\Processor\ProcessorValidator;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ProcessorValidatorTest extends TestCase
{
    #[Test]
    public function validateReturnsNullForAValidProcessor(): void
    {
        $processor = $this->createMock(Processor::class);
        $validator = $this->createMock(ProcessorValidator::class);

        $validator->expects($this->once())
            ->method('validate')
            ->with($processor, 'testProcessor', [])
            ->willReturn(null);

        $this->assertNull($validator->validate($processor, 'testProcessor', []));
    }

    #[Test]
    public function validateReturnsTheErrorDetailsOfAnInvalidProcessor(): void
    {
        $processor = $this->createMock(Processor::class);
        $validator = $this->createMock(ProcessorValidator::class);

        $errorDetails = ['error' => 'Invalid processor'];

        $validator->expects($this->once())
            ->method('validate')
            ->with($processor, 'testProcessor', [])
            ->willReturn($errorDetails);

        $this->assertSame($errorDetails, $validator->validate($processor, 'testProcessor', []));
    }
}
