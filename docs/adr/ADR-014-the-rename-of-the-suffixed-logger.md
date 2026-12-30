# ADR-014: The rename of the suffixed logger contract

- **Status:** Accepted; decisions 1 and 2 superseded by ADR-015
- **Date:** 2026-12-17
- **Component:** kariricode/contract 2.17.0
- **Authors:** Walmir Silva <walmir.silva@kariricode.org>

## Context

ADR-003 named every contract after its role, without the `Interface`
suffix, and left one inherited exception: `Logging\LoggerExtendedInterface`,
frozen with the rest of the 2.8.6 code until 3.0.0 (ADR-002). Specification
4.8.0 settles the question for this package too (E-088, §16.3): the root
contract `Exception\ExceptionInterface` keeps the suffix, because the bare
word is PHP's own `Exception`, and `LoggerExtendedInterface` is renamed in
the next major release, after a minor release that deprecates the name
(§32.3). The naming check fails any other suffixed interface (§29.2).

Two facts shape the release that deprecates it:

- The type lived in `src/Logging/LoggerExtended.php`. PSR-4 looks for
  `src/Logging/LoggerExtendedInterface.php`, so Composer's autoloader never
  loaded the name, and an optimised autoloader skipped the file. No other
  repository of the KaririCode-PHP organization names the type (searched on
  2026-12-17).
- Its members are the inherited shape of the `Logging` namespace:
  `setFormatter()` and the `getName()` it repeats from `Logger` are the
  setter and the zero-argument getter that §18 forbids in new code. A new
  type that copied them would add deviations instead of removing one.

## Decision

1. **The name in 3.0.0 is `Logging\ExtendedLogger`.** An interface is named
   by a noun phrase of its role (§16.0): a logger whose handlers,
   processors and formatter are added after it is built. `LoggerExtended`,
   the suffix dropped, reads as a past participle, the grammar of an event.
2. **2.17.0 deprecates the old name** with
   `@deprecated 2.17.0 Renamed ExtendedLogger in 3.0.0`, a *Deprecated*
   entry in the CHANGELOG and an upgrade note. Nothing is added in 2.x:
   3.0.0 introduces `ExtendedLogger` together with the rest of the
   `Logging` namespace, where the setter and the getter can change.
3. **2.17.0 moves the file to `src/Logging/LoggerExtendedInterface.php`**,
   so the deprecated name loads by PSR-4 until 3.0.0 removes it, as §32.3
   asks of a deprecated element. The type itself does not change; the API
   snapshots compare types, not files.
4. **The conformance test holds the plan:** the suffixed name stays the one
   listed deviation of the naming rule beside `LoggingManager`, and
   `theSuffixedLoggerIsDeprecatedForItsRenameIn300` checks the tag and the
   file.

## Alternatives Considered

- **Add `ExtendedLogger` in 2.17.0 as a child or parent of the old name.**
  Rejected: either it copies `setFormatter()` and `getName()`, two
  deviations in a type added after 2.9.0, which the conformance test
  forbids, or it changes the members, and the old name could no longer
  extend it without breaking its implementers.
- **Keep the suffix.** Rejected by E-088.
- **Leave the file where it was.** Rejected: a deprecated name that no
  autoloader can load does not keep working until its removal.

## Consequences

### Positive

- The package follows the naming rule of §16.3 except for the sanctioned
  root and two inherited names, both scheduled for 3.0.0.
- `LoggerExtendedInterface` loads by PSR-4 for the first time since 2.8.6.

### Negative

- Users of the old name gain nothing to migrate to before 3.0.0; the
  upgrade note names the 3.0.0 type.

## ARFA 1.3

- **P4 Protocol Agnosticism:** names describe roles, not transports or
  implementations.

## References

- KaririCode Specification 4.8.0, §16.0, §16.3, §18, §29.2, §32.3, E-088.
- ADR-002 (the 2.x line and its inherited code), ADR-003 (names without
  suffix), ADR-009 (the compatibility promise).
- PHP-FIG, PSR-4: Autoloader.

## Amendment — 2026-12-29 (2.18.0)

ADR-015 removes `LoggerExtendedInterface` in 3.0.0 with the rest of the
`Logging` namespace, so no `ExtendedLogger` takes its place. Decision 3 stands:
the type loads until then. Since 2.18.0 the deprecation tag names the removal,
and the test of decision 4 is `theSuffixedLoggerIsDeprecatedForRetirementIn300`;
3.0.0 drops that test with the type.
