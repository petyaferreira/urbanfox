# 0013: WP-CLI's translation commands come from Composer

Decided 19 December 2026, ported from the Vandrekalender project.

## Decision

`wp-cli/i18n-command` is a Composer dev dependency. The translation steps in [i18n.md](../i18n.md#generating-translation-files) run `vendor/bin/wp i18n make-pot` and `vendor/bin/wp i18n make-json` on the host, not `./wp.sh i18n …` in the WordPress container.

## Why

The `wp i18n` commands only read files; they need no WordPress site, database or Docker. Run through `./wp.sh`, they needed the Docker stack, which cloud sessions do not have, and a cloud sandbox may refuse to download WP-CLI. So an agent in the cloud could not finish translations: it added strings to the `.po` by hand and left `make-json` as "not done", and the PR was merged without the editor translation file ([decision 0010](0010-finish-pr-leftovers-before-merge.md)). With the command in Composer, `composer install` brings it along for every agent and for Petya.

## Do not propose

Running the translation commands through `./wp.sh` again, or a separate cloud-only way to make translation files.

## Revisit when

WP-CLI is needed in the cloud for something that does need WordPress (a database, a site): that is a different problem, and this dependency does not solve it.
