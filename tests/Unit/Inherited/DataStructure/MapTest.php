<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\DataStructure;

use KaririCode\Contract\DataStructure\Map;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class MapTest extends TestCase
{
    #[Test]
    public function putTakesAKeyAndAValue(): void
    {
        $mock = $this->createMock(Map::class);
        $mock->expects($this->once())->method('put')->with('key', 'value');

        $mock->put('key', 'value');
    }

    #[Test]
    public function getReturnsTheValueOfAKey(): void
    {
        $mock = $this->createMock(Map::class);
        $mock->method('get')->with('key')->willReturn('value');

        $this->assertSame('value', $mock->get('key'));
    }

    #[Test]
    public function removeTellsWhetherTheKeyWasRemoved(): void
    {
        $mock = $this->createMock(Map::class);
        $mock->method('remove')->with('key')->willReturn(true);

        $this->assertTrue($mock->remove('key'));
    }

    #[Test]
    public function containsKeyTellsWhetherAKeyExists(): void
    {
        $mock = $this->createMock(Map::class);
        $mock->method('containsKey')->with('key')->willReturn(true);

        $this->assertTrue($mock->containsKey('key'));
    }

    #[Test]
    public function keysReturnsEveryKey(): void
    {
        $mock = $this->createMock(Map::class);
        $mock->method('keys')->willReturn(['key1', 'key2']);

        $this->assertSame(['key1', 'key2'], $mock->keys());
    }

    #[Test]
    public function valuesReturnsEveryValue(): void
    {
        $mock = $this->createMock(Map::class);
        $mock->method('values')->willReturn(['value1', 'value2']);

        $this->assertSame(['value1', 'value2'], $mock->values());
    }
}
