# ADR-010: Result contracts for validation, sanitization and transformation

- **Status:** Accepted
- **Date:** 2026-12-12
- **Component:** kariricode/contract 2.13.0
- **Authors:** Walmir Silva <walmir.silva@kariricode.org>

## Context

KaririCode Specification 4.6.1 §8.1 routes the expected outcomes of
validation, sanitization and transformation through domain Result objects,
and §8.2 and §31 place their contracts here: `Result\ValidationResult`,
`SanitizationResult` and `TransformationResult`. The package has none, so
each component returns a final class of its own and every consumer reads it
by duck typing.

Packagist, checked 2026-12-12. The source files named below are those of
the tagged releases; the components' main branches add only the `@api` tag
to their docblocks.

| Package | Returns | Read by |
|---|---|---|
| validator 3.1.0 | `Result\ValidationResult`, `final readonly`: `$errors` (`list<ValidationError>`), `isValid()`, `merge()` and `with()` returning new results (its ADR-002); `Result\ValidationError`: `$field`, `$errorCode`, `$message`, `$parameters` | dataflow 6.0.0 `ValidatorBridge` |
| sanitizer 2.1.0 | `Result\SanitizationResult`, `final readonly`: `$original`, `$sanitized`, `$modifications` | dataflow 6.0.0 `SanitizerBridge` |
| transformer 3.1.0 | `Result\TransformationResult`, `final readonly`: `$original`, `$transformed`, `$transformations` | dataflow 6.0.0 `TransformerBridge` |
| framework 4.1.0 | `Preparation` runs the four phases of ARFA 1.3 Algorithm 3 as closures; the validation phase must return its own `PreparationError` (`$field`, `$code`, `$message`) | its callers |

dataflow takes each engine as `object`, checks it with `method_exists()`,
and reads the result through a list of candidate names. `ValidatorBridge`
reads `$isValid` or `isValid()`, then `failedFields()` and `errorsFor()`,
which validator 3.1.0 has. `SanitizerBridge` and `TransformerBridge` read,
through `PolicyRouter::payloadOf()`, `$sanitizedData`, `getSanitizedData()`
or `getData()` (and the `transformed` equivalents): the APIs of sanitizer
1.x and transformer 2.x.
sanitizer 2.0.0 and transformer 3.0.0, released on 2026-12-07, renamed them
to `$sanitized` and `$transformed` (step 4 of their migration notes). With
the current engines both bridges therefore throw
`StageConfigurationException` ("expected an array or a result exposing
$sanitizedData") on every array record, and dataflow's suite does not notice,
because its fakes still expose the old names. This was found by reading the
four packages' code; it was not executed, since PHP 8.4 was not available
where this record was written.

A rename in one package broke another at run time, and no test or static
analysis could see it: the cost that ADR-001 sets the contract against.

The same review looked at the request types that kariricode/router 4.x
declares for the protocol packages (`Core\NormalizedRequest`,
`Contract\RequestNormalizer`). http, grpc, graphql, websocket and sse
implement `RequestNormalizer`, and grpc, graphql, websocket and sse
`require` the router for that interface alone; but no package calls
`canNormalize()` or `normalize()`, not even the router, which matches a
method and a path. They have implementers and no consumer.

## Decision

1. **Add `KaririCode\Contract\Result` with four interfaces, read side
   only.**

   ```php
   interface ValidationResult
   {
       public bool $isValid { get; }
       /** @var list<ValidationError> */
       public array $errors { get; }
   }

   interface ValidationError
   {
       public string $field { get; }
       public string $code { get; }
       public string $message { get; }
   }

   interface SanitizationResult
   {
       /** @var array<array-key, mixed> */
       public array $sanitized { get; }
   }

   interface TransformationResult
   {
       /** @var array<array-key, mixed> */
       public array $transformed { get; }
   }
   ```

   `$isValid` is true exactly when `$errors` is empty, and `$errors` keeps
   the order in which the rules ran. Sanitized and transformed data keep the
   shape of their input, and a field without rules keeps its value.

2. **No mutator.** The example of Specification §8.2 also declares
   `addError()` and `merge(ValidationResult $other): void`, a Collecting
   Parameter. No consumer calls them, and the one implementer moved away
   from that shape on purpose: validator ADR-002 made its result
   `final readonly`, with a `merge()` that returns a new result, which a
   `void` merge would force back into mutation. How a result is built stays
   with the implementation. Both shapes satisfy the contract; the unit
   fixtures `Report` (immutable) and `Collector` (asymmetric visibility and
   a get hook) prove it. Should a consumer one day need to build results
   through the contract, the builder becomes an interface of its own, since
   an `@api` interface gains no method within 2.x (ADR-009).

3. **The names are the implementers', except one.** `$field`, `$message`,
   `$sanitized` and `$transformed` are those of validator 3.1.0, sanitizer
   2.x and transformer 3.x. The error code is `$code`, not the validator's
   `$errorCode`: Specification §8.2, the framework's `PreparationError` and
   the validator's own `Violation` call it code, and
   `ValidationError::$errorCode` repeats its type's name in a name that the
   whole ecosystem would keep for the life of 2.x. The validator adds a
   readonly `$code` beside `$errorCode`, and the `$isValid` property that
   E-042 already asks of it.

4. **Left out, because no consumer reads them:** `ValidationError::$parameters`;
   `$original` and the change records (`$modifications`,
   `$transformations`); the queries `errorsFor()`, `failedFields()` and
   `messages()`, which a consumer derives from `$errors`.

5. **All four are `@api`** (ADR-009). Their shapes are small and come from
   released code.

6. **Waiting list** (ADR-001 item 5):
   - The router's request types, which would enter as `Protocol\Request`
     and `Protocol\RequestNormalizer`: they enter with their first consumer. Until then the four protocol
     packages could make their dependency on the router a `suggest`, as
     the CLI does; that is their decision.
   - The engines (`validate(array $data, array $rules): ValidationResult`
     and its two siblings): promoting them freezes the format of the rule
     maps, which this record does not examine.
   - `Result\Result` (§8.6, optional), `Hydrator` (§9.2) and `RandomBytes`
     (§12): not examined here. `Clock` stays PSR-20 (ADR-001 item 3),
     though §31 still lists it.

## Relation to ADR-001

| Interface | Implemented by | Consumed by |
|---|---|---|
| `ValidationResult`, `ValidationError` | validator (adds `$isValid` and `$code`) | dataflow `ValidatorBridge` (duck typing today); framework `Preparation` (next minor) |
| `SanitizationResult` | sanitizer (adds `implements` only) | dataflow `SanitizerBridge` (duck typing, broken since sanitizer 2.0.0); framework `Preparation` (next minor) |
| `TransformationResult` | transformer (adds `implements` only) | dataflow `TransformerBridge` (duck typing, broken since transformer 3.0.0); framework `Preparation` (next minor) |

Each interface crosses a boundary that released code already crosses
without a type. The consumers name what they read; the contract holds that
and nothing more.

## Alternatives Considered

| Alternative | Why not |
|---|---|
| Specification §8.2 as written, with `addError()` and `merge(): void` | no consumer calls them, and the only implementer cannot satisfy a `void` merge without mutating its readonly result (validator ADR-002) |
| The namespace `Validator`, beside the inherited `Validator\Validator` | §8.2 and §31 name `Result`, and the results of three components share it |
| `$errorCode`, the validator's name | one property fewer in the validator, against a name that repeats its type and that §8.2, the framework and `Violation` do not use |
| Keep duck typing | the dataflow bridges show its cost: a rename breaks a sibling at run time with every suite green |
| `@experimental` | consumers would type against a shape that may change in a minor; the shapes are minimal and taken from released code |
| One generic `Result` for all three | three different payloads; the Specification names three types |
| Promote the router's request types now | five implementers and no consumer: the guess ADR-001 rejects |

## Consequences

### Positive

- dataflow types its bridges against the contracts (`$result instanceof
  SanitizationResult`), which repairs them for sanitizer 2.x and
  transformer 3.x and turns the next rename into a type error that static
  analysis reports.
- The framework's `Preparation` can take the components' results without
  depending on the components (framework ADR-003).
- Any consumer reads `$isValid` and `$errors` the same way from any
  validator.

### Negative

- The implementers change in a minor release each: the validator adds
  `$isValid` and `$code`; sanitizer and transformer add `implements`. Each
  then requires `^2.13`.
- Four more interfaces are frozen for 2.x; a member that turns out to be
  missing can only come as a new interface.
- This record and the Specification differ: §8.2 shows mutators, and its
  example builds `new ValidationError(...)` from the contract namespace,
  where only interfaces live. The author of the Specification decides
  whether §8.2 follows this shape.

## ARFA 1.3

- **P1:** results are read-only by contract; sanitized and transformed data
  are new arrays, never the input changed in place.
- **P2:** not affected; the contracts are synchronous (level 1).
- **P3:** not affected.
- **P4:** no transport type; the edge, not the contract, turns an invalid
  result into 422.
- **P5:** belongs to the implementations; interfaces emit nothing.
- **Algorithm 3 (§5.3):** the four contracts are what crosses its phases;
  `ResultPhasesTest` composes them: sanitize, validate, and transform and
  construct only when nothing was rejected.

## References

- KaririCode Specification 4.6.1 §8.1, §8.2, §8.6, §9.2, §12 and §31;
  errata E-040, E-042 and E-047.
- ARFA 1.3 §5.3, Algorithm 3 (DPO processing).
- Beck, K. (1997). *Smalltalk Best Practice Patterns*. Prentice Hall —
  Collecting Parameter.
- IETF RFC 9110 §15.5.21 (422 Unprocessable Content); RFC 9457 §3
  (several errors of one problem type in one response).
- Packagist metadata of kariricode/validator 3.1.0, sanitizer 2.1.0,
  transformer 3.1.0, dataflow 6.0.0 and framework 4.1.0, read 2026-12-12.
- kariricode/validator ADR-002 (immutable collect-all results);
  kariricode/sanitizer CHANGELOG 2.0.0 and kariricode/transformer CHANGELOG
  3.0.0 (migration step 4); kariricode/dataflow 6.0.0
  `Integration\ValidatorBridge`, `SanitizerBridge`, `TransformerBridge`
  and `PolicyRouter::payloadOf()`.
- kariricode/router 4.x `Core\NormalizedRequest` and
  `Contract\RequestNormalizer`; the `Integration` normalizers of http,
  grpc, graphql, websocket and sse.
- ADR-001, ADR-007 and ADR-009 of this package.
