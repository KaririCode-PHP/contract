<?php

declare(strict_types=1);

namespace KaririCode\Contract\Exception;

use Throwable;

/**
 * Root of every exception a KaririCode component throws, so that the edge,
 * a logger or a retry policy recognises the ecosystem's failures without
 * knowing each component.
 *
 * The name keeps the suffix under errata E-035 (sanctioned root contract);
 * capability interfaces never take it.
 *
 * Preconditions: implement one of the eight families (Validation, NotFound,
 * Protocol, Unauthenticated, PermissionDenied, Configuration,
 * ContainerFailure, Runtime) or a subfamily of Runtime (Conflict,
 * ResourceExhausted, DeadlineExceeded), not this interface directly;
 * getCode() returns a code from the component's registered range (Spec
 * V4.3.3 §8.4). Each family has one answer per protocol (Specification
 * ADR-001).
 *
 * Thread-safety: an exception belongs to the call that threw it and holds
 * no shared state.
 *
 * Side effects: none.
 *
 * Example: `catch (ExceptionInterface $failure) { $logger->error($failure->getMessage(), ['code' => $failure->getCode()]); }`
 *
 * Runnable example (with a test fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Unit\Exception\Fixture\StoreDown;
 *
 * try {
 *     throw new StoreDown('Example failure');
 * } catch (\KaririCode\Contract\Exception\ExceptionInterface $failure) {
 *     assert($failure->getMessage() === 'Example failure');
 * }
 * ```
 *
 * References: KaririCode Spec V4.3.3 §8.4 and errata E-035; KaririCode
 * Specification ADR-001 (protocol-agnostic error model).
 *
 * @api
 * @see https://www.php.net/manual/en/class.throwable.php
 */
interface ExceptionInterface extends Throwable {}
