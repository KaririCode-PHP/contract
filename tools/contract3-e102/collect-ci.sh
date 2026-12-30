#!/usr/bin/env bash
# Collect E-102 evidence; do not attest independent review or release admission.
set -euo pipefail
cd "$(git rev-parse --show-toplevel)"
out=build/contract3-e102
test ! -e "$out"
status=0
bash tools/contract3-e102/collect.sh "$@" || status=$?
# The collector preserves Infection's actual nonzero no-source result.
# Missing/incomplete evidence or a different result must fail this job.
test "$status" -eq 1
test -s "$out/scope.json"
test -s "$out/SHA256SUMS"
(cd "$out"; sha256sum -c SHA256SUMS)
verified="$(mktemp)"
trap 'rm -f "$verified"' EXIT
python3 tools/contract3-e102/verify-scope.py "$(pwd)" "$out" > "$verified"
cmp "$verified" "$out/scope.json"
printf '%s\n' 'E-102 evidence collected and scope verified. Raw Infection exit: 1. MSI: not computed. Independent review and admission remain pending.'
