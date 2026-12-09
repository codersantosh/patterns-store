#!/usr/bin/env python3
"""Verify an extracted bundle tree against a hash manifest.

Usage: verify-manifest.py <manifest_path> <extracted_dir>

Exits 1 on any file-set or hash mismatch. This is the content gate that
protects what gets synced to WordPress.org SVN.
"""
import hashlib
import json
import os
import sys


def sha256_of(path):
    h = hashlib.sha256()
    with open(path, "rb") as fh:
        for chunk in iter(lambda: fh.read(1024 * 1024), b""):
            h.update(chunk)
    return h.hexdigest()


def main():
    if len(sys.argv) != 3:
        sys.stderr.write(__doc__)
        return 2
    manifest_path, root = sys.argv[1], sys.argv[2]

    with open(manifest_path, encoding="utf-8") as fh:
        manifest = json.load(fh)

    expected = {f["path"]: f["sha256"] for f in manifest["files"]}
    actual = {}
    for dirpath, dirnames, filenames in os.walk(root):
        dirnames.sort()
        for name in sorted(filenames):
            full = os.path.join(dirpath, name)
            rel = os.path.relpath(full, root).replace(os.sep, "/")
            actual[rel] = sha256_of(full)

    errors = []
    for path in sorted(set(expected) - set(actual)):
        errors.append(f"missing file: {path}")
    for path in sorted(set(actual) - set(expected)):
        errors.append(f"unexpected file: {path}")
    for path in sorted(set(expected) & set(actual)):
        if expected[path] != actual[path]:
            errors.append(f"hash mismatch: {path}")

    if errors:
        for err in errors:
            sys.stderr.write(err + "\n")
        return 1
    print(f"Manifest verified: {len(actual)} files match {manifest_path}")
    return 0


if __name__ == "__main__":
    sys.exit(main())
