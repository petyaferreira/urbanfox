# Urbanfox

A WordPress starter: custom block theme, custom plugin with three reusable
blocks, Docker local dev with Mailpit, WordPress coding standards with a
pre-commit hook, and GitHub Actions deploying over SSH.

This file covers setup and daily use. How the code works, and a map of the
files, is in [docs/](docs/index.md): [blocks and theme](docs/frontend.md),
[CI and deploy](docs/deployment.md), [how we work](docs/contributing/index.md)
and [decisions already taken](docs/decisions/index.md). `CLAUDE.md` is the short
version for AI agents.

---

## Running it locally

These commands run the template under its own name, which is what you want when
testing it. For a real project, rename first and use the commands under
**Starting a new project** instead, which are the same steps with your slug.

```bash
cd wp-template

cp .env.example .env      # rename-project.sh writes this for you on a real project
nvm use                   # Node version from .nvmrc, the same one CI and deploy use
composer install          # WordPress plugins, PHPCS, and the git hooks
npm install               # prettier (the pre-commit hook needs it) and the site test

./start.sh                # occupies this terminal, leave it running
```

Then in a **second terminal**, build both bundles:

```bash
cd wp-template/wp-content/themes/urbanfox-theme
npm install && npm run build

cd ../../plugins/urbanfox-core
npm install && npm run build
```

Then open `http://localhost:8080`, run the WordPress installer, and activate
**Urbanfox** and **Urbanfox Core** in wp-admin.

Default ports from `.env.example`: WordPress 8080, MySQL 8081, phpMyAdmin 8082,
Mailpit 8083. A renamed project uses whatever `--ports` you gave it.

phpMyAdmin takes either `root` or the `WORDPRESS_DB_USER` from `.env`, both with
`WORDPRESS_DB_PASSWORD`. That password is local Docker only and lives in a
committed file, so never put a real one there. The database listens on your
machine and nowhere else.

### Things that look like bugs but are not

**No blocks in the editor.** The plugin was not built. Registration globs
`build/blocks/*/block.json`, and `build/` does not exist in a fresh clone.

**No styles on the front end.** The theme was not built. `functions.php`
enqueues `public/screen.css`, which the theme build produces.

**Prettier not found on first commit.** You skipped the root `npm install`.

**WordPress cannot connect to the database after you edit `.env`.** MariaDB
applies `MYSQL_*` only when it first creates the data directory, so an existing
volume keeps the old credentials forever. `docker compose down -v` throws the
volume away and the next `./start.sh` rebuilds it with the new ones. That
deletes the local database, which for a fresh project costs nothing and for one
you have been working in costs everything, so export first if it matters.

### Daily work

**Your own changes:** `npm run start` in the theme or plugin directory watches
and rebuilds on save. Use it instead of re-running `npm run build` while you
work.

**After every `git pull`, including after merging Dependabot PRs:**

```bash
nvm use        # the script stops if Node does not match .nvmrc
./update.sh
```

Merging a Dependabot PR changes the lockfiles on GitHub, not what is installed
on your machine. Until you run this, the site keeps using the old plugin
versions, and the theme and plugin bundles still contain the old libraries
(Swiper is bundled into the slider). The script runs `composer install`, then
`npm ci` in the root, theme and plugin, then builds both bundles. It installs
exactly what the lockfiles say and never updates anything to a newer version.

Stop any `npm run start` watcher first: `npm ci` replaces `node_modules` under
it. After plugin updates, open wp-admin once, because some plugins update their
database tables on the first admin page load.

---

## Starting a new project

Create a repo from this template on GitHub, clone it, then:

```bash
./rename-project.sh tryllejan --ports 8100          # dry run, shows every change
./rename-project.sh tryllejan --ports 8100 --apply
```

The name is lowercase letters and digits only. No hyphens: it becomes part of PHP
function names, so `foo-bar` is refused and `foobar` works.

Everything derives from one root string in three forms, and the script replaces
all three:

| Form | Used for | Becomes |
|---|---|---|
| `urbanfox` | folders, text domains, block namespace, function and hook prefixes, option keys, package names | `tryllejan` |
| `URBANFOX` | PHP constants | `TRYLLEJAN` |
| `Urbanfox` | class prefixes, `@package` tags, display names | `Tryllejan` |

The script refuses to run on a dirty git tree, because `git diff` is how you
review what it did. It writes `.env` with your port block, and deletes itself
when finished.

**Ports.** Each project needs its own block or two projects cannot run at the
same time. `--ports 8100` gives WordPress 8100, MySQL 8101, phpMyAdmin 8102,
Mailpit 8103.

**Never run it on a live site.** Block names are stored inside post content,
post types in `wp_posts`, option keys in `wp_options`. Renaming the code
without migrating the database breaks all three. On a fresh template there is
no database, so there is nothing to break.

Then, in order:

1. **Replace `theme.json`.** It ships with the template's own palette,
   typography and spacing. It is a working starting point, not this project's
   design. Do this before building any pages. Colour slugs such as `forest`
   and `fjord` are referenced by name elsewhere, and a removed slug fails
   silently, so afterwards search `parts/`, `patterns/` and `resources/scss/`
   for the old names. The slider in the core plugin takes its colours from
   `--slider-accent-color` and `--slider-progress-color` at the top of
   `screen.scss`; point those at the new palette too.
2. **Check the fonts.** Inter and Newsreader are included. If the design uses
   others, replace the woff2 files and `fontFamilies` in `theme.json`, see the
   theme's `assets/fonts/README.md`.
3. **Fill in the deploy values in `.env`.** They come from your host's control
   panel. `DEPLOY_DEST_PATH` is the absolute path to `wp-content` on the
   server. On Nordicway these are under the webhotel's SSH section.
4. **Run it locally.** `.env` already exists, the rename script wrote it with
   your port block.

   ```bash
   nvm use                   # Node version from .nvmrc
   composer install          # WordPress plugins, PHPCS, and the git hooks
   npm install               # prettier (the pre-commit hook needs it) and the site test

   ./start.sh                # occupies this terminal, leave it running
   ```

   Then in a **second terminal**, build both bundles:

   ```bash
   cd wp-content/themes/tryllejan-theme
   npm install && npm run build

   cd ../../plugins/tryllejan-core
   npm install && npm run build
   ```

   Then open `http://localhost:8100`, the first port of your `--ports` block,
   run the WordPress installer, and activate **Tryllejan** and **Tryllejan
   Core** in wp-admin.

   If something looks wrong, check **Things that look like bugs but are not**
   above.

5. **Deploy setup**, see below.

6. **Claude review setup**, also below. Skippable, but the first pull request
   goes red without it.

7. **Dependabot alerts and security updates.** Two commands, see
   [Dependabot](#dependabot). Not skippable: the template does not carry
   these settings, and without them a security fix waits for the weekly run.
   In the same place: `CLAUDE_CODE_OAUTH_TOKEN` as a Dependabot secret, for
   the two-line summary on Dependabot PRs.

8. **Check the host's PHP version** once you know the host. The template runs
   PHP 8.4 everywhere, and `./validate.sh` fails on any other version. If the
   host runs something else, change all of these in one PR: the `Dockerfile`,
   `php-version` in `ci.yml`, `site-test.yml` and `deploy.yml`, `PHP_VERSION` in
   `validate.sh`, and `require.php` and `config.platform.php` in
   `composer.json`. Why: [decision 0011](docs/decisions/0011-php-84-everywhere.md).

---

## Deploy setup

GitHub Actions cannot use a key that lives on your laptop, so a private key has
to be stored as a repository secret. Generate a dedicated one and add the public
half to your host:

```bash
ssh-keygen -t ed25519 -f ~/.ssh/deploy_key -C "deploy key"
cat ~/.ssh/deploy_key.pub                # paste this into the host's SSH keys
```

**Leave the passphrase empty.** Press enter twice. GitHub Actions cannot type
one, and a key with a passphrase fails the deploy with an unhelpful error.

**Do not use your personal `~/.ssh/id_rsa`.** It is probably the same key you
authenticate to GitHub with. In a repository secret, one leaked workflow log
exposes your identity everywhere rather than one client site.

**One key per hosting account, not per project.** All sites under one shared
hosting account share one SSH user, so any authorised key reaches all of them.
A separate key per project gives no isolation, only more public keys to manage
on the server. The one thing it does buy is rotating a single repo's key without
touching the others, which is worth it only if a client has their own hosting,
and then that account gets its own key anyway.

If the host rejects ed25519, which some older shared hosting does, use
`ssh-keygen -t rsa -b 4096` instead.

In GitHub, Settings → Environments, create `staging` and `production`. Add the
same five secrets to each, pointing at the respective server paths:

| Secret | Value |
|---|---|
| `DEPLOY_SSH_KEY` | the **private** key, whole file including header and footer |
| `DEPLOY_SSH_HOST` | SSH host |
| `DEPLOY_SSH_PORT` | SSH port |
| `DEPLOY_SSH_USERNAME` | SSH user |
| `DEPLOY_DEST_PATH` | absolute path to `wp-content` on the server |

Then turn the deploy on. In Settings → Secrets and variables → Actions →
Variables, add a repository variable:

| Variable | Value |
|---|---|
| `DEPLOY_ENABLED` | `true` |

**Deploying is opt in on purpose.** Until that variable is set, the deploy job
is skipped and the build job is what the green tick means. A repo created from this template has no
server yet, and a deploy job that fails on every push until you get round to
setting it up trains you to ignore red builds. Set the variable last, once the
server exists and the five secrets are in place.

The template repo itself must never set it. The template has no site and deploys
nowhere.

With the variable set, push to `main` and the staging deploy runs. Production is
manual: Actions → Deploy to server → Run workflow → production.

The deploy rsyncs each theme and plugin into its own directory with `--delete`
scoped per subdirectory, so stale files are removed but other themes and
plugins on the server are never touched. It does not touch `uploads` or the
database.

---

## Claude review setup

Two workflows ship with the template:

| Workflow | Runs on |
|---|---|
| `claude-code-review.yml` | every pull request, leaves inline review comments |
| `claude.yml` | an issue or PR comment containing `@claude` |

Both need one secret, `CLAUDE_CODE_OAUTH_TOKEN`.

**They fail on the first pull request, not on the first push.** So a repo can
look green for weeks and then go red the moment you open a PR. Set the secret
when you set up the repo, or delete the two workflow files if you do not want
Claude review on this project.

Easiest route, from the repo directory:

```bash
claude
/install-github-app
```

That installs the Claude GitHub App on the repository and writes the secret for
you.

By hand instead, on a Pro or Max subscription:

```bash
claude setup-token
```

Then Settings → Secrets and variables → Actions → New **repository** secret,
named `CLAUDE_CODE_OAUTH_TOKEN`.

Repository secret, not environment secret. The five `DEPLOY_*` secrets are
per environment because staging and production are different servers. This one
is the same for the whole repo.

If you bill through the API rather than a subscription, add `ANTHROPIC_API_KEY`
instead (it starts with `sk-ant-`) and change the input in both workflow files:

```diff
-          claude_code_oauth_token: ${{ secrets.CLAUDE_CODE_OAUTH_TOKEN }}
+          anthropic_api_key: ${{ secrets.ANTHROPIC_API_KEY }}
```

**A secret is not inherited from a template.** Creating a repo from the template
copies the workflow files and nothing else, so every new project needs its own
token set. The same applies to the `DEPLOY_*` secrets above.

### A PR the review bot cannot review

A pull request that edits `claude-code-review.yml` will not be reviewed. The
action skips itself and leaves no comment, with this in the annotations:

```
Skipping action due to workflow validation: Workflow validation failed.
The workflow file must exist and have identical content to the version
on the repository's default branch.
```

This is deliberate. Without it, any pull request could rewrite the review prompt
to approve itself. The action still reports success when it skips, so the last
step of the workflow looks for the summary comment and turns the check **red**
when there is none. On such a PR the red `claude-review` check is expected: read
the PR yourself.

Merge that PR first. Every PR after it, as long as it leaves
`claude-code-review.yml` alone, gets a real review.

## Dependabot

`.github/dependabot.yml` watches every dependency file once a week:

| Ecosystem | Directory | Covers |
|---|---|---|
| npm | `/` | Prettier (pre-commit hook), Playwright (site test) |
| npm | `/wp-content/plugins/urbanfox-core` | plugin build (`@wordpress/scripts`) |
| npm | `/wp-content/themes/urbanfox-theme` | theme build (`@wordpress/scripts`) |
| Composer | `/` | the WordPress plugins from wpackagist, PHPCS, PHPUnit, WP-CLI's translation commands |

Dependabot opens one PR per outdated dependency, and one straight away when a
security advisory affects one. The CI build runs on those PRs like on any other.
Claude review skips them (`claude-code-review.yml`): the diff is a version
number and a lockfile, so the build and the [site test](#site-test) are the real
test.

**A two-line summary on every Dependabot PR.** `dependabot-summary.yml` asks
Claude to read the release notes and the code that uses the package, then posts
one comment: **What changed** and **Check after merging**. It reruns only when
Dependabot moves the PR to a newer version (the title changes), not on a
rebase. Claude gets read-only tools and no GitHub access, because release notes
are written outside the project; the workflow posts the comment itself.

It needs `CLAUDE_CODE_OAUTH_TOKEN` a second time, as a **Dependabot secret**: a
workflow started by Dependabot cannot read repository secrets, so without it
every run fails with a missing token.

```bash
claude setup-token     # prints a token; the existing one works too
gh secret set CLAUDE_CODE_OAUTH_TOKEN --app dependabot   # paste it when asked
```

Or Settings → Secrets and variables → **Dependabot** → New repository secret.

**Check that it works:** Actions → **Dependabot summary** → Run workflow, with
the number of an open Dependabot PR. The comment appears on that PR within a
minute or two. For PRs Dependabot opens from then on it runs by itself; an
older open PR gets one when you run it by hand or comment `@dependabot rebase`
on it.

**Adding a `package.json` or `composer.json`** in a new folder: add an entry for
its `directory` in the same PR. A file with no entry is never updated.

**Commit the lockfiles.** Dependabot updates `package-lock.json` and
`composer.lock`, and they hold the exact versions.

**Switch on alerts and security updates in every new repo.** Required, not
optional. The config file travels with the template, but these two repo
settings do not, and a repo created from the template starts with both off:

- **Dependabot alerts**: GitHub flags a dependency with a known vulnerability.
- **Dependabot security updates**: Dependabot opens a PR for the fix straight
  away, instead of waiting for the weekly run. Needs alerts on.

Version updates (the weekly PRs) start from the config file alone, so a repo
without these settings looks like it is covered when it is not.

From the repo directory, with `gh` logged in as someone with admin rights on
the repo (anything less gets a 403):

```bash
gh api -X PUT "repos/{owner}/{repo}/vulnerability-alerts"
gh api -X PUT "repos/{owner}/{repo}/automated-security-fixes"

# check: 204 = alerts on; {"enabled":true,...} = security updates on
gh api -i "repos/{owner}/{repo}/vulnerability-alerts" | head -1
gh api "repos/{owner}/{repo}/automated-security-fixes"
```

Or by hand: Settings → Advanced Security (Code security on older repos) →
enable **Dependabot alerts** and **Dependabot security updates**.

---

## Site test

`./site-test.sh` tells you whether an update broke something, without a live
site. It starts a new, empty WordPress in Docker, activates this theme, this
plugin and every plugin from `composer.json`, opens it in a real browser, and
deletes it again. It takes about a minute and does not touch your local site or
its database. Run `./update.sh` first, and once `npx playwright install chromium`.

It checks that:

- the pages, every theme pattern and wp-admin load without errors
- every slider type starts, the arrows work and the marquee moves
- the editor opens every block and pattern without "invalid content"
- nothing in our own code writes a PHP warning, and nothing at all a fatal error

`.github/workflows/site-test.yml` runs it on every pull request, Dependabot's
included, and every Monday with the newest WordPress. So **do not merge a
Dependabot PR while Site test is red.** If the Monday run fails, GitHub emails
you. Plugin versions are locked in `composer.lock`, so between two Mondays only
WordPress has changed: either our code or a plugin does not work with the new
version. The log lists the WordPress and plugin versions above the checks.

**When it fails:** open the run in GitHub and read the step **Site test**. The
file `site-test-report` at the bottom of the run has a screenshot of each failed
check. Locally, `./site-test.sh --keep` leaves the site running so you can look
at it, and `./site-test.sh --stop` deletes it.

**When you add a block:** add it to `tests/site/blocks.html` too (copy the markup
from the code editor). The test fails until you do. A block with its own
JavaScript also needs a check in `tests/site/front.spec.mjs`.

**What it does not see:** changes in spacing or colour, and anything that needs
your real content or settings, such as a form or email delivery. Look at the
site yourself after a major version of a plugin.

---

## The scripts

```bash
./start.sh                    # docker compose up --build
./update.sh                   # after git pull: install from the lockfiles, build both bundles
./validate.sh                 # every check CI runs (versions, CLAUDE.md size, PHPCS, unit tests, Prettier, builds)
./site-test.sh                # check a throwaway copy of the site in a real browser
./pr-risk.sh <PR>             # risk category of a PR (low, medium, high)
./merge-low-risk.sh <PR>      # merge a low-risk PR when every check is green
./gh-rest.sh <command>        # GitHub through REST only, for cloud sessions
./setup-labels.sh             # create the issue labels (run once per repo)
./preview.sh <worktree> <n>   # show a worktree's branch on port 9000+n (stop <n>, --list)
./cleanup-merged.sh           # remove merged worktrees and their previews (runs daily by itself)
./wp.sh plugin list           # WP-CLI inside the container
./mysql-export.sh             # dump the local database
./mysql-import.sh file.sql    # load one
./sync-uploads.sh             # pull uploads down from production
./db-pull.sh                  # pull the production database down, then import it
```

After importing a production database, search and replace the live domain or
WordPress will redirect you to it:

```bash
./wp.sh search-replace 'https://example.com' 'http://localhost:8080' --all-tables --precise
```

**Email.** Every `wp_mail()` call is caught by Mailpit instead of being
delivered. This is wired at the PHP level via `sendmail_path` in the
Dockerfile, so there is no SMTP plugin to activate and nothing in the database
that a production import could wipe.

**Asset builds.** Both the theme and the plugin use `@wordpress/scripts`. The
theme compiles `resources/` into `public/`; the plugin compiles `blocks/` into
`build/blocks`.

---

## Code standards

```bash
./validate.sh          # all checks, the same script CI runs
composer run phpcs     # PHPCS only
composer run phpcbf    # auto-fix
```

WordPress-Extra ruleset. Text domains: `urbanfox-theme` in the theme,
`urbanfox-core` in the plugin. `./validate.sh` runs PHPCS with every other check,
and CI runs the same script. `setup-hooks.sh` installs a pre-commit hook that
blocks violations on staged PHP files, and `composer install` runs it for you.

---

## Conventions

**Never abbreviate the project name.** One root string in three forms, nothing
else. The moment a `vk_` or `tj_` prefix appears somewhere, a future rename
misses it, because nothing searching for the full name will ever find it.

**Block style variations.** Registered as JSON partials in
`wp-content/themes/<slug>-theme/styles/blocks/`. Plain declarations go in the
JSON. Use scss only when the rule needs a media query or a selector the JSON
cannot express, because WordPress strips `@media` out of block style JSON
`css`. Never split one style across both. The empty `"css": ""` key in some
partials is deliberate: the variation needs it to register.

Ship only variations you will actually use. They appear in the client's editor
as pickable options, so unused ones are clutter the client has to ignore.

**Categories.** Everything this project ships lands under one category named
after the project, so it is separated from core's blocks and patterns in the
inserter.

Blocks: the category is registered in `Urbanfox_Blocks::register_category()` via
the `block_categories_all` filter, and every `block.json` sets
`"category": "urbanfox"`. It is prepended, so it sits above Text, Media and
Design in the inserter.

Patterns: the category is registered in the theme's `functions.php` on `init`
at priority 9, and each pattern names it in its `Categories:` file header. The
priority matters. WordPress registers theme patterns on `init` at the default
priority, and a pattern naming a category that does not exist yet is dropped
from the inserter's category list.

Both use the slug `urbanfox` and the label `Urbanfox`, so the rename script
handles them like everything else. Add `featured` alongside `urbanfox` in a
pattern header if you also want it in the inserter's Featured tab.

**Translatable strings.** Every text a user sees goes through a translation
function, in PHP (`__()`, `esc_html__()`) and in JS (`__` from
`@wordpress/i18n`). Add a `/* translators: */` comment above a string with a
placeholder. Write source strings in English; each language, the site's own
included, is a translation ([docs/i18n.md](docs/i18n.md)). Details:
[docs/contributing/code-standards.md](docs/contributing/code-standards.md#translatable-strings).

**Third-party libraries.** Install from npm with an exact version
(`"swiper": "14.5.0"`, not `^14.5.0`) and bundle into the block that uses it.
Never a CDN and never a copy in `assets/vendor/`: nothing tells you when either
needs a security fix.

**PHP classes.** One class per file, named `class-<slug>.php` in `includes/`,
instantiated from the plugin bootstrap. See `includes/class-blocks.php`.

---

## What is in the plugin

Three blocks, none of them tied to any particular site:

| Block | What it does |
|---|---|
| `slider` | Four behaviours: normal, continuous marquee, vertical, hero with progress bar. Slides per view for desktop and mobile, progress bar colour, marquee speed. Built on Swiper (MIT), an exact npm dependency of the plugin bundled into the block's `view.js` and `style-index.css`. |
| `slider-slide` | A single slide, constrained to `slider` as its parent. |
| `link-box` | Wraps any content in one link. Hover text and background controls. |

---

## Optional extras

Not in the template because most projects do not need them.

**Google login.** `composer require wpackagist-plugin/login-with-google`, then
deliver the credentials from GitHub secrets as a generated mu-plugin rather than
storing them in the database. Add a step to `deploy.yml` after the
deploy step:

```yaml
      - name: Write Google login config
        env:
          HOST: ${{ secrets.DEPLOY_SSH_HOST }}
          USER: ${{ secrets.DEPLOY_SSH_USERNAME }}
          PORT: ${{ secrets.DEPLOY_SSH_PORT }}
          DEST: ${{ secrets.DEPLOY_DEST_PATH }}
          CLIENT_ID: ${{ secrets.GOOGLE_LOGIN_CLIENT_ID }}
          CLIENT_SECRET: ${{ secrets.GOOGLE_LOGIN_SECRET }}
        run: |
          mkdir -p mu-plugins
          {
            echo '<?php'
            echo '/** GENERATED BY THE DEPLOY WORKFLOW. Do not edit on the server. */'
            printf "define( 'WP_GOOGLE_LOGIN_CLIENT_ID', '%s' );\n" "$CLIENT_ID"
            printf "define( 'WP_GOOGLE_LOGIN_SECRET', '%s' );\n" "$CLIENT_SECRET"
          } > mu-plugins/00-google-login.php
          RSH="ssh -i ~/.ssh/deploy_key -p $PORT -o StrictHostKeyChecking=yes"
          ssh -i ~/.ssh/deploy_key -p "$PORT" -o StrictHostKeyChecking=yes \
            "$USER@$HOST" "mkdir -p '$DEST/mu-plugins'"
          rsync -az -e "$RSH" mu-plugins/00-google-login.php \
            "$USER@$HOST:$DEST/mu-plugins/00-google-login.php"
```

mu-plugins load before regular plugins, so the constants exist by the time
`login-with-google` reads them. No `--delete` on that rsync, so other
mu-plugins on the server survive. The file is rewritten on every deploy, so the
server always matches GitHub.
