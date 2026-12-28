<?php

declare(strict_types=1);

namespace KaririCode\Contract\Exception;

/**
 * The caller did not prove who it is: no credential, or one that is
 * malformed, expired, revoked or not trusted. The caller can authenticate
 * and try again.
 *
 * Preconditions: a caller that is known but may not run the operation is
 * PermissionDenied. The message is written for logs; text for the caller
 * comes from ClientSafe, and an edge shows a generic text otherwise
 * (Specification ADR-001, decision 3; CWE-209).
 *
 * Thread-safety: an exception belongs to the call that threw it and holds
 * no shared state.
 *
 * Side effects: none.
 *
 * Example: `final class TokenExpired extends \RuntimeException implements Unauthenticated {}`;
 * every edge answers it as Specification ADR-001 sets: HTTP 401 with a
 * WWW-Authenticate challenge, gRPC UNAUTHENTICATED.
 *
 * Runnable example (with a test fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Unit\Exception\Fixture\TokenExpired;
 *
 * try {
 *     throw new TokenExpired('Example failure');
 * } catch (\KaririCode\Contract\Exception\Unauthenticated $failure) {
 *     assert($failure->getMessage() === 'Example failure');
 * }
 * ```
 *
 * References: KaririCode Specification ADR-001 (protocol-agnostic error
 * model); RFC 9110 §15.5.2 (401) and §11.6.1 (WWW-Authenticate); gRPC
 * status codes.
 *
 * @api
 * @see https://www.rfc-editor.org/rfc/rfc9110#section-15.5.2
 */
interface Unauthenticated extends ExceptionInterface {}
