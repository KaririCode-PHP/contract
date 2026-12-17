# QD-V480-COMPLIANCE: kariricode/contract

Quality record against KaririCode Specification 4.8.0 (§29.4), written from
measured runs: the CI run of `main` at `e7c8a1e106b3ba8ad22e6751f15ced6aee543b63`
(2026-12-17), [run 50110185273](https://github.com/KaririCode-PHP/contract/actions/runs/50110185273), on PHP 8.4.29 with KaririCode Devkit
1.9.0, which CI builds from the devkit commit `825cd231e48e23a46873372f4e3b90632eb77d6c`
that its v1.9.0 tag names (no release PHAR was published yet), and the tools locked in
`devkit.lock`. The component version is 2.17.0, released from this revision.

**Status: PASS** — every §29.1 check that applies ran and passed.

**Standards:** Specification 4.8.0; ARFA 1.3 level 1; ASVS 5.0 level 1 (`composer.json`, `extra.kariricode`).

## Gates (§29.1)

| Check | Command | Budget | Measured | Result |
|---|---|---|---|---|
| Code style | `composer cs-check` | 0 files to fix, @PER-CS3x0 | Found 0 of 127 files to fix | pass |
| Static analysis | `composer phpstan` | level max, 0 errors, no baseline | no errors | pass |
| Type coverage | `composer psalm` | error level 1, 0 errors, no baseline | no errors | pass |
| Complexity | `composer complexity` | §13 budgets | 182 methods within the §13 budgets of the Specification 4.8.0; 0 accepted breaches | pass |
| Algorithmic cost | `kcode perf:audit` | 0 findings outside the baseline | 93 file(s) in 18 ms, 0 finding(s), 0 accepted by the baseline | pass |
| Instruction counts | `composer perf-cachegrind` | required on the request path or with a stated performance number (§13.4) | not required: the package declares interfaces only and states no performance number | n/a |
| Unit tests | `composer test` | every suite passes; failOn* set | 364 tests, 4233 assertions | pass |
| Mutation | `composer mutation` | MSI and covered MSI ≥ 80% | covered-code MSI 100%, mutation code coverage 100%, 0 escaped | pass |
| Security | `composer security` | no advisory; secret scan clean | no advisory, secret-scan: 0 finding(s) | pass |
| Specification | `kcode spec:check` | 0 failed | passed (8 passed, 0 warning(s), 0 failed, 0 incomplete) | pass |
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
`KC-PERF-008`.

## Reproduction

CI repeats every row above on each push to `main` and on each pull request ([run 50110185273](https://github.com/KaririCode-PHP/contract/actions/runs/50110185273)).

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
