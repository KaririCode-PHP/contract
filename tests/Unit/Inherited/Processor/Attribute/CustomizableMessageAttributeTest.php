<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\Processor\Attribute;

use KaririCode\Contract\Processor\Attribute\CustomizableMessageAttribute;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class CustomizableMessageAttributeTest extends TestCase
{
    #[Test]
    public function getMessageReturnsTheMessageOfAValidator(): void
    {
        $customizableMessageAttribute = $this->createMock(CustomizableMessageAttribute::class);

        $validatorName = 'requiredValidator';
        $expectedMessage = 'This field is required.';

        $customizableMessageAttribute->expects($this->once())
            ->method('getMessage')
            ->with($validatorName)
            ->willReturn($expectedMessage);

        $this->assertSame($expectedMessage, $customizableMessageAttribute->getMessage($validatorName));
    }

    #[Test]
    public function getMessageReturnsNullForAnUnknownValidator(): void
    {
        $customizableMessageAttribute = $this->createMock(CustomizableMessageAttribute::class);

        $validatorName = 'nonExistentValidator';

        $customizableMessageAttribute->expects($this->once())
            ->method('getMessage')
            ->with($validatorName)
            ->willReturn(null);

        $this->assertNull($customizableMessageAttribute->getMessage($validatorName));
    }
}
