# QD-V480-COMPLIANCE: kariricode/contract

Quality record against KaririCode Specification 4.8.1 (§29.4), written from
measured runs: the CI run of `main` at `cbc376d84a6cb67076e17510e3a946361d951979`
(2026-12-17), [run 50113745141](https://github.com/KaririCode-PHP/contract/actions/runs/50113745141), on PHP 8.4.29 with
KaririCode Devkit 1.9.0 (`kcode.phar`, SHA-256
`a60e91f4e53086d371afae19967cfca9de83092665de304c2cfe7f8d24176d4b`) and the
tools locked in `devkit.lock`. The component version is 2.17.1, released from this revision.

**Status: PASS** — every §29.1 check that applies ran and passed.

**Standards:** Specification 4.8.1; ARFA 1.3 level 1; ASVS 5.0 level 1 (`composer.json`, `extra.kariricode`).

## Gates (§29.1)

| Check | Command | Budget | Measured | Result |
|---|---|---|---|---|
| Code style | `composer cs-check` | 0 files to fix, @PER-CS3x0 | Found 0 of 127 files to fix | pass |
| Static analysis | `composer phpstan` | level max, 0 errors, no baseline | no errors | pass |
| Type coverage | `composer psalm` | error level 1, 0 errors, no baseline | no errors | pass |
| Complexity | `composer complexity` | §13 budgets | 182 methods within the §13 budgets of the Specification 4.8.0; 0 accepted breaches | pass |
| Algorithmic cost | `kcode perf:audit` | 0 findings outside the baseline | 93 file(s) in 22 ms, 0 finding(s), 0 accepted by the baseline | pass |
| Instruction counts | `composer perf-cachegrind` | required on the request path or with a stated performance number (§13.4) | not required: the package declares interfaces only and states no performance number | n/a |
| Unit tests | `composer test` | every suite passes; failOn* set | 364 tests, 4233 assertions | pass |
| Mutation | `composer mutation` | MSI and covered MSI ≥ 80% | covered-code MSI 100%, mutation code coverage 100%, 0 escaped | pass |
| Security | `composer security` | no advisory; secret scan clean | no advisory, secret-scan: 0 finding(s) | pass |
| Specification | `kcode spec:check` | 0 failed | passed (7 passed, 1 warning(s), 0 failed, 0 incomplete) | pass |
| Examples (§17.3) | `kcode docs:examples:run` | 0 failed | 21 examples: 16 passed, 0 failed, 5 illustrative not run. | pass |

PHPStan and Psalm run without a baseline, and the `perf:audit` baseline is empty. `psalm.xml` declares issue handlers (see the file).

The conformance suite runs inside `composer test`. Against Specification
4.8.0 it adds three checks to the earlier rules of §29.2: no name that
contradicts its declaration (§18, E-089; none, inherited code included),
the deprecation of `LoggerExtendedInterface` for its rename in 3.0.0
(E-088, ADR-014), and in `TestNamesTest` that every test carries `#[Test]`
and no `test` prefix (§19.8). The package declares no exception class, so
the shape of §8.4 and the families of a dependency's answers (E-073 to
E-076) have nothing to check, and `src/` holds no inline override
(E-077). `perf:audit` reports none of the rules `KC-PERF-001` to
`KC-PERF-008`. `kcode spec:check` warns once: kcode 1.9.0 checks the
rules of 4.8.0, which 4.8.1 keeps (E-093).

## Reproduction

CI repeats every row above on each push to `main` and on each pull request ([run 50113745141](https://github.com/KaririCode-PHP/contract/actions/runs/50113745141)).

## Not automated

Open, not scored (E-006):

- G2: the content criteria C1–C5 of the documentation, beyond the examples
  that run.
- G3: a manual review for P0 issues.
- The coverage floors of §19.5: CI does not publish a coverage report.

## Open items

| Item | Owner |
|---|---|
| Signed tag for the release (§32.2) | author |
| Dependency review in CI needs the repository's dependency graph | author |
