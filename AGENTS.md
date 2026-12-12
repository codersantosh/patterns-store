# AGENTS.md

Guidance for OpenCode sessions in this repo. Patterns Store manages block
patterns and pattern kits: a `pattern` post type (registered by
`class-post-type-manager.php`), a bundled DB layer under `includes/lib/db/`
(strings use this plugin's `patterns-store` text domain), and pattern
registration from files (`includes/lib/plugin-pattern/`).

## Build & verify

- JS builds via wp-scripts (`npm run build` = admin + public +
  editor-pattern + blocks-extra + blocks targets into `build/`).
  Keep build artifacts generated, not hand-edited.
- Tests: `php tests/run.php` (dependency-free stub runner; notices are
  promoted to failures). CI lints on PHP 8.0 and 8.6. Floors:
  `Requires at least: 6.5`, `Requires PHP: 8.0` (do not raise in a patch).
- Distribution staging is an allowlist (`admin assets build includes
  patterns public` + main files); dev files (`tests/`, `.github/`,
  dotfiles such as `.babelrc`, `src/`, `node_modules/`) are not shipped.
  Plugin Check: shipped-code errors must be 0.

## Releasing a version

Bump in: `patterns-store.php` (`Version:` header +
`PATTERNS_STORE_VERSION`), the fallback version in
`includes/lib/plugin-pattern/plugin-pattern.php`, `package.json` (+
lockfile roots via `npm version X.Y.Z --no-git-tag-version`), `readme.txt`
(`Stable tag:` + top `== Changelog ==`), `tests/run.php` assertions, and
the POT `Project-Id-Version`. `Tested up to` is readme-only. Keep security
changelog entries vague.

Release flow: branch `fix/X.Y.Z-hotfix` → PR → merge to `main` first, then
tag `vX.Y.Z` on a `main` commit (deploy guard enforces ancestry). Deploy is
release-triggered: publish a non-prerelease GitHub Release
(`wordpress-org` environment + `v*` tag policy; `SVN_USERNAME`/`SVN_PASSWORD`
repo secrets). Dry-runs (`workflow_dispatch`, `ref=<tag>`, `dry_run=true`)
never commit to SVN. **Attach the built ZIP + `.sha256` to the Release** —
the deploy job downloads the asset from the Release.
