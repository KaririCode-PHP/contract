<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\DataStructure\Behavioral;

use KaririCode\Contract\DataStructure\Behavioral\Sortable;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class SortableTest extends TestCase
{
    #[Test]
    public function sortTakesNoArgument(): void
    {
        $mock = $this->createMock(Sortable::class);
        $mock->expects($this->once())->method('sort');

        $mock->sort();
    }
}
