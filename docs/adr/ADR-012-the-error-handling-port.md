# ADR-012: The error-handling port

- **Status:** Accepted
- **Date:** 2026-12-12
- **Component:** kariricode/contract 2.15.0
- **Authors:** Walmir Silva <walmir.silva@kariricode.org>

## Context

KaririCode Specification ADR-001, decision 6, gives every process a net:
installed once, it takes what no edge caught, an uncaught Throwable, a PHP
error or a fatal error at shutdown, and reports each failure once with a
correlation ID. kariricode/error-handling 1.0.0 implements it; its
`ErrorHandler` has `install()`, `uninstall()`, `handle()` and
`report(): Incident`, and its `Incident` carries the correlation ID.

kariricode/runtime owns the error responses and the logging of every driver
(kariricode/framework ADR-006 and ADR-013). Its request bracket catches what
a request throws, logs it through PSR-3 and answers a generic 500. It
installs no handler of its own, so under it a PHP warning stays a warning, a
fatal error is left to PHP, and a failure it logged carries no correlation
ID.

The runtime cannot require kariricode/error-handling: a component reaches
another only through kariricode/contract and the PSR interfaces
(KaririCode Specification §31), and the runtime's conformance suite
enforces it. No PSR covers an error handler.

## Decision

2.15.0 adds the namespace `ErrorHandling` with two interfaces, both `@api`:

```php
namespace KaririCode\Contract\ErrorHandling;

interface ErrorHandler
{
    public function install(): void;
    public function report(\Throwable $error): Incident;
}

interface Incident
{
    public string $correlationId { get; }
}
```

- `ErrorHandler` holds what an edge needs from the net. The owner of the
  process, the application or the runtime it runs, installs it once before
  serving; after the first call `install()` does nothing. An edge that
  answered a failure itself reports it through `report()`, which reports a
  Throwable once however often it arrives, returns the same incident each
  time, answers nothing and does not throw.
- `Incident` holds what an edge quotes: the correlation ID, 1 to 128
  letters, digits, dots, underscores and hyphens, safe to show and to log.
  It is the caller's request or trace ID when that was safe and a new one
  otherwise. The classification of the failure is kariricode/exception's
  `Failure`, which the edge reads from the Throwable it already has.
- `uninstall()` and `handle()` stay on the implementation. Removing the net
  is for tests and tools; `handle()` answers a failure handed over by a
  worker loop, and no consumer hands one over: the runtime answers each
  failed request itself.
- kariricode/error-handling implements the port in its next minor:
  `ErrorHandler` and `Incident` add `implements`, with their signatures
  unchanged. kariricode/runtime installs the handler it is given and
  reports each failed request through it (SPEC-001 §8.9).

## Alternatives Considered

- **The runtime requires kariricode/error-handling.** Rejected: §31, and
  every runtime would carry one implementation.
- **`report()` returns the correlation ID as a string.** Rejected:
  kariricode/error-handling's `report()` returns its `Incident` since
  1.0.0, and changing the return type would break its 1.x promise. An
  `Incident` interface lets the class implement the port unchanged.
- **The whole net in the port, `uninstall()` and `handle()` included.**
  Rejected for now: no consumer calls them (ADR-001: a contract needs its
  consumer).
- **Two closures, one that installs and one that reports.** Rejected: no
  type, no documentation, nothing the compatibility promise covers.

## Consequences

### Positive

- The runtime types against the port, and any implementation plugs in, one
  that reports to an error tracker as well as kariricode/error-handling.
- A failure the runtime answered is reported once, under the correlation
  ID of its incident, through the same reporter as the failures nothing
  caught.

### Negative

- One more namespace: 23.
- `report()` returns an incident to callers that only report.

## ARFA 1.3

- P4 Protocol Agnosticism: the port carries no transport type; each edge
  writes the correlation ID into its own answer.
- P5 Continuous Observability: what a report writes, and where, belongs to
  the implementation.

## References

- KaririCode Specification ADR-001 (protocol-agnostic error model),
  decision 6; KaririCode Specification §31.
- kariricode/error-handling ADR-001 (the process-level net) and ADR-002
  (report once, with a correlation ID).
- kariricode/framework ADR-006 (the HTTP kernel) and ADR-013 (bootstrappers
  withdrawn).
- ADR-001 (scope and promotion) and ADR-009 (compatibility promise) of this
  package.
- W3C Trace Context, trace-id: https://www.w3.org/TR/trace-context/#trace-id
