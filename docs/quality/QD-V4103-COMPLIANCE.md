# QD-V4103-COMPLIANCE: kariricode/contract 2.17.3 candidate

**Status: BLOCKED (not admitted).** Reviewed 2026-12-27 against signed
Specification 4.10.3 and admitted DevKit 1.14.0, whose bundled Specification
4.10.1 rules relevant to Contract remain unchanged by E-100. The declared
Specification remains 4.8.1; ARFA 1.3 level 1 and ASVS 5.0 level 1 remain
unchanged. No full admission or promotion claim is made. The proposed
patch release is not published.

The measured candidate `564b1582a614c6775e9e1b1ac545926639e0bc4a` (tree `e90f3aa8aad1589dc0a6916a22c47e0135169140`)
changes engineering tooling, documentation and tests only; src/, runtime
manifest and runtime lock are identical to main. This subsequent quality
record and changelog update must be included in the final hosted proof.

DevKit 1.14.0 PHAR SHA-256
`02abb14ae870e1a0c11c337f031057e48ac8541bba5bc97f5600d2f0f260e86b`,
signed tag and source-workflow attestation independently checked.
PHP 8.4.29 locally, Xdebug 3.4.5 for line and branch evidence.

| Check (§29.1) | Command | Measured | Result |
|---|---|---|---|
| Style, PHPStan max, Psalm 1, PHPUnit | `kcode quality` | 4/4 tools, no errors; serial CPU only due to unavailable parallel sockets | PASS |
| PHP tests | `kcode test` | 366 tests, 4247 assertions | PASS |
| Conformance | `kcode test --testsuite=conformance` | 45 tests, 279 assertions | PASS |
| Fail-closed | `kcode test --group=fail-closed` | 8 tests, 31 assertions | PASS |
| Coverage | `kcode test --coverage --path-coverage` | lines 5/5, branches 4/4, paths 4/4, methods 4/4 (100%) | PASS |
| Mutation | `kcode run infection` | 7/7 killed, covered MSI and mutation coverage 100% | PASS |
| Architectural complexity | `kcode complexity src tools/complexity-baseline.json` | 182 methods, zero hard exceptions; first-party PHPStan extension with ceiling 15 | PASS |
| Algorithm audit | `kcode perf:audit` | zero findings | PASS |
| Instruction counts | §13.4 | Interfaces and attribute metadata, no request-path performance claim | NOT APPLICABLE |
| Configuration | `kcode spec:check --repository=KaririCode-PHP/contract` | 7 passed, existing declaration-version warning, 0 failed | PASS |
| Documentation | `kcode docs:lint`, `docs:references`, `docs:examples:run` | 16 runnable examples passed, 5 illustrative; zero issues | PASS |
| Dependency/security | `kcode security:scan`, `kcode secret:scan`/self-test | prior exact owner-approved scan 5/6 controls complete, no findings; toolchain audit DNS error, no final six-provider evidence | BLOCKED |

The common owner-approved risk-based remediation targets are recorded in
[SECURITY.md](../../SECURITY.md) and verified by the document-level
conformance test for ASVS V15.1.1. That evidence is not certification
of downstream implementations or operational response performance.

## Reproduction and open items

The previous candidate b23a4d0 had green
[CI run 52109854879](https://github.com/KaririCode-PHP/contract/actions/runs/52109854879).
This revision was locally measured; final remote candidate CI and
independently configured six-provider G6 evidence remain mandatory.
No audit, finding, or security gate is waived by the absence of runtime
Composer packages.

- G1/G6 BLOCKED: toolchain provider cannot resolve repo.packagist.org in
  the isolated local environment; the ordinary audit passed but cannot
  substitute for the unified G6 verdict. Re-run with exact approved hosted
  configuration and verify all six providers against the final tree.
- G4 PASS: existing ARFA and ASVS level declarations meet the component
  minimum; not a promotion.
- G2/G3: changed documentation and tests reviewed with no new P0;
  whole-component independent content review remains distinct.
- G5: explicit conformance passed; older supported API compatibility
  decisions are not removed by this tooling-only candidate.
- Signed release tag and final applicable admission record are pending.
