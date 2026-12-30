# Changelog

All notable changes to `kariricode/contract` are documented here.
The format follows Keep a Changelog; versions follow Semantic Versioning.

## [3.0.0] — 2026-12-30

The package holds interfaces only, 68 of them. It removes 25 inherited types
and renames four collection queries. No other type, member or signature
changes, and 2.18.0 announces every one of these changes.

### Removed

- `DI\Provider`, `DI\Container`, `DI\Definition` and `DI\Compiler`, deprecated
  in 2.11.0. `DI\ServiceProvider` takes the place of `DI\Provider`, and
  `DI\BindableContainer` in a provider, with PSR-11 to resolve a service, the
  place of `DI\Container`. `DI\Definition` and `DI\Compiler` have no
  replacement: they are internal to the container
  ([ADR-005](docs/adr/ADR-005-shared-cross-cutting-contracts.md)).
- The 16 types of `Logging`. Use PSR-3, and the types of kariricode/logging for
  its extension points
  ([ADR-015](docs/adr/ADR-015-retire-legacy-logging-contracts.md)).
- `Processor\Attribute\BaseProcessorAttribute`,
  `Processor\Attribute\CustomizableMessageAttribute`,
  `Processor\Attribute\ProcessableAttribute`, `Processor\ProcessingResult` and
  `Processor\ValidatableProcessor`. Use the attributes of each component and the
  `Result` contracts
  ([ADR-016](docs/adr/ADR-016-retire-inherited-processor-abstractions.md)).

### Changed

- **Breaking.** `DataStructure\Structural\Collection::getItems()` is now
  `items()`. In `DataStructure\Structural\BPlusTreeCollection`, `getMinimum()`
  and `getMaximum()` are now `minimum()` and `maximum()`, and `getOrder()` is
  now the read-only property `$order`.

  **Upgrade note:** the README's
  [Upgrade to Contract 3.0](README.md#upgrade-to-contract-30) has the table and
  the steps for all of the above.
- `dev-main` is the development version of 3.x.
- `psalm.xml` suppresses no issue, and the style fixer covers the inherited code
  too. No file needed a change for it.
- Mutation testing does not apply to 3.0.0, because no file of `src/` has code
  to execute (Specification §19.4, E-102). CI proves it on each commit with
  `tools/contract3-e102` and fails when a file holds anything but an interface.
  `composer check` no longer runs Infection.
- `BackwardCompatibilityTest` lists each change against the snapshots of nine
  2.x releases and fails on any other.

### Documentation

- [Contract 3.0: the consumers of what it removes](docs/quality/CONTRACT-3-MIGRATION.md)
  has the search over the KaririCode repositories and the state of each
  consumer.

## [2.18.0] — 2026-12-30

This minor release prepares 3.0.0: it says what 3.0.0 removes and what to use
instead. No type is added or removed, and no signature changes.

### Deprecated

- `DataStructure\Structural\Collection::getItems()`: 3.0.0 names it `items()`.
- `DataStructure\Structural\BPlusTreeCollection::getMinimum()` and
  `getMaximum()`: 3.0.0 names them `minimum()` and `maximum()`.
- `DataStructure\Structural\BPlusTreeCollection::getOrder()`: 3.0.0 has the
  read-only property `$order`.

  **Upgrade note:** nothing to do on 2.x. The README's
  [Upgrade to Contract 3.0](README.md#upgrade-to-contract-30) has the steps.

### Changed

- The deprecation of `Logging\LoggerExtendedInterface` says that 3.0.0 removes
  the type and that PSR-3 takes its place. It no longer announces the rename to
  `ExtendedLogger`
  ([ADR-015](docs/adr/ADR-015-retire-legacy-logging-contracts.md)).
- The package declares KaririCode Specification 4.12.0 (`extra.kariricode.spec`),
  and its quality record is
  [QD-V4120-COMPLIANCE](docs/quality/QD-V4120-COMPLIANCE.md).

### Documentation

- 3.0.0 also removes the other 15 types of `Logging` and five types of
  `Processor`. ADR-015 and
  [ADR-016](docs/adr/ADR-016-retire-inherited-processor-abstractions.md) list
  them with what to use instead. They get no `@deprecated` tag, so no analyser
  reports their use: Specification §32.4 (E-102) allows this once, for these
  types only.
- The README has a table with everything that 3.0.0 removes or renames, and with
  what takes its place. It links `SECURITY.md` from *Conformance* and
  *Security*.
- SPEC-001 no longer lists two defects that earlier releases had corrected: a
  wrong docblock type and the baselines of the static analysis.

## [2.17.4] — 2026-12-28

### Changed

- The package declares KaririCode Specification 4.11.0 (`extra.kariricode.spec`), and its quality
  record is [QD-V4110-COMPLIANCE](docs/quality/QD-V4110-COMPLIANCE.md). CI runs the gates with
  KaririCode DevKit 1.15.0, pinned by version and SHA-256.

### Documentation

- The README opens with what the package is for, its use cases and its feature
  families (Specification 4.11.0 §17.2, E-101).
- The README links the quality record instead of repeating figures measured on
  2.15.0. The specification and the documentation index name the packages that
  implement `RetryPolicy`, the inspection contracts and the result contracts.
- The summaries of `ImmutableValue` and of eight logging contracts say what each
  one is for. No signature changes.

## [2.17.3] — 2026-12-28

### Changed

- Adopt the signed, admitted DevKit 1.14.0 and its first-party E-099
  cognitive complexity checks without changing the public contract.
  Remove the abandoned engineering dependency.
- Make the security-contract boundaries explicit, verify refusal and isolation
  controls, and document the owner-approved risk-based dependency remediation
  targets (ASVS 5.0 V15.1.1). Complete the C1–C5 criteria for every public
  type, add executable fenced examples for all 93 API types and correct
  inaccurate descriptions of existing contracts. No public
  API or runtime dependency changes.

## [2.17.2] — 2026-12-19

### Changed

- Clarify private security reporting and supported scope; no runtime changes
  (PR #59, signed tag v2.17.2).

## [2.17.1] — 2026-12-17

The package declares KaririCode Specification 4.8.1, a patch of 4.8.0 that
changes no rule (E-093, E-094). The code is the same as in 2.17.0.

### Changed

- `extra.kariricode.spec` is 4.8.1; the README's Spec badge, Conformance
  section and quality record follow.
- CI installs the published kcode 1.9.0 PHAR, pinned by the SHA-256 its
  release publishes (`a60e91f4…`), as Specification 4.8.1 §33 asks, in place
  of the build from the devkit commit. kcode 1.9.0 bundles the manifest of
  4.8.0, so `kcode spec:check` passes with one warning: it checks the rules
  of 4.8.0, which 4.8.1 keeps.

## [2.17.0] — 2026-12-17

The package declares KaririCode Specification 4.8.0. No type is added or
removed and no signature changes.

### Deprecated

- `Logging\LoggerExtendedInterface`, the last capability contract that
  carried the `Interface` suffix (Specification 4.8.0, E-088). 3.0.0 renames
  it `Logging\ExtendedLogger`, with the rest of the `Logging` namespace
  ([ADR-014](docs/adr/ADR-014-the-rename-of-the-suffixed-logger.md)).
  **Upgrade note:** nothing to do on 2.x; on 3.0.0, implement and type
  against `ExtendedLogger`, or against `Logging\Logger` when the three
  added methods are not needed.

### Fixed

- `LoggerExtendedInterface` lives in `src/Logging/LoggerExtendedInterface.php`,
  so Composer's PSR-4 autoloader loads it. Since 2.8.6 the file was
  `LoggerExtended.php`, and no autoloader found the name.

### Changed

- `extra.kariricode.spec` is 4.8.0; the README carries the Spec badge.
- The 160 tests inherited from 2.8.6 carry `#[Test]` and are named by the
  behaviour they check, without the `test` prefix (Specification 4.8.0
  §19.8); what they assert does not change. The `@var` tags over their
  mocks are gone, since `createMock()` already declares the type.
- CI builds kcode 1.9.0 from the devkit commit its signed `v1.9.0` tag
  names (`825cd23`), checking the hash and the version, until the release
  publishes the PHAR. The README installs 1.9.0 from the release.

### Added

- Conformance (Specification 4.8.0 §29.2): `namesDoNotContradictTheirDeclarations`
  (§18, E-089), `theSuffixedLoggerIsDeprecatedForItsRenameIn300` (E-088),
  the declared Specification version in
  `composerDeclaresTheSpecificationArfaAndAsvsLevels`, and
  `tests/Conformance/TestNamesTest.php`, which fails on a test with the
  `test` prefix or a public method of a test case without `#[Test]`.
- `tests/Conformance/Compatibility/fixtures/2.16.1.json`: the snapshot of
  the tag `v2.16.1`; `BackwardCompatibilityTest` holds 2.17.0 to it, the two
  `Async` types of 2.16.0 included.
- `docs/quality/QD-V480-COMPLIANCE.md`, the quality record against
  Specification 4.8.0.

## [2.16.1] — 2026-12-17

The tests follow the project structure of the KaririCode Specification
(§31). No type of `src/` changes.

### Changed

- `tests/` keeps only the three suites of §31: the tests inherited from
  2.8.6 move to `tests/Unit/Inherited/<namespace>`, still frozen (ADR-002)
  and still left out of the style fixer, and the compatibility snapshots
  to `tests/Conformance/Compatibility`. The `inherited` and
  `compatibility` suites join `unit` and `conformance`.

### Added

- `tests/Conformance/ProjectStructureTest.php` keeps `tests/` to §31, and
  `NamedArgumentsTest.php` keeps the calls of `src/` to §30. The package
  is the Contract role of §31 for the whole ecosystem, so its areas of
  interfaces stay at the top of `src/`.

## [2.16.0] — 2026-12-13

Adds two interfaces, the promise port of ARFA 1.3's Reactive level; no
existing type changes.

### Added

- `Async\Promise` (`then(?callable $onFulfilled, ?callable $onRejected):
  Promise`) and `Async\PromiseFactory` (`resolved(mixed $value): Promise`,
  `rejected(Throwable $reason): Promise`), both `@api` (ADR-013), with the
  semantics of Promises/A+: a promise settles once, a handler runs after
  `then()` returns, a promise a handler returns is adopted, and an error
  propagates until a rejection handler recovers it. Implemented next by
  kariricode/async; the pipeline of Algorithm 2 in kariricode/framework
  builds on it (SPEC-001 §8.10).
- ADR-013; SPEC-001 §2.8 and §8.10; the README's *Promises* section with a
  runnable example; `tests/Unit/Async`, on a reference implementation.
- `tests/Compatibility/fixtures/2.15.0.json`: the 2.14.1 snapshot and the
  records of the two types 2.15.0 added; `BackwardCompatibilityTest` holds
  2.16.0 to it.

### Changed

- The conformance rule that the ports added since 2.10.0 are synchronous
  exempts `Async`, which no other port names; the package still declares
  ARFA level 1.
- QD-V460-COMPLIANCE and the README's metrics measured again, on the CI run
  of pull request #55.

## [2.15.0] — 2026-12-12

Adds two interfaces, the port of the process-level net (KaririCode
Specification ADR-001, decision 6); no existing type changes.

### Added

- `ErrorHandling\ErrorHandler` (`install(): void`,
  `report(Throwable $error): Incident`) and `ErrorHandling\Incident`
  (`string $correlationId { get; }`), both `@api` (ADR-012). The owner of
  the process installs the net once; an edge that answered a failure
  itself reports it, once, and quotes the incident's correlation ID.
  Implemented next by kariricode/error-handling; installed by
  kariricode/runtime, which reports each failed request through it
  (SPEC-001 §8.9).
- ADR-012; SPEC-001 §2.7 and §8.9; the README's *Error handling* section
  with a runnable example.
- `tests/Compatibility/fixtures/2.14.1.json`: the API of the tag v2.14.1,
  captured in CI; `BackwardCompatibilityTest` now holds 2.15.0 to it as
  well, which brings the failure families of 2.14.0 under the check.

### Changed

- README: the count of types in *All contracts* (89, not 83, since 2.14.0)
  and the kcode download of *Development* (1.8.0, the version CI installs).

## [2.14.1] — 2026-12-12

The public API and the source are those of 2.14.0. The tag v2.14.0 was
first created before its pull request was merged, on the commit of 2.13.0,
and Packagist keeps that commit for the version: it blocks a tag that moves
(re-tag protection). `composer require kariricode/contract:2.14.0` therefore
installs the API of 2.13.0. 2.14.1 is the release of everything listed
under 2.14.0; require `^2.14.1`.

## [2.14.0] — 2026-12-12

Adds six interfaces, the vocabulary of the protocol-agnostic error model
(KaririCode Specification ADR-001); no existing type changes.

### Added

- `Exception\Unauthenticated` and `Exception\PermissionDenied`, two new
  families; `Exception\Conflict`, `Exception\ResourceExhausted`
  (`?int $retryAfterSeconds`) and `Exception\DeadlineExceeded`, subfamilies
  of `Runtime`, so every `catch (Runtime)` still catches them. All `@api`
  (ADR-011). Implemented next by authenticator, tenancy, orm,
  async-primitives and service-client; consumed by kariricode/exception's
  classification and through it by every protocol edge (SPEC-001 §8.8).
- `Exception\ClientSafe` (`clientMessage(): string`): the text an exception
  carries for the caller, apart from the message written for logs; the
  signature the authenticator and graphql already implement.
- ADR-011; SPEC-001 §2.6 and §8.8; the README's *Failures* section with a
  runnable example.
- `tests/Compatibility/fixtures/2.13.0.json`: the API of the tag v2.13.0,
  captured in CI; `BackwardCompatibilityTest` now holds 2.14.0 to it as
  well, which brings the result contracts under the check.

### Changed

- The docblocks of the six families of 2.11.0 and of `ExceptionInterface`
  state each family's answer on HTTP and gRPC and point to Specification
  ADR-001, instead of naming only the HTTP status. Docblocks are not part
  of the API snapshot.

## [2.13.0] — 2026-12-12

Adds four interfaces; no existing type changes.

### Added

- `Result\ValidationResult` (`$isValid`, `$errors`), `Result\ValidationError`
  (`$field`, `$code`, `$message`), `Result\SanitizationResult`
  (`$sanitized`) and `Result\TransformationResult` (`$transformed`): the
  results that cross the phases of a DPO (ARFA 1.3, Algorithm 3),
  read-only, all `@api` (ADR-010). Implemented next by validator, sanitizer
  and transformer; consumed by dataflow's bridges and the framework's
  `Preparation` (SPEC-001 §8.7).
- `tests/Compatibility/fixtures/2.12.3.json`: the API of the signed tag
  v2.12.3, captured in CI; `BackwardCompatibilityTest` now holds 2.13.0 to
  it as well.
- ADR-010; SPEC-001 §2.5 and §8.7; the README's *Results* section with a
  runnable example.

### Fixed

- README, *Property inspection*: the example reads `$result->sanitized`,
  the name since sanitizer 2.0.0, instead of `sanitizedData`.
- README, *Conformance*: the table declares Specification 4.6.0, as
  `composer.json` does, and links QD-V460-COMPLIANCE.

## [2.12.3] — 2026-12-11

The public API and the source are the same as in 2.12.2: docblocks,
declarations, configuration and documentation change. The package now
conforms to KaririCode Specification 4.5.0.

### Added

- Every type carries the tier `@api`, and the README's *Compatibility*
  section states what the version number promises (ADR-009, Spec 4.5.0
  §32.3). `ArfaConformanceTest` checks one tier per type.
- README sections *Limits* and *Compatibility*, the declarations table
  under *Conformance*, and the ARFA and ASVS badges; SECURITY.md.
- Quality record QD-V450-COMPLIANCE.

### Changed

- The ARFA and ASVS levels move from `extra.arfa` and `extra.asvs` to
  `extra.kariricode.arfa` and `extra.kariricode.asvs` in `composer.json`,
  the place errata E-044 sets for gate G4, and `extra.kariricode.spec`
  declares 4.5.0. The values are the same: ARFA 1.3 level 1, ASVS 5.0
  level 1. The lock file's content hash changes with `extra`; no package
  changes.
- Static analysis runs without baselines: PHPStan at level max and Psalm at
  error level 1 over the whole `src/`. The docblocks of the inherited
  `array` parameters, returns and properties state
  `array<array-key, mixed>`, which narrows nothing; `LogProcessor`,
  `ProcessorRegistry`, `Set`, `IterableCollection` and
  `BaseProcessorAttribute` get docblock types that match their signatures.
  `psalm-strict.xml` and `composer psalm-strict` are gone.
- PHPUnit fails on notices and deprecations; PHP-CS-Fixer uses PER-CS 3.0.
- The README examples run under `kcode docs:examples:run`, or open with
  `// illustrative` when they are fragments (§17.3).
- CI: KaririCode Devkit 1.6.0, verified by SHA-256, with `kcode spec:check`
  and `kcode docs:examples:run`.

### Fixed

- The docblocks of `DataStructure\Set` and
  `Processor\Attribute\BaseProcessorAttribute`, and two comments of the
  compiler test, were in Portuguese; they are in English now, like the rest
  of the package.

## [2.12.2] — 2026-12-07

Metadata only: the public API and the source are the same as in 2.12.1.

### Fixed

- The `support` links in `composer.json` point at
  `github.com/KaririCode-PHP/contract`. They named
  `github.com/KaririCode-Framework`, an organization name nobody owns since
  the move, and Packagist and every lock file that requires this package
  show them.

### Changed

- `composer sbom` calls `kcode sbom` from KaririCode Devkit 1.3.1, and the
  copy in `tools/sbom.php` is gone. `composer security` adds
  `composer validate --strict` and `kcode secret:scan`, and still audits
  only the toolchain lock, because the contract has no runtime dependency.
  CI pins kcode 1.3.1 by version and SHA-256.
- The README follows the KaririCode README standard, and SPEC-001 names the
  clone folder `contract`.

## [2.12.1] — 2026-11-27

Toolchain only: the public API, the source and the gates are the same as
in 2.12.0.

### Changed

- The toolchain is installed by KaririCode Devkit (ADR-008): `require-dev`
  is empty, `devkit.php` pins PHPUnit 11.5.56, PHPStan 2.2.16, Psalm 6.19.1
  and PHP-CS-Fixer 3.95.27, and kcode runs the root configs, so the gates
  are unchanged. The Composer scripts call kcode; CI installs kcode 1.2.1
  after checking its SHA-256.
- `composer security` audits the toolchain in `.kcode/`; `composer sbom`
  reads the development components from `.kcode/composer.lock`.

## [2.12.0] — 2026-10-27

Additive release (ADR-007). **There is no breaking change:**
`BackwardCompatibilityTest` now also checks the 2.11.0 API.

### Added

- `Inspection\PropertyInspector`, `Inspection\PropertyAttributeHandler` and
  `Inspection\PropertyChangeApplier`, promoted from
  `kariricode/property-inspector` and reshaped for Spec V4.3.3: `inspect()`
  takes the attribute class, so one instance serves every processor; the
  handler contract is `handleAttribute(): void` alone, without the 2.x
  getters; the applier returns a copy (property-inspector ADR-006), so
  readonly DPOs can be updated. An exception from the handler, or from a
  get or set hook of the object, reaches the caller unchanged; the
  implementations' own failures are `Exception\Runtime`.
- Unit fixtures `ReflectionPropertyInspector` and `ReflectionChangeApplier`,
  and 25 tests of the semantics in SPEC-001 §2.4, measured on PHP 8.4.23.
- The 2.11.0 API snapshot (`tests/Compatibility/fixtures/2.11.0.json`),
  captured from commit `62dea5b` on main, where 2.11.0 has no tag yet.

### Changed

- The conformance suite covers `KaririCode\Contract\Inspection` (no
  deviation allowed, criteria C1–C5, synchronous signatures), and
  `psalm-strict.xml` covers `src/Inspection`.
- README, SPEC-001 (§2.4, §3, §4, §7, §8.6, §10, §12, §13), the docs index
  and QD-V40-COMPLIANCE describe 2.12.0.

## [2.11.0] — 2026-10-01

Additive release (ADR-005, ADR-006). **There is no breaking change:**
`BackwardCompatibilityTest` checks the 2.8.6, 2.9.0 and 2.10.0 APIs, and
accepts an added supertype only when it brings no member.

### Added

- `Exception\ExceptionInterface` (root, E-035) and six member-free families:
  `Validation`, `NotFound`, `Configuration`, `Protocol`, `ContainerFailure`,
  `Runtime`.
- `DI\ServiceProvider` and `DI\BindableContainer`, with the signatures of
  `KaririCode\Framework\Contract`.
- `Security\Identity`, with the signatures of the Authenticator's contract.
- `Context\ContextStorage`: per-request slots keyed by type.
- `SerializableData` (errata E-001).
- Supply chain: committed `composer.lock`, `composer security`
  (`composer audit --locked`), `composer sbom` (`tools/sbom.php`,
  CycloneDX 1.5), and `.github/workflows/ci.yml` with actions pinned by SHA.
- Unit fixtures for every family; conformance checks for the exception
  markers, the E-035 carve-out and the DI deprecations.

### Changed

- `Resilience\CallNotPermittedException` extends `Exception\Runtime`; its
  docblock follows criteria C1–C5.
- `psalm-strict.xml` covers the new namespaces; the coding standard covers
  the new files in `src/DI` and `tools/`.

### Deprecated

- `DI\Provider`, `DI\Container`, `DI\Definition` and `DI\Compiler`, for
  removal in 3.0.0. Use `DI\ServiceProvider` with `DI\BindableContainer`.

## [2.10.1] — 2026-10-01

Documentation and conformance only. **The API is unchanged**;
`BackwardCompatibilityTest` now also guards the 2.10.0 API.

### Changed

- ADR-004 amended: the default `RetryPolicy` will be an adapter in
  `kariricode/async-helper`, which already ships backoff strategies with full
  jitter, so there will be no `kariricode/retry`; `kariricode/async`'s
  `CircuitBreakerBridge` is listed as a `ManualCircuitBreaker` consumer; the
  rate-limiter codes are RL-8300–8399.
- The five resilience ports document their side effects (criterion C3 of
  Spec V4.3.3 §17), and the conformance test checks criteria C2 to C5.
- `composer.json` declares `extra.asvs` (OWASP ASVS 5.0, level 1), as gate
  G4 requires; a conformance test checks both levels.
- README, SPEC-001 and QD-V40-COMPLIANCE describe 2.10.1.

### Added

- The 2.10.0 API snapshot (`tests/Compatibility/fixtures/2.10.0.json`).
- ADR-005 (proposed): shared cross-cutting contracts for 2.11.0.

## [2.10.0] — 2026-09-30

Additive release (ADR-004). **There is no breaking change:** every type of
2.8.6 and 2.9.0 keeps its API, which `BackwardCompatibilityTest` verifies
against Reflection snapshots of both releases.

### Added

- `Resilience\RateLimiter` and `Resilience\RateLimitDecision`, with the
  signatures `kariricode/rate-limiter` 4.0.0 implements (its
  `contract-proposal/`).
- `Resilience\CallPermit` and `Resilience\ManualCircuitBreaker` (extends
  `CircuitBreaker`): the manual permit protocol of
  `kariricode/circuit-breaker` 4.0.0, plus `tryAcquirePermit()` and
  `releasePermit()`.
- `Resilience\RetryPolicy`: whether to retry and how long to wait. No
  implementation exists yet.
- ADR-004; the 2.9.0 API snapshot; unit tests with a minimal implementation
  of each port; conformance checks for the E-005 docblock criteria and for
  synchronous signatures.

- `psalm-strict.xml` and `composer psalm-strict`: Psalm error level 1, without
  baseline, over the source added since 2.9.0; part of `composer check`.

### Changed

- `BackwardCompatibilityTest` also guards the 2.9.0 API.
- README, SPEC-001 and QD-V40-COMPLIANCE describe 2.10.0.

## [2.9.0] — 2026-09-30

Additive release on the 2.x line (ADR-002). **There is no breaking change:**
every type, method, parameter and return type of 2.8.6 is unchanged, which
`tests/Compatibility/BackwardCompatibilityTest` verifies against a
Reflection snapshot of the 2.8.6 dist.

### Added

- `Resilience\CircuitBreaker` and `Resilience\CallNotPermittedException`,
  copied literally from the patch shipped with `kariricode/circuit-breaker`
  4.0.0.
- `Environment\EnvironmentResolver`, `Configuration\ValueProcessor` and
  `Configuration\ConfigProvider`: the three contracts of Configurator
  ADR-007, with the same signatures and without the `Interface` suffix
  (ADR-003). The suffixed names were never published, so no alias exists.
- Test suites `unit` (a minimal implementation of each new interface),
  `compatibility` (2.8.6 API snapshot) and `conformance` (ARFA 1.3 /
  Spec V4.0 rules, with the named list of inherited deviations).
- ADR-001 to ADR-003, SPEC-001 and the QD-V40 compliance record (PENDING).
- PHPStan and Psalm baselines holding the 46 and 10 findings located in
  code inherited from 2.8.6; new code has none.

### Changed

- Requires PHP `^8.4` (was `^8.3`): interface properties need PHP 8.4.
  Projects on PHP 8.3 keep resolving 2.8.x; Composer does not offer them
  2.9.0.
- Development tooling follows the V4 components: PHPUnit `^11.5` (was
  `^10.5`), PHPStan `^2.1` and Psalm `^6.0` (new), PHP CS Fixer `^3.64`
  (was pinned to 3.85.1); phpinsights, PHP_CodeSniffer, Mockery and
  security-checker were dropped.
- `phpstan.neon`, `psalm.xml` and `.gitignore` replaced by the V4 versions;
  `phpunit.xml` replaced by `phpunit.xml.dist`; the `.gitattributes`
  export-ignore list follows the new tooling, so the dist still ships
  without tests.
- Docblocks of the 54 inherited files lost their `@author` (52) and
  `@license` (50) tags and the 54 blank docblock lines those left behind.
  No code line changed: with doc comments removed, the 54 files are
  byte-identical to 2.8.6.
- The 2.8.6 tests, taken from the git tag `v2.8.6` because the dist
  excludes `tests/`, run unchanged on PHPUnit 11.5 (160 tests).
- `README.md` rewritten; `composer.json` description and keywords updated;
  `extra.arfa` declares ARFA 1.3, level 1.

### Fixed

- `extra.branch-alias` mapped `dev-main` to `1.0.x-dev`; it is now
  `2.x-dev`.

### Removed

- Root files of 2.8.6 not carried into 2.9.0: `.docker/`, `.github/`,
  `.vscode/`, `Makefile`, `docker-compose.yml`, `.env.example`,
  `phpinsights.php`, `phpcs.xml`, `.php-cs-fixer.php`, `phpunit.xml`,
  `composer.lock` and `README.pt-br.md`. The CI workflow left with
  `.github/`; a new one is a prerequisite of the quality gate
  (QD-V40-COMPLIANCE §2).

### Not changed on purpose

Inherited types that break Spec V4.0 rules stay as they are, since fixing
them would break implementers; they are 3.0.0 items in QD-V40-COMPLIANCE §5.
This includes `Logging\LoggerExtendedInterface`, which PSR-4 cannot
autoload because it is declared in `LoggerExtended.php`.
