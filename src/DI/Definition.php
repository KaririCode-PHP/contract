<?php

declare(strict_types=1);

namespace KaririCode\Contract\DI;

/**
 * Exposes the concrete service binding and construction metadata used by the legacy container.
 * Defines the contract for service definitions managed by the dependency injection container.
 * Preconditions: Interpret the concrete value and parameters according to the container implementation.
 * Thread-safety: Sharing guarantees depend on the definition implementation.
 * Side effects: The declared queries read metadata without resolving the service.
 * Example: `$parameters = $definition->getParameters();`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\DefinitionFixture;
 *
 * $definition = new DefinitionFixture(stdClass::class, [], ['demo']);
 * assert($definition->getConcrete() === stdClass::class);
 * assert($definition->getTags() === ['demo']);
 * ```
 *
 * References: Contract ADR-005, ADR-009 (deprecated 2.x DI port).
 * @category  DependencyInjection
 * @deprecated 2.11.0 Removed in 3.0.0 without replacement: binding definitions are internal to the container (ADR-005).
 * @api
 * @see https://github.com/KaririCode-PHP/contract
 */
interface Definition
{
    /**
     * Gets the concrete implementation.
     *
     * @return mixed The concrete implementation of the service
     */
    public function getConcrete(): mixed;

    /**
     * Gets the instantiation parameters.
     *
     * @return array<array-key, mixed> Parameters used for service instantiation
     */
    public function getParameters(): array;

    /**
     * Gets tags associated with the definition.
     *
     * @return array<array-key, mixed> List of tags associated with this definition
     */
    public function getTags(): array;

    /**
     * Checks if definition is a singleton.
     *
     * @return bool True if the definition is a singleton, false otherwise
     */
    public function isSingleton(): bool;

    /**
     * Checks if definition is a factory.
     *
     * @return bool True if the definition is a factory, false otherwise
     */
    public function isFactory(): bool;
}
