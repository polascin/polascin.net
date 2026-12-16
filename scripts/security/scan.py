"""Local CodeQL and OpenGrep scan of tracked working files. Python 3.11+."""
import hashlib
import json
from pathlib import Path
import shutil
import subprocess
import sys
import tempfile
from concurrent.futures import ThreadPoolExecutor

HERE = Path(__file__).resolve().parent
ROOT = HERE.parents[1]
CACHE = Path.home() / ".cache" / "polascin-sast"
QL = CACHE / "codeql/codeql.exe"
OG = CACHE / "og/opengrep.exe"
RULES = CACHE / "opengrep-rules-f1d2b562b414783763fd02a6ed2736eaed622efa/php"
LANGS = ("actions", "javascript", "python")


def git(*args):
    return subprocess.check_output(["git", *args], cwd=ROOT).decode("utf-8")


def snapshot(src):
    files = []
    for name in git("ls-files", "-z", "--cached").split("\0"):
        if not name or Path(name).suffix.lower() not in {
            ".php", ".js", ".cjs", ".mjs", ".ts", ".tsx", ".jsx", ".py",
            ".html", ".yml", ".yaml", ".json"
        }:
            continue
        path = ROOT / name
        if path.is_symlink() or not path.resolve().is_relative_to(ROOT):
            raise ValueError(f"Unexpected link: {name}")
        if not path.exists():  # unstaged deletion
            continue
        dest = src / name
        dest.parent.mkdir(parents=True, exist_ok=True)
        shutil.copyfile(path, dest)
        files.append(name)
    # Include tests, which OpenGrep would otherwise silently ignore.
    (src / ".semgrepignore").touch()
    return files


def fingerprint(src, item):
    name = Path(item["path"]).as_posix()
    rule = item["check_id"].split(".")[-1]
    code = (src / name).read_bytes().replace(b"\r\n", b"\n")
    return f"{name}:{rule}:{item['start']['line']}:{hashlib.sha256(code).hexdigest()}"


def scan(src, out, files):
    def run(label, *args, stdout=None):
        print(label, flush=True)
        with (out / (label + ".log")).open("wb") as log:
            subprocess.run(args, cwd=src, stdout=stdout or log, stderr=log,
                           check=True, timeout=1800)

    with (out / "php.json").open("wb") as stream:
        run("opengrep", OG, "scan", "--strict", "--no-git-ignore", "--timeout=150",
            "--max-target-bytes=0", "--config", RULES, "--json",
            "--sarif-output", out / "php.sarif", ".", stdout=stream)
    php = json.loads((out / "php.json").read_bytes())
    missing = {x for x in files if x.endswith(".php")} - {
        Path(x).as_posix() for x in php["paths"]["scanned"]
    }
    if missing or php["errors"]:
        raise RuntimeError(f"Incomplete PHP scan: {sorted(missing)}. See php.json")
    reviewed = json.loads((HERE / "reviewed.json").read_bytes())
    pending = []
    for item in php["results"]:
        key = fingerprint(src, item)
        if key not in reviewed:
            pending.append(key)
    db = src.parent / "db"
    run("extract", QL, "database", "create", db, "--db-cluster",
        "--language=" + ",".join(LANGS), "--threads=4", "--build-mode=none",
        "--source-root=.")

    def analyze(lang):
        report = out / (lang + ".sarif")
        run(lang, QL, "database", "analyze", db / lang, lang + "-security-extended.qls",
            "--format=sarifv2.1.0", "--output", report, "--threads=2", "--ram=2500")
        runs = json.loads(report.read_bytes())["runs"]
        if not runs or not all(r["tool"]["driver"]["rules"] for r in runs):
            raise RuntimeError(f"No rules for {lang}")
        return [f"{lang}: {item['ruleId']}" for r in runs for item in r["results"]]

    with ThreadPoolExecutor(max_workers=3) as pool:
        for results in pool.map(analyze, LANGS):
            pending.extend(results)
    return {"php_files": len(php["paths"]["scanned"]), "php_findings": len(php["results"]),
            "pending": pending}


def main():
    CACHE.mkdir(parents=True, exist_ok=True)
    out = Path(tempfile.mkdtemp(prefix="report-", dir=CACHE))
    print(out, flush=True)
    summary = {"commit": git("rev-parse", "HEAD").strip(), "status": "incomplete",
               "dirty": bool(git("status", "--porcelain"))}
    try:
        with tempfile.TemporaryDirectory(dir=CACHE) as work:
            src = Path(work) / "src"
            files = snapshot(src)
            summary.update(scan(src, out, files))
        summary["status"] = "review" if summary["pending"] else "ok"
        return int(bool(summary["pending"]))
    except (OSError, ValueError, RuntimeError, subprocess.SubprocessError, KeyError) as error:
        print(error, file=sys.stderr)
        return 2
    finally:
        data = json.dumps(summary, indent=2)
        (out / "summary.json").write_text(data + "\n", encoding="utf-8")
        print(data)


if __name__ == "__main__":
    sys.exit(main())
