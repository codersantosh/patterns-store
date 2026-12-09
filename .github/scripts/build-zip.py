#!/usr/bin/env python3
"""Build a deterministic plugin ZIP from a staging directory.

Usage: build-zip.py <staging_dir> <output_zip> <source_epoch>

Entries are sorted, timestamps come from the source commit time, and
permissions are normalized, so rebuilding the same tree in the same
environment produces a byte-identical ZIP.
"""
import os
import sys
import time
import zipfile


def main():
    if len(sys.argv) != 4:
        sys.stderr.write(__doc__)
        return 2
    staging, output, epoch = sys.argv[1], sys.argv[2], int(sys.argv[3])
    date_time = time.gmtime(epoch)[:6]

    entries = []
    for dirpath, dirnames, filenames in os.walk(staging):
        dirnames.sort()
        for name in sorted(filenames):
            full = os.path.join(dirpath, name)
            rel = os.path.relpath(full, staging).replace(os.sep, "/")
            entries.append((rel, full))
    entries.sort(key=lambda e: e[0])

    top = os.path.basename(os.path.abspath(staging))
    with zipfile.ZipFile(output, "w", zipfile.ZIP_DEFLATED, compresslevel=9) as zf:
        for rel, full in entries:
            info = zipfile.ZipInfo(filename=f"{top}/{rel}", date_time=date_time)
            info.create_system = 3
            info.external_attr = (0o644 & 0xFFFF) << 16
            info.compress_type = zipfile.ZIP_DEFLATED
            with open(full, "rb") as fh:
                zf.writestr(info, fh.read())
    return 0


if __name__ == "__main__":
    sys.exit(main())
