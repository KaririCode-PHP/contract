# kariricode/contract — Documentation

Index of the design records of the current version. Read them in this order: the
specification states what the package contains and promises, the ADRs state
why, and the quality record states what has been verified.

| Document | Kind | Subject |
|---|---|---|
| [SPEC-001](spec/SPEC-001-contract.md) | Specification | inventory, new signatures, compatibility promise, consumer migration (§8), errata E-013 (§9), ARFA / Specification matrix |
| [ADR-001](adr/ADR-001-scope-and-promotion.md) | Decision | what belongs in the contract; promotion needs a second real consumer and an ADR; PSR-16 / PSR-14 between packages |
| [ADR-002](adr/ADR-002-release-2.9.0-on-the-2.x-line.md) | Decision | 2.9.0 instead of 4.x; PHP ^8.4 |
| [ADR-003](adr/ADR-003-unsuffixed-names.md) | Decision | names without suffix; Configurator ADR-007 contracts renamed before first publication; Resilience from CircuitBreaker |
| [ADR-004](adr/ADR-004-resilience-ports.md) | Decision | resilience ports: rate limiter, manual circuit breaker with permits, retry policy; amended in 2.10.1 |
| [ADR-005](adr/ADR-005-shared-cross-cutting-contracts.md) | Decision | cross-cutting contracts: exception families, service providers, identity, serialization marker, request context |
| [ADR-006](adr/ADR-006-supply-chain.md) | Decision | supply chain: committed lock file, SBOM, audit, CI with pinned actions |
| [ADR-007](adr/ADR-007-property-inspection-contracts.md) | Decision | property inspection contracts promoted from property-inspector: attribute class as a parameter, handler without getters, copy-on-write applier |
| [ADR-008](adr/ADR-008-toolchain-through-kcode.md) | Decision | toolchain through KaririCode Devkit with the root configs; tools pinned in devkit.php; amends ADR-006 |
| [ADR-009](adr/ADR-009-compatibility-promise.md) | Decision | every type is `@api`; analysis without baselines; the inherited deviations that stayed until 3.0.0 |
| [ADR-010](adr/ADR-010-result-contracts.md) | Decision | result contracts for validation, sanitization and transformation, read side only; the router's request types wait for a consumer |
| [ADR-011](adr/ADR-011-failure-families.md) | Decision | failure families of the protocol-agnostic error model (Specification ADR-001): `Unauthenticated`, `PermissionDenied`, and `Conflict`, `ResourceExhausted`, `DeadlineExceeded` under `Runtime`; `ClientSafe` for the caller's text |
| [ADR-012](adr/ADR-012-the-error-handling-port.md) | Decision | the error-handling port of the process-level net (Specification ADR-001, decision 6): `ErrorHandling\ErrorHandler` installs it and takes reports, `ErrorHandling\Incident` carries the correlation ID |
| [ADR-013](adr/ADR-013-the-promise-port.md) | Decision | the promise port of ARFA 1.3's Reactive level: `Async\Promise` composes with the semantics of Promises/A+, `Async\PromiseFactory` makes the first link of a chain |
| [ADR-014](adr/ADR-014-the-rename-of-the-suffixed-logger.md) | Decision | `LoggerExtendedInterface` deprecated in 2.17.0 (Specification 4.8.0, E-088) and its file named after it, so PSR-4 loads it; ADR-015 replaces the rename |
| [ADR-015](adr/ADR-015-retire-legacy-logging-contracts.md) | Decision | 3.0.0 removes the 16 logging types: PSR-3 is the logging boundary, and the logging component owns its extension points |
| [ADR-016](adr/ADR-016-retire-inherited-processor-abstractions.md) | Decision | 3.0.0 removes five processor types: the attributes belong to each component, and the results are the `Result` contracts |
| [QD-V4120-COMPLIANCE](quality/QD-V4120-COMPLIANCE.md) | Quality record | Gate results of 3.0.0 against Specification 4.12.0 |
| [CONTRACT-3-MIGRATION](quality/CONTRACT-3-MIGRATION.md) | Evidence | who uses what 3.0.0 removes, and the state of each consumer (Specification §32.4, E-102) |
| [QD-V4110-COMPLIANCE](quality/QD-V4110-COMPLIANCE.md) | Quality record | Gate results of 2.17.4 against Specification 4.11.0 |
| [QD-V4103-COMPLIANCE](quality/QD-V4103-COMPLIANCE.md) | Quality record | 2.17.3, reviewed against Spec 4.10.3 |
| [QD-V480-COMPLIANCE](quality/QD-V480-COMPLIANCE.md) | Quality record | gates against Spec 4.8.1, measured in CI |
| [QD-V460-COMPLIANCE](quality/QD-V460-COMPLIANCE.md) | Quality record | gates against Spec 4.6.0, measured in CI |
| [QD-V450-COMPLIANCE](quality/QD-V450-COMPLIANCE.md) | Quality record | gates against Spec 4.5.0, the examples run, the tiers, open documentation items |
| [QD-V40-COMPLIANCE](quality/QD-V40-COMPLIANCE.md) | Quality record | gates and local evidence for 2.12.0, 3.0.0 items |

## Architecture at a glance

```text
             implements                            types against
 packages ───────────────▶  kariricode/contract  ◀──────────────── packages
                            interfaces only
                            depends on PHP ≥ 8.4, nothing else

 Resilience      ◀── circuit-breaker, rate-limiter, async-primitives, observability, orm (implement)
                 ◀── processor-pipeline, dataflow, observability, authenticator, async (consume)
 Exception       ◀── every component's exceptions (implement) · exception's classification, the protocol edges (consume)
 ErrorHandling   ◀── error-handling (implements) · runtime (installs it, reports each failed request)
 DI              ◀── dependency-injection (implements) · every component's provider
 Security        ◀── authenticator (implements) · authorization (consumes)
 Context         ◀── observability, orm, queue, tenancy (implement) · authenticator (consumes)
 Environment     ◀── dotenv, configurator (implement and consume)
 Configuration   ◀── components (providers), configurator (processors, builder)
 Inspection      ◀── property-inspector (implements) · mapper, normalizer, sanitizer, transformer, serializer, validator (consume; their handlers implement PropertyAttributeHandler)
 Result          ◀── validator, sanitizer, transformer (implement) · dataflow bridges, framework (consume)
 2.8.6 contracts ◀── 29 of the 54 types remain; `Collection` and `BPlusTreeCollection` have new query names
```

## Conventions

- Documents are written in English, like the code.
- Every ADR has the header block (Status, Date, Component, Authors) and the
  sections Context, Decision, Alternatives Considered, Consequences,
  ARFA 1.3 and References.
- Performance or quality statements appear only with a measurement and its
  environment (E-006). A compliance record states only what was measured.
