# KaririCode Contract

[![CI](https://github.com/KaririCode-PHP/contract/actions/workflows/ci.yml/badge.svg)](https://github.com/KaririCode-PHP/contract/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/kariricode/contract)](https://packagist.org/packages/kariricode/contract)
[![PHP](https://img.shields.io/badge/PHP-%5E8.4-777BB4)](composer.json)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)
[![ARFA](https://img.shields.io/badge/ARFA-1.3%20level%201-blue)](#conformance)
[![ASVS](https://img.shields.io/badge/ASVS-5.0%20level%201-blue)](SECURITY.md)
[![Spec](https://img.shields.io/badge/Spec-4.8.1-blue)](https://github.com/KaririCode-PHP/specification/releases/tag/v4.8.1)

The interfaces shared by KaririCode components, so they depend on contracts instead of on each other.

The 2.17.x line retains the public API. Version 2.17.3 changes engineering
tooling and documentation, not the public API. See the
[quality record](docs/quality/QD-V4103-COMPLIANCE.md) for the measured candidate
evidence and its admission scope.

## Contents

- [Overview](#overview)
- [Requirements](#requirements)
- [Installation](#installation)
- [Usage](#usage)
- [Resilience](#resilience)
- [Environment and configuration](#environment-and-configuration)
- [Cross-cutting contracts](#cross-cutting-contracts)
- [Property inspection](#property-inspection)
- [Results](#results)
- [Failures](#failures)
- [Error handling](#error-handling)
- [Promises](#promises)
- [Inherited contracts](#inherited-contracts)
- [All contracts](#all-contracts)
- [Limits](#limits)
- [Architecture](#architecture)
- [Ecosystem](#ecosystem)
- [Conformance](#conformance)
- [Compatibility](#compatibility)
- [Development](#development)
- [Documentation](#documentation)
- [Security](#security)
- [Contributing](#contributing)
- [Changelog](#changelog)
- [License](#license)

## Overview

When one component needs a capability of another, depending on that other
package couples their release cycles and, sooner or later, creates cycles.
`kariricode/contract` holds only the interfaces: one package implements a
contract, others type against it, and neither depends on the other.

The package follows four rules:

- **Interfaces only.** No classes, enums, functions or implementations, and
  no runtime dependency beyond PHP.
- **Synchronous, but for one port.** The ports a level-1 consumer uses are
  synchronous (ARFA 1.3, level 1). `Async\Promise` and `Async\PromiseFactory`
  are the one exception: the port of the Reactive level, which no other
  port names (ADR-013); the promises and adapters belong to
  kariricode/async.
- **A second real consumer first.** An interface enters when a second
  package actually uses it, with an ADR of its own (ADR-001). Where a
  PHP-FIG interface covers the need (cache, events, logging, container,
  clock), packages use the PSR.
- **Additive within 2.x.** Every 2.8.6 type is unchanged in 2.9.0, and a
  test compares the public API against a snapshot of 2.8.6 (ADR-002).

2.9.0 added the circuit breaker contract of `kariricode/circuit-breaker`
4.0.0 and the environment and configuration contracts of Configurator
ADR-007. 2.10.0 added the resilience ports a processor pipeline composes:
rate limiting (`kariricode/rate-limiter` 4.0.0), the manual permit protocol
of the circuit breaker, and retry policies (ADR-004). 2.11.0 added the
cross-cutting contracts the Spec requires (ADR-005) and a verifiable supply
chain (ADR-006). 2.12.0 added the property inspection contracts that the
data-processing components share with `kariricode/property-inspector`
(ADR-007). 2.13.0 added the results that cross the phases of a DPO:
sanitized data, the validation outcome and its errors, transformed data
(ADR-010). 2.14.0 adds the failure families of the protocol-agnostic error
model: authentication, permission, conflict, exhausted quota and deadline,
and the text an exception carries for the caller (ADR-011).

## Requirements

- PHP ^8.4

## Installation

```bash
composer require kariricode/contract:^2.17
```

Since 2.9.0 the package requires PHP 8.4 or newer, because interfaces
declare properties.
Projects on PHP 8.3 keep resolving 2.8.x within the same `^2.x`
constraint.

## Usage

Type against the contract; the implementation is injected. Save this example
as `example.php` in the Composer project and run
`php -d auto_prepend_file=vendor/autoload.php -d zend.assertions=1 example.php`.
The deterministic implementation is only for demonstration: use an actual
circuit breaker implementation for production.

```php
<?php

use KaririCode\Contract\Resilience\CircuitBreaker;

$breaker = new class implements CircuitBreaker {
    public function execute(callable $operation): mixed
    {
        return $operation();
    }

    public function isOpen(): bool
    {
        return false;
    }
};

assert($breaker->execute(static fn (): int => 42) === 42);
assert(!$breaker->isOpen());
```

For a consumer that injects its dependencies, the same interface supports
this application structure:

```php
use KaririCode\Contract\Resilience\CallNotPermittedException;
use KaririCode\Contract\Resilience\CircuitBreaker;

final readonly class ExchangeRates
{
    public function __construct(
        private CircuitBreaker $breaker, // kariricode/circuit-breaker, or a test fake
        private RatesClient $client,
        private LastKnownRates $lastKnown,
    ) {}

    /** @return array<string, float> */
    public function current(): array
    {
        try {
            return $this->breaker->execute(fn(): array => $this->client->fetchRates());
        } catch (CallNotPermittedException $rejected) {
            return $this->lastKnown->rates(); // the client was not called
        }
    }
}
```

## Resilience

| Interface | Members | Implemented by |
|---|---|---|
| `Resilience\CircuitBreaker` (2.9.0) | `execute(callable $operation): mixed`, `isOpen(): bool` | `kariricode/circuit-breaker` 4.0.0 |
| `Resilience\CallNotPermittedException` (2.9.0) | extends `Exception\Runtime` since 2.11.0; `?int $retryAfterSeconds { get; }` | circuit-breaker's `CircuitOpenException` |
| `Resilience\ManualCircuitBreaker` (2.10.0) | extends `CircuitBreaker`; `tryAcquirePermit(): ?CallPermit`, `acquirePermit(): CallPermit`, `recordSuccess(CallPermit)`, `recordFailure(CallPermit, Throwable)`, `releasePermit(CallPermit)` | circuit-breaker 4.0.0, after the changes in SPEC-001 §8.4 |
| `Resilience\CallPermit` (2.10.0) | none: opaque proof of one admitted call | circuit-breaker's `Core\CallPermit` |
| `Resilience\RateLimiter` (2.10.0) | `attempt(string $key, int $cost = 1)`, `peek(string $key)`, `reset(string $key)` | `kariricode/rate-limiter` 4.0.0 |
| `Resilience\RateLimitDecision` (2.10.0) | get-only `bool $allowed`, `int $limit`, `int $remaining`, `int $retryAfter`, `int $resetAfter` | rate-limiter's `RateLimitResult` |
| `Resilience\RetryPolicy` (2.10.0) | `shouldRetry(Throwable $error, int $attempt): bool`, `delayMilliseconds(Throwable $error, int $attempt): int` | none yet; planned as an adapter in `kariricode/async-helper` (ADR-004 amendment) |

- `execute()` runs the operation only when the call is admitted and returns
  its result; an exception thrown by the operation is rethrown unchanged. A
  rejection throws `CallNotPermittedException` without running the operation.
- The manual protocol is acquire, run, settle once. `tryAcquirePermit()`
  returns null instead of throwing; `releasePermit()` settles a permit whose
  call did not run. Pass every Throwable to `recordFailure()`: the breaker
  decides whether it counts.
- A rate limit is per key, with a cost. A denial is a value: nothing is
  consumed, and `retryAfter` says how many seconds until the same call can
  succeed.
- A retry policy only decides. The caller counts attempts (`$attempt` = calls
  already made, all failed) and waits `delayMilliseconds()`.
- `isOpen()` is advisory and has no side effect.

A decorator that puts the rate limit between admission and the call:

```php
// illustrative: the body of a decorator's process(); $breaker, $limiter and $processor are its dependencies
$permit = $breaker->tryAcquirePermit();
if ($permit === null) {
    return $this->skip($stage);               // open, or half-open trials in use
}
if (!$limiter->attempt($stage)->allowed) {
    $breaker->releasePermit($permit);         // admitted, but the call will not run
    return $this->throttle($stage);
}
try {
    $output = $processor->process($input);
} catch (\Throwable $error) {
    $breaker->recordFailure($permit, $error);
    throw $error;
}
$breaker->recordSuccess($permit);
```

A `readonly` property satisfies an interface property; no hook is needed,
and none is allowed in readonly types (errata E-013, SPEC-001 §9):

```php
use KaririCode\Contract\Resilience\CallNotPermittedException;

final class CircuitOpen extends \RuntimeException implements CallNotPermittedException
{
    public function __construct(public readonly ?int $retryAfterSeconds)
    {
        parent::__construct('Circuit open.');
    }
}

assert((new CircuitOpen(30))->retryAfterSeconds === 30);
```

The contracts carry no transport data (ARFA 1.3 P4). The HTTP edge maps a
rejection to `503 Service Unavailable` and a denial to `429 Too Many
Requests`, both with `Retry-After` (RFC 9110, RFC 6585):

```php
// illustrative: a catch clause of the HTTP edge
} catch (CallNotPermittedException $rejected) {
    return $responses->createResponse(503)
        ->withHeader('Retry-After', (string) ($rejected->retryAfterSeconds ?? 1));
}
```

## Environment and configuration

### Environment

`Environment\EnvironmentResolver` reads environment variables without
touching `$_ENV`, `$_SERVER` or `getenv()`: `get(string $name): ?string`
and `has(string $name): bool`.

- A resolver answers from one snapshot: within a request, the same name
  gives the same value.
- `has($name)` is true exactly when `get($name)` is not null; an empty
  string is a defined value.
- Implementations: Dotenv's `DotenvEnvironmentResolver`; Configurator's
  system, in-memory and composite resolvers.

```php
use KaririCode\Contract\Environment\EnvironmentResolver;

final readonly class DatabaseSettings
{
    public function __construct(private EnvironmentResolver $environment) {}

    public function dsn(): string
    {
        return $this->environment->get('DATABASE_URL') ?? 'sqlite::memory:';
    }
}
```

### Configuration

`Configuration\ValueProcessor` transforms configuration values while they
load: `supports(mixed $value): bool` decides, `process(mixed $value): mixed`
transforms and may throw `RuntimeException`. Processors form a chain in
registration order, so interpolation can produce `int:8080` and a cast can
turn it into `8080`:

```php
// illustrative: the loop a configuration loader runs over its registered processors
foreach ($processors as $processor) {
    if ($processor->supports($value)) {
        $value = $processor->process($value);
    }
}
```

`Configuration\ConfigProvider` lets a component declare what it needs:
`namespace(): string` (top-level key), `defaults(): array` and
`schema(): array` (key to type), both keyed relative to the namespace.
Provider defaults are the lowest layer; configuration files, environment
overlays and programmatic overrides win over them.

```php
use KaririCode\Contract\Configuration\ConfigProvider;

final readonly class QueueConfigProvider implements ConfigProvider
{
    public function namespace(): string
    {
        return 'queue';
    }

    public function defaults(): array
    {
        return ['driver' => 'sync', 'workers' => 4];
    }

    public function schema(): array
    {
        return ['driver' => 'string', 'workers' => 'int'];
    }
}

assert((new QueueConfigProvider())->defaults()['workers'] === 4);
```

## Cross-cutting contracts

Five families added in 2.11.0 (ADR-005), required by Spec V4.3.3 §8.4, §9,
§12 and §31.

| Interface | Role |
|---|---|
| `Exception\ExceptionInterface` + `Validation`, `NotFound`, `Protocol`, `Configuration`, `ContainerFailure`, `Runtime` | every component exception implements one family; markers without members (2.14.0 adds two families and three subfamilies of `Runtime`, see [Failures](#failures)) |
| `DI\ServiceProvider`, `DI\BindableContainer` | two-phase provider: `register()` binds, `boot()` resolves |
| `Security\Identity` | the authenticated principal: `subject`, `roles`, `scopes`, `claims`; an anonymous caller is an `Identity`, never null |
| `Context\ContextStorage` | per request, coroutine or fiber; slots keyed by type; the runtime clears them |
| `SerializableData` | marker: public readonly properties are the JSON form (E-001) |

```php
// illustrative: three components sharing the request's ContextStorage
$context->store(Identity::class, $identity);    // authenticator
$identity = $context->find(Identity::class);     // any component that decides
$context->clear();                               // runtime, end of request
```

## Property inspection

Three contracts added in 2.12.0 (ADR-007), promoted from
`kariricode/property-inspector` so that the data-processing components
(sanitizer, validator, transformer, serializer) read the attributes of a
DPO and write the results back without depending on that package.

| Interface | Role |
|---|---|
| `Inspection\PropertyInspector` | `inspect($object, $attributeClass, $handler)`: hands each property carrying a matching attribute to the handler, with the attribute and the current value; one instance serves every processor |
| `Inspection\PropertyAttributeHandler` | `handleAttribute($propertyName, $attribute, $value)`: the processor's side; what it accumulates is read through the processor's own API |
| `Inspection\PropertyChangeApplier` | `applyChanges($object, $changes)`: returns a new instance with the changes and leaves the original untouched, so readonly DPOs work (ARFA 1.3 P1) |

```php
// illustrative: a sanitizer's flow; $inspector, $applier and $engine are its dependencies
$inspector->inspect($signUp, Sanitize::class, $rules);           // $rules is a PropertyAttributeHandler
$result = $engine->sanitize($rules->values, $rules->rules);
$clean = $applier->applyChanges($signUp, $result->sanitized);     // a copy; validate it next
```

- Inspection never writes to the object. Its own failures are
  `Exception\Runtime`; an exception thrown by the handler, or by a get or
  set hook of the object, reaches the caller unchanged, so a `Validation` is
  still a 422.
- The copy does not run the constructor, so validation comes after it.
  Unchanged properties are copied as stored, without set hooks, each
  storage slot once (a redeclared property is one slot, a parent's private
  property its own); changed ones are assigned, so their set hooks run.
- `AttributeAnalyzer`, `PropertyAccessor` and the 2.x handler getters stay
  in property-inspector: no other package needs them (ADR-007).

## Results

Four contracts added in 2.13.0 (ADR-010) for the data that crosses the
phases of a DPO (ARFA 1.3, Algorithm 3): the sanitized copy, the outcome
of validation with every error it found, and the transformed copy. Each
component keeps its own result class and implements them; a consumer
types against them instead of probing names with `method_exists()`.

| Interface | Role |
|---|---|
| `Result\SanitizationResult` | `$sanitized`: the input in the same shape, each value cleaned; sanitizing rejects nothing |
| `Result\ValidationResult` | `$isValid` and `$errors`, every broken rule in the order the rules ran; `$isValid` is true exactly when `$errors` is empty |
| `Result\ValidationError` | `$field` as the caller named it, `$code` (stable, for clients and message catalogs), `$message` (plain text that never repeats the rejected value) |
| `Result\TransformationResult` | `$transformed`: valid input converted for the domain, in the same shape |

```php
use KaririCode\Contract\Result\ValidationError;
use KaririCode\Contract\Result\ValidationResult;

final readonly class FieldError implements ValidationError
{
    public function __construct(public string $field, public string $code, public string $message) {}
}

final readonly class Outcome implements ValidationResult
{
    /** @var list<ValidationError> */
    public array $errors;

    public bool $isValid;

    public function __construct(ValidationError ...$errors)
    {
        $this->errors = array_values($errors);
        $this->isValid = $this->errors === [];
    }
}

/** @return array<string, list<string>> every message, by field: the body of a 422 */
function messagesByField(ValidationResult $result): array
{
    $messages = [];

    foreach ($result->errors as $error) {
        $messages[$error->field][] = $error->message;
    }

    return $messages;
}

$result = new Outcome(new FieldError(field: 'email', code: 'required', message: 'The email is required.'));

assert(!$result->isValid);
assert(messagesByField($result) === ['email' => ['The email is required.']]);
assert((new Outcome())->isValid);
```

- The contracts are read-only: get-only properties, which a `final
  readonly` class satisfies with plain readonly properties; a collector
  that is not readonly may derive `$isValid` with a get hook instead. How a
  result is built (`merge()`, `addError()`) stays with the implementation.
- Transform only input that passed validation: Algorithm 3 runs the
  transformation, and builds the DPO, only when `$errors` is empty.
- Implementers: validator, sanitizer and transformer, each in its next
  minor release. Consumers: dataflow's bridges and the framework's
  `Preparation` (SPEC-001 §8.7).

## Failures

A failure has one meaning, whatever protocol carried the request: the
family of its exception. [KaririCode Specification ADR-001](https://github.com/KaririCode-PHP/specification/blob/main/adr/ADR-001-protocol-agnostic-error-model.md)
sets what each protocol answers for each family, and kariricode/exception
classifies; the contract carries no status, code or exit code. 2.14.0 adds
the families the model needs (ADR-011).

| Family | HTTP | gRPC |
|---|---|---|
| `Validation` | 422 | `INVALID_ARGUMENT` |
| `Protocol` | 400 | `INVALID_ARGUMENT` |
| `NotFound` | 404 | `NOT_FOUND` |
| `Unauthenticated` (2.14.0) | 401 with a `WWW-Authenticate` challenge | `UNAUTHENTICATED` |
| `PermissionDenied` (2.14.0) | 403 | `PERMISSION_DENIED` |
| `Conflict` (2.14.0, under `Runtime`) | 409 | `ABORTED` |
| `ResourceExhausted` (2.14.0, under `Runtime`) | 429 with `Retry-After` | `RESOURCE_EXHAUSTED` |
| `DeadlineExceeded` (2.14.0, under `Runtime`) | 504 | `DEADLINE_EXCEEDED` |
| `Runtime` | 503 with `Retry-After` when the delay is known (an open circuit), 500 otherwise | `UNAVAILABLE` |
| `Configuration`, `ContainerFailure` | 500, a generic text and a correlation ID | `INTERNAL` |

`Exception\ClientSafe` gives an exception a text for the caller,
`clientMessage()`, apart from the message written for logs. Edges show it
in place of their generic text, except for `Runtime` itself,
`Configuration` and `ContainerFailure`, whose text stays generic.

```php
use KaririCode\Contract\Exception\ClientSafe;
use KaririCode\Contract\Exception\Conflict;
use KaririCode\Contract\Exception\NotFound;
use KaririCode\Contract\Exception\ResourceExhausted;
use KaririCode\Contract\Exception\Runtime;
use KaririCode\Contract\Exception\Unauthenticated;

final class TokenExpired extends \RuntimeException implements Unauthenticated, ClientSafe
{
    #[\Override]
    public function clientMessage(): string
    {
        return 'The access token has expired.';
    }
}

final class QuotaUsedUp extends \RuntimeException implements ResourceExhausted
{
    public function __construct(public readonly ?int $retryAfterSeconds)
    {
        parent::__construct('The tenant used up its request quota.');
    }
}

final class StaleOrder extends \RuntimeException implements Conflict {}

/** What a gRPC edge answers, knowing only the families. */
function grpcCode(\Throwable $failure): string
{
    return match (true) {
        $failure instanceof Conflict => 'ABORTED',
        $failure instanceof ResourceExhausted => 'RESOURCE_EXHAUSTED',
        $failure instanceof Runtime => 'UNAVAILABLE',
        $failure instanceof Unauthenticated => 'UNAUTHENTICATED',
        $failure instanceof NotFound => 'NOT_FOUND',
        default => 'INTERNAL',
    };
}

$expired = new TokenExpired('The token was signed with key k1, which expired.');

assert(grpcCode($expired) === 'UNAUTHENTICATED');
assert($expired->clientMessage() === 'The access token has expired.');
assert(grpcCode(new QuotaUsedUp(12)) === 'RESOURCE_EXHAUSTED');
assert((new QuotaUsedUp(12))->retryAfterSeconds === 12);
assert(grpcCode(new StaleOrder('Order 7 changed after it was read.')) === 'ABORTED');
assert(new StaleOrder('x') instanceof Runtime);
```

- `Conflict`, `ResourceExhausted` and `DeadlineExceeded` extend `Runtime`,
  as `Resilience\CallNotPermittedException` does, so a `catch (Runtime)`
  written before 2.14.0 still catches them.
- `ResourceExhausted::$retryAfterSeconds` means what
  `CallNotPermittedException::$retryAfterSeconds` means: whole seconds, at
  least 1 when known, null when unknown.
- Implementers, each in its next minor release: authenticator, tenancy,
  orm, async-primitives, service-client and graphql. Consumer:
  kariricode/exception's classification, and through it every protocol
  edge (SPEC-001 §8.8).

## Error handling

The process-level net of [KaririCode Specification ADR-001](https://github.com/KaririCode-PHP/specification/blob/main/adr/ADR-001-protocol-agnostic-error-model.md)
(decision 6) takes what no edge caught. An edge that answered a failure
itself reports it to the net, so each failure is reported once, under one
correlation ID. 2.15.0 adds the port (ADR-012): `ErrorHandling\ErrorHandler`
installs the net and takes reports, and `ErrorHandling\Incident` carries the
correlation ID an edge quotes.

```php
use KaririCode\Contract\ErrorHandling\ErrorHandler;
use KaririCode\Contract\ErrorHandling\Incident;

final readonly class Reported implements Incident
{
    public function __construct(public string $correlationId) {}
}

/** A minimal net: one record per failure, under the ID of the request. */
final class RecordingNet implements ErrorHandler
{
    /** @var list<string> */
    public array $records = [];

    /** @var \WeakMap<\Throwable, Reported> */
    private \WeakMap $incidents;

    public function __construct(private readonly string $requestId)
    {
        $this->incidents = new \WeakMap();
    }

    #[\Override]
    public function install(): void
    {
        // a real net replaces PHP's error and exception handlers here, once
    }

    #[\Override]
    public function report(\Throwable $error): Incident
    {
        if (!isset($this->incidents[$error])) {
            $this->incidents[$error] = new Reported($this->requestId);
            $this->records[] = $error->getMessage();
        }

        return $this->incidents[$error];
    }
}

/** An edge that answered a failure itself: it reports it and quotes the ID. */
function answer(ErrorHandler $errors, \Throwable $failure): string
{
    return 'The server could not complete the request. Correlation ID: ' . $errors->report($failure)->correlationId;
}

$net = new RecordingNet('req-42');
$net->install();
$failure = new \LogicException('Ledger 7 has no owner.');

assert(answer($net, $failure) === 'The server could not complete the request. Correlation ID: req-42');
assert($net->report($failure)->correlationId === 'req-42');
assert($net->records === ['Ledger 7 has no owner.']);
```

- `install()` may run any number of times; after the first it does nothing.
  `report()` answers nothing, since the caller has, and does not throw.
- The correlation ID is safe to show and to log: 1 to 128 letters, digits,
  dots, underscores and hyphens.
- Implemented by kariricode/error-handling (its next minor). Installed by
  kariricode/runtime (its next minor), which reports each failed request
  through it (SPEC-001 §8.9).

## Promises

The pipeline of ARFA 1.3's Reactive level (Algorithm 2) starts from a
promise resolved with the initial state and chains each stage with
`then()`. 2.16.0 adds the port (ADR-013): `Async\Promise` composes with the
semantics of Promises/A+, and `Async\PromiseFactory` makes the first link,
so a package that may not require kariricode/async composes asynchronous
work.

```php
use KaririCode\Contract\Async\Promise;
use KaririCode\Contract\Async\PromiseFactory;

/** Settled runs a handler at once, which a real promise must not: it runs it later, on its event loop. */
final readonly class Settled implements Promise
{
    public function __construct(private bool $fulfilled, private mixed $outcome) {}

    #[\Override]
    public function then(?callable $onFulfilled = null, ?callable $onRejected = null): Promise
    {
        $handler = $this->fulfilled ? $onFulfilled : $onRejected;

        if ($handler === null) {
            return $this;
        }

        try {
            $next = $handler($this->outcome);

            return $next instanceof Promise ? $next : new self(true, $next);
        } catch (\Throwable $error) {
            return new self(false, $error);
        }
    }
}

final class Promises implements PromiseFactory
{
    #[\Override]
    public function resolved(mixed $value): Promise
    {
        return $value instanceof Promise ? $value : new Settled(true, $value);
    }

    #[\Override]
    public function rejected(\Throwable $reason): Promise
    {
        return new Settled(false, $reason);
    }
}

$stages = [
    static fn(array $order): array => [...$order, 'priced' => 42],
    static fn(array $order): never => throw new \RuntimeException('stock service down'),
];
$chain = (new Promises())->resolved(['sku' => 'A-1']);

foreach ($stages as $stage) {
    $chain = $chain->then($stage);
}

$outcome = null;
$chain->then(null, static fn(\Throwable $error): string => $error->getMessage())
    ->then(static function (string $message) use (&$outcome): void {
        $outcome = $message;
    });

assert($outcome === 'stock service down');
```

- A promise settles once. A real implementation runs each handler after
  `then()` returns, on its event loop; a promise a handler returns is
  adopted; an error passes down the chain until a rejection handler
  recovers it.
- `catch()`, `finally()` and waiting stay on the implementation: a consumer
  composes, and the owner of the loop runs it.
- Implemented by kariricode/async (its next minor). The pipeline of
  Algorithm 2 in kariricode/framework builds on it (SPEC-001 §8.10).

## Inherited contracts

The 54 types of 2.8.6 and those added in 2.9.0, 2.10.0 and 2.11.0 keep
their names, namespaces and signatures. `tests/Conformance/Compatibility` compares them
with Reflection snapshots of the 2.8.6 dist, of the 2.9.0 and 2.10.0
releases and of the 2.11.0 commit; any difference in an earlier type fails. A type may gain a supertype only when
the supertype brings no member (`CallNotPermittedException` gained
`Exception\Runtime` that way). Since 2.11.0, `DI\Provider`,
`DI\Container`, `DI\Definition` and `DI\Compiler` are deprecated, for
removal in 3.0.0; use `DI\ServiceProvider` with `DI\BindableContainer`.
Since 2.17.0, `Logging\LoggerExtendedInterface` is deprecated too: 3.0.0
renames it `Logging\ExtendedLogger` (ADR-014).

| Namespace | Purpose |
|---|---|
| `ImmutableValue` (root) | marker for immutable value objects |
| `DI` | container, definitions, providers, compiler |
| `DataStructure`, `\Behavioral`, `\Structural` | collections, maps, sets, queues, stacks, heaps, trees and their behaviours |
| `Logging`, `\Behavioral`, `\Structural` | loggers, handlers, formatters, processors, levels, rotation |
| `Processor`, `\Attribute` | processors, pipelines, registry, builder, results, processor attributes |
| `Sanitizer`, `Serializer`, `Transformer`, `Validator` | single-purpose component contracts |

Some inherited types break Spec V4.0 rules and stay as they are until 3.0.0,
because fixing them would break implementers: one abstract class, two names,
24 getters without parameters and one `toArray()`. The conformance test names
each of them, and QD-V40-COMPLIANCE §5 lists them.

Until 2.16.1, `Logging\LoggerExtendedInterface` lived in
`LoggerExtended.php`, so Composer's PSR-4 autoloader could not load it.
2.17.0 names the file after the type, and the type loads until 3.0.0
renames it; type against `Logging\Logger` unless you need its three
methods.

## All contracts

93 types in 24 namespaces; the full signatures are in SPEC-001 §3.

| Namespace | Types | Since |
|---|---|---|
| `(root)` | `ImmutableValue` (≤ 2.8.6), `SerializableData` (2.11.0) | ≤ 2.8.6, 2.11.0 |
| `Async` | `Promise`, `PromiseFactory` | 2.16.0 |
| `Configuration` | `ConfigProvider`, `ValueProcessor` | 2.9.0 |
| `Context` | `ContextStorage` | 2.11.0 |
| `DI` | `BindableContainer` (2.11.0), `Compiler` (≤ 2.8.6), `Container` (≤ 2.8.6), `Definition` (≤ 2.8.6), `Provider` (≤ 2.8.6), `ServiceProvider` (2.11.0) | 2.11.0, ≤ 2.8.6 |
| `DataStructure` | `Deque`, `Heap`, `Map`, `Queue`, `Set`, `Stack`, `Tree` | ≤ 2.8.6 |
| `DataStructure\Behavioral` | `Comparable`, `Countable`, `Indexable`, `IterableCollection`, `Iterator`, `Modifiable`, `Searchable`, `Sortable` | ≤ 2.8.6 |
| `DataStructure\Structural` | `BPlusTreeCollection`, `Collection`, `Serializable` | ≤ 2.8.6 |
| `Environment` | `EnvironmentResolver` | 2.9.0 |
| `ErrorHandling` | `ErrorHandler`, `Incident` | 2.15.0 |
| `Exception` | `ClientSafe` (2.14.0), `Configuration`, `Conflict` (2.14.0), `ContainerFailure`, `DeadlineExceeded` (2.14.0), `ExceptionInterface`, `NotFound`, `PermissionDenied` (2.14.0), `Protocol`, `ResourceExhausted` (2.14.0), `Runtime`, `Unauthenticated` (2.14.0), `Validation` | 2.11.0, 2.14.0 |
| `Inspection` | `PropertyAttributeHandler`, `PropertyChangeApplier`, `PropertyInspector` | 2.12.0 |
| `Logging` | `LogFormatter`, `LogHandler`, `LogLevel`, `LogProcessor`, `LogRotator`, `Logger`, `LoggerExtendedInterface`, `LoggingManager` | ≤ 2.8.6 |
| `Logging\Behavioral` | `Configurable`, `Loggable`, `LoggerConfigurable` | ≤ 2.8.6 |
| `Logging\Structural` | `ContextAware`, `FormatterAware`, `HandlerAware`, `LoggerAware`, `ProcessorAware` | ≤ 2.8.6 |
| `Processor` | `ConfigurableProcessor`, `Pipeline`, `ProcessingResult`, `Processor`, `ProcessorBuilder`, `ProcessorRegistry`, `ProcessorValidator`, `ValidatableProcessor` | ≤ 2.8.6 |
| `Processor\Attribute` | `BaseProcessorAttribute`, `CustomizableMessageAttribute`, `ProcessableAttribute` | ≤ 2.8.6 |
| `Resilience` | `CallNotPermittedException` (2.9.0), `CallPermit` (2.10.0), `CircuitBreaker` (2.9.0), `ManualCircuitBreaker` (2.10.0), `RateLimitDecision` (2.10.0), `RateLimiter` (2.10.0), `RetryPolicy` (2.10.0) | 2.9.0, 2.10.0 |
| `Result` | `SanitizationResult`, `TransformationResult`, `ValidationError`, `ValidationResult` | 2.13.0 |
| `Sanitizer` | `Sanitizer` | ≤ 2.8.6 |
| `Security` | `Identity` | 2.11.0 |
| `Serializer` | `Serializer` | ≤ 2.8.6 |
| `Transformer` | `Transformer` | ≤ 2.8.6 |
| `Validator` | `Validator` | ≤ 2.8.6 |

## Limits

- Interfaces only: the package holds no implementation and no default
  behaviour. The components implement the contracts (see *Implemented by*
  in each section).
- Synchronous signatures everywhere but the `Async` namespace (ARFA 1.3 P2
  is not required at level 1); the promises live in kariricode/async, and
  `Async\Promise` is only the port its consumers compose through (ADR-013).
- No transport types: a rejection carries seconds, never an HTTP status
  (ARFA 1.3 P4); each edge maps the families to its own answers, as
  KaririCode Specification ADR-001 sets.
- The contracts inherited from 2.8.6 keep their deviations until 3.0.0
  ([ADR-002](docs/adr/ADR-002-release-2.9.0-on-the-2.x-line.md)):
  `BaseProcessorAttribute` has no `#[\Override]` and names the parameter of
  `getMessage()` `$processorName` where `CustomizableMessageAttribute`
  names it `$validatorName`.
- `LoggerExtendedInterface`, the last capability contract with the
  `Interface` suffix, is deprecated in 2.17.0 and renamed `ExtendedLogger`
  in 3.0.0 (Specification 4.8.0, E-088;
  [ADR-014](docs/adr/ADR-014-the-rename-of-the-suffixed-logger.md)). Its
  file is named after it since 2.17.0, so PSR-4 loads it until then.
- The four DI contracts deprecated in 2.11.0 (`Container`, `Definition`,
  `Compiler`, `Provider`) are removed in 3.0.0
  ([ADR-005](docs/adr/ADR-005-shared-cross-cutting-contracts.md)).

## Architecture

```text
src/<Namespace>/<Type>.php          one interface per file, PSR-4
tests/Unit/                         minimal implementations of each new interface
tests/Unit/Inherited/<namespace>/   the tests inherited from 2.8.6, frozen
tests/Conformance/                  ARFA 1.3 and the rules of §29.2, §30 and §31
tests/Conformance/Compatibility/    the API snapshots and the comparison test
docs/adr/  docs/spec/  docs/quality/
```

- The package depends on PHP only; every other package depends on it, never
  the reverse.
- The API snapshots (`tests/Conformance/Compatibility/fixtures/2.8.6.json`
  to `2.16.1.json`) were captured by Reflection before the next release
  changed anything; `dump-api.php` regenerates them.
- Inherited source and tests are frozen: PHP CS Fixer skips them, and the
  three Psalm issues they still raise are suppressed by file in `psalm.xml`,
  each with its reason; there is no static analysis baseline (ADR-009).
  2.17.0 renamed the inherited tests in the style of §19.8 (`#[Test]`, a
  behaviour, no `test` prefix) and left what they assert unchanged.

- Supply chain (ADR-006, ADR-008): KaririCode Devkit installs the toolchain
  pinned in `devkit.php` and runs the root configs; `kcode sbom` writes
  a CycloneDX 1.5 SBOM; `.github/workflows/ci.yml` runs every gate with
  actions pinned by commit SHA and kcode pinned by SHA-256.

## Ecosystem

```text
 implemented by                     contract                  consumed by
 circuit-breaker 4.0.0 ───────────▶ CircuitBreaker      ◀─── dataflow, observability, processor-pipeline
                                    ManualCircuitBreaker ◀── processor-pipeline, dataflow (async stages), async
 rate-limiter 4.0.0 ──────────────▶ RateLimiter         ◀─── processor-pipeline, observability, dataflow, authenticator
 async-helper (planned adapter) ──▶ RetryPolicy         ◀─── processor-pipeline, queue; dataflow, observability
 authenticator ───────────────────▶ Security\Identity   ◀─── authorization, router, graphql, grpc, websocket, sse
 runtime, observability ──────────▶ Context\ContextStorage ◀─ observability, tenancy, authenticator
 every component ─────────────────▶ Exception\*         ◀─── exception (classification), every protocol edge, runtime
 error-handling (next minor) ─────▶ ErrorHandling\*     ◀─── runtime (installs it, reports each failed request)
 async (next minor) ──────────────▶ Async\*             ◀─── framework (the pipeline of ARFA's Algorithm 2)
 dependency-injection ────────────▶ DI\BindableContainer ◀── every component's ServiceProvider
 dotenv, configurator ────────────▶ Environment         ◀─── configurator (interpolation)
 components, configurator ────────▶ Configuration       ◀─── configurator (builder, value chain)
 configurator (ConfigurationProcessor) ─▶ Processor     ◀─── processor-pipeline (registry)
 property-inspector 3.0 (planned) ─▶ Inspection\PropertyInspector,
                                    Inspection\PropertyChangeApplier ◀─ sanitizer, transformer, serializer, validator
 the processors' handlers ────────▶ Inspection\PropertyAttributeHandler ◀─ property-inspector
 validator, sanitizer, transformer (next minors) ─▶ Result\*   ◀─ dataflow (bridges), framework (Preparation)
```

Cache and events between packages go through PSR-16 and PSR-14, not
through this package (ADR-001).

On Packagist, checked 2026-09-30, the latest tagged version of each
`kariricode/*` package that requires the contract asks for `^2.0` to `^2.8`:
data-structure `^2.0`, configurator and logging `^2.6`, validator `^2.7`,
processor-pipeline and property-inspector `^2.8`. 2.11.0 and 2.12.0 satisfy
all of them on PHP 8.4. Migration of the consumers: SPEC-001 §8.

## Conformance

This revision declares KaririCode Specification 4.8.1, ARFA 1.3 level 1 and ASVS 5.0 level 1 (`composer.json`, `extra.kariricode`). The current candidate quality record is [QD-V4103-COMPLIANCE](docs/quality/QD-V4103-COMPLIANCE.md); the records of earlier versions stay in [docs/quality](docs/quality).

| Standard | Declared in `composer.json` |
|---|---|
| KaririCode Specification | 4.8.1 |
| ARFA | 1.3, level 1 |
| OWASP ASVS | 5.0, level 1 |

### ARFA 1.3 compliance

Conformance level 1 (`extra.kariricode.arfa` in `composer.json`).

| Principle | In this package |
|---|---|
| P1 Immutable State Transformation | contracts declare no mutable state; properties are read-only (`{ get; }`); `PropertyChangeApplier` returns a copy instead of writing in place |
| P2 Reactive Flow Composition | not required at level 1; contracts are synchronous, except the promise port `Async\Promise` for level-2 consumers (ADR-013); the promises live in kariricode/async |
| P3 Adaptive Context Awareness | not required at level 1; `CallNotPermittedException` lets callers choose their fallback |
| P4 Protocol Agnosticism | no transport types: a rejection carries seconds, not an HTTP status |
| P5 Continuous Observability | belongs to implementations (the breaker publishes PSR-14 events); interfaces emit nothing |

The Spec V4.0 rules checked by `tests/Conformance/ArfaConformanceTest`:
interfaces only, no `Interface`/`Manager`/`Helper`/`Util` names, no getters
without parameters, no `toArray()`/`jsonSerialize()`, one type per file named
after it, typed constants, no hooks in readonly types (E-013), no authorship
tags in docblocks, no runtime dependency, ARFA and ASVS levels declared;
documentation criteria C1–C5 and executable fenced examples with assertions
for every public type (Specification §17);
synchronous signatures for the ports added since 2.10.0; exception families as markers without
members under one root; deprecations that name their removal; exactly one
tier on every type (Spec 4.5.0 §32.3); no static analysis baseline. Since
Specification 4.8.0 they also check that no name contradicts its
declaration (§18, E-089), that the suffixed logger is deprecated for its
rename (E-088), and, in `tests/Conformance/TestNamesTest`, that every test
carries `#[Test]` and no `test` prefix (§19.8). The package declares no
exception class, so the shape of §8.4 has nothing to check here.

### Metrics

Measured in [CI run 49105544662](https://github.com/KaririCode-PHP/contract/actions/runs/49105544662)
on 2026-12-12, with PHP 8.4.28, KaririCode Devkit 1.8.0 and the locked
toolchain, on the source of 2.15.0.

| Metric | Value |
|---|---|
| Types | 93 (92 interfaces, 1 inherited abstract class), 24 namespaces |
| Public methods | 181 (138 from 2.8.6, 9 from 2.9.0, 10 from 2.10.0, 15 from 2.11.0, 3 from 2.12.0, 1 from 2.14.0, 2 from 2.15.0, 3 from 2.16.0); interface properties: 19 |
| Lines in `src/` (`wc -l`) | 3,855 (84 new in 2.15.0) |
| Runtime dependencies | 0 |
| Tests | 357 tests, 4,214 assertions, all passing; PHPUnit fails on notices and deprecations |
| Mutation (Infection) | covered-code MSI 100%, mutation code coverage 100% |
| PHPStan (level max) | 0 errors, no baseline |
| Psalm (error level 1) | 0 errors, no baseline, over the whole `src/`; three issues of inherited code suppressed by file in `psalm.xml`, each with its reason (ADR-002) |
| Algorithmic cost (`kcode perf:audit`) | 93 files, 0 findings, empty baseline |
| Examples (`kcode docs:examples:run`) | 21: 16 run and pass, 5 illustrative |
| Specification (`kcode spec:check`) | 8 passed, 0 warnings, 0 failed |
| Known vulnerabilities | none in the locked toolchain (`composer security`); secret scan: 0 findings |
| SBOM | CycloneDX 1.5: 0 runtime, 112 toolchain components (`composer sbom`) |
| Line coverage | not reported |

## Compatibility

Every one of the 93 types is `@api`: within 2.x, a release does not remove
or rename a type, a method, a property or a constant, does not change a
signature in a way that breaks a caller or an implementer, and does not add
a method to an interface (Spec 4.5.0 §32.3). `BackwardCompatibilityTest`
checks the API against the Reflection snapshots of 2.8.6, 2.9.0, 2.10.0,
2.11.0, 2.12.3, 2.13.0, 2.14.1, 2.15.0 and 2.16.1. A deprecation names its replacement and the major release that
removes it: the four DI contracts (2.11.0) and `LoggerExtendedInterface`
(2.17.0) go in 3.0.0. Not covered: docblock prose and the inherited deviations listed
under [Limits](#limits). [ADR-009](docs/adr/ADR-009-compatibility-promise.md)
records the promise.

## Development

The package has no QA tool in `require-dev`. [KaririCode Devkit](https://github.com/KaririCode-PHP/devkit) (`kcode`) installs the tools pinned in `devkit.php` into `.kcode/` (git-ignored) and runs this repository's own configs (`'root_configs' => true`).

Install `kcode` 1.14.0 once (PHP 8.4+), only when the release's checksum matches:

```bash
curl -fsSLo kcode.phar https://github.com/KaririCode-PHP/devkit/releases/download/v1.14.0/kcode.phar
curl -fsSLo kcode.phar.sha256 https://github.com/KaririCode-PHP/devkit/releases/download/v1.14.0/kcode.phar.sha256
sha256sum -c kcode.phar.sha256 && sudo install -m 0755 kcode.phar /usr/local/bin/kcode
```

From the repository root:

```bash
composer install            # no runtime dependencies
kcode init                  # install the pinned toolchain into .kcode/
composer check              # style, PHPStan max, Psalm 1, all suites
kcode spec:check            # the configuration KaririCode Specification 4.8.1 asks for
kcode docs:examples:run     # every PHP example of the README and docs/
composer security           # known vulnerabilities in the toolchain
composer sbom               # CycloneDX 1.5 SBOM
```

## Documentation

- [SPEC-001: kariricode/contract 2.17.1](docs/spec/SPEC-001-contract.md)
- [Architecture decision records](docs/adr) (14)
- [QD-V4103 — 2.17.3 candidate and current admission evidence](docs/quality/QD-V4103-COMPLIANCE.md)
- [QD-V480 Compliance — kariricode/contract 2.17.1, Specification 4.8.1](docs/quality/QD-V480-COMPLIANCE.md)
- [QD-V480 Compliance — kariricode/contract 2.16.1, Specification 4.8.1](docs/quality/QD-V480-COMPLIANCE.md)
- [QD-V460 Compliance — kariricode/contract 2.16.1, Specification 4.6.0](docs/quality/QD-V460-COMPLIANCE.md)
- [QD-V450 Compliance — kariricode/contract 2.12.3](docs/quality/QD-V450-COMPLIANCE.md)
- [QD-V40 Compliance — kariricode/contract 2.12.0](docs/quality/QD-V40-COMPLIANCE.md)
- [kariricode/contract — Documentation](docs/README.md)

## Security

Report a vulnerability privately through
[GitHub security advisories](https://github.com/KaririCode-PHP/contract/security/advisories/new);
please do not open a public issue.

## Contributing

Questions and bug reports go to
[GitHub issues](https://github.com/KaririCode-PHP/contract/issues); pull
requests must pass `composer check`.

## Changelog

See [CHANGELOG.md](CHANGELOG.md).

## License

[MIT](https://github.com/KaririCode-PHP/devkit/blob/main/LICENSE) © Walmir Silva / KaririCode Framework
