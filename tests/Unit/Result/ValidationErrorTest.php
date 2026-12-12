<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Result;

use Error;
use KaririCode\Contract\Result\ValidationError;
use KaririCode\Contract\Tests\Unit\Result\Fixture\FieldError;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionProperty;

final class ValidationErrorTest extends TestCase
{
    #[Test]
    public function anErrorNamesTheFieldTheCodeAndTheMessage(): void
    {
        $error = new FieldError(field: 'user.email', code: 'string.email', message: 'The email must be a valid email address.');

        self::assertInstanceOf(ValidationError::class, $error);
        self::assertSame('user.email', $error->field);
        self::assertSame('string.email', $error->code);
        self::assertSame('The email must be a valid email address.', $error->message);
    }

    #[Test]
    public function aReadonlyClassSatisfiesThePropertiesWithoutHooks(): void
    {
        $contract = new ReflectionClass(ValidationError::class);

        foreach ($contract->getProperties() as $declared) {
            self::assertSame(['get'], array_keys($declared->getHooks()), $declared->getName());
            self::assertTrue((new ReflectionProperty(FieldError::class, $declared->getName()))->isReadOnly(), $declared->getName());
        }

        self::assertSame(['field', 'code', 'message'], array_map(static fn(ReflectionProperty $property): string => $property->getName(), $contract->getProperties()));
    }

    #[Test]
    public function anErrorCannotBeChanged(): void
    {
        $error = new FieldError(field: 'email', code: 'required', message: 'The email is required.');

        $this->expectException(Error::class);

        $error->message = 'The email is optional.';
    }
}
