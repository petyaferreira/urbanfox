# Local dev

First-time setup, default ports and common problems ("no blocks in the editor", "no styles"): [README.md → Running it locally](../../README.md#running-it-locally). This page is for daily work.

```bash
./start.sh   # starts the Docker stack and occupies the terminal
# WordPress:  http://localhost:${WORDPRESS_PORT}
# phpMyAdmin: http://localhost:${PHPMYADMIN_PORT}
# Mailpit:    http://localhost:${MAILPIT_PORT}
```

The ports are in `.env`. Each project has its own block of four, so two projects can run at once.

## Building

In `wp-content/themes/urbanfox-theme` or `wp-content/plugins/urbanfox-core`:

```bash
npm run start   # watch and rebuild on save
npm run build   # production build
```

## After every `git pull`

Including after merging Dependabot PRs: merging changes the lockfiles on GitHub, not what is installed here.

```bash
nvm use        # the script stops if Node does not match .nvmrc
./update.sh    # install from the lockfiles, build theme and plugin
```

Stop any `npm run start` watcher first: `npm ci` replaces `node_modules` under it. After plugin updates, open wp-admin once, because some plugins update their database tables on the first admin page load.

## Scripts

| Script | What it does |
|---|---|
| `./wp.sh <command>` | WP-CLI in the container, for example `./wp.sh plugin list` |
| `./mysql-export.sh` | Saves the local database to a `.sql` file |
| `./mysql-import.sh <file>` | Loads a `.sql` file into the **local database, over what is there** |
| `./db-pull.sh` | Saves the production database to a `.sql` file. Does not import it |
| `./sync-uploads.sh` | Copies uploads down from production |

`db-pull.sh` and `sync-uploads.sh` only read from the server. They use the `DEPLOY_*` values in `.env`, so those must point at production.

After importing a production database, change the domain, or WordPress sends you to the live site:

```bash
./wp.sh search-replace 'https://example.com' 'http://localhost:8080' --all-tables --precise
```

A production dump holds personal data. `*.sql` is gitignored; delete the file when you are done.

## Clean up what you start

Whoever creates a worktree or a preview container removes it. Nobody else knows it is safe to delete.

**Preview containers.** The main stack serves the main checkout. To check a worktree's branch in the browser, start a second WordPress container with the script, from the main checkout (the main stack must be running):

```bash
./preview.sh <worktree> <issue>   # starts urbanfox-preview-<issue> on http://localhost:9000+<issue>
./preview.sh --list               # every preview container, leftovers too
./preview.sh stop <issue>         # removes it, with its /var/www/html volume
```

Build the theme and plugin in the worktree first: the preview serves the worktree's own files. It uses the main stack's image, its `WORDPRESS_*` settings and the **main database**, so anything it writes changes the main site too. Polylang caches the menu's home link and the language switcher's links in that database with the main site's address; the script mounts `preview/mu-plugin.php`, which swaps in the preview's address on read and the main one on save.

Remove the preview as soon as the check is done. Do not write the `docker run` by hand: the daily cleanup finds previews by the `urbanfox-preview-` name.

**Worktrees.** Several sessions can share the main checkout and switch its branch while others work, so do PR work in a worktree (`git worktree add -b <branch> ../urbanfox-<issue> origin/main`), or run `git branch --show-current` before every edit and commit.

When the PR is merged, remove the worktree and its local branch. Check the merge on GitHub first:

```bash
gh pr list --head <branch> --state merged   # must list the PR; otherwise keep the worktree
git worktree remove <path> && git branch -D <branch>
```

Do not use `git branch -d` as the check. For a pushed branch it compares with the branch's own copy on GitHub, not with `main`, so it deletes an unmerged branch with only a warning.

`node_modules/` and `vendor/` are the only untracked files a worktree should have. If `git -C <path> status` shows anything else, ask Petya before removing it.

### Daily cleanup

`./cleanup-merged.sh` applies these rules to every worktree and preview container of this project on this machine, for when the agent that made them is gone. It removes a worktree and its local branch only when GitHub has a merged PR from the branch, the worktree has no commits after that PR, and `git status` shows nothing but `node_modules/` and `vendor/`. It keeps everything else and logs why. It removes a preview container when a folder it mounts is gone. `--dry-run` only logs what it would do.

The first Claude Code session of the day runs it, from the `SessionStart` hook in `.claude/settings.json`. Nothing to set up. The hook:

- runs only for a new session (not on resume, `/clear` or compacting), and only once a day: the date of the last run is in `.git/cleanup-merged-last-run`, shared by all worktrees.
- runs in the background and writes to `~/Library/Logs/urbanfox-cleanup.log`, so the session does not wait and nothing goes into its context.
- keeps the worktree the new session started in, even when its PR is merged.
- does nothing in cloud sessions, which have no worktrees of this machine.

To run it again the same day, run `./cleanup-merged.sh` by hand. Why a session hook: [decision 0016](../decisions/0016-daily-cleanup-from-session-start-hook.md).

## Email

Mailpit catches every `wp_mail()`: read it at `http://localhost:${MAILPIT_PORT}`. Nothing is delivered. How it is wired: [deployment.md → Email](../deployment.md#email).
