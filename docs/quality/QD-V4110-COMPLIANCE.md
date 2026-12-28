# QD-V4110-COMPLIANCE: kariricode/contract

Quality record of version 2.17.4 against KaririCode Specification 4.11.0 (§29.4).
The gates ran on 2026-12-28 on revision [`8e9782631`](https://github.com/KaririCode-PHP/contract/commit/8e9782631bf0fc4a6c49c676018bd9cb2b3a64ee),
with PHP 8.4.29, the official KaririCode DevKit 1.15.0 (`kcode.phar`, SHA-256
`27d68088e0d467b7c1f2a3349dab10608198415d88ef086192c7b56169a1bc9a`) and the tools locked in `devkit.lock`.
The commits after it add these results and corrections of documents, and change nothing else.

- **Status: PASS** (G1, G4 and G5)

**Standards:** Specification 4.11.0; ARFA 1.3 level 1; ASVS 5.0 level 1 (`composer.json`, `extra.kariricode`).

G6, the security gate of §24, runs on the exact commit of the release, so its result cannot be
in this file: the GitHub release carries its evidence.

## Gates (§29.1)

| Check | Command | Budget | Measured | Result |
|---|---|---|---|---|
| Static analysis | `composer phpstan` | level max, no error, no baseline | no error | pass |
| Code style | `composer cs-check` | no file to fix (`@PER-CS3x0`) | 0 of 154 files | pass |
| Complexity | `composer complexity` | budgets of §13, cognitive complexity included | 182 methods within the budgets, 0 accepted | pass |
| Algorithmic cost | `composer perf-audit` | no finding outside the baseline (§13.3) | 93 files, 0 findings, 0 accepted | pass |
| Instruction counts | `kcode perf:cachegrind` | required on the request path or with a stated performance number (§13.4) | none declared: the package declares interfaces, enums and attributes, and states no performance number (E-078) | not applicable |
| Unit tests | `composer test` | every suite passes; no failure, warning, deprecation or risky test | 367 tests, 4,248 assertions | pass |
| Coverage | `kcode test --coverage` | §19.5: 90% of the domain, 80% overall | lines: 100.00% (5 of 5); branches: 100.00% (4 of 4) | pass |
| Mutation | `composer mutation` | MSI and covered-code MSI at least 80% (§19.4) | covered-code MSI 100%, 7 mutants | pass |
| Conformance | `composer test-conformance` | the rules of §29.2 pass | 46 tests, 280 assertions, part of the suite above | pass |
| Type coverage | `composer psalm` | error level 1, no error, no baseline | no error | pass |
| Security | `composer security` | no advisory, no secret, the fail-closed suite passes (§24) | no advisory in the lock, 0 secrets, 11 fail-closed tests | pass |
| Specification | `kcode spec:check` | nothing failed | 8 checks passed, 0 warnings | pass |
| Examples (§17.3) | `kcode docs:examples:run` | every example that is not illustrative runs | 110 run, 5 illustrative | pass |

## Reproduction

[CI run 52354011309](https://github.com/KaririCode-PHP/contract/actions/runs/52354011309) ran every check above except coverage,
which CI does not repeat. Coverage ran on the same revision in a container without network, with PCOV for lines and Xdebug for branches, PHP 8.4.27: `kcode test --coverage`, and PHPUnit with `--path-coverage`.

## Not automated

An independent reviewer decided these gates on 2026-12-28, on revision
`8e9782631bf0fc4a6c49c676018bd9cb2b3a64ee`. The reviewer is an AI agent (Claude) that wrote
none of the changes. Another such agent had reviewed the library in depth before.

| Gate | Decision | What it rests on |
|---|---|---|
| G2, the content: C1–C5 of §17.1, the README rules of §17.2, and whether each document serves its kind (§17.6) | Accepted | An earlier review compared the README, the specification and the changed docblocks with the code and with the packages that implement the interfaces. This review read every later change, the 2.17.4 changelog section, SECURITY.md, and the introduction, overview, features and conformance sections of the README; three links that still named the previous quality record were listed for correction. |
| G3: a manual review for P0 issues | Accepted, no P0 | The earlier manual review found no critical defect. With comments removed, src/ is still identical to 2.17.3; the later changes touch only documents, the CI pins, a Composer script and test groups, and the 11 fail-closed tests pass. |
| G4: the declared levels have evidence | Accepted | The declared levels, ARFA 1.3 level 1 and ASVS 5.0 level 1, did not change and agree in composer.json, README, specification and SECURITY.md. The earlier review confirmed that the tests named in the ASVS map exist; three refusals of the circuit breaker and rate limiter contracts have since joined the fail-closed group. |

The decision covers the commits after that revision as well: they add 2 corrections of documents in the reviewer's own words and this record,
and change nothing else.

The package holds interfaces, so the review covers their documented meaning and not the behaviour of any implementation. The full test suites and the static analysis were not repeated by the reviewer; the quality record gives their results. ASVS 16.5.1 is partial evidence at the contract level, as SECURITY.md states. No open point was left.
