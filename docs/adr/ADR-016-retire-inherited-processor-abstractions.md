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

The accepted decision targets the exact five types for retirement in
Contract 3.0 under the proposed Specification E-102. The 2.18 bridge
retains every signature and behavior without new type deprecation markers.
Before removal, publish E-102, verify current consumers, keep original
compatibility snapshots, and assert the exact major delta.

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
Until the proposed E-102 is published, Specification §32.3 remains
authoritative.

## Engineering status

The simultaneous type deprecation experiment produced Psalm
DeprecatedInterface findings on unchanged native relationships. The
2.18 bridge restores the original declarations; no diagnostic is
suppressed. E-102 must be published before the approved major retirement.
The ordinary collection migration remains subject to §32.3.

## Consequences

No concrete processor implementation remains inside Contract. Legacy
public consumers receive an explicit migration path; existing current
execution and component contracts are preserved. The pipeline example
must no longer name the old validation processor. No threshold changes.

## References

Specification 4.11.0 §§18, 32.3; Contract ADR-002, ADR-009, ADR-010.
