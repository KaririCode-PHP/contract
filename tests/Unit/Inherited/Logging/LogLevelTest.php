<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\Logging;

use KaririCode\Contract\Logging\LogLevel;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class LogLevelTest extends TestCase
{
    #[Test]
    public function getLevelReturnsTheNameOfTheLevel(): void
    {
        $level = 'info';
        $logLevelMock = $this->createMock(LogLevel::class);

        $logLevelMock->expects($this->once())
            ->method('getLevel')
            ->willReturn($level);

        $this->assertSame($level, $logLevelMock->getLevel());
    }
}
