# SPEC-001: kariricode/contract 2.18.0

| Field | Value |
|---|---|
| Status | Accepted; the measured results of each release are in `docs/quality/` |
| Date | 2026-09-30 |
| Component | kariricode/contract 2.18.0 |
| Authors | Walmir Silva <walmir.silva@kariricode.org> |
| Standards | ARFA 1.3 (level 1); KaririCode Specification 4.12.0 (the rules of §10 began as the Code Quality Directive V4.0) |
| Error codes | none: the package declares interfaces and throws nothing |
| PHP | ^8.4 |
| Base | 2.8.6 Packagist dist, reference `35935418be93009a1ce389460e6fbf87353f0dd7`; 2.9.0 release tarball, SHA-256 `86b11923ea913650a8c4a3e877be4c734057ace9b40d0e434ba985f1b2946217`; 2.10.0 release tarball, SHA-256 `7197a54377da3aaee7d3c0f82f01ff0686e312cf08a8bd099ac6d9c39bc6cbb4`; 2.11.0 commit `62dea5b1b093720292596fface927dac92d7a2ea` on main; 2.12.3 signed tag, commit `14b1de474fdb6767243cc6c6d02d76269f862d6c`; 2.13.0 tag, commit `ed1bd0f6f24398b6c46a6c59874d3197841065ee`; 2.14.1 tag, commit `2a473c478216598bbae328216ed0ba63363ab80b`; 2.15.0 tag, commit `494b36681b69c23092b20a3032b50c0b8c694bbf`; 2.16.1 tag, commit `021b13589816d1875a963b749d2b0559704b9015` |

## 1. Scope

`kariricode/contract` holds the interfaces that KaririCode packages share,
so that one package implements a contract and others type against it
without depending on each other (ADR-001). 2.9.0 added five interfaces to
the 2.8.6 package (ADR-002, ADR-003); 2.10.0 adds five resilience ports
(ADR-004); 2.10.1 changed documentation and tests only; 2.11.0 adds the
cross-cutting contracts of ADR-005 and the supply chain of ADR-006; 2.12.0
adds the property inspection contracts of ADR-007; 2.13.0 adds the result
contracts of ADR-010; 2.14.0 adds the failure families of ADR-011, the
vocabulary of KaririCode Specification ADR-001 (protocol-agnostic error
model); 2.15.0 adds the error-handling port of ADR-012, the process-level
net of that ADR's decision 6; 2.16.0 adds the promise port of ADR-013;
2.17.0 declares Specification 4.8.0, deprecates `LoggerExtendedInterface`
(ADR-014) and adds no type; 2.17.1 declares Specification 4.8.1, which
changes no rule; 2.17.2 to 2.17.4 change documentation, tests and tooling
only; 2.18.0 declares Specification 4.12.0, deprecates four collection
getters and records what 3.0.0 removes (ADR-015, ADR-016). No type of an
earlier release lost or changed a member; `CallNotPermittedException`
gained the member-free supertype `Exception\Runtime` (§4).

## 2. API Added Since 2.8.6

### 2.1 In 2.9.0

```php
namespace KaririCode\Contract\Resilience;

interface CircuitBreaker
{
    /** @template T @param callable(): T $operation @return T @throws CallNotPermittedException */
    public function execute(callable $operation): mixed;

    public function isOpen(): bool;
}

interface CallNotPermittedException extends \Throwable
{
    public ?int $retryAfterSeconds { get; }
}

namespace KaririCode\Contract\Environment;

interface EnvironmentResolver
{
    public function get(string $name): ?string;

    public function has(string $name): bool;
}

namespace KaririCode\Contract\Configuration;

interface ValueProcessor
{
    public function supports(mixed $value): bool;

    /** @throws \RuntimeException when the value cannot be processed */
    public function process(mixed $value): mixed;
}

interface ConfigProvider
{
    public function namespace(): string;

    /** @return array<string, mixed> */
    public function defaults(): array;

    /** @return array<string, string> */
    public function schema(): array;
}
```

| Member | Semantics | Verified by |
|---|---|---|
| `CircuitBreaker::execute()` | runs the operation only when admitted and returns its result unchanged; an exception of the operation is rethrown unchanged; a rejected call throws `CallNotPermittedException` without running the operation | `CircuitBreakerTest` (3 tests) |
| `CircuitBreaker::isOpen()` | advisory, no side effect; remote-backed implementations may perform I/O | `CircuitBreakerTest::isOpenHasNoSideEffect` |
| `CallNotPermittedException::$retryAfterSeconds` | whole seconds until a retry may be admitted; null when unknown; read-only | `CallNotPermittedExceptionTest` |
| `EnvironmentResolver::get()` | the value, or null when this resolver does not define the name; one snapshot per request | `EnvironmentResolverTest` |
| `EnvironmentResolver::has()` | true exactly when `get()` is not null; an empty string is defined | `EnvironmentResolverTest::hasIsTrueExactlyWhenGetIsNotNull` |
| `ValueProcessor::supports()` | called before `process()`; decides whether the value concerns the processor | `ValueProcessorTest` |
| `ValueProcessor::process()` | called only after `supports()` returned true; returning the input unchanged is valid; throws `RuntimeException` when the value cannot be processed | `ValueProcessorTest` |
| `ConfigProvider::namespace()` | one top-level key (`cache` gives `cache.driver`) | `ConfigProviderTest` |
| `ConfigProvider::defaults()`, `schema()` | keyed relative to the namespace; defaults are the lowest configuration layer, below files, environment overlays and overrides | `ConfigProviderTest` |

Processors form a chain applied in registration order to every scalar value
after parsing and before validation; a later processor sees the output of
an earlier one (`ValueProcessorTest::aChainAppliesEachSupportingProcessorInOrder`).

### 2.2 In 2.10.0 (ADR-004)

```php
namespace KaririCode\Contract\Resilience;

interface RateLimiter
{
    public function attempt(string $key, int $cost = 1): RateLimitDecision;

    public function peek(string $key): RateLimitDecision;

    /** @throws \RuntimeException when the state store cannot be reached */
    public function reset(string $key): void;
}

interface RateLimitDecision
{
    public bool $allowed { get; }
    public int $limit { get; }
    public int $remaining { get; }
    public int $retryAfter { get; }
    public int $resetAfter { get; }
}

interface CallPermit {}

interface ManualCircuitBreaker extends CircuitBreaker
{
    public function tryAcquirePermit(): ?CallPermit;

    /** @throws CallNotPermittedException when the call is not admitted */
    public function acquirePermit(): CallPermit;

    public function recordSuccess(CallPermit $permit): void;

    public function recordFailure(CallPermit $permit, \Throwable $error): void;

    public function releasePermit(CallPermit $permit): void;
}

interface RetryPolicy
{
    public function shouldRetry(\Throwable $error, int $attempt): bool;

    public function delayMilliseconds(\Throwable $error, int $attempt): int;
}
```

| Member | Semantics | Verified by |
|---|---|---|
| `RateLimiter::attempt()` | consumes `$cost` units when allowed, nothing when denied; a denial is a value; `$cost` must be between 1 and the limiter's capacity, other costs are rejected with an exception | `RateLimiterTest` |
| `RateLimiter::peek()` | answers for one unit, consumes nothing | `peekAnswersForOneUnitWithoutConsuming` |
| `RateLimiter::reset()` | restores the key's full quota; throws when the store is unreachable | `resetRestoresTheFullQuota` |
| `RateLimitDecision` | `0 ≤ remaining ≤ limit`; `retryAfter` is 0 when allowed and ≥ 1 when denied; whole seconds, rounded up | `aDenialConsumesNothingAndSaysWhenToRetry`, `aReadonlyClassSatisfiesTheDecisionWithoutHooks` |
| `ManualCircuitBreaker::tryAcquirePermit()` | a permit, or null when the call is not admitted (open, half-open trials in use, state unknown under fail-closed); never throws for a rejection | `tryAcquirePermitReturnsNullInsteadOfThrowingWhenOpen` |
| `ManualCircuitBreaker::acquirePermit()` | a permit, or `CallNotPermittedException` carrying `retryAfterSeconds` | `acquirePermitReportsTheRejectionWithItsDelay` |
| `recordSuccess()`, `recordFailure()` | settle the permit once, on the breaker that issued it; the breaker decides whether an error counts, so ignored errors never open the circuit; the implementation measures the duration from the permit | `theBreakerDecidesWhichFailuresCount`, `aPermitSettlesExactlyOnce`, `aPermitIsSettledOnlyByTheBreakerThatIssuedIt` |
| `releasePermit()` | the admitted call did not run: nothing is recorded, a half-open trial slot is freed | `aReleasedPermitRecordsNothing` |
| `RetryPolicy::shouldRetry()` | `$attempt` is the number of calls already made, all failed (1 after the first failure); the policy classifies the error | `attemptCountsTheCallsAlreadyMade`, `thePolicyClassifiesTheError` |
| `RetryPolicy::delayMilliseconds()` | asked only after `shouldRetry()` returned true; milliseconds, ≥ 0; may honour a wait the error carries; jitter expected | `delaysStayInsideTheFullJitterEnvelope`, `theDelayHonoursTheWaitAnErrorCarries` |

Units: the limiter's waits (`retryAfter`, `resetAfter`) and the breaker's
hint (`retryAfterSeconds`) are whole seconds; retry delays are milliseconds.

### 2.3 In 2.11.0 (ADR-005)

```php
namespace KaririCode\Contract\Exception;
interface ExceptionInterface extends \Throwable {}
interface Validation extends ExceptionInterface {}       // also NotFound, Configuration,
                                                         // Protocol, ContainerFailure, Runtime
namespace KaririCode\Contract\DI;
interface BindableContainer
{
    public function get(string $id): mixed;
    public function has(string $id): bool;
    public function bind(string $abstract, callable|string|null $concrete, bool $singleton = false): void;
    public function instance(string $abstract, mixed $value): void;
}
interface ServiceProvider
{
    public function register(BindableContainer $container): void;
    public function boot(): void;
}

namespace KaririCode\Contract\Security;
interface Identity
{
    public string $subject { get; }
    public array $roles { get; }      // list<string>
    public array $scopes { get; }     // list<string>
    public array $claims { get; }     // array<string, mixed>
    public function hasRole(string $role): bool;
    public function hasScope(string $scope): bool;
    public function hasAnyRole(string ...$roles): bool;
    public function hasAllScopes(string ...$scopes): bool;
    public function claim(string $key, mixed $default = null): mixed;
    public function isAnonymous(): bool;
}

namespace KaririCode\Contract\Context;
interface ContextStorage
{
    public function store(string $type, object $value): void;  // @template T, class-string<T>, T
    public function find(string $type): ?object;                // @return T|null
    public function clear(): void;
}

namespace KaririCode\Contract;
interface SerializableData {}
```

| Member | Semantics | Verified by |
|---|---|---|
| exception families | markers without members under `ExceptionInterface`; an ecosystem exception implements exactly one; the edge maps them to 422, 404, 400, 500 or 503 | `ExceptionFamiliesTest` |
| `CallNotPermittedException` | a `Runtime` fault that keeps `retryAfterSeconds` | `anOpenCircuitIsARuntimeFaultThatKeepsItsDelay` |
| `ServiceProvider` | every provider registers before any boots; `register()` binds and never resolves | `everyProviderRegistersBeforeAnyBoots` |
| `BindableContainer` | singletons built once; `null` builds the abstract; unknown id → `NotFound`; failing factory → `ContainerFailure` | `ServiceProviderTest` |
| `Identity` | checks only read; `hasAllScopes()` without arguments is true; a present null claim is not replaced by the default; anonymous is an `Identity` with nothing granted | `IdentityTest` |
| `ContextStorage` | slots keyed by the named type; empty slot reads null; `store()` replaces; `clear()` empties; one context per fiber | `ContextStorageTest` |
| `SerializableData` | public readonly properties are the JSON form, nested included; a pure enum breaks the precondition | `SerializableDataTest` |

### 2.4 In 2.12.0 (ADR-007)

```php
namespace KaririCode\Contract\Inspection;
interface PropertyInspector
{
    public function inspect(object $object, string $attributeClass, PropertyAttributeHandler $handler): void;  // class-string
}
interface PropertyAttributeHandler
{
    public function handleAttribute(string $propertyName, object $attribute, mixed $value): void;
}
interface PropertyChangeApplier
{
    public function applyChanges(object $object, array $changes): object;  // @template T: T in, T out
}
```

| Member | Semantics | Verified by |
|---|---|---|
| `inspect()` | one `handleAttribute()` per attribute that is an instance of `$attributeClass` (subclasses and implementers included), in declaration order per property; own properties of any visibility plus inherited public and protected ones, never a parent's private property nor a static one; the value read during the call | `everyMatchingAttributeReachesTheHandlerInDeclarationOrder`, `anInterfaceMatchesEveryAttributeThatImplementsIt`, `inheritedProtectedPropertiesAreInspectedButAParentsPrivateOnesAreNot`, `staticPropertiesAreNotInspected`, `theHandlerReceivesTheValueHeldDuringTheCall` |
| `inspect()` failures | never writes to the object; an uninitialized annotated property or an attribute that cannot be built is a `Runtime` fault raised before the handler runs; the handler's own exception, and a get hook's, reaches the caller unchanged | `inspectingNeverWritesToTheObject`, `anUninitializedAnnotatedPropertyIsARuntimeFault`, `anAttributeThatCannotBeInstantiatedIsARuntimeFaultRaisedBeforeTheHandlerRuns`, `anExceptionFromTheHandlerKeepsItsFamily`, `anExceptionFromAGetHookPropagatesUnchanged` |
| `applyChanges()` | a new instance, also for no change; the original untouched, readonly included; unchanged state copied as stored and set hooks not run, each storage slot once (a redeclared property is one slot, a parent's private property its own); changes assigned, so set hooks run, an inherited protected property included; uninitialized stays uninitialized | `theCopyHoldsTheChangesAndTheReadonlyOriginalIsUntouched`, `anInheritedProtectedPropertyCanBeChanged`, `unchangedStateIsCopiedIncludingAParentsPrivateProperties`, `aPropertyRedeclaredByASubclassIsWrittenOnce`, `aParentsPrivatePropertyNamedLikeAChildPropertyIsItsOwnSlot`, `aChangeRunsTheSetHookAndACopiedValueDoesNot`, `anUninitializedPropertyStaysUninitializedUnlessChanged`, `anEmptyChangeSetStillYieldsANewEqualInstance` |
| `applyChanges()` failures | an unknown, static or parent's private name, a value of the wrong type, or an object reflection cannot instantiate (an enum) is a `Runtime` fault; a set hook's exception reaches the caller unchanged | `anUnknownPropertyIsARuntimeFault`, `aStaticPropertyCannotBeChanged`, `aParentsPrivatePropertyCannotBeNamed`, `aValueOfTheWrongTypeIsARuntimeFault`, `anEnumCannotBeCopied`, `anExceptionFromASetHookPropagatesUnchanged` |
| together | inspect, process, apply: a readonly DPO comes back sanitized as a new instance | `aReadonlyDpoIsSanitizedByInspectingThenApplyingACopy` |

### 2.5 In 2.13.0 (ADR-010)

```php
namespace KaririCode\Contract\Result;
interface ValidationResult
{
    public bool $isValid { get; }
    public array $errors { get; }        // list<ValidationError>
}
interface ValidationError
{
    public string $field { get; }
    public string $code { get; }
    public string $message { get; }
}
interface SanitizationResult
{
    public array $sanitized { get; }     // array<array-key, mixed>
}
interface TransformationResult
{
    public array $transformed { get; }   // array<array-key, mixed>
}
```

| Member | Semantics | Verified by |
|---|---|---|
| `ValidationResult` | `$isValid` is true exactly when `$errors` is empty; `$errors` keeps the order in which the rules ran; a pass that found nothing is a valid result, never null | `aPassThatFoundNothingIsValidAndHasNoErrors`, `everyBrokenRuleIsKeptInTheOrderTheRulesRan` |
| `ValidationResult` implementations | an immutable result (properties set once in the constructor, `merge()` returning a new result) and a collector (list written only from inside, `$isValid` derived by a get hook) both satisfy it, and one consumer reads both the same way | `aConsumerTypedAgainstTheContractReadsEitherImplementation`, `anImmutableResultCombinesIntoANewOneAndLeavesBothSidesAlone`, `aCollectorDerivesTheFlagWithAHookAndAloneWritesItsList`, `aReadonlyClassSatisfiesThePropertiesWithoutHooks` |
| no mutator | the contracts declare properties only; building a result stays with the implementation | `theContractsDeclareNoMutator` |
| `ValidationError` | the field as the caller named it (a dotted path for nested data), a stable code, a plain-text message that never repeats the rejected value; immutable | `anErrorNamesTheFieldTheCodeAndTheMessage`, `anErrorCannotBeChanged`, `ValidationErrorTest::aReadonlyClassSatisfiesThePropertiesWithoutHooks` |
| `SanitizationResult`, `TransformationResult` | the same keys as the input; a field without rules keeps its value; one get-only property each, no method | `sanitizingKeepsTheShapeAndTheFieldsWithoutRules`, `transformingKeepsTheShapeAndTheFieldsWithoutRules`, `aReadonlyClassSatisfiesEachDataPropertyWithoutHooks` |
| together (ARFA 1.3, Algorithm 3) | sanitize, validate, and transform and construct only when nothing was rejected | `theFourPhasesComposeThroughTheContracts`, `rejectedInputIsNeitherTransformedNorConstructed` |

### 2.6 In 2.14.0 (ADR-011)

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
interface ClientSafe extends ExceptionInterface
{
    public function clientMessage(): string;
}
```

| Member | Semantics | Verified by |
|---|---|---|
| families | an ecosystem exception belongs to exactly one of eight families; `Unauthenticated` and `PermissionDenied` are roots, markers without members | `anEcosystemExceptionBelongsToExactlyOneFamily`, `theExceptionFamiliesAreMemberFreeMarkersUnderOneRoot` |
| subfamilies of `Runtime` | `Conflict`, `ResourceExhausted` and `DeadlineExceeded` extend `Runtime` directly, so a `catch (Runtime)` still catches them; only `ResourceExhausted` adds a member | `theSubfamiliesAreRuntimeFaultsThatACatchOfRuntimeStillCatches`, `theSubfamiliesOfRuntimeExtendItDirectlyAndAddAtMostTheirDelay` |
| `ResourceExhausted::$retryAfterSeconds` | whole seconds, at least 1 when known, null when unknown; read-only; a readonly property satisfies it | `anExhaustedQuotaKeepsItsDelayOrSaysItIsUnknown` |
| one answer per protocol | an HTTP edge and a gRPC edge that know only the families give each failure the answer of Specification ADR-001 | `anEdgeMapsEachFamilyWithoutKnowingTheComponent`, `aSecondProtocolMapsTheSameFailureOnItsOwn` |
| `ClientSafe::clientMessage()` | the same text on every call, apart from the message for logs; shown in place of the generic text except for `Runtime` itself, `Configuration` and `ContainerFailure`; names no family | `aClientSafeExceptionKeepsTheTextForTheCallerApartFromTheLogMessage`, `aClientSafeTextReplacesTheGenericOneOnlyWhereTheModelAllowsIt`, `clientSafeAddsTheCallersTextAndNamesNoFamily` |

### 2.7 In 2.15.0 (ADR-012)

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

| Member | Semantics | Verified by |
|---|---|---|
| `ErrorHandler::install()` | takes over PHP's error and exception handlers and the shutdown check; after the first call it does nothing | `installingAgainDoesNothing` |
| `ErrorHandler::report()` | reports a failure the caller answered itself, once however often it arrives, and returns the same incident each time; answers nothing and does not throw | `aFailureIsReportedOnceHoweverOftenItArrives`, `eachFailureGetsItsOwnIncident` |
| `Incident::$correlationId` | 1 to 128 letters, digits, dots, underscores and hyphens, safe to show and to log: the caller's request or trace ID when that was safe, a new one otherwise; read-only, and a readonly property satisfies it | `aReadonlyClassSatisfiesTheIncidentWithoutHooks`, `anEdgeQuotesTheCorrelationIdKnowingOnlyThePort` |

`uninstall()` and `handle()` stay on the implementation: the owner of the
process installs the net once, and an edge that answers a failure itself
reports it; no consumer hands a failure over to be answered (ADR-012).

### 2.8 In 2.16.0 (ADR-013)

```php
namespace KaririCode\Contract\Async;
interface Promise
{
    public function then(?callable $onFulfilled = null, ?callable $onRejected = null): Promise;
}
interface PromiseFactory
{
    public function resolved(mixed $value): Promise;
    public function rejected(\Throwable $reason): Promise;
}
```

| Member | Semantics | Verified by |
|---|---|---|
| `Promise::then()` | chains a promise settled by the handler that runs: with its return value, adopted when it is a promise, or with the Throwable it throws; a missing handler passes the value or the error on; a handler runs once, after the promise settles and never before `then()` returns | `aHandlerRunsAfterThenReturnsNeverBefore`, `aPromiseReturnedByAHandlerIsAdopted`, `anErrorPropagatesUntilARejectionHandlerRecoversIt` |
| settling | a promise settles once; a later attempt changes nothing | `aPromiseSettlesOnce` |
| `PromiseFactory::resolved()`, `rejected()` | a promise of a value, adopting one it is given, and a rejected one: the first link of a chain | `theFactoryStartsAChainFromAValueOrAPromise`, `algorithmTwoComposesAPipelineOfPromises` |

`catch()`, `finally()` and waiting stay on the implementation: a consumer
of the port composes, and the owner of the event loop runs it (ADR-013).

## 3. Inventory

93 types in 24 namespaces: 92 interfaces and one inherited abstract class.
181 public methods (138 from 2.8.6, 9 from 2.9.0, 10 from 2.10.0, 15 from
2.11.0, 3 from 2.12.0, 1 from 2.14.0, 2 from 2.15.0, 3 from 2.16.0) and nineteen interface
properties (one from 2.9.0, five from 2.10.0, four from 2.11.0, seven from
2.13.0, one from 2.14.0, one from 2.15.0).

### 3.1 Namespaces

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

### 3.2 Types and members

Generated by Reflection from `src/`; `Extends` lists direct parents only.

**`(root)`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `ImmutableValue` | ≤ 2.8.6 | interface | — | — (marker) |
| `SerializableData` | 2.11.0 | interface | — | — (marker) |

**`Configuration`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `ConfigProvider` | 2.9.0 | interface | — | `namespace(): string`<br>`defaults(): array`<br>`schema(): array` |
| `ValueProcessor` | 2.9.0 | interface | — | `supports(mixed $value): bool`<br>`process(mixed $value): mixed` |

**`Context`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `ContextStorage` | 2.11.0 | interface | — | `store(string $type, object $value): void`<br>`find(string $type): ?object`<br>`clear(): void` |

**`DI`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `BindableContainer` | 2.11.0 | interface | — | `get(string $id): mixed`<br>`has(string $id): bool`<br>`bind(string $abstract, callable|string|null $concrete, bool $singleton = false): void`<br>`instance(string $abstract, mixed $value): void` |
| `Compiler` | ≤ 2.8.6 | interface | — | `compile(DI\Container $container): DI\Container`<br>`writeToFile(string $path): void`<br>`loadFromFile(string $path): DI\Container` |
| `Container` | ≤ 2.8.6 | interface | — | `set(string $id, callable $service): void`<br>`get(string $id): mixed`<br>`has(string $id): bool`<br>`resolve(string $abstract): object`<br>`bind(string $abstract, mixed $concrete, array $parameters = []): void`<br>`singleton(string $abstract, mixed $concrete, array $parameters = []): void`<br>`factory(string $abstract, mixed $concrete, array $parameters = []): void`<br>`tag(string $tag, array $abstracts): void`<br>`tagged(string $tag): array`<br>`call(callable|string $callback, array $parameters = []): mixed`<br>`extend(string $abstract, Closure $extender): void`<br>`alias(string $abstract, string $alias): void` |
| `Definition` | ≤ 2.8.6 | interface | — | `getConcrete(): mixed`<br>`getParameters(): array`<br>`getTags(): array`<br>`isSingleton(): bool`<br>`isFactory(): bool` |
| `Provider` | ≤ 2.8.6 | interface | — | `register(DI\Container $container): void`<br>`boot(DI\Container $container): void` |
| `ServiceProvider` | 2.11.0 | interface | — | `register(DI\BindableContainer $container): void`<br>`boot(): void` |

**`DataStructure`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `Deque` | ≤ 2.8.6 | interface | `DataStructure\Queue` | `addFirst(mixed $element): void`<br>`removeLast(): mixed`<br>`peekLast(): mixed` |
| `Heap` | ≤ 2.8.6 | interface | — | `add(mixed $element): void`<br>`insert(int $index, mixed $element): void`<br>`poll(): mixed`<br>`remove(mixed $element): bool`<br>`peek(): mixed` |
| `Map` | ≤ 2.8.6 | interface | `DataStructure\Behavioral\Countable`, `DataStructure\Behavioral\IterableCollection` | `put(mixed $key, mixed $value): void`<br>`get(mixed $key): mixed`<br>`remove(mixed $key): bool`<br>`containsKey(mixed $key): bool`<br>`keys(): array`<br>`values(): array`<br>`clear(): void` |
| `Queue` | ≤ 2.8.6 | interface | `DataStructure\Behavioral\Modifiable` | `enqueue(mixed $element): void`<br>`dequeue(): mixed`<br>`peek(): mixed` |
| `Set` | ≤ 2.8.6 | interface | `DataStructure\Behavioral\Modifiable`, `DataStructure\Behavioral\Searchable`, `\Traversable` | `union(DataStructure\Set $other): DataStructure\Set`<br>`intersection(DataStructure\Set $other): DataStructure\Set`<br>`difference(DataStructure\Set $other): DataStructure\Set` |
| `Stack` | ≤ 2.8.6 | interface | — | `push(mixed $element): void`<br>`pop(): mixed`<br>`peek(): mixed` |
| `Tree` | ≤ 2.8.6 | interface | `DataStructure\Behavioral\Modifiable`, `DataStructure\Behavioral\Searchable` | `insert(int $index, mixed $value): void` |

**`DataStructure\Behavioral`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `Comparable` | ≤ 2.8.6 | interface | — | `compareTo(mixed $other): int` |
| `Countable` | ≤ 2.8.6 | interface | — | `size(): int` |
| `Indexable` | ≤ 2.8.6 | interface | — | `get(mixed $index): mixed`<br>`set(mixed $index, mixed $element): void` |
| `IterableCollection` | ≤ 2.8.6 | interface | `\Traversable` | `getIterator(): Iterator` |
| `Iterator` | ≤ 2.8.6 | interface | — | `next(): mixed`<br>`hasNext(): bool` |
| `Modifiable` | ≤ 2.8.6 | interface | — | `add(mixed $element): void`<br>`remove(mixed $element): bool`<br>`clear(): void` |
| `Searchable` | ≤ 2.8.6 | interface | — | `contains(mixed $element): bool`<br>`find(mixed $element): mixed` |
| `Sortable` | ≤ 2.8.6 | interface | — | `sort(): void` |

**`DataStructure\Structural`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `BPlusTreeCollection` | ≤ 2.8.6 | interface | `DataStructure\Behavioral\Sortable`, `DataStructure\Structural\Collection`, `DataStructure\Tree` | `getOrder(): int`<br>`rangeSearch(mixed $start, mixed $end): array`<br>`getMinimum(): mixed`<br>`getMaximum(): mixed`<br>`balance(): void` |
| `Collection` | ≤ 2.8.6 | interface | `DataStructure\Behavioral\Countable`, `DataStructure\Behavioral\Indexable`, `DataStructure\Behavioral\Modifiable`, `DataStructure\Behavioral\Searchable` | `addAll(DataStructure\Structural\Collection $collection): void`<br>`getItems(): array` |
| `Serializable` | ≤ 2.8.6 | interface | — | `serialize(): mixed`<br>`deserialize(mixed $data): void` |

**`Environment`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `EnvironmentResolver` | 2.9.0 | interface | — | `get(string $name): ?string`<br>`has(string $name): bool` |

**`Async`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `Promise` | 2.16.0 | interface | — | `then(?callable $onFulfilled = null, ?callable $onRejected = null): Promise` |
| `PromiseFactory` | 2.16.0 | interface | — | `resolved(mixed $value): Promise`<br>`rejected(Throwable $reason): Promise` |

**`ErrorHandling`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `ErrorHandler` | 2.15.0 | interface | — | `install(): void`<br>`report(Throwable $error): Incident` |
| `Incident` | 2.15.0 | interface | — | `string $correlationId { get; }` |

**`Exception`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `ClientSafe` | 2.14.0 | interface | `Exception\ExceptionInterface` | `clientMessage(): string` |
| `Configuration` | 2.11.0 | interface | `Exception\ExceptionInterface` | — (marker) |
| `Conflict` | 2.14.0 | interface | `Exception\Runtime` | — (marker) |
| `ContainerFailure` | 2.11.0 | interface | `Exception\ExceptionInterface` | — (marker) |
| `DeadlineExceeded` | 2.14.0 | interface | `Exception\Runtime` | — (marker) |
| `ExceptionInterface` | 2.11.0 | interface | `\Throwable` | — (marker) |
| `NotFound` | 2.11.0 | interface | `Exception\ExceptionInterface` | — (marker) |
| `PermissionDenied` | 2.14.0 | interface | `Exception\ExceptionInterface` | — (marker) |
| `Protocol` | 2.11.0 | interface | `Exception\ExceptionInterface` | — (marker) |
| `ResourceExhausted` | 2.14.0 | interface | `Exception\Runtime` | `?int $retryAfterSeconds { get; }` |
| `Runtime` | 2.11.0 | interface | `Exception\ExceptionInterface` | — (marker) |
| `Unauthenticated` | 2.14.0 | interface | `Exception\ExceptionInterface` | — (marker) |
| `Validation` | 2.11.0 | interface | `Exception\ExceptionInterface` | — (marker) |

**`Inspection`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `PropertyAttributeHandler` | 2.12.0 | interface | — | `handleAttribute(string $propertyName, object $attribute, mixed $value): void` |
| `PropertyChangeApplier` | 2.12.0 | interface | — | `applyChanges(object $object, array $changes): object` |
| `PropertyInspector` | 2.12.0 | interface | — | `inspect(object $object, string $attributeClass, Inspection\PropertyAttributeHandler $handler): void` |

**`Logging`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `LogFormatter` | ≤ 2.8.6 | interface | — | `format(ImmutableValue $record): string`<br>`formatBatch(array $records): string` |
| `LogHandler` | ≤ 2.8.6 | interface | — | `handle(ImmutableValue $record): void`<br>`isHandling(ImmutableValue $record): bool` |
| `LogLevel` | ≤ 2.8.6 | interface | — | `getLevel(): string`<br>`getColor(): string`<br>`getValue(): int` |
| `LogProcessor` | ≤ 2.8.6 | interface | — | `process(ImmutableValue $record): ImmutableValue` |
| `LogRotator` | ≤ 2.8.6 | interface | — | `shouldRotate(string $filePath): bool`<br>`rotate(string $filename): void` |
| `Logger` | ≤ 2.8.6 | interface | `Logging\Behavioral\Loggable` | `getName(): string` |
| `LoggerExtendedInterface` | ≤ 2.8.6 | interface | `Logging\Logger` | `addHandler(Logging\Structural\HandlerAware $handler): self`<br>`addProcessor(Logging\Structural\ProcessorAware $processor): self`<br>`setFormatter(Logging\Structural\FormatterAware $formatter): self`<br>`getName(): string` |
| `LoggingManager` | ≤ 2.8.6 | interface | `Logging\Behavioral\Configurable`, `Logging\Behavioral\Loggable`, `Logging\Structural\ContextAware`, `Logging\Structural\FormatterAware`, `Logging\Structural\HandlerAware`, `Logging\Structural\ProcessorAware` | `getName(): string` |

**`Logging\Behavioral`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `Configurable` | ≤ 2.8.6 | interface | — | `getConfig(): ImmutableValue`<br>`setConfig(ImmutableValue $config): Logging\Behavioral\Configurable` |
| `Loggable` | ≤ 2.8.6 | interface | — | `log(Logging\LogLevel $level, Stringable|string $message, array $context = []): void`<br>`debug(Stringable|string $message, array $context = []): void`<br>`info(Stringable|string $message, array $context = []): void`<br>`notice(Stringable|string $message, array $context = []): void`<br>`warning(Stringable|string $message, array $context = []): void`<br>`error(Stringable|string $message, array $context = []): void`<br>`critical(Stringable|string $message, array $context = []): void`<br>`alert(Stringable|string $message, array $context = []): void`<br>`emergency(Stringable|string $message, array $context = []): void` |
| `LoggerConfigurable` | ≤ 2.8.6 | interface | — | `configure(array $config): void` |

**`Logging\Structural`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `ContextAware` | ≤ 2.8.6 | interface | — | `withContext(array $context): self`<br>`getContext(): array` |
| `FormatterAware` | ≤ 2.8.6 | interface | — | `setFormatter(ImmutableValue $formatter): Logging\Structural\FormatterAware`<br>`getFormatter(): ImmutableValue` |
| `HandlerAware` | ≤ 2.8.6 | interface | — | `addHandler(Logging\LogHandler $handler, ?Logging\LogLevel $level = null): Logging\Structural\HandlerAware`<br>`pushHandler(Logging\LogHandler $handler): Logging\Structural\HandlerAware`<br>`popHandler(): ?Logging\LogHandler`<br>`getHandlers(): array` |
| `LoggerAware` | ≤ 2.8.6 | interface | — | `setLogger(Logging\Logger $logger): void` |
| `ProcessorAware` | ≤ 2.8.6 | interface | — | `addProcessor(Logging\LogProcessor $processor): Logging\Structural\ProcessorAware`<br>`getProcessors(): array` |

**`Processor`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `ConfigurableProcessor` | ≤ 2.8.6 | interface | `Processor\Processor` | `configure(array $options): void` |
| `Pipeline` | ≤ 2.8.6 | interface | — | `addProcessor(Processor\Processor $processor): self`<br>`process(mixed $input): mixed` |
| `ProcessingResult` | ≤ 2.8.6 | interface | — | `addError(string $property, string $errorKey, string $message): void`<br>`setProcessedData(string $property, mixed $value): void`<br>`hasErrors(): bool`<br>`getErrors(): array`<br>`getProcessedData(): array`<br>`toArray(): array`<br>`clear(): void` |
| `Processor` | ≤ 2.8.6 | interface | — | `process(mixed $input): mixed` |
| `ProcessorBuilder` | ≤ 2.8.6 | interface | — | `build(string $context, string $name, array $processorConfig = []): Processor\Processor`<br>`buildPipeline(string $context, array $processorSpecs): Processor\Pipeline` |
| `ProcessorRegistry` | ≤ 2.8.6 | interface | — | `register(string $context, string $name, Processor\Processor $processor): self`<br>`get(string $context, string $name): Processor\Processor`<br>`getContextProcessors(string $context): DataStructure\Map` |
| `ProcessorValidator` | ≤ 2.8.6 | interface | — | `validate(Processor\Processor $processor, string $processorName, array $messages): ?array` |
| `ValidatableProcessor` | ≤ 2.8.6 | interface | `Processor\Processor` | `reset(): void`<br>`isValid(): bool`<br>`getErrorKey(): ?string` |

**`Processor\Attribute`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `BaseProcessorAttribute` | ≤ 2.8.6 | abstract class | `Processor\Attribute\CustomizableMessageAttribute`, `Processor\Attribute\ProcessableAttribute` | `__construct(array $processors, ?array $messages = null)`<br>`getProcessors(): array`<br>`getMessage(string $processorName): ?string` |
| `CustomizableMessageAttribute` | ≤ 2.8.6 | interface | — | `getMessage(string $validatorName): ?string` |
| `ProcessableAttribute` | ≤ 2.8.6 | interface | — | `getProcessors(): array` |

**`Resilience`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `CallNotPermittedException` | 2.9.0 | interface | `Exception\Runtime` | `?int $retryAfterSeconds { get; }` |
| `CallPermit` | 2.10.0 | interface | — | — (marker) |
| `CircuitBreaker` | 2.9.0 | interface | — | `execute(callable $operation): mixed`<br>`isOpen(): bool` |
| `ManualCircuitBreaker` | 2.10.0 | interface | `Resilience\CircuitBreaker` | `tryAcquirePermit(): ?Resilience\CallPermit`<br>`acquirePermit(): Resilience\CallPermit`<br>`recordSuccess(Resilience\CallPermit $permit): void`<br>`recordFailure(Resilience\CallPermit $permit, Throwable $error): void`<br>`releasePermit(Resilience\CallPermit $permit): void` |
| `RateLimitDecision` | 2.10.0 | interface | — | `bool $allowed { get; }`<br>`int $limit { get; }`<br>`int $remaining { get; }`<br>`int $retryAfter { get; }`<br>`int $resetAfter { get; }` |
| `RateLimiter` | 2.10.0 | interface | — | `attempt(string $key, int $cost = 1): Resilience\RateLimitDecision`<br>`peek(string $key): Resilience\RateLimitDecision`<br>`reset(string $key): void` |
| `RetryPolicy` | 2.10.0 | interface | — | `shouldRetry(Throwable $error, int $attempt): bool`<br>`delayMilliseconds(Throwable $error, int $attempt): int` |

**`Result`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `SanitizationResult` | 2.13.0 | interface | — | `array $sanitized { get; }` |
| `TransformationResult` | 2.13.0 | interface | — | `array $transformed { get; }` |
| `ValidationError` | 2.13.0 | interface | — | `string $field { get; }`<br>`string $code { get; }`<br>`string $message { get; }` |
| `ValidationResult` | 2.13.0 | interface | — | `bool $isValid { get; }`<br>`array $errors { get; }` |

**`Sanitizer`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `Sanitizer` | ≤ 2.8.6 | interface | — | `sanitize(mixed $input): mixed` |

**`Security`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `Identity` | 2.11.0 | interface | — | `string $subject { get; }`<br>`array $roles { get; }`<br>`array $scopes { get; }`<br>`array $claims { get; }`<br>`hasRole(string $role): bool`<br>`hasScope(string $scope): bool`<br>`hasAnyRole(string $roles): bool`<br>`hasAllScopes(string $scopes): bool`<br>`claim(string $key, mixed $default = null): mixed`<br>`isAnonymous(): bool` |

**`Serializer`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `Serializer` | ≤ 2.8.6 | interface | — | `serialize(mixed $input): string`<br>`deserialize(string $data): mixed` |

**`Transformer`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `Transformer` | ≤ 2.8.6 | interface | — | `transform(mixed $object): mixed` |

**`Validator`**

| Type | Since | Kind | Extends | Members |
|---|---|---|---|---|
| `Validator` | ≤ 2.8.6 | interface | — | `validate(mixed $input): mixed` |

## 4. Compatibility Promise

- **Base.** The 2.8.6 dist downloaded from Packagist (GitHub zipball of
  reference `35935418…`). Its `.gitattributes` export-ignores `tests/`, so
  the 2.8.6 tests come from the git tag `v2.8.6`, the same commit.
- **Snapshot.** `tests/Conformance/Compatibility/fixtures/2.8.6.json` was captured by
  `ApiSnapshot` with PHP 8.4.23 before any file changed: 54 types (53
  interfaces, 1 abstract class), 138 public and protected methods, no
  constants, no properties. Each record holds the kind, modifiers, parent,
  every interface the type satisfies, and its own constants, properties
  (type, hooks, asymmetric visibility, default) and methods (visibility,
  modifiers, return type, and each parameter's name, type, default,
  variadic, by-reference and promoted flags). Docblocks are not recorded.
- **2.9.0 snapshot.** `tests/Conformance/Compatibility/fixtures/2.9.0.json` was
  captured the same way from the 2.9.0 release tarball (SHA-256
  `86b11923…`) before 2.10.0 changed anything: 59 types.
- **2.10.0 snapshot.** `tests/Conformance/Compatibility/fixtures/2.10.0.json`, from the
  2.10.0 release tarball (SHA-256 `7197a543…`): 64 types.
- **2.11.0 snapshot.** `tests/Conformance/Compatibility/fixtures/2.11.0.json`, captured
  from commit `62dea5b…` on main before 2.12.0 changed anything (2.11.0 had
  no tag yet): 76 types.
- **2.12.3 snapshot.** `tests/Conformance/Compatibility/fixtures/2.12.3.json`, captured
  in CI run 49022287397 (PHP 8.4.28) from the `src/` of the signed tag
  `v2.12.3` (commit `14b1de4…`) before 2.13.0 changed anything: 79 types,
  SHA-256 of the file
  `c9e827f15f2f5f01ae3b7a90d7569f0408a7b39c7566b142e3a215fedbe63221`.
- **2.13.0 snapshot.** `tests/Conformance/Compatibility/fixtures/2.13.0.json`, captured
  in CI run 49033399425 (PHP 8.4.28) from the `src/` of the tag `v2.13.0`
  (commit `ed1bd0f…`) before 2.14.0 changed anything: 83 types, SHA-256 of
  the file `e8fcd548663a0c956c398eb81dddb1b76b04d95f68fd9292932c403b8a5f042d`.
- **2.14.1 snapshot.** `tests/Conformance/Compatibility/fixtures/2.14.1.json`, captured
  in CI run 49056129800 (PHP 8.4.28) from the `src/` of the tag `v2.14.1`
  (commit `2a473c4…`) before 2.15.0 changed anything: 89 types, SHA-256 of
  the file `81e7ccb9754efa10fd576d91334bd2ca8275a1bacbf86cc4c652cbe2cd09ccb3`.
- **2.15.0 snapshot.** `tests/Conformance/Compatibility/fixtures/2.15.0.json`, for the
  tag `v2.15.0` (commit `494b366…`): the 2.14.1 snapshot and the records of
  the two types 2.15.0 added, `ErrorHandling\ErrorHandler` and
  `ErrorHandling\Incident`, in the form `dump-api.php` writes, since 2.15.0
  changed nothing else. Every run compares them with the current source:
  91 types, SHA-256 of the file
  `a0d8fb8de2d0150e305e4adb33ea37c9b2cbdc3c15e82748419bb332ceffdce5`.
- **2.16.1 snapshot.** `tests/Conformance/Compatibility/fixtures/2.16.1.json`, captured
  on PHP 8.4.28 from the `src/` of the tag `v2.16.1` (commit `021b135…`)
  before 2.17.0 changed anything: 93 types, SHA-256 of the file
  `71cd7f26ca52535d61f65f3b229e099e42de6f30cdf71c20e04b179f6126a0ea`. It
  adds the two `Async` types of 2.16.0 to the comparison. 2.17.0 moves the
  file of `LoggerExtendedInterface`; the snapshots record files but compare
  only types.
- **Supertypes.** A type may gain a supertype only when the supertype
  brings no method or property the type did not already have
  (`aSupertypeMayBeAddedOnlyWhenItBringsNoMember`). `CallNotPermittedException`
  gained `Exception\Runtime` that way in 2.11.0.
- **Rule.** Every snapshot type must exist with an identical record. A
  removal, a change or an addition inside an inherited type fails, because a
  new method, parameter or parent interface breaks implementers. New types
  are the only additions allowed. `anyDifferenceInAnInheritedTypeIsReported`
  mutates a copy of the snapshot to prove that the comparison reports each
  kind of difference.
- **Docblock-only edit.** The inherited files lost only their `@author` (52)
  and `@license` (50) tags and the 54 blank docblock lines those left behind:
  156 lines removed, none added. With `T_DOC_COMMENT` tokens removed, the 54
  files are byte-identical to 2.8.6.
- **Regeneration.** `php tests/Conformance/Compatibility/dump-api.php <src> <version> <reference>`.

## 5. Naming and Accessors

- Contracts are named after their role, without the `Interface` suffix
  (ADR-003). The three Configurator ADR-007 contracts were renamed before their first
  publication and keep their method signatures exactly; no suffixed alias
  exists, because nothing can depend on a name never published.
- A parameterless accessor is an interface property `{ get; }`:
  `CallNotPermittedException::$retryAfterSeconds` (2.9.0) and the five
  properties of `RateLimitDecision` (2.10.0), the four of `Identity`
  (2.11.0), the seven of the `Result` contracts (2.13.0) and
  `ResourceExhausted::$retryAfterSeconds` (2.14.0). A `readonly`
  property satisfies them (§9).
- None of the Configurator ADR-007 contracts declares a `get*` method without
  parameters. `namespace()`, `defaults()` and `schema()` are parameterless
  named queries and keep the signatures every Configurator provider
  implements (ADR-003 §3). `ClientSafe::clientMessage()` (2.14.0) is one
  too, for the same reason: the authenticator and graphql already implement
  it as a method (ADR-011).

- `Exception\ExceptionInterface` keeps the suffix under E-035 (sanctioned
  root contract); the conformance test lists it as the only exception.
- A deprecation names the release that deprecates, its replacement and the
  release that removes. Since 2.18.0, `Collection::getItems()` is deprecated
  for `items()`, `BPlusTreeCollection::getMinimum()` and `getMaximum()` for
  `minimum()` and `maximum()`, and `getOrder()` for the read-only property
  `$order`; the new names arrive in 3.0.0. The four signatures stay in 2.x.
- Specification 4.8.0 holds this package to the rule without suffix too
  (E-088): `LoggerExtendedInterface` is deprecated in 2.17.0.
- 3.0.0 removes sixteen logging types (ADR-015) and five processor types
  (ADR-016), the 21 types that Specification §32.4 (E-102) names. In 2.x they
  keep their declarations, and `LoggerExtendedInterface` is the only one with
  a deprecation tag. Both ADRs name what to use instead of each type.
- No name contradicts its declaration (Specification 4.8.0 §18, E-089): the
  questions return `bool`, no `get`, `to` or `as` method returns `void`,
  and every `set` method returns `void` or the instance.

## 6. Package Rules

- Interfaces only, including marker interfaces (ADR-001).
- `require` holds `php: ^8.4` and nothing else; interface properties need
  PHP 8.4 (ADR-002).
- Nothing asynchronous outside `Async`: no promise, future or event-loop
  type in the signature of any other port (ARFA 1.3 level 1). `Async`
  holds the promise port of the Reactive level, which no other port names
  (ADR-013).
- Cache and events between packages go through PSR-16 and PSR-14, not
  through this package.
- A new interface needs a second real consumer and its own ADR.

## 7. Test Suites

| Suite | Directory | Result (local) | What it proves |
|---|---|---|---|
| `inherited` | `tests/Unit/Inherited/DI`, `DataStructure`, `Logging`, `Processor`, `Sanitizer`, `Serializer`, `Transformer`, `Validator` | 160 tests, 393 assertions | the 2.8.6 tests run on PHPUnit 11.5 with what they assert unchanged; 2.17.0 named them by behaviour, with `#[Test]` (Specification 4.8.0 §19.8) |
| `unit` | `tests/Unit` | 101 tests, 3,452 assertions | a minimal implementation of each contract added since 2.9.0 behaves as §2 states; most assertions come from sampling retry delays |
| `compatibility` | `tests/Conformance/Compatibility` | 10 tests, 56 assertions | every 2.8.6, 2.9.0, 2.10.0 and 2.11.0 type keeps its API; a supertype may be added only when it brings no member; the comparison detects differences |
| `conformance` | `tests/Conformance` | 16 tests, 100 assertions | the rules of §10 over the whole `src/` tree; for the types added since 2.10.0, documentation criteria C1–C5 and synchronous signatures outside `Async`; exception markers; DI deprecations; ARFA and ASVS levels (G4) |

The per-suite figures are those of 2.12.0, measured locally. 2.13.0 adds 15
unit tests (`tests/Unit/Result`) and the two compatibility cases of the
2.12.3 snapshot; 2.14.0 adds the cases of the new families to
`ExceptionFamiliesTest`, two conformance tests and the two compatibility
cases of the 2.13.0 snapshot; 2.15.0 adds `tests/Unit/ErrorHandling` and the
two compatibility cases of the 2.14.1 snapshot; 2.16.0 adds `tests/Unit/Async`
and the two compatibility cases of the 2.15.0 snapshot; 2.17.0 adds the
two cases of the 2.16.1 snapshot, two conformance tests (E-088, E-089) and
`TestNamesTest` (§19.8). The CI run of each pull request reports the
totals.

## 8. Consumer Migration

| Consumer | Constraint | Uses | Change |
|---|---|---|---|
| ProcessorPipeline | `^2.8` | `Processor\Processor`, `Processor\ConfigurableProcessor` | none |
| Configurator 4.2 | `^4.1` → `^2.9` | `Environment`, `Configuration`, `Processor` | constraint and imports |
| Dotenv (bridge of Configurator ADR-007) | `^4.1` → `^2.9` | `Environment` | constraint and imports |
| CircuitBreaker 4.0.0 | `^2.9` | `Resilience` (implements) | none; drop the path repository once 2.9.0 is tagged |
| DataFlow, Observability | `^2.9` when they adopt it | `Resilience` | type the bridges against `CircuitBreaker` instead of `object` + `method_exists()` |

### 8.1 ProcessorPipeline

Nothing changes. `^2.8` accepts 2.9.0, and on PHP 8.4 Composer installs it;
`Processor\Processor` and `Processor\ConfigurableProcessor` are unchanged.
Its circuit breaker integration can now type against
`Resilience\CircuitBreaker`, which needs `^2.9`.

### 8.2 Configurator and Dotenv

1. `composer.json`: `"kariricode/contract": "^2.9"` instead of `"^4.1"`.
2. Imports:

   | Before (never published) | 2.9.0 |
   |---|---|
   | `Contract\Environment\EnvironmentResolverInterface` | `Contract\Environment\EnvironmentResolver` |
   | `Contract\Configuration\ValueProcessorInterface` | `Contract\Configuration\ValueProcessor` |
   | `Contract\Configuration\ConfigProviderInterface` | `Contract\Configuration\ConfigProvider` |
   | `Contract\Processor\ProcessorInterface` | `Contract\Processor\Processor` |

3. Configurator's deprecated local aliases (`Configurator\Contract\EnvironmentResolver`,
   `ValueProcessor`, `ConfigProvider`) share short names with the contracts,
   so they import them with an alias, for example
   `use KaririCode\Contract\Environment\EnvironmentResolver as EcosystemEnvironmentResolver;`
   and `interface EnvironmentResolver extends EcosystemEnvironmentResolver {}`.
   Code implementing the local aliases keeps working.
4. `Integration\ConfigurationProcessor` implements `Processor\Processor`
   (`process(mixed $input): mixed`), so `ProcessorRegistry::register()`
   accepts it and the configuration runs inside a pipeline; the
   `ProcessorInterface` stub goes away.
5. Method bodies stay: every signature is identical.
6. Documentation: Configurator ADR-007 (version and names) and
   SPEC-CONFIGURATOR §2.1 and §12.3.
7. Until 2.9.0 is tagged, resolve it from a path repository:
   `"repositories": [{"type": "path", "url": "../contract"}]`.

### 8.3 CircuitBreaker

It already requires `^2.9`. Once 2.9.0 is tagged, remove the path repository
and the README note that asks to apply the patch; its
`kariricode-contract-resilience/` copy becomes redundant. The two files are
the literal copy (SHA-256 of `CircuitBreaker.php`
`1981562bad954f20516b02517b8bc56ea5514686a2d6dd748658cd28d76674d1`, of
`CallNotPermittedException.php`
`44dac7fdefc4996cff9a81f64e3a49c7e2de17859b7fc78e574df4ac5c92892e`).

### 8.4 Resilience ports (2.10.0)

This table is the migration plan written for 2.10.0. Where it names async-helper,
the package that implements `RetryPolicy` today is async-primitives
(`BackoffRetryPolicy`); observability and orm have their own implementation.

| Package | Today | With 2.10.0 | Change |
|---|---|---|---|
| circuit-breaker 4.0.0 | implements `CircuitBreaker`; manual permits only on `Core\CircuitBreaker` | implements `ManualCircuitBreaker` | add `tryAcquirePermit()` (null where `acquirePermit()` throws `CircuitOpenException`); add `releasePermit()` (frees a half-open trial of the same epoch, no-op otherwise); `Core\CallPermit implements Contract\Resilience\CallPermit`; type `recordSuccess()` / `recordFailure()` against the contract's `CallPermit`, keeping the 7130 check; require `^2.10`; drop `kariricode-contract-resilience/` |
| rate-limiter 4.0.0 | autoloads `KaririCode\Contract\Resilience\` from `contract-proposal/` | implements `RateLimiter` from the contract | delete `contract-proposal/` and its autoload entry; require `^2.10` (its README says `^2.9`, which lacks these types) |
| Observability | `CircuitBreakingExporter(?object)` + `execute()`; `RateLimitedLogger(?object)`; retry loop in `AsyncBatchExporter` | `?CircuitBreaker`, `?RateLimiter`, optional `RetryPolicy` | type the parameters; `->attempt($key)->allowed`; keep the built-in fallbacks for null; build the limiter with rate-limiter 4.0.0 (`TokenBucket(maxTokens, refillRate)` no longer exists); take the default `RetryPolicy` from async-helper instead of the own loop |
| DataFlow | `RateLimiterBridge(object)` + `method_exists('attempt')`, `isAllowed()` / `getRetryAfter()` or a bool; `CircuitBreakerBridge(object)`; `Resilience\RetryStrategy` | `RateLimiter`; `ManualCircuitBreaker` for asynchronous stages; `RetryPolicy` | read `$decision->allowed` and `$decision->retryAfter`; asynchronous stages use `acquirePermit()` and map `CallNotPermittedException` (7100–7102); replace `RetryStrategy`'s loop with a `RetryPolicy` (async-helper's adapter) |
| Authenticator | bridge `check($bucket, $max, $window)`, `recordFailure($bucket)` | `RateLimiter` | one limiter per policy, built with `Quota::of($max, $window)` (e.g. `SlidingWindowLog`); `check` → `peek($bucket)->allowed`; `recordFailure` → `attempt($bucket)`; optionally `reset($bucket)` on success |
| async-helper 4.0 | `Contract\BackoffStrategy`, `Contract\RetryStrategy`, `Retry\JitteredBackoff` (full jitter) | implements `RetryPolicy` | adapter that classifies the error and takes the delay from a `BackoffStrategy`; its own interfaces need a Spec V4.3.3 pass (parameterless getters, `@package` tags) |
| async 4.0 | `Integration\CircuitBreakerBridge(object $circuitBreaker, …)` returning a promise | `ManualCircuitBreaker` | acquire a permit, settle it when the promise settles; `releasePermit()` when the operation never starts |
| processor-pipeline | no resilience decorators | `ManualCircuitBreaker`, `RateLimiter`, `RetryPolicy` | decorators typed against the ports; `"kariricode/contract": "^2.10"` |

### 8.5 Cross-cutting contracts (2.11.0)

| Package | Change |
|---|---|
| every component | each exception implements one family (`Validation`, `NotFound`, `Configuration`, `Protocol`, `ContainerFailure`, `Runtime`); providers import `ServiceProvider` and `BindableContainer` from `KaririCode\Contract\DI` instead of `KaririCode\Framework\Contract` and drop their test stubs |
| framework | the kernel consumes `Contract\DI\ServiceProvider`; keep the old names as aliases for one minor release |
| dependency-injection | `Container` implements `BindableContainer` and PSR-11; its exceptions implement `NotFound` or `ContainerFailure` and the PSR-11 exception interfaces |
| authenticator | `Identity` and `AnonymousIdentity` implement `Contract\Security\Identity`; the authenticated identity is stored in `ContextStorage` |
| authorization | drop the `require` on kariricode/authenticator; type against `Contract\Security\Identity` |
| router, graphql, grpc, websocket, sse | guards and resolvers type against `Contract\Security\Identity` |
| runtime | one `ContextStorage` per driver (memory under PHP-FPM, coroutine context under Swoole, fiber map); `clear()` when a request ends; the error handler maps the exception families |
| observability | trace context in `ContextStorage`; its own `ContextStorage` becomes an adapter or goes away (its static implementation breaks Spec §12) |
| tenancy | the current `TenantContext` in `ContextStorage` instead of the mutable `TenantRegistry` |
| circuit-breaker | nothing to do: `CircuitOpenException` becomes a `Runtime` through `CallNotPermittedException` |

### 8.6 Property inspection (2.12.0)

| Package | Today | With 2.12.0 | Change |
|---|---|---|---|
| property-inspector 3.0.0 | `Contract\AttributeAnalyzer`, `PropertyInspector`, `PropertyAttributeHandler`, `PropertyChangeApplier` of its own; in-place writes | implements `Inspection\PropertyInspector` and `Inspection\PropertyChangeApplier` | `inspect()` takes the attribute class and builds its `AttributeAnalyzer` internally; stop wrapping handler exceptions; copy-on-write applier (its ADR-006); failures implement `Exception\Runtime`; require `^2.12`; its 2.x line keeps the old interfaces |
| sanitizer, transformer, serializer | require property-inspector `^2.0`; the handler implements both 2.x interfaces; `new AttributeAnalyzer(X::class)`; writes through `Utility\PropertyAccessor` | the handler implements `Inspection\PropertyAttributeHandler` only; inspector and applier injected as contracts | replace the `require` with kariricode/contract `^2.12`; `handleAttribute(): void` and drop the three getters; read the handler through its own properties; `$clean = $applier->applyChanges($dto, $processed)` and return the copy instead of updating the caller's object |
| validator | property-inspector `^1.0`; reads `getProcessingResultErrors()` | handler as above | report errors through the validator's own result |
| normalizer, mapper | not published | type against the contracts when they read attributes from objects | none until then |

### 8.7 Results (2.13.0)

| Package | Today | With 2.13.0 | Change |
|---|---|---|---|
| validator 3.1.0 | `Result\ValidationResult` (`final readonly`, `$errors`, `isValid()`), `Result\ValidationError` (`$field`, `$errorCode`, `$message`, `$parameters`) | implements `Result\ValidationResult` and `Result\ValidationError` | add `public bool $isValid`, set in the constructor (E-042), and `public string $code` beside `$errorCode`; deprecate `isValid()` and `$errorCode` for the next major; require `^2.13` |
| sanitizer 2.1.0 | `Result\SanitizationResult` with `$sanitized` | implements `Result\SanitizationResult` | `implements` only; require `^2.13` |
| transformer 3.1.0 | `Result\TransformationResult` with `$transformed` | implements `Result\TransformationResult` | `implements` only; require `^2.13` |
| dataflow 6.0.0 | `ValidatorBridge`, `SanitizerBridge`, `TransformerBridge` take `object` and read candidate names; the last two read `$sanitizedData` / `getSanitizedData()` (and the transformer equivalents), which sanitizer 2.0.0 and transformer 3.0.0 renamed, so they throw `StageConfigurationException` with the current engines | read the results through the contracts | `$result instanceof SanitizationResult ? $result->sanitized : …` (likewise for the other two); keep the old names as a fallback for older engines; fakes with the current shapes in the suite |
| framework 4.x | `Preparation` phases are closures; the validation phase returns `list<PreparationError>` | the phases may return the contracts | a sanitize or transform phase that returns a result is unwrapped; a validation phase may return a `ValidationResult`, mapped to `PreparationError` (`$field`, `$code`, `$message`) |

### 8.8 Failure families (2.14.0)

Each change is additive for the package that makes it: a class gains an
interface, or a supertype it already had under another name. The answers
each family gets on each protocol come from KaririCode Specification
ADR-001 and from kariricode/exception, which classifies them.

| Package | Today | With 2.14.0 | Change |
|---|---|---|---|
| kariricode/exception 2.0.6 | six family bases; no classification | classifies by family | `Category` and `Failure` for every family, `ClientSafe` read for the caller's text (its next minor); require `^2.14` |
| authenticator | `AuthenticationException`, `LoginFailedException`, `MfaFailedException`, `TokenRevokedException` implement `ExceptionInterface` only; `RateLimitExceededException` likewise; `AuthenticationException::clientMessage()` | `Unauthenticated`, `ResourceExhausted`, `ClientSafe` | `implements` on each; the rate-limit exception exposes `$retryAfterSeconds`; require `^2.14` |
| tenancy | `TenantNotActiveException` extends the `Validation` base; its middleware answers 403 by hand | `PermissionDenied` | the exception moves to `PermissionDenied` (its family changes: callers that caught it as `Validation` are told in the changelog); the middleware stops mapping it |
| authorization | denials are `AuthorizationResult`s | `PermissionDenied` where a guard throws | a guard that cannot return the result throws an exception of this family |
| orm | `OptimisticLockException` extends the `Runtime` base | `Conflict` | `implements Conflict`; still a `Runtime` |
| async-primitives | `TimeoutException` extends the `Runtime` base | `DeadlineExceeded` | `implements DeadlineExceeded`; still a `Runtime` |
| service-client | `TransportException::timeout()` is a `Runtime` | `DeadlineExceeded` for the timeout | a timeout exception of its own that implements `DeadlineExceeded`, or the existing one, as its ADR decides |
| graphql | its own `Contract\ClientSafe` (`clientMessage()`, `extensions()`) | reads `Exception\ClientSafe` too | `Execution\Run` shows `clientMessage()` of either; `extensions()` stays GraphQL's |

### 8.9 Error-handling port (2.15.0)

Each change is additive for the package that makes it.

| Package | Today | With 2.15.0 | Change |
|---|---|---|---|
| kariricode/error-handling 1.0.0 | `ErrorHandler` with `install()`, `uninstall()`, `handle()` and `report(): Incident` | implements `ErrorHandling\ErrorHandler`; its `Incident` implements `ErrorHandling\Incident` | `implements` on both classes, signatures unchanged; require `^2.15` (its next minor) |
| kariricode/runtime 4.0.x | its request bracket logs a failed request through PSR-3 and answers a generic 500; it installs no handler (framework ADR-006, ADR-013) | installs an `ErrorHandling\ErrorHandler` it is given before serving, and reports each failed request through it | an optional error handler on `Runtime` and on the container's factory; require `^2.15` (its next minor) |

### 8.10 Promise port (2.16.0)

Each change is additive for the package that makes it.

| Package | Today | With 2.16.0 | Change |
|---|---|---|---|
| kariricode/async 4.2.x | `Contract\Promise` with `then()`, `catch()`, `finally()`, `wait()` and `$state`; `Core\Promise::resolved()` and `rejected()` on a loop | its `Contract\Promise` extends `Async\Promise`; a factory on its loop implements `Async\PromiseFactory` | `extends` on the interface, a new class, a binding in its provider; require `^2.16` (its next minor) |
| kariricode/framework 4.4.x | the ARFA core runs synchronously (level 1) | the pipeline of Algorithm 2 against `Async\Promise` (its ADR-017) | a new pipeline next to `StatePipeline`; require `^2.16` |

## 9. Errata E-013 (proposed)

**Problem.** Spec V4.0 allows `get` property hooks in `final readonly`
DPO/VO classes. PHP rejects that at compile time. Measured on PHP 8.4.23
(CLI, static build), 2026-09-30, and reproduced by
`CallNotPermittedExceptionTest::hooksOnReadonlyPropertiesDoNotCompilePerErrataE013`:

| Declaration | Result |
|---|---|
| `final readonly class` with a virtual `get`-hooked property | `Fatal error: Hooked properties cannot be readonly` |
| `final class` (not readonly) with the same hook | compiles |

CircuitBreaker 4.0.0 (SPEC-001 §9) also measured a promoted hooked property
in a readonly class, with the same fatal error. The error is raised while
compiling the file, so no baseline or suppression can make such a class
usable.

**Proposed resolution.** Readonly types (DPO, VO, events, exceptions with
readonly state) expose derived values through methods. Property hooks are
allowed only in non-readonly classes, such as entities.

**Conformance check.** For every readonly type or property,
`ReflectionProperty::hasHooks()` is false
(`ArfaConformanceTest::readonlyTypesDeclareNoPropertyHooksPerErrataE013`).

**Related finding: a readonly property satisfies `{ get; }`.** The interface
property `CallNotPermittedException::$retryAfterSeconds` is abstract with a
`get` hook; a class that implements it with a plain `public readonly`
property has no hook, reads the value and throws `Error` on reassignment
(`CallNotPermittedExceptionTest::aReadonlyPropertySatisfiesTheGetRequirementWithoutAHook`,
`theDelayCannotBeReassigned`). Contracts can therefore keep property
requirements while implementations stay immutable.

**Numbering.** E-013 is the number CircuitBreaker 4.0.0 used, the next free
one after Spec V4.0's E-001 to E-012. Spec V4.3.3 already uses E-013 for
"DPO jargon" (resolved in V4.1) and registers this same rule as E-040
("Property hooks on readonly properties do not compile"). Read E-013 here
as E-040 when V4.3.3 is adopted; QD-V40-COMPLIANCE §6 tracks the
renumbering.

## 10. ARFA 1.3 and Spec V4.0 Mapping

| Rule | How this package meets it | Verified by |
|---|---|---|
| P1 Immutable State Transformation | no mutable state in contracts; the one property is read-only | conformance (E-013); unit tests |
| P2 Reactive Flow Composition | not required at level 1; contracts are synchronous | code review (§6) |
| P3 Adaptive Context Awareness | not required at level 1; `CallNotPermittedException` lets callers choose a fallback | `CircuitBreakerTest` |
| P4 Protocol Agnosticism | no transport data: a rejection carries seconds, not an HTTP status | `theContractAddsOnlyTheDelayToThrowable` |
| P5 Continuous Observability | belongs to implementations; interfaces emit nothing | not applicable |
| Interfaces only (or marker) | 92 interfaces; 1 inherited class listed | `onlyInterfacesAreDeclared` |
| No `Interface` suffix, no `Manager` / `Helper` / `Util` | new names comply; 2 inherited listed | `namesCarryNoInterfaceSuffixNorVagueNoun` |
| No getter without parameters | property `{ get; }` instead; 24 inherited listed | `noGetterWithoutParameters` |
| E-001 no `toArray()` / `jsonSerialize()` | none new; 1 inherited listed | `noTypeSerializesItself` |
| One type per file, named after it | every file, the inherited `LoggerExtendedInterface.php` included since 2.17.0 | `eachFileDeclaresOneTypeNamedAfterIt` |
| Typed class constants | no constant is declared | `classConstantsAreTyped` |
| E-013 (proposed) no hooks in readonly types | no readonly type declares hooks | `readonlyTypesDeclareNoPropertyHooksPerErrataE013` |
| No `@package`, `@author`, `@license` in docblocks | removed from inherited files; absent from new ones | `docblocksCarryNoAuthorshipTags` |
| No runtime dependency | `require` is `php: ^8.4` only | `theRuntimeRequiresNothingButPhp` |
| Additive minor release | 2.8.6 API unchanged | `BackwardCompatibilityTest` |
| E-003 backed enums | no enum is declared | not applicable |
| E-006 measured claims only | the README links the quality record, which states what was measured | `docs/quality/QD-V4120-COMPLIANCE.md` |
| Static analysis | PHPStan max and Psalm 1 over the whole `src/`: 0 errors, no baseline; three inherited issues suppressed by file in `psalm.xml` (ADR-009) | `staticAnalysisRunsWithoutBaselines`, `composer phpstan`, `composer psalm` |
| Documentation criteria C1–C5 (Specification §17.1) on every public type | preconditions and thread-safety (C2), side effects (C3), example (C4), references (C5) | `everyPublicTypeDocumentsTheFiveCriteria` |
| Level 1: nothing asynchronous | no promise, fiber or generator in the signatures of the types added since 2.10.0 | `theTypesAddedSince210AreSynchronousInterfaces` |
| Additive over 2.9.0, 2.10.0, 2.11.0, 2.12.3, 2.13.0 and 2.14.1 | their APIs unchanged | `BackwardCompatibilityTest` (2.9.0, 2.10.0, 2.11.0, 2.12.3, 2.13.0 and 2.14.1 snapshots) |
| Result contracts (ADR-010) | read-only results (P1); no transport type (P4); the phases of Algorithm 3 compose through them | `ValidationResultTest`, `ValidationErrorTest`, `ResultPhasesTest` |
| Property inspection (ADR-007) | inspection never writes; the applier copies, readonly DPOs included (P1); a handler's or hook's exception keeps its family (§8.4) | `PropertyInspectorTest`, `PropertyChangeApplierTest` |
| Supertypes added without members | `CallNotPermittedException` gains `Exception\Runtime` | `aSupertypeMayBeAddedOnlyWhenItBringsNoMember` |
| Exception families (§8.4) | markers without members under one root; the root keeps its suffix (E-035) | `theExceptionFamiliesAreMemberFreeMarkersUnderOneRoot`, `namesCarryNoInterfaceSuffixNorVagueNoun` |
| Failure families (ADR-011) | eight families and three subfamilies of `Runtime`; no transport value in any signature (P4); one answer per protocol, set outside the contract by Specification ADR-001 | `ExceptionFamiliesTest`, `theSubfamiliesOfRuntimeExtendItDirectlyAndAddAtMostTheirDelay`, `clientSafeAddsTheCallersTextAndNamesNoFamily` |
| Deprecations | the four inherited DI contracts name 2.11.0 and their removal in 3.0.0; the four collection getters name 2.18.0 and their replacements in Contract 3.0 | `theInheritedDiContractsAreDeprecatedForRemovalIn300`, `collectionGettersDeclareTheNextMajorMigration` |
| No suffix in `kariricode/contract` (4.8.0, E-088) | `LoggerExtendedInterface` deprecated in 2.17.0, removed in 3.0.0 (E-102, ADR-015) | `theSuffixedLoggerIsDeprecatedForRetirementIn300` |
| Names that contradict their declarations (4.8.0 §18, E-089) | none, inherited code included | `namesDoNotContradictTheirDeclarations` |
| Test names (4.8.0 §19.8, E-091) | every test carries `#[Test]` and no `test` prefix | `TestNamesTest` |
| Spec version declared | `extra.kariricode.spec` is 4.12.0 | `composerDeclaresTheSpecificationArfaAndAsvsLevels` |
| Supply chain (§32) | committed lock file, audit, SBOM, CI pinned by SHA | ADR-006; `composer validate --strict`, `composer security`, `composer sbom` |
| Levels declared (G4, E-044) | `extra.kariricode.arfa.level` and `extra.kariricode.asvs.level`, and nothing directly under `extra` | `composerDeclaresTheSpecificationArfaAndAsvsLevels` |

## 11. Inherited Deviations (3.0.0)

Frozen in 2.x because fixing them breaks implementers; named in
`ArfaConformanceTest::INHERITED_DEVIATIONS`, which fails when one disappears
without the list being updated.

| Rule | Deviations |
|---|---|
| Interfaces only | `Processor\Attribute\BaseProcessorAttribute` (abstract class) |
| Names | `Logging\LoggerExtendedInterface` (deprecated in 2.17.0, ADR-014 and ADR-015), `Logging\LoggingManager` |
| Getters without parameters (24) | `DI\Definition::getConcrete`, `getParameters`, `getTags`; `DataStructure\Behavioral\IterableCollection::getIterator`; `DataStructure\Structural\BPlusTreeCollection::getMaximum`, `getMinimum`, `getOrder`; `DataStructure\Structural\Collection::getItems`; `Logging\Behavioral\Configurable::getConfig`; `Logging\LogLevel::getColor`, `getLevel`, `getValue`; `Logging\Logger::getName`; `Logging\LoggerExtendedInterface::getName`; `Logging\LoggingManager::getName`; `Logging\Structural\ContextAware::getContext`; `FormatterAware::getFormatter`; `HandlerAware::getHandlers`; `ProcessorAware::getProcessors`; `Processor\Attribute\BaseProcessorAttribute::getProcessors`; `Processor\Attribute\ProcessableAttribute::getProcessors`; `Processor\ProcessingResult::getErrors`, `getProcessedData`; `Processor\ValidatableProcessor::getErrorKey` |
| E-001 | `Processor\ProcessingResult::toArray` |

Other findings, outside the automated rules:

- **Not autoloadable until 2.16.1.** PSR-4 maps
  `Logging\LoggerExtendedInterface` to `Logging/LoggerExtendedInterface.php`,
  which did not exist; 2.17.0 moved the file there (ADR-014).
- **Named-argument break.** `BaseProcessorAttribute::getMessage(string $processorName)`
  renames the parameter of `CustomizableMessageAttribute::getMessage(string $validatorName)`,
  so a call with the interface's named argument fails at runtime (Psalm
  `ParamNameMismatch`).
- **Dangling docblock type.** `ProcessorRegistry::getContextProcessors()`
  documents `@return HashMap`, which does not exist.
- **Unused import.** `Logging\Behavioral\Loggable` imports
  `Psr\Log\LoggerInterface` without using it; `psr/log` is not required.
- **Self-serialization.** `DataStructure\Structural\Serializable` declares
  `serialize()` and `deserialize()`, the pattern E-001 forbids on domain
  objects; the name-based rule does not catch it.
- **Static analysis.** Baselines hold 46 PHPStan findings in 17 files (38
  missing iterable value types, 2 non-generic types used as generics, 2
  return and 1 parameter docblock mismatches, 1 missing generic, 1 return
  type, 1 unknown class) and 10 Psalm findings in 6 files.
- **Coding standard.** Four inherited files (two in `src/`, two in
  `tests/`) deviate from the PER-CS 2.0 set; the fixer skips inherited code.

## 12. Limitations

- The compatibility test compares what Reflection sees. Docblock contracts
  (`@template`, array shapes) and behavioural promises are not compared.
- Inherited types are frozen as a whole, so even an addition that would be
  compatible for a class needs a new snapshot and an ADR.
- The conformance rules are structural: a parameterless query without the
  `get` prefix is not detected as an accessor.
- The 160 inherited tests exercise PHPUnit mocks of the interfaces: they
  prove the interfaces can be implemented and called, not any behaviour.
- Type strings in the snapshot come from `ReflectionType::__toString()`; a
  PHP release that changed their format would require regenerating the
  fixture from the 2.8.6 dist.
- Coverage and mutation testing measure very little here: the only executable
  code in `src/` is the inherited `BaseProcessorAttribute`.
- The tests of this package check the semantics of `RetryPolicy` with the
  fixture `FullJitterBackoff`. kariricode/async-primitives implements it
  (`BackoffRetryPolicy`), and kariricode/circuit-breaker implements
  `ManualCircuitBreaker` and `CallPermit`.
- The line numbers of the libraries' own APIs could not be checked: their
  release tarballs were not available when 2.10.0 was written (ADR-004 cites
  their design records).
- The tests of this package check the semantics of the 2.11.0 families with
  the unit fixtures (`ArrayContainer`, `Principal`, `FiberContextStorage`);
  the implementations are tested in their own packages.
- property-inspector implements the 2.12.0 inspection contracts since its
  3.0.0. Its suite has no `anExceptionFromAGetHookPropagatesUnchanged`,
  although its code lets a get hook's exception through. Its review found that the first
  version of the `ReflectionChangeApplier` fixture wrote a property a
  subclass redeclares once per declaring class, which fails on a readonly
  property; the fixture now writes each storage slot once, and 2.12.0 was
  not published with the defect.
- The copy-on-write semantics were measured on PHP 8.4.23 only. A later
  PHP release that changed readonly initialization through reflection
  would show up as a failing `PropertyChangeApplierTest`.
- validator, sanitizer and transformer implement the 2.13.0 result contracts
  and test them in their own packages; the tests of this package check the
  semantics with the unit fixtures (`Report`, `Collector`, `FieldError`,
  `Sanitized`, `Transformed`). The break of dataflow's sanitizer and
  transformer bridges (§8.7) was found by reading the code of the tagged
  releases, not by running it.
- Specification 4.6.1 §8.2 shows `ValidationResult` with `addError()` and a
  `void` `merge()`, and builds `new ValidationError(...)` from the contract
  namespace; this package declares the read side only and holds only
  interfaces (ADR-010). The author of the Specification decides whether
  §8.2 follows.

## 13. References

- PHP RFC "Property Hooks" (PHP 8.4) — interface properties; hooks and
  readonly.
- Promises/A+ 1.1 (promisesaplus.com) — `then()`, adoption and error
  propagation; ARFA 1.3 §4.3 (Algorithm 2) and §6.3 (Reactive level).
- IETF RFC 9110, *HTTP Semantics* (2022), §10.2.3 (`Retry-After`) and
  §15.6.4 (503).
- Semantic Versioning 2.0.0; Composer documentation, "Versions and
  constraints".
- PHP-FIG: PSR-4 (autoloading), PSR-14, PSR-16; "PSR Naming Conventions".
- Nygard, M. T. (2018). *Release It!* (2nd ed.). Pragmatic Bookshelf —
  Circuit Breaker.
- KaririCode Configurator, ADR-007; `kariricode/circuit-breaker` 4.0.0,
  ADR-003 and SPEC-001; KaririCode Code Quality Directive V4.0 and
  Spec V4.3.3 errata E-040.
- Resilience4j documentation: "CircuitBreaker", "RateLimiter", "Retry".
- Brooker, M. (2015). "Exponential Backoff And Jitter". AWS Architecture Blog.
- Fowler, M. (2014). *CircuitBreaker*. martinfowler.com/bliki/CircuitBreaker.html
- `kariricode/rate-limiter` 4.0.0, SPEC-001 §3; ADR-004 of this package.
- Spec V4.3.3 §17 (documentation criteria C1–C5) and §29.3 (gate G4).
- ADR-005 (proposed): shared cross-cutting contracts for 2.11.0.
- ADR-005 (accepted) and ADR-006 of this package.
- ADR-014, ADR-015 and ADR-016 of this package; KaririCode Specification 4.12.0
  §32.3 and §32.4, erratum E-102; PHP-FIG, PSR-3.
- Semantic Versioning 2.0.0, FAQ on deprecation.
- ADR-010 of this package; KaririCode Specification 4.6.1 §8.1, §8.2 and
  §31, errata E-040, E-042 and E-047; ARFA 1.3 §5.3, Algorithm 3.
- ADR-012 of this package; KaririCode Specification ADR-001, decision 6;
  kariricode/error-handling ADR-001 and ADR-002; kariricode/framework
  ADR-006 and ADR-013; W3C Trace Context (trace-id).
- Beck, K. (1997). *Smalltalk Best Practice Patterns*. Prentice Hall —
  Collecting Parameter.
- IETF RFC 9110 §15.5.21 (422); RFC 9457 §3 (several errors in one
  problem details response).
- RFC 9110, HTTP Semantics (§10.2.3, §15.5, §15.6).
- OpenID Connect Core 1.0 §2; OpenTelemetry Specification, "Context"; PHP-FIG PSR-11.
- OWASP CycloneDX Specification 1.5.
- ADR-007 of this package; kariricode/property-inspector SPEC-001, ADR-006,
  ADR-008 and ADR-009 (main, 2026-10-27).
- PHP RFC "Readonly properties 2.0" and the PHP manual for
  `ReflectionClass::newInstanceWithoutConstructor()`,
  `ReflectionProperty::getAttributes()` and `ReflectionProperty::setRawValue()`.
- Gamma, Helm, Johnson and Vlissides (1994), *Design Patterns* — Visitor.
- ADR-011 of this package; KaririCode Specification ADR-001
  (protocol-agnostic error model) and 4.6.1 §8.1, §8.3, §8.4, §23.6; gRPC,
  *Status codes and their use in gRPC*; Google AIP-193; IETF RFC 9110
  §11.6.1, §15.5.2, §15.5.4, §15.5.10, §15.6.5 and RFC 6585 §4; MITRE
  CWE-209 and CWE-1445.
