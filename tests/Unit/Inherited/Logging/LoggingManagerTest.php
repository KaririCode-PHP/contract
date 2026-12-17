<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\Logging;

use KaririCode\Contract\ImmutableValue;
use KaririCode\Contract\Logging\LogFormatter;
use KaririCode\Contract\Logging\LoggingManager;
use KaririCode\Contract\Logging\LogHandler;
use KaririCode\Contract\Logging\LogLevel;
use KaririCode\Contract\Logging\LogProcessor;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class LoggingManagerTest extends TestCase
{
    #[Test]
    public function getNameReturnsTheNameOfTheLogger(): void
    {
        $name = 'TestLogger';
        $loggingManagerMock = $this->createMock(LoggingManager::class);

        $loggingManagerMock->expects($this->once())
            ->method('getName')
            ->willReturn($name);

        $this->assertSame($name, $loggingManagerMock->getName());
    }

    #[Test]
    public function addHandlerReturnsTheSameManager(): void
    {
        $handlerMock = $this->createMock(LogHandler::class);
        $levelMock = $this->createMock(LogLevel::class);
        $loggingManagerMock = $this->createMock(LoggingManager::class);

        $loggingManagerMock->expects($this->once())
            ->method('addHandler')
            ->with($this->equalTo($handlerMock), $this->equalTo($levelMock))
            ->willReturnSelf();

        $this->assertSame($loggingManagerMock, $loggingManagerMock->addHandler($handlerMock, $levelMock));
    }

    #[Test]
    public function pushHandlerReturnsTheSameManager(): void
    {
        $handlerMock = $this->createMock(LogHandler::class);
        $loggingManagerMock = $this->createMock(LoggingManager::class);

        $loggingManagerMock->expects($this->once())
            ->method('pushHandler')
            ->with($this->equalTo($handlerMock))
            ->willReturnSelf();

        $this->assertSame($loggingManagerMock, $loggingManagerMock->pushHandler($handlerMock));
    }

    #[Test]
    public function popHandlerReturnsTheLastHandler(): void
    {
        $handlerMock = $this->createMock(LogHandler::class);
        $loggingManagerMock = $this->createMock(LoggingManager::class);

        $loggingManagerMock->expects($this->once())
            ->method('popHandler')
            ->willReturn($handlerMock);

        $this->assertSame($handlerMock, $loggingManagerMock->popHandler());
    }

    #[Test]
    public function getHandlersReturnsEveryHandler(): void
    {
        $handlers = [$this->createMock(LogHandler::class)];
        $loggingManagerMock = $this->createMock(LoggingManager::class);

        $loggingManagerMock->expects($this->once())
            ->method('getHandlers')
            ->willReturn($handlers);

        $this->assertSame($handlers, $loggingManagerMock->getHandlers());
    }

    #[Test]
    public function addProcessorReturnsTheSameManager(): void
    {
        $processorMock = $this->createMock(LogProcessor::class);
        $loggingManagerMock = $this->createMock(LoggingManager::class);

        $loggingManagerMock->expects($this->once())
            ->method('addProcessor')
            ->with($this->equalTo($processorMock))
            ->willReturnSelf();

        $this->assertSame($loggingManagerMock, $loggingManagerMock->addProcessor($processorMock));
    }

    #[Test]
    public function getProcessorsReturnsEveryProcessor(): void
    {
        $processors = [$this->createMock(LogProcessor::class)];
        $loggingManagerMock = $this->createMock(LoggingManager::class);

        $loggingManagerMock->expects($this->once())
            ->method('getProcessors')
            ->willReturn($processors);

        $this->assertSame($processors, $loggingManagerMock->getProcessors());
    }

    #[Test]
    public function setFormatterReturnsTheSameManager(): void
    {
        $formatterMock = new class implements LogFormatter, ImmutableValue {
            public function format(ImmutableValue $record): string
            {
                return 'formatted';
            }

            public function formatBatch(array $records): string
            {
                return 'formatted batch';
            }
        };

        $loggingManagerMock = $this->createMock(LoggingManager::class);

        $loggingManagerMock->expects($this->once())
            ->method('setFormatter')
            ->with($this->equalTo($formatterMock))
            ->willReturnSelf();

        $this->assertSame(
            $loggingManagerMock,
            $loggingManagerMock->setFormatter($formatterMock)
        );
    }

    #[Test]
    public function getFormatterReturnsTheFormatter(): void
    {
        $formatterMock = new class implements LogFormatter, ImmutableValue {
            public function format(ImmutableValue $record): string
            {
                return 'formatted';
            }

            public function formatBatch(array $records): string
            {
                return 'formatted batch';
            }
        };

        $loggingManagerMock = $this->createMock(LoggingManager::class);

        $loggingManagerMock->expects($this->once())
            ->method('getFormatter')
            ->willReturn($formatterMock);

        $this->assertSame($formatterMock, $loggingManagerMock->getFormatter());
    }

    #[Test]
    public function withContextReturnsTheSameManager(): void
    {
        $context = ['key' => 'value'];
        $loggingManagerMock = $this->createMock(LoggingManager::class);

        $loggingManagerMock->expects($this->once())
            ->method('withContext')
            ->with($this->equalTo($context))
            ->willReturnSelf();

        $this->assertSame($loggingManagerMock, $loggingManagerMock->withContext($context));
    }

    #[Test]
    public function getContextReturnsTheContext(): void
    {
        $context = ['key' => 'value'];
        $loggingManagerMock = $this->createMock(LoggingManager::class);

        $loggingManagerMock->expects($this->once())
            ->method('getContext')
            ->willReturn($context);

        $this->assertSame($context, $loggingManagerMock->getContext());
    }

    #[Test]
    public function setConfigReturnsTheSameManager(): void
    {
        $configMock = $this->createMock(ImmutableValue::class);
        $loggingManagerMock = $this->createMock(LoggingManager::class);

        $loggingManagerMock->expects($this->once())
            ->method('setConfig')
            ->with($this->equalTo($configMock))
            ->willReturnSelf();

        $this->assertSame($loggingManagerMock, $loggingManagerMock->setConfig($configMock));
    }

    #[Test]
    public function getConfigReturnsTheConfiguration(): void
    {
        $configMock = $this->createMock(ImmutableValue::class);
        $loggingManagerMock = $this->createMock(LoggingManager::class);

        $loggingManagerMock->expects($this->once())
            ->method('getConfig')
            ->willReturn($configMock);

        $this->assertSame($configMock, $loggingManagerMock->getConfig());
    }
}
