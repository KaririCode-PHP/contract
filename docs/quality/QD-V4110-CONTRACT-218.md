# Contract 2.18 deprecation candidate — quality record

**Status: BLOCKED; not admitted.** Specification 4.11.0, DevKit 1.15.0,
ARFA 1.3 level 1 and ASVS 5.0 level 1. Historical 2.17.4 evidence is kept
unchanged.

The measured remote revision [009e4c5](https://github.com/KaririCode-PHP/contract/commit/009e4c5c46e29a6f9d08855b2260c734731a4cb6)
has tree `8077d1314c0dd2fb7a90e32e6ec35b42289267c4`. [CI run
52545245852](https://github.com/KaririCode-PHP/contract/actions/runs/52545245852)
passed. Local measurements used PHP 8.4.29 and the official DevKit 1.15.0,
PHAR SHA-256 `27d68088e0d467b7c1f2a3349dab10608198415d88ef086192c7b56169a1bc9a`.

| Control | Measured evidence on reviewed revision | Disposition |
|---|---|---|
| Tests | 368 tests, 4,252 assertions; no failure | PASS |
| Conformance | 47 tests, 284 assertions | PASS |
| Coverage | Xdebug 3.4.5: lines 5/5, branches 4/4, paths 4/4 | PASS |
| Mutation | 7 generated and 7 killed, MSI and covered MSI 100%, no other outcomes | PASS |
| Analysis | PHPStan and Psalm passed | PASS |
| Style and complexity | Style passed; 182 methods within budgets, zero accepted breaches | PASS |
| Examples | 110 executable examples passed, five illustrative not executed | PASS |
| Specification and documentation checks | Passed | PASS |
| Instruction counts | No executable request-path workload or performance claim in this interface package (§13.4) | NOT_APPLICABLE |
| G1 final candidate | Rerun checks on subsequent changes; final security evidence still required | BLOCKED |
| G2 | Independent review of deprecation docs passed with a SPEC-001 traceability correction requested | BLOCKED; final review pending |
| G3 | Independent review of measured revision found no P0; no source token or signature change | PASS for reviewed revision |
| G4 | Declarations unchanged and consistent | PASS for reviewed revision |
| G5 | No new antipattern or enlarged allowance; historical 2.x deviations remain explicitly tracked | BLOCKED; final disposition pending |
| G6 | Independent final candidate-bound security admission not established here | BLOCKED |

The four collection getter deprecation markers name 2.18.0, their replacement,
and Contract 3.0. Nine historical API snapshots remain unmodified. The
independent review confirmed the source tokens, dependencies, workflow,
analyzer settings, and public signatures are unchanged. This successor
adds the requested SPEC-001 traceability and tests the complete marker
rather than only its prefix. Those changes require their own CI result.

## Approved deprecation extension (2026-12-29)

ADR-015 and ADR-016 were accepted by the maintainer. The current candidate
adds the twenty new type deprecations and revises the upgrade guidance of
the logger interface deprecated in 2.17.0. All nine historical snapshots
are unchanged. Local PHP 8.4.29 / DevKit 1.15.0 checks: 369 tests,
4,272 assertions, 110 executable examples, style, PHPStan, specification,
documentation lint and complexity passed.

Psalm reports 15 DeprecatedInterface diagnostics: thirteen in the
deprecated logging family and two on the native interface declarations
of the deprecated BaseProcessorAttribute. No source signature was changed,
no diagnostic was suppressed, and the configuration remains unchanged.
G1 is FAIL for this candidate until a conforming resolution is established.
G2, G3, G5 and G6 must still be established on the final candidate.
No release or admission is implied.
