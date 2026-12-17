<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\Sanitizer;

use KaririCode\Contract\Sanitizer\Sanitizer;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class SanitizerTest extends TestCase
{
    #[Test]
    public function sanitizeReturnsTheCleanInput(): void
    {
        $sanitizer = $this->createMock(Sanitizer::class);
        $sanitizer->expects($this->once())
            ->method('sanitize')
            ->with('dirtyInput')
            ->willReturn('cleanInput');

        $this->assertSame('cleanInput', $sanitizer->sanitize('dirtyInput'));
    }
}
