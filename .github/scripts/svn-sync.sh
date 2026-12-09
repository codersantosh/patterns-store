#!/usr/bin/env bash
# Syncs the reviewed extracted bundle to WordPress.org SVN trunk + a new
# release tag, in a safe order:
#
#   rsync -> svn add (trunk) -> stage deletions -> svn copy trunk tags/<v>
#         -> pre-commit gates (new files present + byte diff vs extracted)
#         -> single commit (skipped when LOCAL_DRY_RUN=true)
#
# Required env: WORK_DIR, EXTRACTED_DIR, VERSION, SVN_URL
# Optional env: SVN_USERNAME, SVN_PASSWORD, LOCAL_DRY_RUN (default false),
#               RELEASE_COMMIT, ZIP_SHA256, RELEASE_URL, RUN_URL
set -euo pipefail

: "${WORK_DIR:?WORK_DIR is required}"
: "${EXTRACTED_DIR:?EXTRACTED_DIR is required}"
: "${VERSION:?VERSION is required}"
: "${SVN_URL:?SVN_URL is required}"
LOCAL_DRY_RUN="${LOCAL_DRY_RUN:-false}"

auth_args=(--non-interactive)
if [[ -n "${SVN_USERNAME:-}" ]]; then
	auth_args+=(--username "$SVN_USERNAME" --password "${SVN_PASSWORD:-}" --no-auth-cache)
fi

if [[ ! -d "$WORK_DIR/trunk" ]]; then
	svn checkout --quiet "${auth_args[@]}" "$SVN_URL" "$WORK_DIR"
fi

if [[ -e "$WORK_DIR/tags/${VERSION}" ]]; then
	echo "::error::SVN tag tags/${VERSION} already exists in the working copy; refusing to overwrite." >&2
	exit 1
fi

# Sync only the plugin bundle into trunk (top-level SVN assets untouched).
rsync -rc --delete --exclude='.svn/' "${EXTRACTED_DIR}/" "$WORK_DIR/trunk/"

# Stage additions in trunk BEFORE copying, so new files (e.g. LICENSE,
# uninstall.php) are versioned and included in the tag copy.
(cd "$WORK_DIR" && svn add --force trunk >/dev/null)

# Stage deletions caused by rsync (topmost missing paths only).
status_xml="$(mktemp)"
missing_file="$(mktemp)"
(cd "$WORK_DIR" && svn status --xml trunk > "$status_xml")
python3 - "$status_xml" > "$missing_file" <<'PY'
import sys
import xml.etree.ElementTree as ET

root = ET.parse(sys.argv[1]).getroot()
paths = sorted(
    {
        entry.get("path")
        for entry in root.findall(".//entry")
        if entry.get("path")
        and entry.find("wc-status") is not None
        and entry.find("wc-status").get("item") == "missing"
    },
    key=lambda value: (value.count("/"), value),
)
selected = []
for path in paths:
    if not any(path == parent or path.startswith(parent + "/") for parent in selected):
        selected.append(path)
for path in selected:
    sys.stdout.buffer.write(path.encode("utf-8") + b"\0")
PY
while IFS= read -r -d '' missing_path; do
	(cd "$WORK_DIR" && svn delete --force "$missing_path")
done < "$missing_file"
rm -f "$status_xml" "$missing_file"

# The release tag must be an SVN copy of the fully staged trunk.
# Ensure the tags/ parent exists and is versioned (it may be an empty,
# unversioned directory in a sparse or freshly seeded working copy).
mkdir -p "$WORK_DIR/tags"
(cd "$WORK_DIR" && svn add --force tags >/dev/null 2>&1 || true)
(cd "$WORK_DIR" && svn copy --quiet trunk "tags/${VERSION}")

# Pre-commit abort gates: new files present in the tag, and the tag tree
# byte-identical to the reviewed extracted bundle. A failure here leaves
# nothing committed, so the release can be retried safely.
test -f "$WORK_DIR/tags/${VERSION}/LICENSE"
test -f "$WORK_DIR/tags/${VERSION}/uninstall.php"
diff -qr --exclude='.svn' "$EXTRACTED_DIR" "$WORK_DIR/tags/${VERSION}"
echo "Pre-commit gates passed: tags/${VERSION} matches the extracted bundle."

if [[ "$LOCAL_DRY_RUN" == 'true' ]]; then
	echo "LOCAL_DRY_RUN_OK (no commit made)"
	exit 0
fi

message="Release ${VERSION}

Git commit: ${RELEASE_COMMIT:-}
Artifact SHA-256: ${ZIP_SHA256:-}
Workflow run: ${RUN_URL:-}
Release: ${RELEASE_URL:-}"
commit_out="$(cd "$WORK_DIR" && svn commit "${auth_args[@]}" -m "$message")"
echo "$commit_out"
revision="$(printf '%s' "$commit_out" | sed -n 's/.*r\([0-9][0-9]*\).*/\1/p' | tail -1)"
echo "REVISION=${revision}"
