<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Result\Fixture;

use KaririCode\Contract\Result\TransformationResult;

/**
 * Minimal TransformationResult: the converted copy, built field by field.
 *
 * Example: `Transformed::by(['age' => '42'], ['age' => intval(...)])->transformed` is `['age' => 42]`
 */
final readonly class Transformed implements TransformationResult
{
    /**
     * @param array<array-key, mixed> $transformed
     */
    public function __construct(public array $transformed) {}

    /**
     * @param array<array-key, mixed>    $input
     * @param array<array-key, \Closure> $rules one rule per field
     */
    public static function by(array $input, array $rules): self
    {
        $ready = $input;

        foreach ($rules as $field => $rule) {
            if (array_key_exists($field, $ready)) {
                $ready[$field] = $rule($ready[$field]);
            }
        }

        return new self($ready);
    }
}
