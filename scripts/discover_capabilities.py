#!/usr/bin/env python3
"""Merge catalog, explicit capabilities and device declarations without guessing schemas.

Read-only SmartThings requests. SMARTTHINGS_TOKEN is read from the environment,
never a command argument. Only capability IDs/versions are written, not device data.
"""
import argparse
import json
import os
from pathlib import Path
import re
import sys
import urllib.error
import urllib.parse
import urllib.request

ID = re.compile(r"[A-Za-z][A-Za-z0-9]*(?:\.[A-Za-z][A-Za-z0-9]*)*\Z")
API = "https://api.smartthings.com"


class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        return None


def merge_capabilities(*sources):
    """One schema per ID: retain the highest explicitly declared version."""
    merged = {}
    for source in sources:
        if isinstance(source, dict):
            source = source.get("items")
        if not isinstance(source, list):
            raise ValueError("Capability list must be an array or an items object")
        for entry in source:
            if not isinstance(entry, dict):
                raise ValueError("Capability entry must be an object")
            cid, version = entry.get("id"), entry.get("version")
            if not isinstance(cid, str) or not ID.fullmatch(cid):
                raise ValueError("Invalid capability ID")
            if isinstance(version, bool) or not isinstance(version, int) or version < 1:
                raise ValueError("Invalid capability version")
            if cid not in merged or merged[cid]["version"] < version:
                merged[cid] = {"id": cid, "version": version}
    return [merged[cid] for cid in sorted(merged)]


def api_items(token, endpoint, opener=None):
    """Read paginated collections without sending credentials to another host."""
    if endpoint not in ("/v1/devices", "/v1/capabilities"):
        raise ValueError("Unsupported collection")
    if not token:
        raise ValueError("SMARTTHINGS_TOKEN is required for discovery")
    opener = opener or urllib.request.build_opener(NoRedirect())
    url, visited, items = API + endpoint, set(), []
    while url:
        parsed = urllib.parse.urlsplit(url)
        if (parsed.scheme != "https" or parsed.netloc != "api.smartthings.com"
                or parsed.path != endpoint or parsed.fragment):
            raise ValueError("Unsafe devices pagination URL")
        if url in visited or len(visited) >= 1000:
            raise ValueError("Device pagination loop or page limit reached")
        visited.add(url)
        request = urllib.request.Request(url, headers={
            "Authorization": "Bearer " + token, "Accept": "application/json"})
        with opener.open(request, timeout=30) as response:
            payload = response.read(10_000_001)
        if len(payload) > 10_000_000:
            raise ValueError("Device response is too large")
        data = json.loads(payload)
        if not isinstance(data, dict) or not isinstance(data.get("items"), list):
            raise ValueError("Malformed devices response")
        items.extend(data["items"])
        links = data.get("_links", {})
        if not isinstance(links, dict):
            raise ValueError("Malformed pagination links")
        next_link = links.get("next")
        if next_link is None:
            url = None
        elif isinstance(next_link, dict) and isinstance(next_link.get("href"), str) and next_link["href"]:
            url = urllib.parse.urljoin(API + endpoint, next_link["href"])
        else:
            raise ValueError("Malformed next-page link")
    return items


def device_capabilities(token, opener=None):
    capabilities = []
    for device in api_items(token, "/v1/devices", opener):
        if not isinstance(device, dict) or not isinstance(device.get("components", []), list):
            raise ValueError("Malformed device components")
        for component in device.get("components", []):
            if not isinstance(component, dict) or not isinstance(component.get("capabilities", []), list):
                raise ValueError("Malformed component capabilities")
            capabilities.extend(component.get("capabilities", []))
    return merge_capabilities(capabilities)


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--catalog", type=Path)
    parser.add_argument("--extras", type=Path, required=True)
    parser.add_argument("--output", type=Path, required=True)
    parser.add_argument("--from-devices", action="store_true")
    parser.add_argument("--from-catalog", action="store_true")
    args = parser.parse_args()
    try:
        sources = [json.loads(args.extras.read_text())]
        if args.catalog:
            sources.append(json.loads(args.catalog.read_text()))
        if args.from_catalog:
            sources.append(api_items(os.environ.get("SMARTTHINGS_TOKEN"), "/v1/capabilities"))
        if args.from_devices:
            sources.append(device_capabilities(os.environ.get("SMARTTHINGS_TOKEN")))
        merged = merge_capabilities(*sources)
        # Do not touch the previous output until all pages and inputs are valid.
        args.output.write_text(json.dumps(merged, indent=2) + "\n")
    except urllib.error.HTTPError as error:
        print("Device discovery failed: HTTP " + str(error.code), file=sys.stderr)
        return 1
    except (ValueError, OSError, urllib.error.URLError):
        # Never echo HTTP bodies, tokens, device names, or exception URLs.
        print("Capability discovery failed; previous output preserved", file=sys.stderr)
        return 1
    print("Capability registry: " + str(len(merged)) + " unique IDs")
    return 0


if __name__ == "__main__":
    sys.exit(main())
