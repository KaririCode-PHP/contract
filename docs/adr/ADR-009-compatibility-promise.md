# ADR-009: Every type is @api, and analysis runs without baselines

- **Status:** Accepted
- **Date:** 2026-12-11
- **Component:** kariricode/contract 2.12.3
- **Authors:** Walmir Silva <walmir.silva@kariricode.org>

## Context

KaririCode Specification 4.5.0 says what a version number promises
(§32.3): nothing, until the docblock of each public type names one tier,
`@api`, `@experimental` or `@internal`. A type with no tier is a candidate,
published but never promised, and the portal labels it so. Until 2.12.2 no
type of this package carried a tier.

The package is the ecosystem's contract: 79 types, 78 interfaces and one
inherited abstract class, implemented by the components and imported by
their callers. `BackwardCompatibilityTest` already holds every type to the
Reflection snapshots of 2.8.6, 2.9.0, 2.10.0 and 2.11.0 (ADR-002). In
practice the whole package is promised; the docblocks did not say so.

Spec 4.5.0 also asks for PHPStan at level max and Psalm at error level 1
with no baseline (§29.1, E-048). The package kept a PHPStan baseline of 46
findings and a Psalm baseline of 10 in 17 inherited files, ran Psalm at
level 2 over `src/`, and level 1 only over the source added since 2.9.0
(`psalm-strict.xml`).

## Decision

1. All 79 types are `@api`. Within 2.x, a release does not remove or
   rename a type, a method, a property or a constant; does not rename,
   reorder, retype or make required a parameter, nor narrow what it
   accepts; does not widen a return type or add an exception a method does
   not document; does not add a method to an interface.
2. The four DI contracts deprecated in 2.11.0 stay `@api` and deprecated:
   they keep working until 3.0.0 removes them (ADR-005).
3. The inherited deviations of ADR-002 stay until 3.0.0 and are named in
   the README's *Limits*: `LoggerExtended.php` declares
   `LoggerExtendedInterface`; `BaseProcessorAttribute` has no
   `#[\Override]` and a parameter name that differs from its interface's.
4. The baselines go. 37 of the 46 PHPStan findings were `array`
   parameters, returns and properties with no element type; their
   docblocks now say
   `array<array-key, mixed>`, which names exactly what `array` accepts and
   narrows nothing for an implementer. The others were docblock errors:
   `LogProcessor` documented `array` where the signature takes and returns
   `ImmutableValue`; `ProcessorRegistry` returned a `HashMap` that does not
   exist (it is `Map`); `Set` extended two interfaces that are not generic
   as if they were; `IterableCollection` extended `Traversable` without its
   types; `BaseProcessorAttribute` documented its messages as any array
   where they are strings keyed by processor name.
5. Psalm runs at error level 1 over the whole `src/`. Three issues of the
   frozen inherited code are suppressed by issue and file in `psalm.xml`,
   each with its reason: `MissingOverrideAttribute` in `LoggerExtended.php`
   and `BaseProcessorAttribute.php`, and `ParamNameMismatch` in
   `BaseProcessorAttribute.php`, since renaming the parameter breaks
   callers that pass it by name. `psalm-strict.xml` and
   `composer psalm-strict` are gone: `psalm.xml` is now the strict one.
6. `ArfaConformanceTest` checks one tier on every type and that no baseline
   file exists.

## Consequences

- The README's *Compatibility* section states the promise and links here.
- A new type chooses its tier before it is merged.
- Implementers that analyse with PHPStan or Psalm see the element types the
  docblocks now state; none narrows what the signature accepts.
- The docblocks of the inherited types and of four 2.9.0 types still do not
  meet the C1–C5 criteria of §17.1, and no `@api` type shows a fenced,
  runnable example yet (§17.3). QD-V450-COMPLIANCE lists that as the next
  documentation task.
