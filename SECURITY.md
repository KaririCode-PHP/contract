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
| 2.x (PHP 8.4) | yes |
| 2.8.x (PHP 8.3) | no: superseded by 2.9.0 and later |

## Reporting a vulnerability

Report it privately through GitHub's
[security advisories](https://github.com/KaririCode-PHP/contract/security/advisories/new),
or by e-mail to [security@kariricode.org](mailto:security@kariricode.org). Please do not open a public
issue.

## Scope

The package holds interfaces and one abstract attribute class: it runs no
I/O, keeps no state and has no runtime dependency. Its security properties
are the ones its contracts state for their implementations, so a contract
whose wording leads implementations into an unsafe design is in scope.
Flaws of an implementation belong to the component that implements it.

## ASVS 5.0

The package declares level 1. It implements no ASVS requirement itself;
some contracts state what their implementations must do for one:

| Contract | Statement | ASVS 5.0 |
|---|---|---|
| `Exception\*` families | a component exception implements one family, so the edge can answer by family with a generic message and keep the detail in the logs | 16.5.1 |
| `Security\Identity` | an anonymous caller is an `Identity`, never null, so authorization never meets a missing principal | — (design rule, Spec V4.3.3 §24) |
| `Context\ContextStorage` | slots are per request, coroutine or fiber, and the runtime clears them, so no identity leaks into the next request | — (design rule) |

Source: [OWASP ASVS 5.0, V16 Security Logging and Error Handling](https://github.com/OWASP/ASVS/blob/v5.0.0/5.0/en/0x25-V16-Security-Logging-and-Error-Handling.md).

## Supply chain

- No runtime dependency: `require` holds only `php`.
- The QA toolchain is not in `require-dev`; KaririCode Devkit installs the
  versions pinned in `devkit.php` (ADR-008), and CI verifies the `kcode`
  PHAR by SHA-256.
- `composer security` audits the toolchain lock and scans the tree for
  secrets.
