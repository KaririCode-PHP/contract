<?php

declare(strict_types=1);

namespace KaririCode\Contract\Validator;

/**
 * Evaluates input against the consuming component's configured validation rules.
 * Defines the contract for a validator that can check the validity of input data.
 * Preconditions: Use supported input and interpret the returned result under the implementation's documented contract.
 * Thread-safety: Validation state and concurrent sharing belong to the implementation.
 * Side effects: validate() evaluates rules; purity is not declared by this port.
 * Example: `$outcome = $validator->validate($input);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * $validator = new class implements \KaririCode\Contract\Validator\Validator {
 *     public function validate(mixed $input): mixed { return is_string($input) && $input !== ''; }
 * };
 * assert($validator->validate('hello') === true);
 * assert($validator->validate('') === false);
 * ```
 *
 * References: Contract ADR-002 and ADR-010; Specification §8.1.
 * @category  Validator
 * @api
 * @see       https://kariricode.org/
 */
interface Validator
{
    /**
     * Validates the provided input and returns the validated result.
     *
     * @param mixed $input The value to be validated
     *
     * @return mixed The validated result
     */
    public function validate(mixed $input): mixed;
}
