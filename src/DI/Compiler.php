<?php

declare(strict_types=1);

namespace KaririCode\Contract\DI;

/**
 * Compiles legacy service bindings and loads or persists the compiled container.
 * Defines the contract for compiling container definitions and handling caching mechanisms.
 * Preconditions: Use a supported container and an authorized path owned by the application.
 * Thread-safety: Do not share compiler state or target files concurrently without synchronization.
 * Side effects: Compilation constructs a container; persistence and loading perform storage operations.
 * Example: `$compiled = $compiler->compile($container);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\CompilerFixture;
 *
 * use KaririCode\Contract\Tests\Documentation\Fixture\LegacyContainerFixture;
 *
 * $container = new LegacyContainerFixture();
 * $container->set('greeting', static fn (): string => 'hello');
 * $compiler = new CompilerFixture();
 * $compiled = $compiler->compile($container);
 * assert($compiled !== $container);
 * assert($compiled->get('greeting') === 'hello');
 * ```
 *
 * References: Contract ADR-005, ADR-009 (deprecated 2.x DI port).
 * @category  DependencyInjection
 * @deprecated 2.11.0 Removed in 3.0.0 without replacement: compilation is internal to the container (ADR-005).
 * @api
 * @see https://github.com/KaririCode-PHP/contract
 */
interface Compiler
{
    /**
     * Compiles the container definitions.
     *
     * @param Container $container The container to compile
     *
     * @return Container Compiled container
     */
    public function compile(Container $container): Container;

    /**
     * Writes compiled container to a file.
     *
     * @param string $path Path to the file where compiled container will be written
     */
    public function writeToFile(string $path): void;

    /**
     * Loads compiled container definitions from a file.
     *
     * @param string $path Path to the file containing compiled container definitions
     *
     * @return Container Loaded container instance
     */
    public function loadFromFile(string $path): Container;
}
