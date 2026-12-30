#!/usr/bin/env bash
# Evidence collection only: never converts a failed Infection run to a passing gate.
set -euo pipefail
cd "$(git rev-parse --show-toplevel)"
if [[ -n "$(git status --porcelain)" ]]; then
    echo "A clean committed candidate is required." >&2
    exit 2
fi
if [[ $# != 1 ]]; then
    echo "Usage: bash tools/contract3-e102/collect.sh /absolute/path/to/admitted-kcode.phar" >&2
    exit 2
fi
phar="$(realpath "$1")"
expected=27d68088e0d467b7c1f2a3349dab10608198415d88ef086192c7b56169a1bc9a
printf '%s  %s\n' "$expected" "$phar" | sha256sum -c -
root="$(pwd)"
out="$root/build/contract3-e102"
if [[ -e "$out" ]]; then
    echo "Evidence directory already exists; preserve it before a new run." >&2
    exit 2
fi
mkdir -p "$out"
run_id="local-$(date -u +%Y%m%dT%H%M%SZ)"
revision="$(git rev-parse HEAD)"
git rev-parse HEAD HEAD^{tree} > "$out/identity.txt"
git archive HEAD > "$out/candidate.tar"
sha256sum composer.json composer.lock devkit.php devkit.lock infection.json5 phpunit.xml.dist phpstan.neon psalm.xml .github/workflows/ci.yml > "$out/config.sha256"
sha256sum "$phar" > "$out/phar.sha256"
php -v > "$out/php-version.txt"
mapfile -t sources < <(git ls-files src)
php "$phar" test --coverage-php "$out/coverage.php" > "$out/tests.log" 2>&1
php "$phar" coverage:evidence "$out/coverage.php" . "$revision" "$run_id" "$out/coverage.json"
php "$phar" run phpstan analyse --no-progress > "$out/phpstan.log" 2>&1
php "$phar" run psalm --no-cache --threads=1 > "$out/psalm.log" 2>&1
status=0
php "$phar" run infection --threads=max --no-progress --show-mutations > "$out/infection.log" 2>&1 || status=$?
printf '%s\n' "$status" > "$out/infection.exit"
php tools/contract3-e102/inspect-ast.php "${sources[@]}" > "$out/ast.json"
python3 tools/contract3-e102/verify-scope.py "$root" "$out" > "$out/scope.json"
git status --porcelain > "$out/worktree-status.txt"
(cd "$out"; sha256sum -- * > SHA256SUMS.tmp; mv SHA256SUMS.tmp SHA256SUMS)
echo "Local structural and coverage evidence written; independent verification is required."
echo "The official mutation gate remains unchanged; raw Infection exit: $status."
exit "$status"
