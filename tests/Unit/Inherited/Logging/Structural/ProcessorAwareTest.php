<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\Logging\Structural;

use KaririCode\Contract\Logging\LogProcessor;
use KaririCode\Contract\Logging\Structural\ProcessorAware;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ProcessorAwareTest extends TestCase
{
    #[Test]
    public function addProcessorReturnsTheSameInstance(): void
    {
        $processorMock = $this->createMock(LogProcessor::class);
        $processorAwareMock = $this->createMock(ProcessorAware::class);

        $processorAwareMock->expects($this->once())
            ->method('addProcessor')
            ->with($this->equalTo($processorMock))
            ->willReturnSelf();

        $this->assertSame($processorAwareMock, $processorAwareMock->addProcessor($processorMock));
    }

    #[Test]
    public function getProcessorsReturnsEveryProcessor(): void
    {
        $processors = [$this->createMock(LogProcessor::class)];
        $processorAwareMock = $this->createMock(ProcessorAware::class);

        $processorAwareMock->expects($this->once())
            ->method('getProcessors')
            ->willReturn($processors);

        $this->assertSame($processors, $processorAwareMock->getProcessors());
    }
}
