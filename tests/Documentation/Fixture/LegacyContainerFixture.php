<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\DI\Container;

/** In-memory demonstration of the deprecated 2.x container contract; not a production container. */
final class LegacyContainerFixture implements Container
{
    /** @var array<string, callable> */
    private array $services = [];
    /** @var array<string, array<array-key, mixed>> */
    private array $tags = [];
    #[\Override]
    public function set(string $id, callable $service): void
    {
        $this->services[$id] = $service;
    }
    #[\Override]
    public function get(string $id): mixed
    {
        return ($this->services[$id] ?? throw new \OutOfBoundsException($id))();
    }
    #[\Override]
    public function has(string $id): bool
    {
        return isset($this->services[$id]);
    }
    #[\Override]
    public function resolve(string $abstract): object
    {
        $value = $this->get($abstract);
        if (!is_object($value)) {
            throw new \LogicException();
        } return $value;
    }
    #[\Override]
    public function bind(string $abstract, mixed $concrete, array $parameters = []): void
    {
        $this->set($abstract, static fn(): mixed => is_callable($concrete) ? $concrete(...$parameters) : new $concrete(...$parameters));
    }
    #[\Override]
    public function singleton(string $abstract, mixed $concrete, array $parameters = []): void
    {
        $this->bind($abstract, $concrete, $parameters);
        $value = $this->get($abstract);
        $this->set($abstract, static fn(): mixed => $value);
    }
    #[\Override]
    public function factory(string $abstract, mixed $concrete, array $parameters = []): void
    {
        $this->bind($abstract, $concrete, $parameters);
    }
    #[\Override]
    public function tag(string $tag, array $abstracts): void
    {
        $this->tags[$tag] = $abstracts;
    }
    #[\Override]
    public function tagged(string $tag): array
    {
        return $this->tags[$tag] ?? [];
    }
    #[\Override]
    public function call(callable|string $callback, array $parameters = []): mixed
    {
        if (!is_callable($callback)) {
            throw new \InvalidArgumentException();
        } return $callback(...$parameters);
    }
    #[\Override]
    public function extend(string $abstract, \Closure $extender): void
    {
        $original = $this->services[$abstract];
        $this->set($abstract, static fn(): mixed => $extender($original()));
    }
    #[\Override]
    public function alias(string $abstract, string $alias): void
    {
        $this->set($alias, fn(): mixed => $this->get($abstract));
    }
}
