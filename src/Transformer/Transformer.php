<?php

declare(strict_types=1);

namespace KaririCode\Contract\Transformer;

/**
 * Transforms values through configured rules.
 * Defines the contract for a transformer that can transform input data.
 * Preconditions: Supply input accepted by the transformer's configuration.
 * Thread-safety: Sharing depends on implementation and input mutability.
 * Side effects: transform() applies rules; copy or in-place semantics are implementation-specific.
 * Example: `$output = $transformer->transform($input);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * $transformer = new class implements \KaririCode\Contract\Transformer\Transformer {
 *     public function transform(mixed $object): mixed { return is_string($object) ? strtoupper($object) : $object; }
 * };
 * assert($transformer->transform('hello') === 'HELLO');
 * ```
 *
 * References: Contract ADR-002 and ADR-010.
 * @category  Transformer
 * @api
 * @see       https://kariricode.org/
 */
interface Transformer
{
    /**
     * Transforms the provided object using registered transformers.
     *
     * @param mixed $object The object to be transformed
     *
     * @return mixed The result of the transformation process
     */
    public function transform(mixed $object): mixed;
}
