# QD-V4103-COMPLIANCE: kariricode/contract 2.17.3 candidate

**Status: measured automated checks passed; publication pending.** Reviewed 2026-12-27 against signed
Specification 4.10.3 and admitted DevKit 1.14.0, whose bundled Specification
4.10.1 rules relevant to Contract remain unchanged by E-100. The declared
Specification remains 4.8.1; ARFA 1.3 level 1 and ASVS 5.0 level 1 remain
unchanged. The measured successor evidence below updates the earlier candidate disposition; final publication requires exact promotion checks.

The predecessor `eda0220a19e617d21cc4651c9ea8284100483842` (tree
`9a4ccd3eb6e2c7017c74e9d8024f39001b47427c`) changed engineering tooling,
documentation and tests. This successor builds on the hosted-gated candidate c9600bb and completes the documented §17 public
type criteria and corrects three stale or misleading API descriptions. All 93
source files have identical executable PHP token streams to main; the Composer
runtime manifest and lock are unchanged. The current documentation and test
changes require a fresh exact-tree CI and G6 scan.

DevKit 1.14.0 PHAR SHA-256
`02abb14ae870e1a0c11c337f031057e48ac8541bba5bc97f5600d2f0f260e86b`,
signed tag and source-workflow attestation independently checked.
PHP 8.4.29 locally, Xdebug 3.4.5 for line and branch evidence.

| Check (§29.1) | Command | Measured | Result |
|---|---|---|---|
| Style, PHPStan max, Psalm 1, PHPUnit | `kcode quality` | 4/4 tools, no errors; serial CPU only due to unavailable parallel sockets | PASS |
| PHP tests | `kcode test` | 367 tests, 4248 assertions | PASS |
| Conformance | `kcode test --testsuite=conformance` | 46 tests, 280 assertions | PASS |
| Fail-closed | `kcode test --group=fail-closed` | 8 tests, 31 assertions | PASS |
| Coverage | `kcode test --coverage --path-coverage` | lines 5/5, branches 4/4, paths 4/4, methods 4/4 (100%) | PASS |
| Mutation | `kcode run infection` | 7/7 killed, covered MSI and mutation coverage 100% | PASS |
| Architectural complexity | `kcode complexity src tools/complexity-baseline.json` | 182 methods, zero hard exceptions; first-party PHPStan extension with ceiling 15 | PASS |
| Algorithm audit | `kcode perf:audit` | zero findings | PASS |
| Instruction counts | §13.4 | Interfaces and attribute metadata, no request-path performance claim | NOT APPLICABLE |
| Configuration | `kcode spec:check --repository=KaririCode-PHP/contract` | 7 passed, existing declaration-version warning, 0 failed | PASS |
| Documentation | `kcode docs:lint`, `docs:references`, `docs:examples:run` | 109 runnable examples passed, 5 existing illustrative; zero issues | PASS |
| Dependency/security | `kcode security:scan`, `kcode secret:scan`/self-test | predecessor exact hosted 6/6 controls complete and passed; successor awaits exact proof | BLOCKED |

The common owner-approved risk-based remediation targets are recorded in
[SECURITY.md](../../SECURITY.md) and verified by the document-level
conformance test for ASVS V15.1.1. That evidence is not certification
of downstream implementations or operational response performance.

## Independent review and provenance

The owner-approved hosted G6 scan for predecessor `eda0220` completed all
six providers and the fail-closed suite with no findings. Its artifacts,
including all 24 checksums, source and lock digests, policy and configuration
were independently checked against the admitted receipt verifier.

- [CI and hosted G6 run 52112081411, Contract job 161137274941](https://github.com/KaririCode-PHP/devkit/actions/runs/52112081411/job/161137274941).
- Source archive SHA-256: `a393f43aa24fbf74ced5e1c5dc498e9a58ab9b80d547ffc6fa9e137831b209f2`.
- Owner-approved hosted configuration SHA-256:
  `b703af954518c72d69eab9cf33c8060a2964c374592fc427b7d09c12248dc71d`.
- Policy SHA-256: `7ea49710bc6e7d638b83fec1c08efb065a69e2e5865c3d37f87d8bfd4528dbf2`.
- Evidence receipt SHA-256: `4ac645f38b65282d2ceef429af0d280f06ef47510b28025184695937573b6136`.

The exact c9600bb successor was also independently verified by the admitted
receipt verifier in [hosted run 52117334513](https://github.com/KaririCode-PHP/devkit/actions/runs/52117334513)
(artifact 17979620586, archive SHA-256
`bf305060960f673cf5c590c33df4497ce14d6842070de33682d187ab573d315a`), with
all six providers and all 24 artifact checksums passing, and its
[CI run 52114026633](https://github.com/KaririCode-PHP/contract/actions/runs/52114026633)
passed. The new executable-example successor requires its own exact receipt.

The predecessor proof addresses the local DNS limitation without changing
provider isolation or accepting an ordinary Composer audit as a substitute.
It does not attest the successor. The active owner approval still requires
the same policy and provider configuration.

### G2 — documentation review

Reviewed all 93 public type docblocks against §17 C1–C5. The prior test
covered only 35 types. The remaining 58 now state their purpose,
preconditions, thread-safety, side effects, example and references; the
conformance test checks these fields and a source link in every public type.
The three inaccurate descriptions (ProcessorRegistry Map return,
Serializable input type, and ClientSafe example lacking a trusted edge
classification) were corrected. All 93 public types now also have a fenced PHP block executed by the
admitted DevKit with assertions enabled (§17.3). Existing unit fixtures
and deliberately small reference implementations in tests/Documentation
exercise the actual interfaces. They do not represent production adapters,
B+ tree or heap performance, or certification of downstream implementations.
The conformance suite rejects a missing, unasserted or illustrative API
example. The five earlier illustrative documentation fragments remain
explicitly marked and are not substituted for these 93 examples.
The inherited API and all existing deprecation notices are retained.

### G3 — independent technical review

The source-token comparison and historic API snapshots show no changed
runtime instructions or signatures; no new P0 defect was identified in
the reviewed migration and documentation changes. The refusal and isolation
tests exercise the contract boundaries; downstream implementations must
enforce them independently. This review does not claim to certify downstream
applications.

### G5 — normative rules and compatibility dispositions

Every conformance test passed; no new or undisposed API naming, tier,
immutability, dependency or signature violation was found. The established
2.x compatibility decisions (ADR-002, ADR-009, ADR-014) are retained,
including BaseProcessorAttribute, inherited getters and naming deviations.
The conformance suite rejects additional deviations and stale allowances.
Removing inherited exceptions requires the documented coordinated 3.0.0
transition; this candidate does not claim absolute zero historical deviations.

### G4 and ASVS level 1 scope

The package declares ARFA 1.3 level 1 and ASVS 5.0 level 1. All 70 level-1
requirements of OWASP ASVS 5.0 were screened against the package boundary:
V1–V14 (67 requirements) rely on an implementing application accepting,
processing or transmitting external data and are not applicable to this
interface and attribute-metadata package. V15.3.1 addresses the data exposed
by an application; this library exposes no endpoint. V15.1.1 is addressed by
the approved risk-based policy in SECURITY.md and its conformance test.
V15.2.1 has no shipped Composer runtime dependencies other than the PHP
requirement. The engineering lock is controlled by the admitted DevKit.
A live Composer maintenance observation (2026-12-27, full locked inventory,
not the isolated security provider) returned 39 outdated toolchain packages
and no abandoned packages; the old scorer was removed. Newer releases alone
do not establish a security finding or a breached risk-based deadline.
Updates must be separately assessed under the owner policy; an audit with zero
advisories does not by itself demonstrate timely maintenance. No downstream
ASVS assertion or level promotion is made.

## Admission status

- G1: exact successor local gates passed; final remote CI and G6 remain open.
- G2: public type review and runnable examples completed, subject to the required maintainer approval.
- G3: no new P0 identified by independent technical review.
- G4: declared component minimums unchanged.
- G5: documented 2.x compatibility dispositions retained as above.
- G6: exact predecessor passed, successor hosted scan remains pending.
- Signed release tag and final applicable admission record are pending.

## Final candidate measurement (2026-12-28)

**Measured component version:** 2.17.3. Source revision `99c47fa59446dcd1ede51ccb15624965000e8cf8`,
tree `1699eae84ec4b24bfb33ae5cd3399a8f238dd973`, Git archive SHA-256
`bc15853fc422fbe3a23a263746604afdb62abbe6a00c6a42e7cb7260806c1754`.

- [Exact hosted CI](https://github.com/KaririCode-PHP/contract/actions/runs/52213725743)
  passed every reported required job. 367 tests / 4,248 assertions; 110 executable examples (five illustrative); seven direct mutation kills; no runtime instruction changes; no runtime dependencies.
- [Independent owner-governed G6 run](https://github.com/KaririCode-PHP/devkit/actions/runs/52214142091)
  completed on this exact candidate using signed DevKit 1.14.2. All six
  required providers completed with zero findings, every recorded exit
  was zero, and the fail-closed group passed (8 tests / 31 assertions).
- The owner-control revision was `572f8cf57cd3079cd3f070dc467e229f2178b372`;
  the manifest SHA-256 was
  `0d71d5c2398b66b4a68874bb40224d4e961f68efd9bfe8340511cde65200a3dc`.
  All receipt manifest checksums and committed lock hashes were verified,
  as were source, tree, configuration and policy. The admitted verifier
  independently recomputed a valid passing decision for receipt SHA-256
  `311eff636606d3978c85257f96f1f5c302dead59ae276db2ae4132cddff615f8`.
- G2 content and G3 no-P0 remain manual, non-numerical reviewer
  dispositions; earlier reviewed scope and the independently reviewed
  documentation and runtime diff remain recorded above. No broader
  certification of downstream implementations or previously unreviewed
  paths is asserted. G4 retains the declared levels. Existing normative
  compatibility dispositions remain unchanged.

This is a documentation-only promotion successor of the exact measured
candidate, not a self-referential claim. The final hosted CI, fresh
revision-bound independent G6 evidence, signed tag, SBOM and publication
verification are external promotion receipts and must be recorded against
the final candidate and release.
