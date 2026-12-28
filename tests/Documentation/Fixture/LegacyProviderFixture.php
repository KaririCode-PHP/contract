<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\DI\Container;
use KaririCode\Contract\DI\Provider;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class LegacyProviderFixture implements Provider
{
    public function register(Container $container): void
    {
        $container->set('greeting', static fn(): string => 'hello');
    }
    #[\Override]
    public function boot(Container $container): void
    {
        if (!$container->has('greeting')) {
            throw new \LogicException();
        }
    }
}
