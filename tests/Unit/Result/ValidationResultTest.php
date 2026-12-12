<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Result;

use Error;
use KaririCode\Contract\Result\ValidationError;
use KaririCode\Contract\Result\ValidationResult;
use KaririCode\Contract\Tests\Unit\Result\Fixture\Collector;
use KaririCode\Contract\Tests\Unit\Result\Fixture\FieldError;
use KaririCode\Contract\Tests\Unit\Result\Fixture\Report;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionProperty;

final class ValidationResultTest extends TestCase
{
    #[Test]
    public function aPassThatFoundNothingIsValidAndHasNoErrors(): void
    {
        foreach ([new Report(), new Collector()] as $result) {
            self::assertTrue($result->isValid, $result::class);
            self::assertSame([], $result->errors, $result::class);
        }
    }

    #[Test]
    public function everyBrokenRuleIsKeptInTheOrderTheRulesRan(): void
    {
        $required = new FieldError(field: 'email', code: 'required', message: 'The email is required.');
        $short = new FieldError(field: 'name', code: 'string.length_min', message: 'The name must be at least 2 characters.');
        $collector = new Collector();
        $collector->addError($required);
        $collector->addError($short);

        foreach ([new Report($required, $short), $collector] as $result) {
            self::assertFalse($result->isValid, $result::class);
            self::assertSame([$required, $short], $result->errors, $result::class);
        }
    }

    #[Test]
    public function aConsumerTypedAgainstTheContractReadsEitherImplementation(): void
    {
        $errors = [
            new FieldError(field: 'email', code: 'required', message: 'The email is required.'),
            new FieldError(field: 'email', code: 'string.email', message: 'The email must be a valid email address.'),
            new FieldError(field: 'user.name', code: 'required', message: 'The name is required.'),
        ];
        $collector = new Collector();

        foreach ($errors as $error) {
            $collector->addError($error);
        }

        $expected = [
            'email' => ['The email is required.', 'The email must be a valid email address.'],
            'user.name' => ['The name is required.'],
        ];

        self::assertSame($expected, self::messagesByField(new Report(...$errors)));
        self::assertSame($expected, self::messagesByField($collector));
    }

    #[Test]
    public function anImmutableResultCombinesIntoANewOneAndLeavesBothSidesAlone(): void
    {
        $email = new Report(new FieldError(field: 'email', code: 'required', message: 'The email is required.'));
        $name = new Report(new FieldError(field: 'name', code: 'required', message: 'The name is required.'));

        $both = $email->merge($name);

        self::assertSame(['email', 'name'], array_map(static fn(ValidationError $error): string => $error->field, $both->errors));
        self::assertCount(1, $email->errors);
        self::assertCount(1, $name->errors);
        self::assertTrue((new Report())->merge(new Report())->isValid);
    }

    #[Test]
    public function aReadonlyClassSatisfiesThePropertiesWithoutHooks(): void
    {
        $contract = new ReflectionClass(ValidationResult::class);

        foreach ($contract->getProperties() as $declared) {
            self::assertSame(['get'], array_keys($declared->getHooks()), $declared->getName());
            self::assertTrue((new ReflectionProperty(Report::class, $declared->getName()))->isReadOnly(), $declared->getName());
        }

        self::assertCount(2, $contract->getProperties());
    }

    #[Test]
    public function aCollectorDerivesTheFlagWithAHookAndAloneWritesItsList(): void
    {
        self::assertTrue((new ReflectionProperty(Collector::class, 'isValid'))->isVirtual());
        self::assertTrue((new ReflectionProperty(Collector::class, 'errors'))->isPrivateSet());

        $collector = new Collector();

        $this->expectException(Error::class);

        $collector->errors = [];
    }

    #[Test]
    public function theContractsDeclareNoMutator(): void
    {
        self::assertSame([], (new ReflectionClass(ValidationResult::class))->getMethods());
        self::assertSame([], (new ReflectionClass(ValidationError::class))->getMethods());
    }

    /**
     * @return array<string, list<string>>
     */
    private static function messagesByField(ValidationResult $result): array
    {
        $messages = [];

        foreach ($result->errors as $error) {
            $messages[$error->field][] = $error->message;
        }

        return $messages;
    }
}
