"""Candidate evidence only, not an admission verdict or a replacement for Infection."""
import hashlib, json, pathlib, subprocess, sys, tarfile
root = pathlib.Path(sys.argv[1]).resolve()
evidence = pathlib.Path(sys.argv[2]).resolve()
def git(*args):
    return subprocess.check_output(["git", "-C", str(root), *args])
def sha(data):
    return hashlib.sha256(data).hexdigest()
def demand(condition, reason):
    if not condition:
        raise RuntimeError(reason)
revision, tree = evidence.joinpath("identity.txt").read_text().splitlines()
demand(git("rev-parse", "HEAD").decode().strip() == revision, "HEAD mismatch")
demand(git("rev-parse", "HEAD^{tree}").decode().strip() == tree, "tree mismatch")
demand(not git("status", "--porcelain"), "dirty candidate")
source = set(git("ls-files", "src").decode().splitlines())
demand(source and all(p.endswith(".php") for p in source), "unknown source path")
actual = {str(p.relative_to(root)) for p in root.joinpath("src").rglob("*") if p.is_file()}
demand(actual == source, "incomplete or extra source inventory")
archive = tarfile.open(evidence / "candidate.tar")
exported = {m.name: m for m in archive.getmembers() if not m.isdir()}
demand(all(m.isfile() for m in exported.values()), "non-regular exported file")
demand({p for p in exported if p.lower().endswith(".php")} == source, "exported PHP scope mismatch")
demand(set(p for p in exported if p.startswith("src/")) == source, "exported production scope mismatch")
manifest = json.loads(root.joinpath("composer.json").read_text())
demand(manifest["name"] == "kariricode/contract" and manifest["type"] == "library", "unknown package")
demand(manifest["require"] == {"php": "^8.4"}, "unexpected runtime dependency")
demand(manifest["autoload"] == {"psr-4": {"KaririCode\\Contract\\": "src/"}}, "unexpected autoload configuration")
demand(not manifest.get("bin") and not manifest.get("include-path") and not manifest.get("target-dir"), "unknown executable package metadata")
ast = json.loads(evidence.joinpath("ast.json").read_text())["files"]
coverage = json.loads(evidence.joinpath("coverage.json").read_text())
demand(coverage["revision"] == revision and set(coverage["lines"]) == source and set(ast) == source, "incomplete or stale AST/coverage scope")
demand(all(not v for v in coverage["lines"].values()), "executable coverage lines")
for path in sorted(source):
    f = root / path
    demand(not f.is_symlink() and f.is_file(), f"non-regular source {path}")
    git_bytes = git("show", f"{revision}:{path}")
    actual_bytes = f.read_bytes()
    archive_bytes = archive.extractfile(exported[path]).read()
    demand(actual_bytes == git_bytes == archive_bytes, f"content mismatch {path}")
    demand(sha(actual_bytes) == ast[path]["sha256"], f"AST digest mismatch {path}")
config = {}
for line in evidence.joinpath("config.sha256").read_text().splitlines():
    digest, path = line.split(None, 1)
    demand(sha(root.joinpath(path).read_bytes()) == digest == sha(git("show", f"{revision}:{path}")), f"config mismatch {path}")
    config[path] = digest
demand(evidence.joinpath("infection.exit").read_text().strip() == "1", "unexpected Infection result")
demand("No source code was executed by the test framework." in evidence.joinpath("infection.log").read_text(), "unexpected raw Infection diagnostic")
print(json.dumps({"candidate_revision": revision, "candidate_tree": tree, "scope": sorted(source), "source_digests": {p: ast[p]["sha256"] for p in sorted(source)}, "config_digests": config,
    "coverage_executable_lines": 0, "interface_declarations": sum(x["interfaces"] for x in ast.values()), "bodyless_methods": sum(x["bodyless_methods"] for x in ast.values()), "bodyless_hooks": sum(x["bodyless_hooks"] for x in ast.values()), "infection_exit": 1, "msi": None, "status": "LOCAL_EVIDENCE_ONLY_INDEPENDENT_REVIEW_PENDING"}, indent=2))
