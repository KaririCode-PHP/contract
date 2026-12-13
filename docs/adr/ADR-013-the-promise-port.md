# ADR-013: The promise port

- **Status:** Accepted
- **Date:** 2026-12-13
- **Component:** kariricode/contract 2.16.0
- **Authors:** Walmir Silva <walmir.silva@kariricode.org>

## Context

ARFA 1.3's Reactive level (§6.3) runs the pipeline of Algorithm 2: it
starts from a promise resolved with the initial state, chains each stage
with `then()`, and lets the error strategies act on the chain. Its
requirement on the promise is three properties: it resolves to one value or
one error, it composes, and an error propagates until a handler recovers
it.

kariricode/framework, the reference implementation of the ARFA core, may
not require kariricode/async (its ADR-003, Specification §31), and
kariricode/async keeps its promise in its own `Contract\Promise`. The
framework's ADR-017 plans the Reactive level from a promise port here, as
kariricode/runtime reaches the process-level net through ADR-012's port.

## Decision

- `Async\Promise`: `then(?callable $onFulfilled, ?callable $onRejected):
  Promise`, with the Promises/A+ semantics: it settles once; a handler runs
  once, after the promise settles and never before `then()` returns; a
  promise a handler returns is adopted; a handler that throws rejects the
  next promise; a missing handler passes the value or the error on.
- `Async\PromiseFactory`: `resolved(mixed $value): Promise`, which adopts a
  promise it is given, and `rejected(Throwable $reason): Promise`, the
  first link of a chain.
- Nothing else: `catch()`, `finally()` and waiting are the
  implementation's. A consumer of the port composes; whoever owns the event
  loop runs it and waits.
- kariricode/async implements both: its `Contract\Promise` extends the
  port, and a factory on its event loop implements the other.

## Consequences

- A package that may not require kariricode/async composes asynchronous
  work through kariricode/contract, as Algorithm 2 needs.
- Two types and three methods more, all additive within 2.x.
- The port has no way to wait: a consumer that needs a value returns the
  promise to the code that owns the loop.

## Alternatives Considered

- **`wait()` on the port.** Rejected: it blocks or suspends, which the
  Reactive level forbids in a stage, and only the owner of the loop knows
  how.
- **A `then()` only, with no factory.** Rejected: the pipeline's first
  link, and a stage that recovers synchronously, need a promise of a plain
  value, which only the implementation can make on its loop.
- **A package that requires both the framework and kariricode/async.**
  Kept as the framework's ADR-017 records, and declined by its author on
  2026-12-13 in favour of this port.

## References

- ARFA 1.3 §4.3 (Algorithm 2) and §6.3; Promises/A+ 1.1.
- ADR-012 (a port between packages that cannot require each other).
- kariricode/framework ADR-003 and ADR-017; kariricode/async
  `Contract\Promise` and its ADR-001.
