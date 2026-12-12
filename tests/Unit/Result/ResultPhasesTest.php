<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Result;

use KaririCode\Contract\Result\SanitizationResult;
use KaririCode\Contract\Result\TransformationResult;
use KaririCode\Contract\Result\ValidationError;
use KaririCode\Contract\Result\ValidationResult;
use KaririCode\Contract\Tests\Unit\Result\Fixture\FieldError;
use KaririCode\Contract\Tests\Unit\Result\Fixture\Report;
use KaririCode\Contract\Tests\Unit\Result\Fixture\Sanitized;
use KaririCode\Contract\Tests\Unit\Result\Fixture\Transformed;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionProperty;

/**
 * The four result contracts composed as Algorithm 3 of ARFA 1.3 §5.3:
 * sanitize, validate, and transform and construct only when nothing was
 * rejected.
 */
final class ResultPhasesTest extends TestCase
{
    #[Test]
    public function theFourPhasesComposeThroughTheContracts(): void
    {
        [$dpo, $validation, $ran] = self::prepare(['email' => '  Ana@Example.com ', 'age' => '42']);

        self::assertTrue($validation->isValid);
        self::assertSame(['email' => 'ana@example.com', 'age' => 42], $dpo);
        self::assertSame(['sanitize', 'validate', 'transform', 'construct'], $ran);
    }

    #[Test]
    public function rejectedInputIsNeitherTransformedNorConstructed(): void
    {
        [$dpo, $validation, $ran] = self::prepare(['email' => '   ', 'age' => 'forty-two']);

        self::assertNull($dpo);
        self::assertFalse($validation->isValid);
        self::assertSame(['email', 'age'], array_map(static fn(ValidationError $error): string => $error->field, $validation->errors));
        self::assertSame(['sanitize', 'validate'], $ran);
    }

    #[Test]
    public function sanitizingKeepsTheShapeAndTheFieldsWithoutRules(): void
    {
        $result = Sanitized::by(['email' => ' Ana ', 'note' => ' kept '], ['email' => trim(...)]);

        self::assertInstanceOf(SanitizationResult::class, $result);
        self::assertSame(['email' => 'Ana', 'note' => ' kept '], $result->sanitized);
        self::assertSame(['email' => ' Ana ', 'note' => ' kept '], $result->original);
    }

    #[Test]
    public function transformingKeepsTheShapeAndTheFieldsWithoutRules(): void
    {
        $result = Transformed::by(['age' => '42', 'name' => 'Ana'], ['age' => intval(...)]);

        self::assertInstanceOf(TransformationResult::class, $result);
        self::assertSame(['age' => 42, 'name' => 'Ana'], $result->transformed);
    }

    #[Test]
    public function aReadonlyClassSatisfiesEachDataPropertyWithoutHooks(): void
    {
        foreach ([SanitizationResult::class => Sanitized::class, TransformationResult::class => Transformed::class] as $contract => $fixture) {
            $properties = (new ReflectionClass($contract))->getProperties();

            self::assertCount(1, $properties, $contract);
            self::assertSame(['get'], array_keys($properties[0]->getHooks()), $contract);
            self::assertTrue((new ReflectionProperty($fixture, $properties[0]->getName()))->isReadOnly(), $contract);
            self::assertSame([], (new ReflectionClass($contract))->getMethods(), $contract);
        }
    }

    /**
     * @param array<string, mixed> $input
     *
     * @return array{0: array<array-key, mixed>|null, 1: ValidationResult, 2: list<string>}
     */
    private static function prepare(array $input): array
    {
        $ran = [];

        $sanitize = static function (array $raw) use (&$ran): SanitizationResult {
            $ran[] = 'sanitize';

            return Sanitized::by($raw, ['email' => static fn(string $email): string => strtolower(trim($email))]);
        };

        $validate = static function (array $clean) use (&$ran): ValidationResult {
            $ran[] = 'validate';
            $errors = [];

            if (($clean['email'] ?? '') === '') {
                $errors[] = new FieldError(field: 'email', code: 'required', message: 'The email is required.');
            }

            if (preg_match('/\A\d+\z/', (string) ($clean['age'] ?? '')) !== 1) {
                $errors[] = new FieldError(field: 'age', code: 'integer', message: 'The age must be a whole number.');
            }

            return new Report(...$errors);
        };

        $transform = static function (array $valid) use (&$ran): TransformationResult {
            $ran[] = 'transform';

            return Transformed::by($valid, ['age' => intval(...)]);
        };

        $construct = static function (array $ready) use (&$ran): array {
            $ran[] = 'construct';

            return $ready;
        };

        $clean = $sanitize($input)->sanitized;
        $validation = $validate($clean);
        $dpo = $validation->isValid ? $construct($transform($clean)->transformed) : null;

        return [$dpo, $validation, $ran];
    }
}
