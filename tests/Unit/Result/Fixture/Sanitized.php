<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Result\Fixture;

use KaririCode\Contract\Result\SanitizationResult;

/**
 * Minimal SanitizationResult that also keeps the input, as
 * kariricode/sanitizer 2.x does; the contract asks only for the clean copy.
 *
 * Example: `Sanitized::by(['email' => ' Ana '], ['email' => trim(...)])->sanitized` is `['email' => 'Ana']`
 */
final readonly class Sanitized implements SanitizationResult
{
    /**
     * @param array<array-key, mixed> $original
     * @param array<array-key, mixed> $sanitized
     */
    public function __construct(
        public array $original,
        public array $sanitized,
    ) {}

    /**
     * @param array<array-key, mixed>    $input
     * @param array<array-key, \Closure> $rules one rule per field
     */
    public static function by(array $input, array $rules): self
    {
        $clean = $input;

        foreach ($rules as $field => $rule) {
            if (array_key_exists($field, $clean)) {
                $clean[$field] = $rule($clean[$field]);
            }
        }

        return new self(original: $input, sanitized: $clean);
    }
}
