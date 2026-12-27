<?php

declare(strict_types=1);

namespace KaririCode\Contract\Exception;

/**
 * The operation did not finish within its time limit: the deadline of the
 * call, or a timeout while waiting for a dependency.
 *
 * Preconditions: the operation may have taken effect anyway, so repeat only
 * what is idempotent. A subfamily of Runtime, so `catch (Runtime)` keeps
 * catching it. It is a fault of the server or of a dependency: the edge
 * shows a generic text unless the exception is ClientSafe.
 *
 * Thread-safety: an exception belongs to the call that threw it and holds
 * no shared state.
 *
 * Side effects: none.
 *
 * Example: `final class LedgerTimedOut extends \RuntimeException implements DeadlineExceeded {}`;
 * every edge answers it as Specification ADR-001 sets: HTTP 504, gRPC
 * DEADLINE_EXCEEDED.
 *
 * Runnable example (with a test fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Unit\Exception\Fixture\LedgerTimedOut;
 *
 * try {
 *     throw new LedgerTimedOut('Example failure');
 * } catch (\KaririCode\Contract\Exception\DeadlineExceeded $failure) {
 *     assert($failure->getMessage() === 'Example failure');
 * }
 * ```
 *
 * References: KaririCode Specification ADR-001; RFC 9110 §15.6.5 (504);
 * gRPC status codes (DEADLINE_EXCEEDED).
 *
 * @api
 * @see https://www.rfc-editor.org/rfc/rfc9110#section-15.6.5
 */
interface DeadlineExceeded extends Runtime {}
