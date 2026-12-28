<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\DI\Compiler;
use KaririCode\Contract\DI\Container;

/** Single named scalar service snapshot fixture; not a general DI compiler. */
final class CompilerFixture implements Compiler
{
    private ?Container $compiled = null;
    #[\Override]
    public function compile(Container $container): Container
    {
        $value = $container->get('greeting');
        $compiled = new LegacyContainerFixture();
        $compiled->set('greeting', static fn(): mixed => $value);
        $this->compiled = $compiled;
        return $compiled;
    }
    #[\Override]
    public function writeToFile(string $path): void
    {
        if ($this->compiled === null) {
            throw new \LogicException();
        } file_put_contents($path, json_encode($this->compiled->get('greeting'), JSON_THROW_ON_ERROR));
    }
    #[\Override]
    public function loadFromFile(string $path): Container
    {
        $content = file_get_contents($path);
        if ($content === false) {
            throw new \RuntimeException();
        } $value = json_decode($content, true, flags: JSON_THROW_ON_ERROR);
        $loaded = new LegacyContainerFixture();
        $loaded->set('greeting', static fn(): mixed => $value);
        return $loaded;
    }
}
