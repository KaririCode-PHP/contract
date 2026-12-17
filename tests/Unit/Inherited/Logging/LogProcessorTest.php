<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\Logging;

use KaririCode\Contract\ImmutableValue;
use KaririCode\Contract\Logging\LogProcessor;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class LogProcessorTest extends TestCase
{
    #[Test]
    public function processReturnsTheProcessedRecord(): void
    {
        $record = $this->createMock(ImmutableValue::class);
        $processedRecord = $this->createMock(ImmutableValue::class);
        $logProcessorMock = $this->createMock(LogProcessor::class);

        $logProcessorMock->expects($this->once())
            ->method('process')
            ->with($this->equalTo($record))
            ->willReturn($processedRecord);

        $this->assertSame($processedRecord, $logProcessorMock->process($record));
    }
}
