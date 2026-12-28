<?php

declare(strict_types=1);

namespace KaririCode\Contract\Exception;

/**
 * The dependency injection container could not build a service that is
 * bound: a circular dependency, an unresolvable parameter, a factory that
 * threw.
 *
 * Preconditions: an identifier that was never bound is NotFound. Containers
 * also implement PSR-11's ContainerExceptionInterface (and
 * NotFoundExceptionInterface for unknown identifiers), so PSR-11 consumers
 * keep working.
 *
 * Thread-safety: an exception belongs to the call that threw it and holds
 * no shared state.
 *
 * Side effects: none.
 *
 * Example: `final class CircularDependency extends \LogicException implements ContainerFailure {}`;
 * every edge answers it as Specification ADR-001 sets: HTTP 500 with a
 * generic text and a correlation ID, gRPC INTERNAL.
 *
 * Runnable example (with a test fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Unit\Exception\Fixture\CircularDependency;
 *
 * try {
 *     throw new CircularDependency('Example failure');
 * } catch (\KaririCode\Contract\Exception\ContainerFailure $failure) {
 *     assert($failure->getMessage() === 'Example failure');
 * }
 * ```
 *
 * References: Spec V4.3.3 §8.4; KaririCode Specification ADR-001; PHP-FIG
 * PSR-11 §1.3.
 *
 * @api
 * @see https://www.php-fig.org/psr/psr-11/
 */
interface ContainerFailure extends ExceptionInterface {}
