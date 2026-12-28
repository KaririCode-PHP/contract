<?php

declare(strict_types=1);

namespace KaririCode\Contract\Result;

/**
 * The outcome of one validation pass: whether the input passed and, when it
 * did not, every rule it broke, so the caller reports all of them at once
 * instead of stopping at the first.
 *
 * Read-only by contract: get-only properties (PHP 8.4). A readonly class
 * satisfies them with plain readonly properties set in its constructor; a
 * collector that is not readonly may derive $isValid with a get hook (E-042).
 * The contract carries what consumers read. How a result is built, by an
 * immutable merge or by a collector's addError(), stays with the
 * implementation (ADR-010).
 *
 * Preconditions: an implementation guarantees $isValid is true exactly when
 * $errors is empty; $errors is a list, in the order the rules ran. A pass
 * that found nothing returns a valid result, never null.
 *
 * Thread-safety: read it once the pass that built it has returned; from then
 * on it does not change and may be shared within the request.
 *
 * Side effects: none; reading a property never runs a rule.
 *
 * Example:
 *
 *     if (!$result->isValid) {
 *         $messages = [];
 *         foreach ($result->errors as $error) {
 *             $messages[$error->field][] = $error->message;
 *         }
 *
 *         return new JsonResponse(['errors' => $messages], 422);
 *     }
 *
 * Runnable example (with a test fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Unit\Result\Fixture\FieldError;
 * use KaririCode\Contract\Tests\Unit\Result\Fixture\Report;
 *
 * $report = new Report(new FieldError('email', 'required', 'Email is required.'));
 * assert(!$report->isValid);
 * assert($report->errors[0]->field === 'email');
 * ```
 *
 * References: KaririCode Specification 4.6.1 §8.1, §8.2 and E-042; ARFA 1.3
 * §5.3, Algorithm 3; Beck, K. (1997), Smalltalk Best Practice Patterns,
 * "Collecting Parameter"; RFC 9110 §15.5.21 (422 Unprocessable Content).
 *
 * @api
 * @see https://www.rfc-editor.org/rfc/rfc9110#section-15.5.21
 */
interface ValidationResult
{
    public bool $isValid { get; }

    /** @var list<ValidationError> */
    public array $errors { get; }
}
