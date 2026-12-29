# ADR-016: Retire inherited processor abstractions

- **Status:** Accepted
- **Date:** 2026-12-29
- **Related:** ADR-002, ADR-009, ADR-010.

## Context

The current implementations at Processor Pipeline `465acd4`, Validator
`456a5c9`, Sanitizer `e3db9cd`, Transformer `f875c6d` and
Configurator `87819a0` do not implement or import the five inherited
processor abstractions listed below. The only observed mention in these
runtime repositories is a Pipeline documentation example. Current
component attributes are final and readonly; component processors
implement current execution ports and return immutable results.
The legacy mutable combined result is not the current pipeline result
collection. External consumers may exist.

## Decision

Deprecate the exact five types in the 2.18 minor candidate, retaining
their original signatures and behavior. Remove them only in Contract 3.0
after the minor release. Keep original
compatibility snapshots and assert the exact major delta.

| Legacy type | Migration |
|---|---|
| Attribute BaseProcessorAttribute, ProcessableAttribute | Component-owned Validate, Sanitize or Transform attributes with readonly rules |
| Attribute CustomizableMessageAttribute | Component MessageResolver, using validation error codes; application-specific metadata where needed |
| ProcessingResult | Contract Result ValidationResult, ValidationError, SanitizationResult and TransformationResult; typed application-owned aggregates if needed |
| ValidatableProcessor | Processor for execution; KaririCode\Validator\Integration\ValidationProcessor::validate() for a validation result |

The legacy attribute retained zero and empty values while filtering only
false and null. The current component rules intentionally accept their
own validated shapes. Remove disabled definitions explicitly and review
legacy empty values when migrating. Map named messages to real validation
error codes. The immutable result interfaces are not aliases for the old
mutable combined collector.

## Alternatives

Modernizing the unused contracts would duplicate current component APIs;
a generic compatibility adapter has no demonstrated consumer.
Immediate removal would skip Specification §32.3.

## Engineering status

All approved type deprecation markers are present in the candidate.
The 369 functional and conformance tests pass. Psalm still reports
2 DeprecatedInterface diagnostics on unchanged declarations inside this
deprecated family. These findings remain visible and block admission:
the original signatures and native interface relationships cannot be
changed in a minor release. No analyzer configuration was changed.

## Consequences

No concrete processor implementation remains inside Contract. Legacy
public consumers receive an explicit migration path; existing current
execution and component contracts are preserved. The pipeline example
must no longer name the old validation processor. No threshold changes.

## References

Specification 4.11.0 §§18, 32.3; Contract ADR-002, ADR-009, ADR-010.
