<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\DataStructure\Behavioral;

use KaririCode\Contract\DataStructure\Behavioral\Indexable;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class IndexableTest extends TestCase
{
    #[Test]
    public function getReturnsTheElementAtAnIndex(): void
    {
        $mock = $this->createMock(Indexable::class);
        $mock->method('get')->with(1)->willReturn('value');

        $this->assertSame('value', $mock->get(1));
    }

    #[Test]
    public function setTakesAnIndexAndAnElement(): void
    {
        $mock = $this->createMock(Indexable::class);
        $mock->expects($this->once())->method('set')->with(1, 'value');

        $mock->set(1, 'value');
    }
}
