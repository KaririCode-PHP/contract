# ADR-015: Retire the legacy logging contracts in favor of PSR-3

- **Status:** Accepted
- **Date:** 2026-12-29
- **Component:** kariricode/contract 3.0.0
- **Authors:** Walmir Silva <walmir.silva@kariricode.org>
- **Supersedes:** ADR-014, decisions 1 and 2

## Context

ADR-014 planned to introduce `Logging\ExtendedLogger` in 3.0.0. The logging
component took another road (its ADR-001): its channel loggers implement
`Psr\Log\LoggerInterface`, an immutable `ChannelConfig` receives handlers,
processors and samplers at construction, and immutable log entries cross
extension ports that the component owns.

The logging component (main `b3027ee`) uses the configuration, processor and
exception contracts of this package, and none of its logging contracts. On
2026-12-30 the main branches of the organization's 81 repositories held no
use of the sixteen types outside this package, and every package that
Packagist lists as a dependent belongs to KaririCode. Private users may still
exist.

## Decision

1. **PSR-3 is the logging boundary.** This package declares no logging
   protocol of its own. The extension points of logging stay with the
   component that implements them.
2. **3.0.0 removes the sixteen types of the table below.** KaririCode
   Specification 4.11.1 §32.4 (E-102) names exactly these types and asks for
   no further minor release to mark them. No alias and no new port replaces
   them.
3. **2.18.0 changes none of them.** Every signature, behavior and API
   snapshot stays. `LoggerExtendedInterface` keeps its deprecation of 2.17.0,
   whose text now names this retirement instead of the rename.
4. The configuration, processor and exception contracts stay.

Names on the right are relative to `KaririCode\Logging`, except the PSR's and
those of this package.

| Type of `KaririCode\Contract\Logging` | Use instead |
|---|---|
| `Logger`, `Behavioral\Loggable` | `Psr\Log\LoggerInterface` |
| `LoggerExtendedInterface`, `LoggingManager` | `ValueObject\ChannelConfig` with `Contract\LoggerFactory`; `Contract\ChannelRegistry` for named channels |
| `LogLevel` | `Enum\LogLevel`, which converts to and from the PSR-3 name and the severity code |
| `LogHandler` | `Contract\Handler`, which takes a `LogEntry` and is closed explicitly |
| `LogProcessor` | `Contract\Processor`, which takes and returns a `LogEntry` |
| `LogFormatter` | `Contract\Formatter`, which takes a `LogEntry` |
| `LogRotator` | `Core\Handler\RotatingFileHandler` with `ValueObject\RotationPolicy` |
| `Behavioral\Configurable`, `Behavioral\LoggerConfigurable` | `ValueObject\ChannelConfig`, or `Integration\ConfiguratorBridge` with this package's `Configuration\ConfigProvider` |
| `Structural\ContextAware` | the context argument of PSR-3, or `LogEntry::withContext()` |
| `Structural\FormatterAware` | a `Contract\Formatter` given to the constructor |
| `Structural\HandlerAware`, `Structural\ProcessorAware` | the handlers and processors of `ValueObject\ChannelConfig` |
| `Structural\LoggerAware` | a `Psr\Log\LoggerInterface` given to the constructor |

These are ways to migrate, not aliases: the signatures differ.

## Alternatives Considered

- **Introduce `ExtendedLogger` (ADR-014).** Rejected: no component would
  implement it, and it would repeat what PSR-3 and the logging component
  already offer.
- **Mark the other fifteen types `@deprecated` in 2.18.0.** Tried and
  withdrawn: these types name each other in their signatures, so Psalm
  reports 13 `DeprecatedInterface` findings that a minor release cannot fix.
  Silencing them would relax the analysis. E-102 settles the transition
  instead.
- **Keep the types in 3.0.0.** Rejected: each of them describes a mutable
  logger that no component implements.

## Consequences

### Positive

- One logging boundary, which is already a PSR, and no contract without an
  implementation.
- 3.0.0 loses the setters, the getters and the two names that deviate from
  the Specification in this namespace.

### Negative

- Outside `LoggerExtendedInterface`, a static analyser gives no warning
  before 3.0.0. The README's upgrade section and the table above are the
  guide.

## ARFA 1.3

- **P1 Immutable State Transformation:** the retired types configure a logger
  after it is built; what replaces them is immutable.
- **P4 Protocol Agnosticism:** components depend on PSR-3, not on a protocol
  of this package.

## References

- KaririCode Specification 4.11.1, §16, §18, §32.3, §32.4, E-102.
- ADR-002 (inherited code), ADR-009 (compatibility promise), ADR-014 (the
  rename that this decision replaces).
- kariricode/logging, ADR-001 and ADR-007.
- PHP-FIG, PSR-3: Logger Interface.
