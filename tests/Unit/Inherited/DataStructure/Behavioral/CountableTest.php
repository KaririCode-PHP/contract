<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\DataStructure\Behavioral;

use KaririCode\Contract\DataStructure\Behavioral\Countable;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class CountableTest extends TestCase
{
    #[Test]
    public function sizeReturnsTheNumberOfElements(): void
    {
        $mock = $this->createMock(Countable::class);
        $mock->method('size')->willReturn(5);

        $this->assertSame(5, $mock->size());
    }
}
