# 0011: One PHP version everywhere, 8.4 by default

Decided 19 December 2026, ported from the Vandrekalender project.

## Decision

Every place that runs our code uses the same PHP version, 8.4 unless the host of a project says otherwise: local Docker (`Dockerfile`), GitHub Actions (`shivammathur/setup-php` in `ci.yml`, `site-test.yml` and `deploy.yml`), any cloud environment agents run in, and the production host. `./validate.sh` fails on any other version (`PHP_VERSION` in its `versions` check). `composer.json` requires `php` `>=8.4` and sets `config.platform.php` to `8.4.1` (PHPUnit 13 needs `>=8.4.1`, so plain `8.4` does not resolve), so Composer and Dependabot resolve for 8.4 whatever PHP they run on.

## Why

A test that passes on one PHP version says little about another. Without a pin, CI used whatever the runner shipped, the cloud sandbox shipped an older one, and a Dependabot PR for a package that needs 8.4 passed locally and failed in CI.

## Do not propose

Leaving CI on the runner's default PHP, or a second PHP version in CI, without changing the production host first.

## Revisit when

A project's host cannot run 8.4, or moves to another version. Change it everywhere in one PR: the `Dockerfile`, `ci.yml`, `site-test.yml`, `deploy.yml`, `PHP_VERSION` in `validate.sh`, `composer.json` (`require.php`, `config.platform.php`), and any cloud setup script.
