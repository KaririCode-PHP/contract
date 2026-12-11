# QD-V450-COMPLIANCE: kariricode/contract 2.12.3

Quality record against KaririCode Specification 4.5.0 (§29.4). Every result
below comes from a command. Local evidence: 2026-12-11, PHP 8.4.28,
KaririCode Devkit 1.6.0 (`kcode.phar`, SHA-256
`2fde049d8798d5543fae4a3bea3b27b962d886578d68f8545a46049871d2d726`), tools
as pinned in `devkit.php`. CI repeats the commands on every push.

The public API is the same as in 2.12.2. What changed for 4.5.0: every type
carries a tier (§32.3, ADR-009); the PHPStan and Psalm baselines are gone
and Psalm runs at error level 1 over the whole `src/`; PHP-CS-Fixer moved to
PER-CS 3.0; PHPUnit fails on notices and deprecations; the README examples
run or say they are illustrative (§17.3); the README gained *Limits* and
*Compatibility*; SECURITY.md exists.

## 1. Automated gates (§29.1)

| Gate | Command | Result |
|---|---|---|
| Code style | `composer cs-check` | PER-CS 3.0: no file to fix (the inherited directories stay outside the fixer until 3.0.0, ADR-002) |
| Static analysis | `composer phpstan` | PHPStan 2.2.16, level max over `src/`: no errors, no baseline |
| Type coverage | `composer psalm` | Psalm 6.19.1, error level 1 over `src/`: no errors, no baseline; three inherited issues suppressed by file, with their reasons (ADR-009) |
| Inherited suite | `composer test-inherited` | 160 tests, 393 assertions |
| Unit | `composer test-unit` | 101 tests, 3452 assertions |
| Compatibility | `composer test-compatibility` | 10 tests, 56 assertions: the API of 2.8.6, 2.9.0, 2.10.0 and 2.11.0 holds |
| Conformance | `composer test-conformance` | 17 tests, 101 assertions |
| PHPUnit strictness | `phpunit.xml.dist` | fails on risky tests, warnings, notices and deprecations |
| Specification | `kcode spec:check` | 8 passed, 0 warnings, 0 failed |
| Examples (§17.3) | `kcode docs:examples:run` | 13 examples: 8 passed, 0 failed, 5 illustrative |
| Security | `composer security` | no advisory in the toolchain; secret scan clean, self-test ok |

The five illustrative examples are fragments that say so on their first
line: the body of a decorator, a catch clause of the HTTP edge, the loop of
a configuration loader, and two flows that span several components.

## 2. Conformance rules (§29.2)

`tests/Conformance/ArfaConformanceTest.php` keeps the rules of QD-V40 and
adds two for 4.5.0:

| Rule | Status |
|---|---|
| Every type carries exactly one of `@api`, `@experimental`, `@internal` (§32.3) | pass: 79 types, all `@api` |
| No static analysis baseline; PHPStan at level max and Psalm at error level 1 | pass |

## 3. Production-readiness gates (§29.3)

| Gate | Status |
|---|---|
| G1 all §29.1 checks pass | pass |
| G2 docs meet C1–C5 | partial: the 21 types added since 2.10.0 meet them; see open item 1 |
| G3 no P0 in manual review | pass: no open P0 |
| G4 `arfa.level` and `asvs.level` declared | pass: ARFA 1.3 level 1, ASVS 5.0 level 1, under `extra.kariricode`, with `spec` 4.5.0 |
| G5 no known antipattern (§18) | pass for the code added since 2.9.0; the inherited deviations are listed by name (ADR-002) |
| G6 security gate (§24) | pass: no runtime dependency, audit and secret scan clean |

## 4. Open items

| Item | Owner |
|---|---|
| 1. The docblocks of the 54 inherited types and of the four 2.9.0 types (`CircuitBreaker`, `EnvironmentResolver`, `ValueProcessor`, `ConfigProvider`) do not meet C1–C5 (§17.1), and no `@api` type shows a fenced, runnable example yet (§17.3): the 21 documented types use the short form | next documentation release |
| 2. Signed tags for v2.12.3 (§32.2) | author |
| 3. The inherited deviations (ADR-002): `LoggerExtendedInterface` in `LoggerExtended.php`; `BaseProcessorAttribute` without `#[\Override]` and with a parameter name that differs from its interface's | 3.0.0 |
| 4. Psalm level 1 over `tests/` (QD-V40 open item 9) | next quality release |
