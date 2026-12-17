<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\Transformer;

use KaririCode\Contract\Transformer\Transformer;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class TransformerTest extends TestCase
{
    #[Test]
    public function transformReturnsTheTransformedOutput(): void
    {
        $transformer = $this->createMock(Transformer::class);
        $transformer->expects($this->once())
            ->method('transform')
            ->with('sampleInput')
            ->willReturn('transformedOutput');

        $this->assertEquals('transformedOutput', $transformer->transform('sampleInput'));
    }
}
