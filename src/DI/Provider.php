<?php

declare(strict_types=1);

namespace KaririCode\Contract\DI;

/**
 * Registers and boots a component's services in the legacy container lifecycle.
 * Defines the contract for service providers responsible for registering and bootstrapping services.
 * Preconditions: Register the provider with the target container before booting its services.
 * Thread-safety: Composition is ordered; do not assume concurrent registration and boot are safe.
 * Side effects: Registration changes bindings and boot can initialize application services.
 * Example: `$provider->register($container); $provider->boot($container);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\LegacyProviderFixture;
 *
 * use KaririCode\Contract\Tests\Documentation\Fixture\LegacyContainerFixture;
 *
 * $container = new LegacyContainerFixture();
 * $provider = new LegacyProviderFixture();
 * $provider->register($container);
 * $provider->boot($container);
 * assert($container->get('greeting') === 'hello');
 * ```
 *
 * References: Contract ADR-005, ADR-009 (deprecated 2.x DI port).
 * @category  DependencyInjection
 * @deprecated 2.11.0 Removed in 3.0.0; use ServiceProvider with BindableContainer (ADR-005).
 * @api
 * @see https://github.com/KaririCode-PHP/contract
 */
interface Provider
{
    /**
     * Registers services into the container.
     *
     * @param Container $container The dependency injection container
     */
    public function register(Container $container): void;

    /**
     * Boots services after registration.
     *
     * @param Container $container The dependency injection container
     */
    public function boot(Container $container): void;
}
