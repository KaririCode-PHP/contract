<?php

declare(strict_types=1);

namespace KaririCode\Contract\Exception;

/**
 * The operation lost a race with another writer: the resource changed
 * after the caller read it (an optimistic-lock version, a serialization
 * failure). Reading the current state and repeating the operation may
 * succeed.
 *
 * Preconditions: the operation is valid on its own; input that breaks a
 * rule is Validation. A subfamily of Runtime, like
 * Resilience\CallNotPermittedException, so `catch (Runtime)` keeps catching
 * it. Where every caller must handle the conflict, return a result instead
 * (Spec 4.6.1 §8.1).
 *
 * Thread-safety: an exception belongs to the call that threw it and holds
 * no shared state.
 *
 * Side effects: none.
 *
 * Example: `final class StaleVersion extends \RuntimeException implements Conflict {}`;
 * every edge answers it as Specification ADR-001 sets: HTTP 409, gRPC
 * ABORTED (retry at a higher level), and a queue retries the job with
 * backoff.
 *
 * Runnable example (with a test fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Unit\Exception\Fixture\StaleVersion;
 *
 * try {
 *     throw new StaleVersion('Example failure');
 * } catch (\KaririCode\Contract\Exception\Conflict $failure) {
 *     assert($failure->getMessage() === 'Example failure');
 * }
 * ```
 *
 * References: KaririCode Specification ADR-001; Spec 4.6.1 §8.1; RFC 9110
 * §15.5.10 (409); gRPC status codes (ABORTED).
 *
 * @api
 * @see https://www.rfc-editor.org/rfc/rfc9110#section-15.5.10
 */
interface Conflict extends Runtime {}
