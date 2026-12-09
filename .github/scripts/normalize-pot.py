#!/usr/bin/env python3
"""Normalize the POT-Creation-Date header to the source commit time.

WP-CLI stamps a fresh POT-Creation-Date on every make-pot run, which made
bundle trees (and thus file hashes) differ between CI runs of the same
commit. Normalizing to the commit time makes the POT deterministic.

Usage: normalize-pot.py <pot_path> <source_epoch>
"""
import re
import sys
import time


def main():
    if len(sys.argv) != 3:
        sys.stderr.write(__doc__)
        return 2
    path = sys.argv[1]
    epoch = int(sys.argv[2])
    created = time.strftime("%Y-%m-%dT%H:%M:%SZ", time.gmtime(epoch))
    with open(path, encoding="utf-8") as fh:
        text = fh.read()
    pattern = r'"POT-Creation-Date: [^"\n]*\\n"'
    replacement = '"POT-Creation-Date: ' + created + r'\n"'
    # Function replacement: avoids re.subn interpreting the literal \n.
    text, count = re.subn(pattern, lambda _m: replacement, text, count=1)
    if count != 1:
        sys.stderr.write("normalize-pot: POT-Creation-Date header not found\n")
        return 1
    with open(path, "w", encoding="utf-8") as fh:
        fh.write(text)
    return 0


if __name__ == "__main__":
    sys.exit(main())
