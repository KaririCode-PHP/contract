# ADR-015: Retire the legacy logging contracts in favor of PSR-3

- **Status:** Accepted
- **Date:** 2026-12-29
- **Supersedes:** ADR-014 decisions 1–2, by maintainer decision of 2026-12-29.

## Context

ADR-014 planned to introduce `Logging\ExtendedLogger` in 3.0.0.
Logging ADR-001 established the implemented architecture instead:
channel loggers implement `Psr\Log\LoggerInterface`, immutable channel
configuration supplies handlers, processors and samplers at construction,
and immutable log entries cross the logging-owned extension ports.
Logging main `b3027ee` imports shared configuration, processor and
exception contracts, but no central logging ports. Organization code
search and inspection of tracked source and tests across 76 local
checkouts found no consumer beyond Contract itself. External consumers
may exist.

## Decision

Do not introduce a duplicate logging protocol. PSR-3 is the application
logging boundary; logging-specific extension points remain with their
implementation owner. Keep the central configuration, processor and
exception contracts.

The accepted decision targets the exact sixteen legacy logging types for
retirement in Contract 3.0 under the proposed Specification E-102. The
2.18 bridge preserves every signature, behavior, original snapshot and
the original 2.17.0 deprecation of `LoggerExtendedInterface`. It adds no
new type deprecation markers. Before removal, publish E-102 and verify
current consumers, references and the exact inventory.
No aliases or new mutable ports are introduced.

| Legacy type (Contract Logging namespace) | Migration |
|---|---|
| Logger, Behavioral Loggable | PSR-3 LoggerInterface |
| LoggerExtendedInterface, LoggingManager | ChannelConfig and LoggerFactory; named channels via ChannelRegistry |
| LogLevel | Logging Enum LogLevel, including PSR-3 string and severity queries |
| LogHandler | Logging Contract Handler, with LogEntry and explicit close |
| LogProcessor | Logging Contract Processor, with LogEntry |
| LogFormatter | Logging Contract Formatter, with LogEntry |
| LogRotator | RotatingFileHandler and RotationPolicy |
| Behavioral Configurable, LoggerConfigurable | ChannelConfig, ConfiguratorBridge and shared ConfigProvider |
| Structural ContextAware | PSR-3 context argument or immutable LogEntry context operations |
| Structural FormatterAware | Constructor injection of logging-owned Formatter |
| Structural HandlerAware, ProcessorAware | Immutable ChannelConfig and logging-owned extension ports |
| Structural LoggerAware | Constructor injection of PSR-3 LoggerInterface |

These are migration alternatives, not signature-equivalent aliases.

## Engineering status

The simultaneous type deprecation experiment produced Psalm
DeprecatedInterface findings on unchanged native relationships. The
2.18 bridge restores the original declarations; no diagnostic is
suppressed. E-102 must be published before the approved major retirement.
The ordinary collection migration remains subject to §32.3.

## Consequences

Contract remains interface-only with no new runtime dependency. Existing
external implementers keep functioning through the minor release and
receive explicit migration guidance. No quality or specification rule
is weakened.

## References

Contract ADR-002, ADR-009, ADR-014; Logging ADR-001 and ADR-007;
Specification 4.11.0 §§16, 18, 32.3; PHP-FIG PSR-3.
