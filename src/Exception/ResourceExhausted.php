<?php

declare(strict_types=1);

namespace KaririCode\Contract\Exception;

/**
 * A quota or limit set for the caller is used up: a rate limit, a request
 * budget, a tenant's quota. The same call may succeed after the delay.
 *
 * Preconditions: retryAfterSeconds is whole seconds, at least 1 when known,
 * null when the limit cannot tell. Capacity the server lacks (a full pool,
 * a full disk) is Runtime, not this. A subfamily of Runtime, so
 * `catch (Runtime)` keeps catching it. A limiter returns a
 * Resilience\RateLimitDecision; this exception carries a denial that its
 * catcher does not handle itself.
 *
 * Thread-safety: an exception belongs to the call that threw it and holds
 * no shared state.
 *
 * Side effects: none.
 *
 * Example: `catch (ResourceExhausted $e) { $wait = $e->retryAfterSeconds ?? 1; }`;
 * every edge answers it as Specification ADR-001 sets: HTTP 429 with
 * Retry-After, gRPC RESOURCE_EXHAUSTED.
 *
 * Runnable example (with a test fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Unit\Exception\Fixture\QuotaUsedUp;
 *
 * try {
 *     throw new QuotaUsedUp(10);
 * } catch (\KaririCode\Contract\Exception\ResourceExhausted $failure) {
 *     assert($failure->retryAfterSeconds === 10);
 * }
 * ```
 *
 * References: KaririCode Specification ADR-001; RFC 6585 §4 (429); RFC 9110
 * §10.2.3 (Retry-After); gRPC status codes.
 *
 * @api
 * @see https://www.rfc-editor.org/rfc/rfc6585#section-4
 */
interface ResourceExhausted extends Runtime
{
    /** Whole seconds until the limit admits the call again; null when unknown. */
    public ?int $retryAfterSeconds { get; }
}
