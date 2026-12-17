<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\DI;

use KaririCode\Contract\DI\Container;
use KaririCode\Contract\DI\Provider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class ProviderTest extends TestCase
{
    private Provider|MockObject $provider;
    private Container|MockObject $container;

    protected function setUp(): void
    {
        $this->provider = $this->createMock(Provider::class);
        $this->container = $this->createMock(Container::class);
    }

    #[Test]
    public function registerTakesTheContainer(): void
    {
        $this->provider->expects($this->once())
            ->method('register')
            ->with($this->container);

        $this->provider->register($this->container);
    }

    #[Test]
    public function bootTakesTheContainer(): void
    {
        $this->provider->expects($this->once())
            ->method('boot')
            ->with($this->container);

        $this->provider->boot($this->container);
    }

    #[Test]
    public function registersBeforeBooting(): void
    {
        $sequence = $this->exactly(2);

        $this->provider->expects($sequence)
            ->method('register')
            ->with($this->container);

        $this->provider->expects($sequence)
            ->method('boot')
            ->with($this->container);

        // Simulate typical usage pattern: register then boot
        $this->provider->register($this->container);
        $this->provider->boot($this->container);
    }
}
