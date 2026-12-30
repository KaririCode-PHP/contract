# Security Policy

## Policy boundaries

This policy covers official KaririCode releases and this repository's
published material. An upstream flaw is in scope even if first found in a
downstream application. Use synthetic data in reports; do not send credentials,
customer data, or production dumps.

Application teams review their integrations and operate their own deployments.
This policy does not offer incident response for third-party systems, a fixed
service level, or any additional warranty. It does not change the applicable
license, separate written agreements, or rights and obligations under
applicable law. This policy is not permission to test any system.

## Supported versions

| Version | Supported |
|---|---|
| 3.0 candidate (PHP 8.4+) | not yet released; admission pending |
| 2.x (PHP 8.4) | yes |
| 2.8.x (PHP 8.3) | no: superseded by 2.9.0 and later |

## Reporting a vulnerability

Report it privately through GitHub's
[security advisories](https://github.com/KaririCode-PHP/contract/security/advisories/new),
or by e-mail to [security@kariricode.org](mailto:security@kariricode.org). Please do not open a public
issue. Include the affected release and contract, the expected and observed
behaviour, and a minimal synthetic reproduction.

## Scope

The 3.0 candidate contains interface declarations only: it runs no
I/O, keeps no state and has no runtime package dependency beyond PHP. Its security properties
are the ones its contracts state for their implementations, so a contract
whose wording leads implementations into an unsafe design is in scope.
Flaws of an implementation belong to the component that implements it.

## Threat model

The assets are stable, unambiguous public signatures, the meaning of
security-relevant interfaces, and the integrity of the distributed package.
The actors are the author, downstream implementers and callers, CI providers,
and untrusted inputs received by downstream implementations. The package
boundary ends at its contractual types; authenticating requests,
executing authorization, reading external input and storing secrets are
outside this boundary. The following are design threats, not confirmed
exploits.

| Threat (STRIDE) | Control at this boundary | Residual risk | ASVS 5.0 relationship |
|---|---|---|---|
| Spoofing or elevation through an absent or anonymous caller | `Security\Identity` states that anonymity has no granted roles or scopes; negative fixture controls check this contract | An authenticator must validate credentials and an authorizer must require appropriate permissions | Downstream authentication/authorization requirements; not claimed here |
| Tampering with context slot identity | `Context\ContextStorage` defines typed, isolated slots; the fixture refuses a value of a different type without replacing the previous value | Implementations must enforce the type and clear the context at the execution boundary | Downstream authorization and data protection; not claimed here |
| Information disclosure between fibers or successive requests | The context contract requires isolation and clearing; fixtures exercise both | A shared instance in a nonconforming implementation could retain data | Downstream access control; not claimed here |
| Information disclosure through an internal exception | Failure families and `Exception\ClientSafe` keep the client-facing text separate from the internal error; reference edge fixtures reject unsafe text even for a server fault implementing `ClientSafe` | Each real protocol edge must implement safe rendering, logging and redaction | 16.5.1 (level 2), partial contract evidence only |
| Supply-chain tampering | No runtime dependency beyond PHP; committed toolchain lock, scanned source, authenticated release tags | Compromised author credentials, PHP or distribution infrastructure require separate controls | Supply-chain controls, Specification §32 |
| Denial of service or misuse of processor metadata | ADR-016 retires the inherited attribute abstractions; the remaining contracts declare interfaces, not processor execution or attribute validation | A downstream processor can perform unbounded work or misuse metadata; the implementation owns validation and execution limits | Downstream resource controls; not claimed here |

## ASVS 5.0 and verification

The package declares level 1. It implements no complete application runtime
ASVS requirement itself. The following are executable **contract** controls,
not evidence that a downstream application satisfies ASVS. In particular,
16.5.1 is a level 2 requirement and is not claimed as met by this package.

| Contract | Evidence of specified behaviour/negative case | ASVS 5.0 relationship |
|---|---|---|
| `Exception\*` and `Exception\ClientSafe` | `ExceptionFamiliesTest::aClientSafeExceptionKeepsTheTextForTheCallerApartFromTheLogMessage`; `ExceptionFamiliesTest::aClientSafeTextReplacesTheGenericOneOnlyWhereTheModelAllowsIt` | 16.5.1 (partial; application edge must verify actual rendering) |
| `Security\Identity` | `IdentityTest::checksOnlyReadTheIdentity`; `IdentityTest::anAnonymousCallerIsAnIdentityWithNothingGranted` | Authorization obligations belong to the implementation |
| `Context\ContextStorage` | `ContextStorageTest::aValueOfTheWrongTypeCannotReplaceAnIdentity`; `ContextStorageTest::eachFiberSeesOnlyItsOwnContext`; `ContextStorageTest::storeReplacesTheSlotAndClearEmptiesEveryOne` | Context isolation obligations belong to the implementation |

The `fail-closed` PHPUnit group runs the targeted refusal and isolation
controls through `kcode test --group=fail-closed`. It tests reference
fixtures and the declared boundaries, not production implementations.

Source: [OWASP ASVS 5.0, V16 Security Logging and Error Handling](https://github.com/OWASP/ASVS/blob/v5.0.0/5.0/en/0x25-V16-Security-Logging-and-Error-Handling.md).

## Dependency remediation (ASVS 5.0 V15.1.1)

The owner reviews security advisories and proposed library and toolchain
updates against their actual exposure, exploitability, support state and
impact. Even though this package has no Composer runtime dependency other
than PHP, its engineering toolchain and supported PHP runtime are in scope.
From discovery of an applicable issue or the identification of an update
that is needed, use the following risk-based remediation targets, in calendar
days. Adopt the shorter target when an upstream or already approved rule is
stricter; classify ordinary maintenance updates according to their risk, not
only whether an advisory exists.

| Risk | Triage | Remediation target |
|---|---|---|
| Critical or exploited | Immediate | 7 days |
| High | Promptly, within 14 days | 30 days |
| Medium | Within 14 days | 90 days |
| Low (including low-risk maintenance) | Within 14 days | 180 days |

An exploited vulnerability or exposed credential takes precedence regardless
of severity; coordinate immediate containment and revocation of secrets
through their owner. Receive reports privately, keep a private tracking ID
and restrict access. Acknowledge within 7 calendar days and triage within
14 calendar days at most (Specification §24.6). Assess impact and
exploitability, record CWE, CVE, CVSS version and vector only when known,
agree on remediation and disclosure with the reporter, reproduce and fix
privately, and add a synthetic regression. Validate the exact fixed revision
through every required gate, release with an advisory and review residual
risk; request a CVE where applicable without promising it, and credit
reporters only with their permission.

These are targets, not guarantees. If a target cannot be met, the owner
records the rationale, affected versions, compensating mitigation, responsible
owner and specific expiry date in the private risk record; reassess before
expiry. An exception to the remediation schedule is not a waiver of G6 or
any other mandatory release rule. Never publish a failing, incomplete or
unverified fix.

ASVS 5.0 requirement 15.1.1 (level 1) addresses the existence of these
documented risk-based time frames. The conformance control
`SecurityPolicyTest::declaresTheOwnerApprovedRemediationTargets`
checks the maintained targets, approved exception conditions and preserved
release rule; it does not certify actual incident response performance.
Source: [OWASP ASVS 5.0, V15 Secure Coding and Architecture](https://github.com/OWASP/ASVS/blob/v5.0.0/5.0/en/0x24-V15-Secure-Coding-and-Architecture.md).

## Supply chain

- No runtime dependency: `require` holds only `php`.
- The QA toolchain is not in `require-dev`; KaririCode Devkit installs the
  versions pinned in `devkit.php` (ADR-008), and CI verifies the `kcode`
  PHAR by SHA-256.
- The project commits `composer.lock` and `devkit.lock`. Both require
  dependency audit evidence in the owner-configured `kcode security:scan`;
  `composer security` additionally validates the project, audits the toolchain
  and runs the secret scan and its self-test. These checks are complementary:
  the Composer script alone is not a full G6 verdict.
- `composer sbom` produces the CycloneDX inventory; an official release
  requires a verified signed tag (§32.2) on the released revision.
