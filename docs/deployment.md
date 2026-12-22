# Deployment

How CI and the deploy work. Setting them up the first time (SSH key, secrets, variable): [README.md → Deploy setup](../README.md#deploy-setup).

## What runs when

| Event | What happens |
|---|---|
| Pull request | `ci.yml` runs `./validate.sh`, `site-test.yml` runs `./site-test.sh`. Nothing is deployed |
| Every Monday | `site-test.yml` again, with the newest WordPress |
| Push to `main` | `./validate.sh` again, then the staging deploy when `DEPLOY_ENABLED` is `true` (not set yet, see [Test site](#test-site)) |
| Production | By hand: Actions → **Deploy to server** → Run workflow → `production`. Not set up yet ([#46](https://github.com/petyaferreira/urbanfox/issues/46)) |

`DEPLOY_ENABLED` is a repository variable. Until it is `true` the deploy is skipped, and a green tick only means that `./validate.sh` passed ([decision 0004](decisions/0004-deploy-is-opt-in.md)).

`./validate.sh` is the same script you run locally: PHPCS, Prettier, both builds and the other checks ([code-standards.md](contributing/code-standards.md)).

The staging deploy waits for the Validate job (`needs: validate`), so a commit that fails it never reaches staging. `deploy.yml` then builds again itself.

## Test site

Until Polina's hosting is bought, the `staging` environment deploys to a temporary test site on Petya's Nordicway account: https://urbanfox.allevandreture.dk. It has a password and `noindex`. Petya has the logins. Staging and production on Polina's account, and removing the test site: [#46](https://github.com/petyaferreira/urbanfox/issues/46).

A merge to `main` does not update it. Deploy by hand:

1. Check that the latest **CI and CD (Staging)** run on `main` is green. A manual deploy does not run `./validate.sh`.
2. Actions → **Deploy to server** → Run workflow, with branch `main` and environment `staging`.

**Petya's live site runs on the same hosting account.** Before you change `DEPLOY_DEST_PATH` or anything on that server, check that the path is inside the test site's own folder.

## What a deploy changes on the server

- Every folder in `wp-content/themes` and `wp-content/plugins` is copied with rsync, ours and the Composer-installed ones.
- `--delete` works inside each folder, so removed files disappear, but other themes and plugins on the server are not touched. **A plugin removed from `composer.json` therefore stays on the server** until someone deletes it there.
- The database and `uploads` are never touched.
- Source files are left out: `blocks/`, `resources/`, `node_modules`, package files.
- Rewrite rules need no manual flush: `urbanfox_maybe_flush_rewrite_rules()` flushes them once when a post type or taxonomy slug changes.

## Secrets

| Name | Where | Used by |
|---|---|---|
| `DEPLOY_SSH_KEY`, `DEPLOY_SSH_HOST`, `DEPLOY_SSH_PORT`, `DEPLOY_SSH_USERNAME`, `DEPLOY_DEST_PATH` | Environment secrets, in both `staging` and `production` | `deploy.yml` |
| `CLAUDE_CODE_OAUTH_TOKEN` | Repository secret | `claude-code-review.yml`, `claude.yml` |
| `CLAUDE_CODE_OAUTH_TOKEN` | Dependabot secret as well | `dependabot-summary.yml` |

Secrets and variables do not travel with a template: every new repo needs its own.

## Plugins

WordPress plugins are installed with Composer, never from wp-admin or with `./wp.sh plugin install`. Plugin folders are not committed, so anything else is missing from the deploy.

```bash
composer require wpackagist-plugin/<slug>
./wp.sh plugin activate <slug>
```

Commit `composer.json` and `composer.lock`. Activate the plugin on staging and production in wp-admin after the deploy: activation is stored in the database. On a new site, also set the languages ([i18n.md](i18n.md#languages)).

## Email

Locally, Mailpit catches every `wp_mail()`. It is wired in PHP (`sendmail_path` in the `Dockerfile`), so there is no plugin to activate and nothing a database import can overwrite.

On a server, FluentSMTP sends the email (installed by Composer, configured in wp-admin there). The `wp_mail_from` filter in `urbanfox-core.php` only changes the From address when WordPress's default one is invalid, as on `localhost`.

## PHP and Node versions

- **Node:** set once, in `.nvmrc` ([decision 0003](decisions/0003-node-version-in-nvmrc.md)).
- **PHP:** 8.4 everywhere: local Docker, every workflow that installs Composer packages, and `composer.json`. `./validate.sh` fails on any other version ([decision 0011](decisions/0011-php-84-everywhere.md)). For a host that runs another version: [README.md → Starting a new project](../README.md#starting-a-new-project), step 8.
