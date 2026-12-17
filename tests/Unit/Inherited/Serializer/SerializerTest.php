<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\Serializer;

use KaririCode\Contract\Serializer\Serializer;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class SerializerTest extends TestCase
{
    #[Test]
    public function serializeReturnsTheSerializedData(): void
    {
        $serializer = $this->createMock(Serializer::class);
        $serializer->expects($this->once())
            ->method('serialize')
            ->with('inputData')
            ->willReturn('serializedData');

        $this->assertSame('serializedData', $serializer->serialize('inputData'));
    }

    #[Test]
    public function deserializeReturnsTheOriginalData(): void
    {
        $serializer = $this->createMock(Serializer::class);
        $serializer->expects($this->once())
            ->method('deserialize')
            ->with('serializedData')
            ->willReturn('inputData');

        $this->assertSame('inputData', $serializer->deserialize('serializedData'));
    }
}
