<?php

declare(strict_types=1);

namespace KaririCode\Contract;

/**
 * Marks an object whose state never changes after construction, so it can be
 * shared, cached and passed between components without a defensive copy.
 * Preconditions: The implementing type must preserve immutability; the marker does not enforce it mechanically.
 * Thread-safety: Share values only according to the actual immutability guarantee.
 * Side effects: The marker declares no operations.
 * Example: `$isImmutable = $value instanceof ImmutableValue;`

 * Runnable example (with a test fixture where applicable):
 *
 * ```php
 * $value = new readonly class ('ready') implements \KaririCode\Contract\ImmutableValue {
 *     public function __construct(public string $status) {}
 * };
 * assert($value instanceof \KaririCode\Contract\ImmutableValue);
 * assert($value->status === 'ready');
 * ```
 *
 * References: Specification §5.2; Contract ADR-009.
 * @category  Logging
 * @api
 * @see       https://kariricode.org/
 */
interface ImmutableValue
{
    // No methods needed; this interface serves as a marker.
}
