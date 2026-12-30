# QD-V4120-COMPLIANCE: kariricode/contract

Quality record of version 3.0.0 against KaririCode Specification 4.12.0 (§29.4).
The gates ran on 2026-12-30 on revision [`cae46b02c`](https://github.com/KaririCode-PHP/contract/commit/cae46b02cbe6a2dc44a51fbb4fe1481a2d3355db),
with PHP 8.4.29, the official KaririCode DevKit 1.15.0 (`kcode.phar`, SHA-256
`27d68088e0d467b7c1f2a3349dab10608198415d88ef086192c7b56169a1bc9a`) and the tools locked in `devkit.lock`.
The commits after it change only this record, the state of the consumers in
[CONTRACT-3-MIGRATION](CONTRACT-3-MIGRATION.md) and one paragraph of the README. The record of 2.18.0 is
[this file at `f7dd4f31d`](https://github.com/KaririCode-PHP/contract/blob/f7dd4f31d03c10627ec6607c74c3ef5604c846de/docs/quality/QD-V4120-COMPLIANCE.md).

- **Status: PASS** (G1, G4 and G5)

**Standards:** Specification 4.12.0; ARFA 1.3 level 1; ASVS 5.0 level 1 (`composer.json`, `extra.kariricode`).

G6, the security gate of §24, is decided from the receipt of the exact commit of the release (§24.7), so its
result cannot be in this file: the GitHub release publishes the receipt and the SHA-256 of its `SHA256SUMS`.

## Gates (§29.1)

| Check | Command | Budget | Measured | Result |
|---|---|---|---|---|
| Static analysis | `composer phpstan` | level max, no error, no baseline | no error | pass |
| Code style | `composer cs-check` | no file to fix (`@PER-CS3x0`) | 0 of 200 files | pass |
| Complexity | `composer complexity` | budgets of §13, cognitive complexity included | 104 methods within the budgets, 0 accepted | pass |
| Algorithmic cost | `composer perf-audit` | no finding outside the baseline (§13.3) | 68 files, 0 findings, 0 accepted | pass |
| Instruction counts | `kcode perf:cachegrind` | required on the request path or with a stated performance number (§13.4) | none declared: the package holds 68 interfaces and states no performance number (E-078) | not applicable |
| Unit tests | `composer test` | every suite passes; no failure, warning, deprecation or risky test | 285 tests, 4,058 assertions | pass |
| Coverage | `kcode test --coverage` | §19.5: 90% of the domain, 80% overall | 0 executable lines in 68 files, so there is no percentage | not applicable |
| Mutation | `composer mutation` | MSI and covered-code MSI at least 80%, or the proof of §19.4 (E-102) | the [proof below](#mutation-the-proof-of-194-e-102) succeeded; no score | not applicable |
| Conformance | `composer test-conformance` | the rules of §29.2 pass | 47 tests, 309 assertions, part of the suite above | pass |
| Type coverage | `composer psalm` | error level 1, no error, no baseline | no error | pass |
| Security | `composer security` | no advisory, no secret, the fail-closed suite passes (§24) | no advisory in the lock, 0 secrets, 11 fail-closed tests | pass |
| Specification | `kcode spec:check` | nothing failed | 7 checks passed, 1 warning: DevKit 1.15.0 checks against 4.11.0, and neither 4.11.1 nor 4.12.0 changed a check | pass |
| Examples (§17.3) | `kcode docs:examples:run` | every example that is not illustrative runs | 85 run, 5 illustrative | pass |

## Mutation: the proof of §19.4 (E-102)

Infection finds no code to mutate and ends with exit code 1. That is not a pass, and no score is computed.
§19.4 lets the mutation gate be *not applicable* to 3.0.0 alone, when a proof shows that nothing in the
package can be executed. `tools/contract3-e102/collect-ci.sh` made it on the revision above:

| What the proof binds or shows | Value |
|---|---|
| Tree of the revision | `3e9b203f533ef162a394d008fa2426cd5fb85282` |
| PHP files of `src/`: committed, exported in the package and autoloaded | the same 68 files, each with its SHA-256 |
| Declarations | 68 interfaces, and nothing else |
| Bodies | 104 methods and 20 property hooks, none with a body |
| Executable lines in the coverage report | 0 |
| PHPStan, Psalm and the tests | pass |
| Infection | exit code 1, no mutant, no score |

The complete evidence is the artifact `contract3-e102-evidence` of the CI run below (SHA-256 of the archive
`cfe9187eff62cd5afade39799effe83f6461c41d5098f5a78ac0ff30a6ae2976`), which GitHub keeps until 2027-03-30.
A run of the collector on a clean checkout of the same revision produced the same tree archive, declarations
and scope, byte for byte. CI makes the proof again on every commit, so the commit of the release has its own.

The consumers of what 3.0.0 removes, and the decision on each one (§32.4), are in
[CONTRACT-3-MIGRATION](CONTRACT-3-MIGRATION.md).

## Reproduction

[CI run 52757014011](https://github.com/KaririCode-PHP/contract/actions/runs/52757014011) ran every check above. Coverage is
the line report that the collector takes from the test run, with PCOV.

## Not automated

An independent reviewer decided these gates on 2026-12-30, on revision
`b7dc62655f082596bc61ba0f2311ff1811ecae3c`. The reviewer is an AI agent (Claude) that wrote
none of the changes. It refused the documents and the consumer inventory of an earlier revision,
`4ff605407`, and accepted them once they were corrected.

| Gate | Decision | What it rests on |
|---|---|---|
| G2, the content: C1–C5 of §17.1, the README rules of §17.2, and whether each document serves its kind (§17.6) | Accepted | The reviewer compared the changed documents with the code, the decision records and kariricode/logging, and counted the types, methods, properties, namespaces and tests again. The earlier revision named a replacement for two DI contracts that have none, lacked two links to SECURITY.md, and had false statements about the consumers and the tests. |
| G3: a manual review for P0 issues | Accepted, no P0 | `src/` removes the 21 types of §32.4 and the four DI contracts deprecated in 2.11.0, renames the four getters and changes nothing else. The tests refused each of ten signature changes that the reviewer tried. |
| G4: the declared levels have evidence | Accepted | ARFA 1.3 level 1 and ASVS 5.0 level 1 agree wherever they are stated. The tests that SPEC-001 §10 and SECURITY.md cite exist and test what they are cited for. |
| §19.4: mutation does not apply (E-102) | Accepted | A tokenizer grammar, Reflection and a dump of OPcache, all the reviewer's own, found 68 interfaces and no executable body. The evidence of CI has the same 68 digests. The collector refused 14 of 16 candidates that the reviewer had broken. The other two had a script outside `src/` that Composer does not load, and a deleted source file, which the compatibility test refuses. |
| §32.4: the removals (E-102) | Accepted | The difference between the APIs, computed by the reviewer, is the one that CONTRACT-3-MIGRATION lists. Its own search found the same consumers: PHP-Parser resolved the names in 2,977 files, and only dataflow uses a removed type. |

The revision of the gates merges 2.18.0 and applies the reviewer's last corrections in the reviewer's own
words: five in documents and one in a comment of a test. The 68 files of `src/` and the configuration are
the same in both revisions.

The reviewer read the results of the full test suites and the static analysis in the CI run and did not
repeat them. The package holds interfaces, so the review covers their documented meaning and not the
behaviour of any implementation. ASVS 16.5.1, a level 2 requirement, is met only in part and is not claimed,
as SECURITY.md states.

**The migration of the dependents (ADR-002).** ADR-002 publishes 3.0.0 together with the migration of its
dependents, and that point was open when the reviewer decided. It is closed: data-structure 2.2.0 has `items()`,
and the change of dataflow is ready in [dataflow #19](https://github.com/KaririCode-PHP/dataflow/pull/19).

A second independent reviewer, also an AI agent (Claude), reviewed what changed after `880f388` on 2026-12-30, on
revision `ca76c7874f229769e1a733d75769dbe3fbc74f35`, and confirmed the five decisions. It wrote none of the changes,
except one paragraph of the README and one sentence of the migration document, which it had asked for.
