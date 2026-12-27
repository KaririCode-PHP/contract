<?php

declare(strict_types=1);

namespace KaririCode\Contract\Result;

/**
 * Valid input converted for the domain, in the same shape, each value
 * converted by the rules of its field (a string to a date, cents to an
 * amount) and ready to construct the DPO.
 *
 * Read-only by contract: a get-only property that a readonly class satisfies
 * with a plain readonly property (E-040).
 *
 * Preconditions: an implementation guarantees $transformed has the keys of
 * the input it was built from, and a field without rules keeps its value.
 * Callers transform only input that passed validation (ARFA 1.3,
 * Algorithm 3), so a rule may assume the value is valid.
 *
 * Thread-safety: it does not change once returned; share it within the
 * request.
 *
 * Side effects: none.
 *
 * Example:
 *
 *     $ready = $transformation->transformed;        // ['birthday' => DateTimeImmutable]
 *     $dpo = new SignUp(...$ready);                 // construct, the last phase
 *
 * Runnable example (with a test fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Unit\Result\Fixture\Transformed;
 *
 * $result = new Transformed(['age' => (int) '42']);
 * assert($result->transformed === ['age' => 42]);
 * ```
 *
 * References: ARFA 1.3 §5.3, Algorithm 3 (sanitize, validate, transform,
 * construct); KaririCode Specification 4.6.1 §8.1 and §31.
 *
 * @api
 * @see https://github.com/KaririCode-PHP/specification/blob/main/arfa/ARFA-1.3-SPECIFICATION.md#53-processing-pipeline
 */
interface TransformationResult
{
    /** @var array<array-key, mixed> */
    public array $transformed { get; }
}
