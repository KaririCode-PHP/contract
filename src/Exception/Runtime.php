<?php

declare(strict_types=1);

namespace KaririCode\Contract\Exception;

/**
 * An infrastructure fault while running: a store, a peer or a dependency
 * did not answer as expected, and the same call may succeed later.
 *
 * Preconditions: the caller neither causes nor prevents it. A retry policy
 * may retry it; a circuit breaker's rejection (CallNotPermittedException)
 * belongs here, and so do the subfamilies Conflict, ResourceExhausted and
 * DeadlineExceeded, which edges answer each in its own way.
 *
 * Thread-safety: an exception belongs to the call that threw it and holds
 * no shared state.
 *
 * Side effects: none.
 *
 * Example: `final class StoreUnavailable extends \RuntimeException implements Runtime {}`;
 * every edge answers it as Specification ADR-001 sets: HTTP 503 with
 * Retry-After when the delay is known, 500 otherwise, gRPC UNAVAILABLE.
 *
 * Runnable example (with a test fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Unit\Exception\Fixture\StoreDown;
 *
 * try {
 *     throw new StoreDown('Example failure');
 * } catch (\KaririCode\Contract\Exception\Runtime $failure) {
 *     assert($failure->getMessage() === 'Example failure');
 * }
 * ```
 *
 * References: Spec V4.3.3 §8.4; KaririCode Specification ADR-001; RFC 9110
 * §15.6.4 (503) and §10.2.3.
 *
 * @api
 * @see https://www.rfc-editor.org/rfc/rfc9110#section-15.6.4
 */
interface Runtime extends ExceptionInterface {}
