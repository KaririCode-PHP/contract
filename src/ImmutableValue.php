<?php

declare(strict_types=1);

namespace KaririCode\Contract;

/**
 * ImmutableValue interface.
 * This interface is used to mark a class as an immutable value object.
 * Preconditions: The implementing type must preserve immutability; the marker does not enforce it mechanically.
 * Thread-safety: Share values only according to the actual immutability guarantee.
 * Side effects: The marker declares no operations.
 * Example: `$isImmutable = $value instanceof ImmutableValue;`
 * References: Specification §5.2; Contract ADR-009.
 * @category  Logging
 * @api
 * @see       https://kariricode.org/
 */
interface ImmutableValue
{
    // No methods needed; this interface serves as a marker.
}
