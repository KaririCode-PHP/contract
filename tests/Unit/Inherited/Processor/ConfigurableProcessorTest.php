<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\Processor;

use KaririCode\Contract\Processor\ConfigurableProcessor;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ConfigurableProcessorTest extends TestCase
{
    #[Test]
    public function configureTakesAnArrayOfOptions(): void
    {
        $mock = $this->createMock(ConfigurableProcessor::class);
        $mock->expects($this->once())
            ->method('configure')
            ->with(['option' => 'value']);

        $mock->configure(['option' => 'value']);
    }

    #[Test]
    public function processReturnsTheOutput(): void
    {
        $mock = $this->createMock(ConfigurableProcessor::class);
        $mock->expects($this->once())
            ->method('process')
            ->with('input')
            ->willReturn('output');

        $this->assertSame('output', $mock->process('input'));
    }
}
