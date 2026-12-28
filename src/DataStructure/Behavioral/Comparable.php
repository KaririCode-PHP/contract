<?php

declare(strict_types=1);

namespace KaririCode\Contract\DataStructure\Behavioral;

/**
 * Provides ordering between values without coupling callers to their implementation.
 * Defines the contract for objects that can be compared.
 * Preconditions: Pass a value whose ordering the implementation defines; interpret the sign, not magnitude.
 * Thread-safety: Sharing mutable values requires implementation synchronization.
 * Side effects: The operation compares values; it declares no mutation.
 * Example: `$isBefore = $item->compareTo($other) < 0;`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * $number = new class (5) implements \KaririCode\Contract\DataStructure\Behavioral\Comparable {
 *     public function __construct(private readonly int $value) {}
 *     public function compareTo(mixed $other): int { return $this->value <=> $other; }
 * };
 * assert($number->compareTo(9) < 0);
 * assert($number->compareTo(5) === 0);
 * ```
 *
 * References: Contract ADR-002 and ADR-009.
 * @category  DataStructure\Behavioral
 * @api
 * @see       https://kariricode.org/
 */
interface Comparable
{
    /**
     * Compares this object with the specified object for order.
     *
     * @param mixed $other The object to compare with
     *
     * @return int a negative integer, zero, or a positive integer as this object
     *             is less than, equal to, or greater than the specified object
     */
    public function compareTo(mixed $other): int;
}
