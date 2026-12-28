<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\Logging\LogLevel;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class LevelFixture implements LogLevel
{
    public function getLevel(): string
    {
        return 'info';
    }
    #[\Override]
    public function getColor(): string
    {
        return 'green';
    }
    #[\Override]
    public function getValue(): int
    {
        return 200;
    }
}
