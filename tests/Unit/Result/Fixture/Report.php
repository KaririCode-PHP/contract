<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Result\Fixture;

use KaririCode\Contract\Result\ValidationError;
use KaririCode\Contract\Result\ValidationResult;

/**
 * An immutable ValidationResult, the shape kariricode/validator 3.x uses:
 * both properties are set once in the constructor, and merge() returns a
 * new result instead of changing either side.
 *
 * Example: `(new Report())->merge(new Report($error))->isValid` is false
 */
final readonly class Report implements ValidationResult
{
    /** @var list<ValidationError> */
    public array $errors;

    public bool $isValid;

    public function __construct(ValidationError ...$errors)
    {
        $this->errors = array_values($errors);
        $this->isValid = $this->errors === [];
    }

    public function merge(ValidationResult $other): self
    {
        return new self(...$this->errors, ...$other->errors);
    }
}
