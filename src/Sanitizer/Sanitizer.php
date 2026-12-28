<?php

declare(strict_types=1);

namespace KaririCode\Contract\Sanitizer;

/**
 * Transforms input under configured sanitization rules.
 * Defines the contract for a sanitizer that can clean or modify input data to ensure it meets certain standards.
 * Preconditions: Use supported input; sanitization does not establish sink-specific output safety.
 * Thread-safety: Sharing depends on implementation and configuration.
 * Side effects: sanitize() transforms a value according to the implementation.
 * Example: `$clean = $sanitizer->sanitize($input);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * $sanitizer = new class implements \KaririCode\Contract\Sanitizer\Sanitizer {
 *     public function sanitize(mixed $input): mixed { return is_string($input) ? trim($input) : $input; }
 * };
 * assert($sanitizer->sanitize(' hello ') === 'hello');
 * ```
 *
 * References: Contract ADR-002 and ADR-010; Specification §20.2.
 * @category  Sanitizer
 * @api
 * @see       https://kariricode.org/
 */
interface Sanitizer
{
    /**
     * Sanitizes the provided input and returns the cleaned result.
     *
     * @param mixed $input The value to be sanitized
     *
     * @return mixed The sanitized result
     */
    public function sanitize(mixed $input): mixed;
}
