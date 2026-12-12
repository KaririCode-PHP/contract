# ADR-011: Failure families for the protocol-agnostic error model

- **Status:** Accepted
- **Date:** 2026-12-12
- **Component:** kariricode/contract 2.14.0
- **Authors:** Walmir Silva <walmir.silva@kariricode.org>

## Context

KaririCode Specification ADR-001 (protocol-agnostic error model, accepted
on 2026-12-12) decides that a failure is classified once, from the family
of its exception or from a result object, and that each protocol encodes
that classification in its own way: HTTP, gRPC, GraphQL, WebSocket, SSE,
the console and the queue. Its vocabulary is the six families of 2.11.0
(ADR-005) plus five additions, and its decision 3 separates the text a
caller may read from the message written for logs.

The six families cannot express the failures below. Each row is read from
the main branch of the component on 2026-12-12.

| Failure | Where | Family today | What answers it today |
|---|---|---|---|
| a credential that is missing, malformed, expired or revoked | authenticator `AuthenticationException`, `LoginFailedException`, `MfaFailedException`, `TokenRevokedException` | none; its docblock cites its ADR-009: "no kariricode/contract family covers 401 yet" | its own PSR-15 middleware, 401 with a JSON body of its own |
| a tenant that is not active | tenancy `TenantNotActiveException` | `Validation` | its middleware maps the code to 403 by hand |
| a write that lost a race | orm `OptimisticLockException` | `Runtime` | 500, the answer the contract documents for `Runtime` without a delay |
| a time limit that ran out | async-primitives `TimeoutException`; service-client `TransportException::timeout()` | `Runtime` | 500 |
| a caller's limit that is used up | authenticator `RateLimitExceededException`; ratelimiter's `RateLimitDecision` | none; the decision is a result | ratelimiter's PSR-15 middleware, 429 written by hand |

The text for the caller has two local shapes. graphql declares
`Contract\ClientSafe` (`clientMessage()`, `extensions()`), implemented by
its `CoercionException` and read by `Execution\Run`; an exception that is
not `ClientSafe` reaches the client as "Internal server error.". The
authenticator's `AuthenticationException` has its own `clientMessage()`,
because its message "may hold internal detail and must not reach clients".
Neither can type against the other without depending on it.

## Decision

1. **Five families.**

   ```php
   namespace KaririCode\Contract\Exception;

   interface Unauthenticated extends ExceptionInterface {}
   interface PermissionDenied extends ExceptionInterface {}
   interface Conflict extends Runtime {}
   interface ResourceExhausted extends Runtime
   {
       public ?int $retryAfterSeconds { get; }
   }
   interface DeadlineExceeded extends Runtime {}
   ```

   `Unauthenticated` and `PermissionDenied` are families of their own: the
   caller can act on them, and neither is an infrastructure fault.
   `Conflict`, `ResourceExhausted` and `DeadlineExceeded` extend `Runtime`,
   the path `Resilience\CallNotPermittedException` took in 2.11.0: the
   exceptions that will implement them are `Runtime` today, so every
   `catch (Runtime)` and every retry policy written against `Runtime`
   keeps working. `ResourceExhausted::$retryAfterSeconds` has the type and
   the meaning of `CallNotPermittedException::$retryAfterSeconds`: whole
   seconds, at least 1 when known, null when unknown.

2. **`ClientSafe`, the text for the caller.**

   ```php
   interface ClientSafe extends ExceptionInterface
   {
       public function clientMessage(): string;
   }
   ```

   It is not a family; an exception implements it beside one. It is a
   method, not a property, because that is the signature the authenticator
   and graphql already implement, as the Configurator queries kept theirs
   (SPEC-001 §5, ADR-003). Edges show the text in place of their generic one
   for the families a caller can act on and for the subfamilies of
   `Runtime`; for `Runtime` itself, `Configuration` and `ContainerFailure`
   the text stays generic (Specification ADR-001, decision 3). graphql's
   `extensions()` stays in graphql: it is GraphQL's own field.

3. **The answers stay out of the contract.** Which status, code or exit
   code each family produces is set by Specification ADR-001, not here.
   The docblocks of all families quote the HTTP and gRPC answers and point
   to it; no signature carries a transport value (ARFA 1.3 P4).

4. **Names.** They follow the canonical codes of gRPC and Google AIP-193
   (`UNAUTHENTICATED`, `PERMISSION_DENIED`, `RESOURCE_EXHAUSTED`,
   `DEADLINE_EXCEEDED`), except `Conflict`: the family names the cause the
   producer knows, a write conflict, while `ABORTED` is how gRPC answers
   it.

5. **All six are `@api`** (ADR-009): five markers and one property whose
   shape a released type has carried since 2.9.0, plus one method that two
   released packages already implement.

6. **Waiting list** (ADR-001 item 5), each until a producer needs it:
   `ALREADY_EXISTS` (a duplicate the caller asks to create stays
   `Validation` until then), `CANCELLED`, `UNIMPLEMENTED`,
   `FAILED_PRECONDITION`; and a protocol-neutral challenge for
   `Unauthenticated`. WWW-Authenticate belongs to HTTP: the HTTP edge
   answers with a configured challenge, and the authenticator's own
   middleware keeps sending its precise one.

## Relation to ADR-001

| Interface | Implemented by (next minor of each) | Consumed by |
|---|---|---|
| `Unauthenticated` | authenticator: `AuthenticationException` and the login, MFA and token exceptions | kariricode/exception 2.1.0 (the classification of Specification ADR-001), and through it the protocol edges |
| `PermissionDenied` | tenancy `TenantNotActiveException`; authorization, where a guard turns a denied decision into an exception | the same |
| `Conflict` | orm `OptimisticLockException` | the same; the queue retries it with backoff |
| `ResourceExhausted` | authenticator `RateLimitExceededException`; the callers of ratelimiter that turn a denied decision into an exception | the same; the queue and service-client wait for `retryAfterSeconds` |
| `DeadlineExceeded` | async-primitives `TimeoutException`; service-client, its transport timeout | the same |
| `ClientSafe` | authenticator `AuthenticationException`; graphql's `ClientSafe` exceptions | graphql `Execution\Run`; kariricode/exception 2.1.0 |

Every interface has a released implementer in waiting. The consumer of the
five families is the classification of kariricode/exception, written
against them in its next minor, as ADR-010 named the framework's
`Preparation` before it read the results.

## Alternatives Considered

| Alternative | Why not |
|---|---|
| A family per HTTP status (`Http\Unauthorized`, `Http\TooManyRequests`) | the contract carries no transport (P4), and gRPC, the console and the queue would read HTTP names |
| An enum of categories in the contract | the contract holds no enums (ADR-001 item 1); Spec 4.6.1 §8.4 identifies a failure by its family, and Specification ADR-001 places the classification in kariricode/exception |
| `Conflict`, `ResourceExhausted` and `DeadlineExceeded` as roots | their implementers are `Runtime` today; a new root breaks every `catch (Runtime)` and every retry policy that reads it |
| Keep `ClientSafe` in graphql | the authenticator would have to depend on graphql, and the classification could not read it |
| `public string $clientMessage { get; }` | the two implementers already have the method, and a released exception gains nothing by changing it |
| `ALREADY_EXISTS`, `CANCELLED` and the rest now | no producer yet; an interface without one freezes a guess (ADR-001) |

## Consequences

### Positive

- The authenticator gets the family its ADR-009 waits for; tenancy's 403
  and ratelimiter's 429 stop being mappings written by hand in HTTP
  middleware, and gRPC, GraphQL and the console answer them too.
- An optimistic-lock conflict answers 409 and gRPC `ABORTED`, and a
  timeout 504 and `DEADLINE_EXCEEDED`, instead of 500.
- Retry decisions (queue, service-client, circuit breaker, `RetryPolicy`)
  can read the family instead of a list of class names.
- The text for the caller has one type that every edge reads.

### Negative

- Six more interfaces are frozen for 2.x; a member found missing later can
  only come as a new interface.
- Each implementer changes in a minor release and requires `^2.14`.
- `ExceptionInterface` documented six families; it now names eight
  families and three subfamilies. A component that tested "exactly one of
  six" adds the two new roots to its list.

## ARFA 1.3

- **P1:** markers carry no state; the one property is read-only.
- **P2:** not affected; the contracts are synchronous (level 1).
- **P3:** `retryAfterSeconds` lets a caller choose when to try again.
- **P4:** no transport type; the answers live in Specification ADR-001.
- **P5:** belongs to the implementations; interfaces emit nothing.

## References

- KaririCode Specification ADR-001 (protocol-agnostic error model);
  KaririCode Specification 4.6.1 §8.1, §8.3, §8.4 and §23.6.
- gRPC, *Status codes and their use in gRPC*; Google, AIP-193 *Errors*.
- IETF RFC 9110 §10.2.3 (Retry-After), §11.6.1 (WWW-Authenticate),
  §15.5.2 (401), §15.5.4 (403), §15.5.10 (409), §15.6.5 (504); RFC 6585
  §4 (429).
- MITRE CWE-209; OWASP Top 10 2025, A10, as grouped in CWE-1445.
- kariricode/authenticator `Exception\AuthenticationException` and
  `RateLimitExceededException`; kariricode/tenancy `TenantNotActiveException`
  and `Middleware\TenantMiddleware`; kariricode/orm `OptimisticLockException`;
  kariricode/async-primitives `TimeoutException`; kariricode/service-client
  `TransportException`; kariricode/ratelimiter
  `Integration\Http\RateLimitMiddleware`; kariricode/graphql
  `Contract\ClientSafe` and `Execution\Run`, all read on 2026-12-12.
- ADR-001, ADR-003, ADR-005, ADR-009 and ADR-010 of this package.
