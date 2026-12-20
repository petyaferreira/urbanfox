# Code standards

```bash
./validate.sh         # every check below, the same script CI runs
composer run phpcs    # check PHP
composer run phpcbf   # auto-fix PHP
```

`./validate.sh` is the single check that a change is ready. It runs the PHP and Node version check, the `CLAUDE.md` size check, Dependabot coverage, PHPCS, the unit tests ([tests.md](tests.md)), Prettier, the PR risk rules, the self-tests of `cleanup-merged.sh` and `preview.sh`, and both builds, runs every check even after one fails, and names the failed ones. It never fixes anything. It does not run the site test (`./site-test.sh`, below), which needs Docker and has its own CI job.

WordPress-Extra ruleset (`phpcs.xml`), Prettier for JS, SCSS, CSS and JSON.

**PHP classes:** one class per file, `includes/class-<slug>.php`, required and instantiated in `urbanfox-core.php`. Example: `includes/class-blocks.php`.

## Site test

`./site-test.sh` starts a throwaway WordPress and checks the pages, blocks and editor in a real browser. CI runs it on every PR. A new block must be added to `tests/site/blocks.html`, or it fails. What it checks, and what to do when it fails: [README.md → Site test](../../README.md#site-test).

## Pre-commit hook

`composer install` copies `.githooks/pre-commit` into `.git/hooks`. After changing the hook, run `./setup-hooks.sh` to install the new version (it works from a worktree too). The hook fixes and re-stages a file only when all of its changes are staged; otherwise it rejects the commit, so unstaged work is never committed.

It checks staged PHP with PHPCS and staged JS, SCSS, CSS and JSON with Prettier, fixes what it can, and stages the fixed file. It blocks the commit when PHP violations remain.

When it fixes a file it stages the **whole** file, including changes you had left unstaged. Look at `git show` afterwards if you staged only part of a file.

## Names

Everything derives from one root string in three forms: `urbanfox` (folders, functions, hooks, options, block names, text domains), `URBANFOX` (constants), `Urbanfox` (classes, display names). Never an abbreviation ([decision 0001](../decisions/0001-one-root-name.md)).

## Translatable strings

No hardcoded user-facing text, in PHP or JS. Text domain: `urbanfox-core` in the plugin, `urbanfox-theme` in the theme.

- **PHP:** `__()`, `esc_html__()`, `esc_attr_e()` and friends. Add a `/* translators: */` comment above any string with a placeholder.
- **JS:** `import { __ } from '@wordpress/i18n'`, in `edit.js` and in a block's `viewScript`. `block.json` declares the text domain, and WordPress loads the translations.
- **Script modules** (`viewScriptModule`, as in the slider): translate the text in `render.php` and pass it in the block's Interactivity API context.
- Write source strings in English. Each language, the site's own included, is a translation ([i18n.md](../i18n.md)).
