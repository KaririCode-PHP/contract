<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\Processor;

use KaririCode\Contract\Processor\Pipeline;
use KaririCode\Contract\Processor\Processor;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PipelineTest extends TestCase
{
    #[Test]
    public function addProcessorReturnsTheSamePipeline(): void
    {
        $mock = $this->createMock(Pipeline::class);
        $processor = $this->createMock(Processor::class);

        $mock->expects($this->once())
            ->method('addProcessor')
            ->with($processor)
            ->willReturnSelf();

        $this->assertSame($mock, $mock->addProcessor($processor));
    }

    #[Test]
    public function processReturnsTheOutput(): void
    {
        $mock = $this->createMock(Pipeline::class);
        $mock->expects($this->once())
            ->method('process')
            ->with('input')
            ->willReturn('output');

        $this->assertSame('output', $mock->process('input'));
    }
}
