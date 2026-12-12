<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Result\Fixture;

use KaririCode\Contract\Result\ValidationError;

/**
 * Minimal ValidationError: readonly promoted properties satisfy the
 * interface's get-only properties.
 *
 * Example: `new FieldError(field: 'email', code: 'string.email', message: 'The email must be a valid email address.')`
 */
final readonly class FieldError implements ValidationError
{
    public function __construct(
        public string $field,
        public string $code,
        public string $message,
    ) {}
}
