#!/usr/bin/env python3
"""Download explicit capability versions. Never overwrite files with API errors."""
import argparse
import json
import os
from pathlib import Path
import sys
import time
import urllib.error
import urllib.request

from discover_capabilities import API, NoRedirect, merge_capabilities


def fetch_json(path, token, opener):
    request = urllib.request.Request(API + path, headers={
        "Authorization": "Bearer " + token, "Accept": "application/json"})
    with opener.open(request, timeout=30) as response:
        raw = response.read(10_000_001)
    if len(raw) > 10_000_000:
        raise ValueError("Response is too large")
    obj = json.loads(raw)
    if not isinstance(obj, dict) or "error" in obj or "errorCode" in obj:
        raise ValueError("Invalid capability response")
    return obj


def download_registry(registry, directory, token, opener=None, delay=0.1):
    if not token:
        raise ValueError("SMARTTHINGS_TOKEN is required")
    registry = merge_capabilities(registry)
    opener = opener or urllib.request.build_opener(NoRedirect())
    directory.mkdir(parents=True, exist_ok=True)
    report = []
    for capability in registry:
        cid, version = capability["id"], capability["version"]
        base = "/v1/capabilities/" + cid + "/" + str(version)
        for suffix, filename in [
            ("", cid + ".json"),
            ("/presentation", cid + "Presentation.json"),
            ("/i18n/fr", cid + ".i18n.fr.json"),
            ("/i18n/en", cid + ".i18n.en.json"),
        ]:
            record = {"id": cid, "version": version, "resource": suffix or "definition"}
            try:
                obj = fetch_json(base + suffix, token, opener)
                if not suffix:
                    if (obj.get("id") != cid or obj.get("version") != version
                            or not isinstance(obj.get("attributes"), dict)
                            or not isinstance(obj.get("commands"), dict)):
                        raise ValueError("Capability identity/schema mismatch")
                elif suffix.startswith("/i18n/"):
                    if obj.get("tag") != suffix.rsplit("/", 1)[1]:
                        raise ValueError("Translation language mismatch")
                elif not any(k in obj for k in ("dashboard", "detailView", "automation")):
                    raise ValueError("Invalid presentation")
                target = directory / filename
                # Linux CI can store case-distinct names. Refuse collisions on macOS.
                collisions = [p for p in directory.iterdir()
                              if p.name.casefold() == filename.casefold() and p.name != filename]
                if collisions and os.path.normcase("A") == os.path.normcase("a"):
                    raise ValueError("Case-insensitive filename collision")
                if target.exists() and any(p.samefile(target) for p in collisions):
                    raise ValueError("Case-insensitive filename collision")
                if target.is_symlink():
                    raise ValueError("Refusing a symbolic-link output")
                if target.exists() and json.loads(target.read_text()) == obj:
                    record["status"] = "unchanged"
                else:
                    target.write_text(json.dumps(obj, indent=4, ensure_ascii=False) + "\n")
                    record["status"] = "downloaded"
            except urllib.error.HTTPError as error:
                record.update(status="unavailable", http_status=error.code)
            except (ValueError, OSError, urllib.error.URLError):
                record["status"] = "failed"
            report.append(record)
            if delay:
                time.sleep(delay)
    return report


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--registry", type=Path, required=True)
    parser.add_argument("--directory", type=Path, required=True)
    parser.add_argument("--report", type=Path, required=True)
    args = parser.parse_args()
    try:
        report = download_registry(json.loads(args.registry.read_text()), args.directory,
                                   os.environ.get("SMARTTHINGS_TOKEN"))
        args.report.write_text(json.dumps(report, indent=2) + "\n")
    except (ValueError, OSError):
        print("Capability download failed; check registry and token environment", file=sys.stderr)
        return 1
    successful = sum(r["status"] in ("downloaded", "unchanged") for r in report)
    downloaded = sum(r["status"] == "downloaded" for r in report)
    print(str(downloaded) + "/" + str(len(report)) + " resources changed; "
          + str(successful) + " accessible; see report for unavailable resources")
    if not successful or any(r["status"] == "failed" or r.get("http_status") not in (None, 403, 404) for r in report):
        return 1
    return 0


if __name__ == "__main__":
    sys.exit(main())
