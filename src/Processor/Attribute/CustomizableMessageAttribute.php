<?php

declare(strict_types=1);

namespace KaririCode\Contract\Processor\Attribute;

/**
 * Exposes an optional custom message for a named validator.
 * Defines the contract for an attribute that can provide custom error messages for validators.
 * Preconditions: Use the expected validator name; null indicates no configured message.
 * Thread-safety: Sharing depends on the attribute's implementation.
 * Side effects: getMessage() reads message metadata.
 * Example: `$message = $attribute->getMessage('required');`

 * Runnable example (with a test fixture where applicable):
 *
 * ```php
 * $attribute = new class (['trim'], ['trim' => 'Invalid value']) extends \KaririCode\Contract\Processor\Attribute\BaseProcessorAttribute {};
 * assert($attribute->getProcessors() === ['trim']);
 * assert($attribute->getMessage('trim') === 'Invalid value');
 * ```
 *
 * References: Contract ADR-002 and ADR-009.
 * @category  Processor
 * @deprecated 2.18.0 Use component-owned MessageResolver and validation error codes; removed in Contract 3.0.
 * @api
 * @see       https://kariricode.org/
 */
interface CustomizableMessageAttribute
{
    /**
     * Retrieves a custom message for a specific validator.
     *
     * @param string $validatorName The name of the validator
     *
     * @return string|null The custom message if set, null otherwise
     */
    public function getMessage(string $validatorName): ?string;
}
