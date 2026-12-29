<?php

declare(strict_types=1);

namespace KaririCode\Contract\Processor\Attribute;

/**
 * Stores processor specifications and optional associated messages.
 * Abstract base of the processing attributes: it registers the processors of an
 * attribute and the custom message tied to each of them. Processing attributes
 * that support custom messages extend it.
 * Preconditions: Definitions and message keys follow the consuming component; null and false entries are discarded.
 * Thread-safety: Stored properties are readonly; nested values are not necessarily deeply immutable.
 * Side effects: Construction filters metadata; getters do not execute processors.
 * Example: `$attribute = new class (['trim']) extends \KaririCode\Contract\Processor\Attribute\BaseProcessorAttribute {};`

 * Runnable example (with a test fixture where applicable):
 *
 * ```php
 * $attribute = new class (['trim'], ['trim' => 'Invalid value']) extends \KaririCode\Contract\Processor\Attribute\BaseProcessorAttribute {};
 * assert($attribute->getProcessors() === ['trim']);
 * assert($attribute->getMessage('trim') === 'Invalid value');
 * ```
 *
 * References: Contract ADR-002 and ADR-009 (inherited abstract class).
 * @category  Processor
 * @deprecated 2.18.0 Use component-owned readonly Validate, Sanitize or Transform attributes; removed in Contract 3.0.
 * @api
 * @see https://github.com/KaririCode-PHP/contract
 */
abstract class BaseProcessorAttribute implements ProcessableAttribute, CustomizableMessageAttribute
{
    /**
     * @var array<array-key, mixed> The processors of the attribute.
     *            Only valid processors are kept in this list.
     */
    private readonly array $processors;

    /**
     * @var array<string, string> The custom messages of the processors.
     *            Each message is keyed by the name of its processor; all are optional.
     */
    private readonly array $messages;

    /**
     * Constructor of BaseProcessorAttribute.
     *
     * Keeps the processors and, optionally, the custom messages.
     * Invalid processors (null or false) are filtered out.
     *
     * @param array<array-key, mixed> $processors The processors of the attribute
     * @param array<string, string>|null $messages (Optional) The custom messages, keyed by processor name
     */
    public function __construct(array $processors, ?array $messages = null)
    {
        $this->processors = self::filterValidProcessors($processors);
        $this->messages = $messages ?? [];
    }

    /**
     * Returns the processors of the attribute.
     *
     * @return array<array-key, mixed> The valid processors
     */
    public function getProcessors(): array
    {
        return $this->processors;
    }

    /**
     * Returns the custom message of a processor, when one is set.
     *
     * @param string $processorName The name of the processor whose message is asked for
     *
     * @return string|null The custom message of the processor, or null when there is none
     */
    public function getMessage(string $processorName): ?string
    {
        return $this->messages[$processorName] ?? null;
    }

    /**
     * Keeps only the valid processors.
     *
     * Removes the processors that are null or false, so that only usable
     * processors are stored.
     *
     * @param array<array-key, mixed> $processors The processors to filter
     *
     * @return array<array-key, mixed> The valid processors
     */
    private static function filterValidProcessors(array $processors): array
    {
        return array_filter($processors, static fn ($v) => null !== $v && false !== $v);
    }
}
