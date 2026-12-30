# QD-V4120-COMPLIANCE: kariricode/contract

Quality record of version 2.18.0 against KaririCode Specification 4.12.0 (§29.4).
The gates ran on 2026-12-30 on revision [`8b486c721`](https://github.com/KaririCode-PHP/contract/commit/8b486c721807e4c79d3dde16ac2cf3fec275f988),
with PHP 8.4.29, the official KaririCode DevKit 1.15.0 (`kcode.phar`, SHA-256
`27d68088e0d467b7c1f2a3349dab10608198415d88ef086192c7b56169a1bc9a`) and the tools locked in `devkit.lock`.
The commits after it add these results and corrections of documents, and change nothing else.

- **Status: PASS** (G1, G4 and G5)

**Standards:** Specification 4.12.0; ARFA 1.3 level 1; ASVS 5.0 level 1 (`composer.json`, `extra.kariricode`).

G6, the security gate of §24, is decided from the receipt of the exact commit of the release (§24.7), so its
result cannot be in this file: the GitHub release publishes the receipt and the SHA-256 of its `SHA256SUMS`.

## Gates (§29.1)

| Check | Command | Budget | Measured | Result |
|---|---|---|---|---|
| Static analysis | `composer phpstan` | level max, no error, no baseline | no error | pass |
| Code style | `composer cs-check` | no file to fix (`@PER-CS3x0`) | 0 of 154 files | pass |
| Complexity | `composer complexity` | budgets of §13, cognitive complexity included | 182 methods within the budgets, 0 accepted | pass |
| Algorithmic cost | `composer perf-audit` | no finding outside the baseline (§13.3) | 93 files, 0 findings, 0 accepted | pass |
| Instruction counts | `kcode perf:cachegrind` | required on the request path or with a stated performance number (§13.4) | none declared: the package holds 92 interfaces and one abstract class, and states no performance number (E-078) | not applicable |
| Unit tests | `composer test` | every suite passes; no failure, warning, deprecation or risky test | 368 tests, 4,253 assertions | pass |
| Coverage | `kcode test --coverage` | §19.5: 90% of the domain, 80% overall | lines: 100.00% (5 of 5); branches: 100.00% (4 of 4) | pass |
| Mutation | `composer mutation` | MSI and covered-code MSI at least 80% (§19.4) | MSI 100%, covered-code MSI 100%, 7 mutants | pass |
| Conformance | `composer test-conformance` | the rules of §29.2 pass | 47 tests, 285 assertions, part of the suite above | pass |
| Type coverage | `composer psalm` | error level 1, no error, no baseline | no error | pass |
| Security | `composer security` | no advisory, no secret, the fail-closed suite passes (§24) | no advisory in the lock, 0 secrets, 11 fail-closed tests | pass |
| Specification | `kcode spec:check` | nothing failed | 7 checks passed, 1 warning: DevKit 1.15.0 checks against 4.11.0, and neither 4.11.1 nor 4.12.0 changed a check | pass |
| Examples (§17.3) | `kcode docs:examples:run` | every example that is not illustrative runs | 110 run, 5 illustrative | pass |

## Reproduction

[CI run 52755103913](https://github.com/KaririCode-PHP/contract/actions/runs/52755103913) ran every check above except coverage,
which CI does not repeat. Coverage ran on the same revision in a container without network, with Xdebug and PHP 8.4.27:
PHPUnit with `--path-coverage`.

## Not automated

An independent reviewer decided these gates on 2026-12-30, on revision
`8b486c721807e4c79d3dde16ac2cf3fec275f988`. The reviewer is an AI agent (Claude) that wrote
none of the changes. It refused the documents of an earlier revision, `59a251459`, and accepted them
once they were corrected.

| Gate | Decision | What it rests on |
|---|---|---|
| G2, the content: C1–C5 of §17.1, the README rules of §17.2, and whether each document serves its kind (§17.6) | Accepted | The reviewer compared the changed documents and docblocks with the code, and counted the types, methods, properties and namespaces again. The earlier revision named a replacement for two DI contracts that have none, lacked two links to SECURITY.md, and listed two defects that 2.12.3 had corrected. |
| G3: a manual review for P0 issues | Accepted, no P0 | By Reflection the API equals the one of 2.17.4. Each deprecated getter has its name in 3.0.0. No change of CI or of a script weakens a gate. |
| G4: the declared levels have evidence | Accepted | ARFA 1.3 level 1 and ASVS 5.0 level 1 agree wherever they are stated. The tests that SPEC-001 §10 and SECURITY.md cite exist and test what they are cited for. |

The commit after that revision adds this record and corrects one sentence of SPEC-001 in the reviewer's
own words. It changes nothing else.

The reviewer read the results of the full test suites, the static analysis and the mutation campaign in the
CI run and did not repeat them. The package holds interfaces, so the review covers their documented meaning
and not the behaviour of any implementation. ASVS 16.5.1, a level 2 requirement, is met only in part and is
not claimed, as SECURITY.md states. No open point was left.
