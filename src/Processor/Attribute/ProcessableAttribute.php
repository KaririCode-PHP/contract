<?php

declare(strict_types=1);

namespace KaririCode\Contract\Processor\Attribute;

/**
 * Exposes the processor specifications held by an attribute.
 * Defines the contract for an attribute that can hold a collection of processors and provide a fallback value if needed.
 * Preconditions: Interpret returned definitions through the component owning the attribute.
 * Thread-safety: Sharing depends on the implementation and metadata values.
 * Side effects: getProcessors() reads metadata without prescribing execution.
 * Example: `$specifications = $attribute->getProcessors();`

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
 * @deprecated 2.18.0 Use component-owned readonly Validate, Sanitize or Transform attributes; removed in Contract 3.0.
 * @api
 * @see       https://kariricode.org/
 */
interface ProcessableAttribute
{
    /**
     * Retrieves the processors associated with the attribute.
     *
     * @return array<array-key, mixed> The list of processors
     */
    public function getProcessors(): array;
}
