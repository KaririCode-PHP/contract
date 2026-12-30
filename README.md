# KaririCode Contract

[![CI](https://github.com/KaririCode-PHP/contract/actions/workflows/ci.yml/badge.svg)](https://github.com/KaririCode-PHP/contract/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/kariricode/contract)](https://packagist.org/packages/kariricode/contract)
[![PHP](https://img.shields.io/badge/PHP-%5E8.4-777BB4)](composer.json)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)
[![ARFA](https://img.shields.io/badge/ARFA-1.3%20level%201-blue)](#conformance)
[![ASVS](https://img.shields.io/badge/ASVS-5.0%20level%201-blue)](SECURITY.md)
[![Spec](https://img.shields.io/badge/Spec-4.12.0-blue)](https://github.com/KaririCode-PHP/specification/releases/tag/v4.12.0)

The interfaces shared by KaririCode components, so they depend on contracts instead of on each other.

An order service that needs a circuit breaker, a request quota or the current
user should not have to depend on the package that provides them. This
package holds the interfaces for those needs. Your code types against the
interface; the implementation is injected, and another package or a test fake
can replace it.

With it you can write an application service or a library that is independent
of its infrastructure, publish an implementation that KaririCode components
accept, give one failure its answer in HTTP and in gRPC, or ship a component
that registers its own services in a container. It needs no framework, no
running service and no other Composer package: only PHP.

## Contents

- [Overview](#overview)
- [Features](#features)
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

When one component depends on another only to use one of its capabilities,
their release cycles are coupled and, sooner or later, the dependencies form
a cycle. Here one package implements a contract, others type against it, and
neither depends on the other.

| You want to | Type against | See |
|---|---|---|
| Stop calling a service that is failing, respect a quota, or decide if a failed call runs again | `Resilience` | [Resilience](#resilience) |
| Read an environment variable without global state, or declare the configuration a component needs | `Environment`, `Configuration` | [Environment and configuration](#environment-and-configuration) |
| Throw one exception and let each protocol answer it correctly | `Exception` | [Failures](#failures) |
| Know who is calling and for which tenant, anywhere in the request | `Security`, `Context` | [Cross-cutting contracts](#cross-cutting-contracts) |
| Register a component's services in the application's container | `DI` | [Cross-cutting contracts](#cross-cutting-contracts) |
| Build a sanitizer, a validator or a mapper driven by the attributes of an object | `Inspection`, `Result` | [Property inspection](#property-inspection), [Results](#results) |
| Report a failure once and quote its correlation ID to the caller | `ErrorHandling` | [Error handling](#error-handling) |
| Compose asynchronous work without choosing an event loop | `Async` | [Promises](#promises) |

The boundaries:

- **Contracts only.** Behaviour comes from an implementation that you install
  or write; [Ecosystem](#ecosystem) names the KaririCode ones. The single
  class is `BaseProcessorAttribute`, an abstract base inherited from 2.8.6.
- **PHP-FIG first.** Where a PSR covers the need (cache, events, logging,
  container, clock), KaririCode packages use the PSR, not a contract of their
  own ([ADR-001](docs/adr/ADR-001-scope-and-promotion.md)).
- **A second real consumer first.** An interface enters when a second package
  uses it, with a decision record of its own (ADR-001).
- **The application's work.** Wiring an implementation to each interface,
  choosing quotas and thresholds, and mapping failures to responses stay
  outside; [kariricode/exception](https://github.com/KaririCode-PHP/exception)
  offers base classes and one classification for the failure families.

## Features

**Calls and limits**

- **[Circuit breaker](#resilience).** Two protocols: `execute()` wraps a
  callable, and the manual one hands out a permit that the caller settles, for
  a call that does not fit in a callable.
- **[Rate limiter](#resilience).** Quota per key, with a cost per call. A
  denial is a value with the seconds to wait, not an exception; `peek()` asks
  without consuming.
- **[Retry policy](#resilience).** Decides whether to retry and how long to
  wait; the caller owns the loop and the sleep.
- **[Promises](#promises).** `then()` with the semantics of Promises/A+, and a
  factory of settled promises. The only asynchronous port; all the others are
  synchronous.

**Application and request**

- **[Environment](#environment).** Variables read from one snapshot, so your
  code does not touch `$_ENV`, `$_SERVER` or `getenv()`.
- **[Configuration](#configuration).** A component declares its namespace,
  defaults and schema; a chain of processors transforms values while they load.
- **[Service providers](#cross-cutting-contracts).** Bind first, resolve
  after: `register()` and `boot()` against a small container interface whose
  lookups have the signatures of PSR-11.
- **[Identity and request context](#cross-cutting-contracts).** The
  authenticated principal with roles, scopes and claims, and one typed slot
  per kind of context, cleared when the request ends.

**Failures**

- **[Exception families](#failures).** Eleven meanings under one root, from
  rejected input to an exhausted quota, without an HTTP status or an exit
  code. An exception can carry a separate text that is safe for the caller.
- **[Error-handling port](#error-handling).** Installs the last net of the
  process and gives each reported failure a correlation ID.

**Data objects**

- **[Property inspection](#property-inspection).** Reads the attributes of an
  object and writes changes to a copy, so readonly objects work.
- **[Results](#results).** The sanitized data, the validation outcome with
  every error by field and code, and the transformed data, as read-only values.
- **[Markers](#cross-cutting-contracts).** `SerializableData` says that the
  public readonly properties of an object are its JSON form; `ImmutableValue`
  says that the object never changes.

**Contracts inherited from 2.8.6**

- **[Collections](#inherited-contracts).** Maps, sets, queues, deques, stacks,
  heaps and trees, with their ordering, search and iteration behaviours.
- **[Processing](#inherited-contracts).** Processors, pipelines, a registry
  and attribute metadata, and one general contract each for a sanitizer, a
  validator, a transformer and a serializer.
- **[Logging](#inherited-contracts).** Loggers, handlers, formatters,
  processors and rotation. For a new logger, type against PSR-3, as the
  KaririCode packages do.
- **[Container model](#inherited-contracts).** The container, definition,
  provider and compiler of 2.x, deprecated in favour of the service providers
  above.

[All contracts](#all-contracts) lists every type with the version that added
it.

## Requirements

- PHP ^8.4

## Installation

```bash
composer require kariricode/contract:^2.17
```

PHP 8.4 is the minimum since 2.9.0, because interfaces declare properties.
Projects on PHP 8.3 keep resolving 2.8.x within the same `^2.x`
constraint.

## Usage

Type against the contract; the implementation is injected. Save this example
as `example.php` in the Composer project and run
`php -d auto_prepend_file=vendor/autoload.php -d zend.assertions=1 example.php`.
It prints nothing when both assertions hold. The implementation in it is a
test fake; [kariricode/circuit-breaker](https://github.com/KaririCode-PHP/circuit-breaker)
is a real one.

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
| `Resilience\ManualCircuitBreaker` (2.10.0) | extends `CircuitBreaker`; `tryAcquirePermit(): ?CallPermit`, `acquirePermit(): CallPermit`, `recordSuccess(CallPermit)`, `recordFailure(CallPermit, Throwable)`, `releasePermit(CallPermit)` | `kariricode/circuit-breaker` |
| `Resilience\CallPermit` (2.10.0) | none: opaque proof of one admitted call | circuit-breaker's `Core\CallPermit` |
| `Resilience\RateLimiter` (2.10.0) | `attempt(string $key, int $cost = 1)`, `peek(string $key)`, `reset(string $key)` | `kariricode/rate-limiter` 4.0.0 |
| `Resilience\RateLimitDecision` (2.10.0) | get-only `bool $allowed`, `int $limit`, `int $remaining`, `int $retryAfter`, `int $resetAfter` | rate-limiter's `RateLimitResult` |
| `Resilience\RetryPolicy` (2.10.0) | `shouldRetry(Throwable $error, int $attempt): bool`, `delayMilliseconds(Throwable $error, int $attempt): int` | `kariricode/async-primitives` (`BackoffRetryPolicy`), and policies of observability and orm for their own calls |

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
- Implemented by validator, sanitizer and transformer; read by dataflow's
  bridges and by the framework (SPEC-001 §8.7).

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
- Components implement the families in their own exceptions;
  kariricode/exception classifies them for every protocol edge
  (SPEC-001 §8.8).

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
- Implemented by kariricode/error-handling. kariricode/runtime takes the
  port and reports each failed request through it (SPEC-001 §8.9).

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
- Implemented by kariricode/async. The flow of kariricode/framework
  composes through it (SPEC-001 §8.10).

## Inherited contracts

The 54 types of 2.8.6 and those added in 2.9.0, 2.10.0 and 2.11.0 keep
their names, namespaces and signatures. `tests/Conformance/Compatibility` compares them
with Reflection snapshots of the 2.8.6 dist, of the 2.9.0 and 2.10.0
releases and of the 2.11.0 commit; any difference in an earlier type fails. A type may gain a supertype only when
the supertype brings no member (`CallNotPermittedException` gained
`Exception\Runtime` that way). Since 2.11.0, `DI\Provider`,
`DI\Container`, `DI\Definition` and `DI\Compiler` are deprecated, for
removal in 3.0.0. Since 2.17.0, `Logging\LoggerExtendedInterface` is
deprecated too, and since 2.18.0 four collection getters are.
[Upgrade to Contract 3.0](#upgrade-to-contract-30) says what takes their
place.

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
removes it.

### Upgrade to Contract 3.0

3.0.0 removes or renames the contracts below. In 2.18.0 each of them still
works as before.

| In 2.x | In 3.0.0 |
|---|---|
| `Collection::getItems()` | `items()` |
| `BPlusTreeCollection::getMinimum()` and `getMaximum()` | `minimum()` and `maximum()` |
| `BPlusTreeCollection::getOrder()` | the read-only property `$order` |
| `DI\Provider` | `DI\ServiceProvider` ([ADR-005](docs/adr/ADR-005-shared-cross-cutting-contracts.md)) |
| `DI\Container` | `DI\BindableContainer` in a provider, PSR-11 to resolve a service (ADR-005) |
| `DI\Definition` and `DI\Compiler` | nothing: they are internal to the container (ADR-005) |
| the 16 types of `Logging` | PSR-3, and the types of kariricode/logging for its extension points ([ADR-015](docs/adr/ADR-015-retire-legacy-logging-contracts.md)) |
| the three types of `Processor\Attribute`, `Processor\ProcessingResult` and `Processor\ValidatableProcessor` | the attributes of each component and the [result contracts](#results) ([ADR-016](docs/adr/ADR-016-retire-inherited-processor-abstractions.md)) |

ADR-015 and ADR-016 name what to use instead of each type.

1. Search your code for the names of the table. Psalm, and PHPStan with
   `phpstan/phpstan-deprecation-rules`, report calls to the collection
   getters, and uses of the DI contracts and of `LoggerExtendedInterface`.
   They do not report a class that implements `Collection`, nor the other
   types, which carry no `@deprecated` tag.
2. A class that implements `Collection` or `BPlusTreeCollection` gets the new
   names in the same change that moves it to 3.0.
3. Keep `^2.17` in your `composer.json` until every KaririCode package you
   install accepts 3.0. Composer refuses the combination before that.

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

- No implementation and no default behaviour: installing this package alone
  limits, retries or logs nothing. The components implement the contracts (see *Implemented by*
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
  `Interface` suffix, is deprecated in 2.17.0 and removed in 3.0.0
  ([ADR-015](docs/adr/ADR-015-retire-legacy-logging-contracts.md)). Its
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
 implemented by                                contract                    used by
 circuit-breaker ─────────────────────────────▶ CircuitBreaker         ◀── dataflow, event-dispatcher, observability, service-client
                                                ManualCircuitBreaker   ◀── async, processor-pipeline
 rate-limiter ────────────────────────────────▶ RateLimiter            ◀── authenticator, dataflow, event-dispatcher, observability,
                                                                           processor-pipeline, queue, service-client
 async-primitives, observability, orm ────────▶ RetryPolicy            ◀── dataflow, processor-pipeline
 authenticator ───────────────────────────────▶ Security\Identity      ◀── authorization
 observability, orm, queue, tenancy ──────────▶ Context\ContextStorage ◀── authenticator
 every component ─────────────────────────────▶ Exception\*            ◀── exception (classification), the protocol edges
 error-handling ──────────────────────────────▶ ErrorHandling\*        ◀── runtime
 async ───────────────────────────────────────▶ Async\*                ◀── framework
 dependency-injection, framework ─────────────▶ DI\BindableContainer   ◀── every component's ServiceProvider
 configurator, dotenv ────────────────────────▶ Environment            ◀── framework, runtime
 configurator (values), components (defaults) ▶ Configuration          ◀── configurator
 property-inspector ──────────────────────────▶ PropertyInspector,
                                                PropertyChangeApplier  ◀── mapper, normalizer, sanitizer, serializer, transformer;
                                                                           validator (inspection only)
 validator, sanitizer, transformer ───────────▶ Result\*               ◀── dataflow, framework
 configurator, sanitizer, transformer,
 validator ───────────────────────────────────▶ Processor              ◀── processor-pipeline
 data-structure ──────────────────────────────▶ DataStructure
```

Cache and events between packages go through PSR-16 and PSR-14, not
through this package (ADR-001).

A component requires `^2.x` with the minor release that added the newest
contract it uses, so one installed version of this package serves all of them.

## Conformance

This revision declares KaririCode Specification 4.12.0, ARFA 1.3 level 1 and ASVS 5.0 level 1 (`composer.json`, `extra.kariricode`). Its quality record is [QD-V4120-COMPLIANCE](docs/quality/QD-V4120-COMPLIANCE.md).

| Standard | Declared in `composer.json` |
|---|---|
| KaririCode Specification | 4.12.0 |
| ARFA | 1.3, level 1 |
| OWASP ASVS | [5.0, level 1](SECURITY.md#asvs-50-and-verification) |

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
tier on every type (Spec 4.12.0 §32.3); no static analysis baseline. Since
Specification 4.8.0 they also check that no name contradicts its
declaration (§18, E-089), that the suffixed logger is deprecated and names
its removal (E-088, E-102), and, in `tests/Conformance/TestNamesTest`, that every test
carries `#[Test]` and no `test` prefix (§19.8). The package declares no
exception class, so the shape of §8.4 has nothing to check here.

The measured results of each check are in the newest record of [docs/quality](docs/quality), [QD-V4120-COMPLIANCE](docs/quality/QD-V4120-COMPLIANCE.md).

## Compatibility

Every one of the 93 types is `@api`: within 2.x, a release does not remove
or rename a type, a method, a property or a constant, does not change a
signature in a way that breaks a caller or an implementer, and does not add
a method to an interface (Spec 4.12.0 §32.3). `BackwardCompatibilityTest`
checks the API against the Reflection snapshots of 2.8.6, 2.9.0, 2.10.0,
2.11.0, 2.12.3, 2.13.0, 2.14.1, 2.15.0 and 2.16.1. A deprecation names its replacement and the major release that
removes it: the four DI contracts (2.11.0), `LoggerExtendedInterface`
(2.17.0) and four collection getters (2.18.0) go in 3.0.0. There is one
exception. 3.0.0 also removes 20 inherited types that carry no deprecation
tag, listed in ADR-015 and ADR-016. Specification §32.4 (E-102) allows this
once, for these types only. Not covered: docblock prose and the inherited deviations listed
under [Limits](#limits). [ADR-009](docs/adr/ADR-009-compatibility-promise.md)
records the promise.

## Development

The package has no QA tool in `require-dev`. [KaririCode Devkit](https://github.com/KaririCode-PHP/devkit) (`kcode`) installs the tools pinned in `devkit.php` into `.kcode/` (git-ignored) and runs this repository's own configs (`'root_configs' => true`).

`kcode` is the release that [`.github/workflows/ci.yml`](.github/workflows/ci.yml) pins by version and SHA-256 (`KCODE_VERSION` and `KCODE_SHA256`). Download `kcode.phar` from that [release](https://github.com/KaririCode-PHP/devkit/releases), check its SHA-256 against the pinned one and put it on your `PATH` as `kcode`, once.

From the repository root:

```bash
composer install            # no runtime dependencies
kcode init                  # install the pinned toolchain into .kcode/
composer check              # style, PHPStan max, Psalm 1, all suites
kcode spec:check            # the configuration KaririCode Specification 4.12.0 asks for
kcode docs:examples:run     # every PHP example of the README and docs/
composer security           # known vulnerabilities in the toolchain
composer sbom               # CycloneDX 1.5 SBOM
```

## Documentation

- [SPEC-001: kariricode/contract 2.18.0](docs/spec/SPEC-001-contract.md)
- [Architecture decision records](docs/adr) (16)
- [QD-V4120-COMPLIANCE](docs/quality/QD-V4120-COMPLIANCE.md): quality record of 2.18.0
- [QD-V4110-COMPLIANCE](docs/quality/QD-V4110-COMPLIANCE.md): quality record of 2.17.4
- [QD-V4103-COMPLIANCE](docs/quality/QD-V4103-COMPLIANCE.md): quality record of 2.17.3
- [QD-V480 Compliance — kariricode/contract 2.17.1, Specification 4.8.1](docs/quality/QD-V480-COMPLIANCE.md)
- [QD-V460 Compliance — kariricode/contract 2.16.1, Specification 4.6.0](docs/quality/QD-V460-COMPLIANCE.md)
- [QD-V450 Compliance — kariricode/contract 2.12.3](docs/quality/QD-V450-COMPLIANCE.md)
- [QD-V40 Compliance — kariricode/contract 2.12.0](docs/quality/QD-V40-COMPLIANCE.md)
- [kariricode/contract — Documentation](docs/README.md)

## Security

Report a vulnerability privately, as [SECURITY.md](SECURITY.md) describes, through
[GitHub security advisories](https://github.com/KaririCode-PHP/contract/security/advisories/new);
please do not open a public issue.

## Contributing

Questions and bug reports go to
[GitHub issues](https://github.com/KaririCode-PHP/contract/issues); pull
requests must pass `composer check`.

## Changelog

See [CHANGELOG.md](CHANGELOG.md).

## License

[MIT](LICENSE) © Walmir Silva / KaririCode Framework
