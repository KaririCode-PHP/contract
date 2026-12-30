# Contract 3.0.0: E-102 evidence collector

The signed Specification 4.11.1 §19.4 E-102 defines a narrowly scoped declaration-only applicability decision for exactly Contract 3.0.0. It does not turn an empty Infection campaign into a pass.

Run this collector from a clean committed candidate using the admitted DevKit 1.15.0 PHAR, with its published checksum and provenance already verified, PHP 8.4, a real coverage extension, Python 3 and the pinned installed DevKit toolchain.

```bash
bash tools/contract3-e102/collect.sh /absolute/path/to/kcode.phar
```

It retains the exact Git revision and tree, archive, source and configuration digests, raw tests and coverage, analyzer logs, AST inventory and negative fixtures, and raw Infection output and status in `build/contract3-e102/`. The AST inspector uses the DevKit-provisioned and locked PHP parser, not a production dependency. It deliberately rejects unknown constructs rather than attempting to classify all PHP syntax. The scope verifier rejects incomplete or mismatched inventories. The collector preserves the actual Infection exit code, including its nonzero no-source diagnostic; its JSON verdict is local evidence only. It does not set any CI status, compute an MSI, change a threshold, or grant admission.

An independent reviewer must reproduce and verify the entire exact committed production/autoload scope, toolchain, configuration and artifacts. Record the independent result in the quality record before changing the official mutation applicability disposition. A changed candidate requires fresh verification. This utility is excluded from the distributed package.

## Hosted CI evidence

The hosted quality job uses the same admitted DevKit 1.15.0 checksum and calls
`collect-ci.sh`. This wrapper verifies the recorded raw no-source outcome,
artifact checksums, and a second evaluation of the exact scope. A missing or
inconsistent proof fails the job. It does not report a passing mutation score
or assign the independent applicability/admission decision. The ordinary
`composer mutation` command still returns Infection's unmodified status.
