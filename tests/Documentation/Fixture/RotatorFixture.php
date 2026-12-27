<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\Logging\LogRotator;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class RotatorFixture implements LogRotator
{
    public function shouldRotate(string $filePath): bool
    {
        clearstatcache(true, $filePath);
        return is_file($filePath) && filesize($filePath) > 3;
    }
    #[\Override]
    public function rotate(string $filename): void
    {
        if ($this->shouldRotate($filename) && !rename($filename, $filename . '.1')) {
            throw new \RuntimeException();
        }
    }
}
