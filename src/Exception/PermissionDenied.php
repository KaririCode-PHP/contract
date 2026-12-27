<?php

declare(strict_types=1);

namespace KaririCode\Contract\Exception;

/**
 * The caller is known but may not run this operation on this resource: a
 * policy denied it, or the tenant it acts for is not active.
 *
 * Preconditions: a caller that did not authenticate is Unauthenticated.
 * Authorization decisions return a result (Spec 4.6.1 §8.1); this exception
 * carries a denial that its catcher does not handle itself, and a failed
 * evaluation resolves to it, never to a grant (§8.3). The message is
 * written for logs; text for the caller comes from ClientSafe.
 *
 * Thread-safety: an exception belongs to the call that threw it and holds
 * no shared state.
 *
 * Side effects: none.
 *
 * Example: `final class TenantSuspended extends \RuntimeException implements PermissionDenied {}`;
 * every edge answers it as Specification ADR-001 sets: HTTP 403, gRPC
 * PERMISSION_DENIED.
 *
 * Runnable example (with a test fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Unit\Exception\Fixture\TenantSuspended;
 *
 * try {
 *     throw new TenantSuspended('Example failure');
 * } catch (\KaririCode\Contract\Exception\PermissionDenied $failure) {
 *     assert($failure->getMessage() === 'Example failure');
 * }
 * ```
 *
 * References: KaririCode Specification ADR-001; Spec 4.6.1 §8.1 and §8.3;
 * RFC 9110 §15.5.4 (403); gRPC status codes.
 *
 * @api
 * @see https://www.rfc-editor.org/rfc/rfc9110#section-15.5.4
 */
interface PermissionDenied extends ExceptionInterface {}
