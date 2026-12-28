<?php

declare(strict_types=1);

namespace KaririCode\Contract\Result;

/**
 * One rule that one field broke: the field as the caller named it, the
 * rule's code and the message for a person.
 *
 * Read-only by contract: get-only properties that a readonly class
 * satisfies with plain readonly properties (E-040).
 *
 * Preconditions: an implementation guarantees $field is the key the caller
 * named in its rules, a dotted path for nested data; $code is non-empty and
 * stable across releases and locales, because clients and message catalogs
 * key on it; $message is plain text in the configured locale, which whoever
 * renders it into HTML escapes, and it never repeats the rejected value,
 * which may be personal data (E-047 applies the same rule to exception
 * messages).
 *
 * Thread-safety: immutable; share it freely.
 *
 * Side effects: none.
 *
 * Example:
 *
 *     $error->field;   // 'email'
 *     $error->code;    // 'string.email'
 *     $error->message; // 'The email must be a valid email address.'
 *
 * Runnable example (with a test fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Unit\Result\Fixture\FieldError;
 *
 * $error = new FieldError('email', 'required', 'Email is required.');
 * assert($error->field === 'email');
 * assert($error->code === 'required');
 * ```
 *
 * References: KaririCode Specification 4.6.1 §8.2 and E-047; RFC 9457 §3
 * (several errors of one problem type in one response).
 *
 * @api
 * @see https://www.rfc-editor.org/rfc/rfc9457#section-3
 */
interface ValidationError
{
    public string $field { get; }

    public string $code { get; }

    public string $message { get; }
}
