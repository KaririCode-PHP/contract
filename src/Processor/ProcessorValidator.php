<?php

declare(strict_types=1);

namespace KaririCode\Contract\Processor;

/**
 * Interprets processor validation state and configured error messages.
 * Defines the contract for validating processors within the processing pipeline.
 * A ProcessorValidator is responsible for ensuring that a processor is in a valid state
 * before allowing it to proceed with its task. If validation fails, the validator returns
 * an array containing error details, which can be used to handle the failure.
 * This interface supports custom validation messages, allowing flexibility in
 * error reporting based on the context or type of processor.
 * Preconditions: Supply a compatible processor, name and message map.
 * Thread-safety: Share mutable processors only with implementation concurrency guarantees.
 * Side effects: validate() checks validation behavior and returns an error description or null.
 * Example: `$error = $validator->validate(processor: $processor, processorName: 'required', messages: $messages);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\ProcessorValidatorFixture;
 *
 * use KaririCode\Contract\Tests\Documentation\Fixture\TrimFixture;
 *
 * $processor = new TrimFixture();
 * $processor->process('');
 * $result = (new ProcessorValidatorFixture())->validate($processor, 'required', ['required' => 'Missing value']);
 * assert($result['message'] === 'Missing value');
 * ```
 *
 * References: Contract ADR-002 and ADR-010.
 * @category  ProcessorPipeline
 * @api
 * @see       https://kariricode.org/
 */
interface ProcessorValidator
{
    /**
     * Validates a processor and returns any validation errors.
     *
     * This method checks whether the given processor meets the required validation
     * criteria. If the processor is invalid, it returns an array containing the error
     * details, including a custom error message if provided. Otherwise, it returns null.
     *
     * @param Processor $processor the processor to be validated
     * @param string $processorName the unique name of the processor, used to identify it in the context of validation
     * @param array<array-key, mixed> $messages an array of custom messages for validation errors, keyed by processor name
     *
     * @return array<array-key, mixed>|null the validation error details, or null if validation passes
     */
    public function validate(Processor $processor, string $processorName, array $messages): ?array;
}
