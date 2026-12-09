#!/usr/bin/env python3
"""Create a per-file hash manifest for a staged plugin bundle.

Usage: create-manifest.py <staging_dir> <zip_path> <manifest_path> <version> <commit>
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
    if len(sys.argv) != 6:
        sys.stderr.write(__doc__)
        return 2
    staging, zip_path, manifest_path, version, commit = sys.argv[1:6]

    files = []
    for dirpath, dirnames, filenames in os.walk(staging):
        dirnames.sort()
        for name in sorted(filenames):
            full = os.path.join(dirpath, name)
            rel = os.path.relpath(full, staging).replace(os.sep, "/")
            files.append({"path": rel, "sha256": sha256_of(full), "size": os.path.getsize(full)})
    files.sort(key=lambda f: f["path"])

    manifest = {
        "version": version,
        "commit": commit,
        "zip_sha256": sha256_of(zip_path),
        "files": files,
    }
    with open(manifest_path, "w", encoding="utf-8") as fh:
        json.dump(manifest, fh, indent=2, sort_keys=True)
        fh.write("\n")
    return 0


if __name__ == "__main__":
    sys.exit(main())
