# Contract 3.0 migration ledger

Status: **in progress; not admitted**.

Baseline: signed v2.17.4, main `6b29e4867a790b0f839bce9e68ac81180f7e7f8a`.
Specification 4.11.0; DevKit 1.15.0.

| Workstream | Disposition |
|---|---|
| ADR-005 deprecated DI contracts | Removed; historical API snapshots retained and exact removal tested |
| ADR-015 (supersedes ADR-014) | All 16 logging contracts removed in the candidate; consumer migration pending |
| ADR-016 | Five superseded processor contracts removed in the candidate; consumer migration pending |
| ADR-002 inherited collection deviations | Collection items and B+ tree queries migrated; order exposed as a read-only property contract; consumer validation pending |
| ADR-002 other inherited deviations | Remaining deviations require explicit disposition; only authorized removals implemented |
| Exception 3.x | Pending Contract 3.0 candidate validation |
| Parser | Pending Contract ^3.0 and Exception ^3.0 integration, including competitive performance gates |
| §32.3 collection deprecation | Compatible 2.18.0 bridge proposed in [#63](https://github.com/KaririCode-PHP/contract/pull/63); the exact candidate `2747083` passed hosted CI and local checks; successor `59c6106` records all approved deprecations but has 15 Psalm DeprecatedInterface findings on unchanged cross-family signatures; admission and publication remain pending |
| Remaining consumers | Inventory, migrate in dependency order, test and admit each package; the four-library parallel workstream is recorded below |
| G1–G6 | Not yet established for 3.0 |

No 3.0 tag, release, or admission is implied. The historical 2.x quality
record is not evidence of admission for this candidate. Keep this branch
unmerged until the full candidate and its consumer migrations are validated.

## Candidate verification on 2026-12-29

The major candidate `8e920efe85e81d370ccdb37dbbe0663bb6351da8`
(tree `94d13962239ebf9a2e62e686fc46ed727e64dbe1`) passed
[hosted CI](https://github.com/KaririCode-PHP/contract/actions/runs/52544172007).
A fresh local checkout using PHP 8.4.29 and DevKit 1.15.0
also passed 343 tests, 4,177 assertions, 106 executable examples,
style, PHPStan, Psalm, mutation, specification, algorithmic cost and
complexity checks (159 methods within budget).
The separate minor candidate `2747083a061594dcca9fcc09df6f71b4220c48b9`
passed [hosted CI](https://github.com/KaririCode-PHP/contract/actions/runs/52548413186)
and a fresh local run with 368 tests, 4,252 assertions, style, PHPStan,
Psalm and seven of seven mutants killed. Neither result establishes admission.

## Parallel consumer handoff

The following consumer PR heads and successful hosted CI runs were
independently checked on 2026-12-29. All target main and remain drafts.
The final column records the parallel worker's experimental compatibility
report against the major candidate above; it is not independent admission
evidence or a published dependency constraint.

| Consumer candidate | Head | Hosted CI | Contract 3.0 laboratory result (reported) |
|---|---|---|---|
| [Data Structure #32](https://github.com/KaririCode-PHP/data-structure/pull/32) | `521b1b0` | [52573294201](https://github.com/KaririCode-PHP/data-structure/actions/runs/52573294201) | Incompatible as submitted; separate `items()` migration reportedly passes 246 tests |
| [Property Inspector #37](https://github.com/KaririCode-PHP/property-inspector/pull/37) | `366b154` | [52573280079](https://github.com/KaririCode-PHP/property-inspector/actions/runs/52573280079) | 118 tests passed |
| [Class Discovery #30](https://github.com/KaririCode-PHP/class-discovery/pull/30) | `bd638cb` | [52574676490](https://github.com/KaririCode-PHP/class-discovery/actions/runs/52574676490) | 413 tests passed |
| [Processor Pipeline #33](https://github.com/KaririCode-PHP/processor-pipeline/pull/33) | `9d38843` | [52573287471](https://github.com/KaririCode-PHP/processor-pipeline/actions/runs/52573287471) | 309 tests passed |

The reported Data Structure patch has not been merged into its compatibility
release. Coordinate migration after the approved Contract version is published.
The other three reports are promising but must be repeated against the final
major release and their exact consumer candidates. ADR-015 and ADR-016 were approved by the maintainer on 2026-12-29.
The candidate removes the exact approved families; prior release history is
preserved. No unapproved public API removal is authorized.


## Major candidate gates after removal

PHP 8.4.29 and signed DevKit 1.15.0: 284 tests and 4,049 assertions;
PHPStan, Psalm, coding style, complexity (104 methods), specification
checks (8/8), and algorithmic audit (68 files; zero findings) passed.
All 68 production files declare interfaces. Infection exits nonzero
with `No source code was executed by the test framework`: there are no
implementation bodies left to mutate. No mutation score is asserted,
no configuration or threshold is altered, and G1 remains blocked until
the applicability is resolved through the official engineering workflow.
The minor-bridge analyzer findings remain separate and unresolved.
