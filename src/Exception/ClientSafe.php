<?php

declare(strict_types=1);

namespace KaririCode\Contract\Exception;

/**
 * An exception that carries, besides the message written for logs, a text
 * written for the caller: no internal detail, no rejected value.
 *
 * Preconditions: clientMessage() returns the same non-empty text on every
 * call; it never repeats a value the caller sent (errata E-047) and never
 * names a class, a file, a query or a secret. Edges show it instead of
 * their generic text for the families a caller can act on and for the
 * subfamilies of Runtime; for Runtime itself, Configuration and
 * ContainerFailure the text stays generic (Specification ADR-001,
 * decision 3). It names no family: the exception still implements one.
 *
 * Thread-safety: an exception belongs to the call that threw it and holds
 * no shared state.
 *
 * Side effects: none.
 *
 * Example: `$text = $publicCategory && $failure instanceof ClientSafe ? $failure->clientMessage() : 'Operation failed.';`
 * The trusted edge supplies $publicCategory after classifying the failure;
 * ambiguous or server-classified failures use the generic message.
 *
 * Runnable example (with a test fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Unit\Exception\Fixture\TokenExpired;
 *
 * $failure = new TokenExpired('Internal token diagnostic');
 * $publicCategory = $failure instanceof \KaririCode\Contract\Exception\Unauthenticated;
 * $text = $publicCategory && $failure instanceof \KaririCode\Contract\Exception\ClientSafe
 *     ? $failure->clientMessage() : 'Operation failed.';
 * assert($text === 'The access token has expired.');
 * ```
 *
 * References: KaririCode Specification ADR-001; Spec 4.6.1 §8.4 and §23.6;
 * MITRE CWE-209; OWASP Top 10 2025, A10.
 *
 * @api
 * @see https://cwe.mitre.org/data/definitions/209.html
 */
interface ClientSafe extends ExceptionInterface
{
    /** The text the caller may read; the message stays in the logs. */
    public function clientMessage(): string;
}
