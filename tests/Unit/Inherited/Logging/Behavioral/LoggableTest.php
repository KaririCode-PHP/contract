<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\Logging\Behavioral;

use KaririCode\Contract\Logging\Behavioral\Loggable;
use KaririCode\Contract\Logging\LogLevel;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class LoggableTest extends TestCase
{
    #[Test]
    public function logTakesALevelAMessageAndAContext(): void
    {
        $levelMock = $this->createMock(LogLevel::class);
        $message = 'Test message';
        $context = ['key' => 'value'];
        $loggableMock = $this->createMock(Loggable::class);

        $loggableMock->expects($this->once())
            ->method('log')
            ->with($this->equalTo($levelMock), $this->equalTo($message), $this->equalTo($context));

        $loggableMock->log($levelMock, $message, $context);
    }

    #[Test]
    public function debugTakesAMessageAndAContext(): void
    {
        $message = 'Test debug message';
        $context = ['key' => 'value'];
        $loggableMock = $this->createMock(Loggable::class);

        $loggableMock->expects($this->once())
            ->method('debug')
            ->with($this->equalTo($message), $this->equalTo($context));

        $loggableMock->debug($message, $context);
    }

    #[Test]
    public function infoTakesAMessageAndAContext(): void
    {
        $message = 'Test info message';
        $context = ['key' => 'value'];
        $loggableMock = $this->createMock(Loggable::class);

        $loggableMock->expects($this->once())
            ->method('info')
            ->with($this->equalTo($message), $this->equalTo($context));

        $loggableMock->info($message, $context);
    }

    #[Test]
    public function noticeTakesAMessageAndAContext(): void
    {
        $message = 'Test notice message';
        $context = ['key' => 'value'];
        $loggableMock = $this->createMock(Loggable::class);

        $loggableMock->expects($this->once())
            ->method('notice')
            ->with($this->equalTo($message), $this->equalTo($context));

        $loggableMock->notice($message, $context);
    }

    #[Test]
    public function warningTakesAMessageAndAContext(): void
    {
        $message = 'Test warning message';
        $context = ['key' => 'value'];
        $loggableMock = $this->createMock(Loggable::class);

        $loggableMock->expects($this->once())
            ->method('warning')
            ->with($this->equalTo($message), $this->equalTo($context));

        $loggableMock->warning($message, $context);
    }

    #[Test]
    public function errorTakesAMessageAndAContext(): void
    {
        $message = 'Test error message';
        $context = ['key' => 'value'];
        $loggableMock = $this->createMock(Loggable::class);

        $loggableMock->expects($this->once())
            ->method('error')
            ->with($this->equalTo($message), $this->equalTo($context));

        $loggableMock->error($message, $context);
    }

    #[Test]
    public function criticalTakesAMessageAndAContext(): void
    {
        $message = 'Test critical message';
        $context = ['key' => 'value'];
        $loggableMock = $this->createMock(Loggable::class);

        $loggableMock->expects($this->once())
            ->method('critical')
            ->with($this->equalTo($message), $this->equalTo($context));

        $loggableMock->critical($message, $context);
    }

    #[Test]
    public function alertTakesAMessageAndAContext(): void
    {
        $message = 'Test alert message';
        $context = ['key' => 'value'];
        $loggableMock = $this->createMock(Loggable::class);

        $loggableMock->expects($this->once())
            ->method('alert')
            ->with($this->equalTo($message), $this->equalTo($context));

        $loggableMock->alert($message, $context);
    }

    #[Test]
    public function emergencyTakesAMessageAndAContext(): void
    {
        $message = 'Test emergency message';
        $context = ['key' => 'value'];
        $loggableMock = $this->createMock(Loggable::class);

        $loggableMock->expects($this->once())
            ->method('emergency')
            ->with($this->equalTo($message), $this->equalTo($context));

        $loggableMock->emergency($message, $context);
    }
}
