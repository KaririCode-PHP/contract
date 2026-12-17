<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\Processor\Attribute;

use KaririCode\Contract\Processor\Attribute\ProcessableAttribute;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ProcessableAttributeTest extends TestCase
{
    #[Test]
    public function getProcessorsReturnsTheNamesOfTheProcessors(): void
    {
        $processableAttribute = $this->createMock(ProcessableAttribute::class);
        $processors = ['processor1', 'processor2'];

        $processableAttribute->expects($this->once())
            ->method('getProcessors')
            ->willReturn($processors);

        $this->assertSame($processors, $processableAttribute->getProcessors());
    }
}
