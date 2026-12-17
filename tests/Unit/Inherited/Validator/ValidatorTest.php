<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\Validator;

use KaririCode\Contract\Validator\Validator;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ValidatorTest extends TestCase
{
    #[Test]
    public function validateTellsWhetherTheInputIsValid(): void
    {
        $validator = $this->createMock(Validator::class);
        $validator->expects($this->once())
            ->method('validate')
            ->with('validInput')
            ->willReturn(true);

        $this->assertTrue($validator->validate('validInput'));
    }
}
