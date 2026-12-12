<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Result\Fixture;

use KaririCode\Contract\Result\ValidationError;
use KaririCode\Contract\Result\ValidationResult;

/**
 * A ValidationResult built as a Collecting Parameter, the shape of
 * Specification 4.6.1 §8.2: the list is written only from inside the class
 * (asymmetric visibility) and $isValid is derived by a get hook, which a
 * readonly class could not declare (E-040).
 *
 * Example: `$collector->addError(new FieldError('email', 'required', 'The email is required.'))`
 */
final class Collector implements ValidationResult
{
    /** @var list<ValidationError> */
    public private(set) array $errors = [];

    public bool $isValid {
        get => $this->errors === [];
    }

    public function addError(ValidationError $error): void
    {
        $this->errors[] = $error;
    }
}
