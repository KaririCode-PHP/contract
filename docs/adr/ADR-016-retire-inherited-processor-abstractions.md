# ADR-016: Retire the inherited processor abstractions

- **Status:** Accepted
- **Date:** 2026-12-29
- **Component:** kariricode/contract 3.0.0
- **Authors:** Walmir Silva <walmir.silva@kariricode.org>

## Context

Five processor types inherited from 2.8.6 describe a design that the
components left: an attribute base class that keeps processors and messages,
a mutable result that collects data and errors, and a processor that
remembers whether its last input was valid.

The current processor-pipeline, validator, sanitizer, transformer and
configurator implement none of them. Their attributes are final and readonly,
and their processors return immutable results. The pipeline has a result
collection of its own, keyed by processor.

On 2026-12-30 the main branches of the organization's 81 repositories held
one use outside this package: the `ProcessorPipelineBridge` of
kariricode/dataflow unwraps a `ProcessingResult`. Its next release reads such
a result by its methods and names the type no more
([dataflow #19](https://github.com/KaririCode-PHP/dataflow/pull/19)). Every
package that Packagist lists as a dependent belongs to KaririCode. Private
users may still exist.

## Decision

1. **3.0.0 removes the five types of the table below.** KaririCode
   Specification 4.11.1 §32.4 (E-102) names exactly these types and asks for
   no further minor release to mark them. No alias replaces them.
2. **2.18.0 changes none of them.** Every signature, behavior and API
   snapshot stays.

| Type of `KaririCode\Contract\Processor` | Use instead |
|---|---|
| `Attribute\BaseProcessorAttribute`, `Attribute\ProcessableAttribute` | the attribute of the component: `Validate`, `Sanitize` or `Transform`, each with readonly rules |
| `Attribute\CustomizableMessageAttribute` | the validator's `Contract\MessageResolver`, which finds a message by error code |
| `ProcessingResult` | this package's `Result\ValidationResult`, `Result\ValidationError`, `Result\SanitizationResult` and `Result\TransformationResult`, or a typed aggregate of the application |
| `ValidatableProcessor` | `Processor` to run it; `KaririCode\Validator\Integration\ValidationProcessor::validate()` for a validation result |

These are ways to migrate, not aliases. Three behaviors change:

- `BaseProcessorAttribute` dropped `null` and `false` and kept zero and empty
  values. The component attributes check the rules they accept, so remove
  disabled entries before passing them.
- A message is found by the error code of the validation, not by the name of
  the processor.
- The `Result` contracts are read-only. Nothing adds an error to them after
  they are built.

## Alternatives Considered

- **Modernize the five types.** Rejected: the result would repeat the current
  API of the components.
- **Ship an adapter for the old result.** Rejected: no user of it is known.
- **Mark the five types `@deprecated` in 2.18.0.** Tried and withdrawn:
  `BaseProcessorAttribute` implements the other two attribute types, so Psalm
  reports 2 `DeprecatedInterface` findings that a minor release cannot fix.
  Silencing them would relax the analysis. E-102 settles the transition
  instead.

## Consequences

### Positive

- The package holds interfaces only, without an exception.
- The one `toArray()` and the last mutable result of the package are gone in
  3.0.0.

### Negative

- A static analyser gives no warning before 3.0.0. The README's upgrade
  section and the table above are the guide.

## ARFA 1.3

- **P1 Immutable State Transformation:** results are built once and read;
  processors keep no state between two calls.

## References

- KaririCode Specification 4.11.1, §18, §32.3, §32.4, E-001, E-102.
- ADR-002 (inherited code), ADR-009 (compatibility promise), ADR-010 (result
  contracts).
