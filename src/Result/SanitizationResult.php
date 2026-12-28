<?php

declare(strict_types=1);

namespace KaririCode\Contract\Result;

/**
 * The input after sanitization, in the same shape, each value cleaned by the
 * rules of its field (trimmed, normalized, stripped of markup) and ready to
 * be validated.
 *
 * Read-only by contract: a get-only property that a readonly class satisfies
 * with a plain readonly property (E-040).
 *
 * Preconditions: an implementation guarantees $sanitized has the keys of the
 * input it was built from, and a field without rules keeps its value.
 * Sanitizing rejects nothing: a value no rule can clean goes on to
 * validation, which rejects it (ARFA 1.3, Algorithm 3).
 *
 * Thread-safety: it does not change once returned; share it within the
 * request.
 *
 * Side effects: none.
 *
 * Example:
 *
 *     $clean = $sanitization->sanitized;            // ['email' => 'ana@example.com']
 *     $validation = $validate($clean);              // the next phase reads the clean copy
 *
 * Runnable example (with a test fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Unit\Result\Fixture\Sanitized;
 *
 * $result = Sanitized::by(['name' => ' Ana '], ['name' => trim(...)]);
 * assert($result->original === ['name' => ' Ana ']);
 * assert($result->sanitized === ['name' => 'Ana']);
 * ```
 *
 * References: ARFA 1.3 §5.3, Algorithm 3 (sanitize, validate, transform,
 * construct); KaririCode Specification 4.6.1 §8.1 and §31.
 *
 * @api
 * @see https://github.com/KaririCode-PHP/specification/blob/main/arfa/ARFA-1.3-SPECIFICATION.md#53-processing-pipeline
 */
interface SanitizationResult
{
    /** @var array<array-key, mixed> */
    public array $sanitized { get; }
}
