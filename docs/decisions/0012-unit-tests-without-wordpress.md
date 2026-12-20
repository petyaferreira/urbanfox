# 0012: Tests run with plain PHPUnit and stand-ins, not the WordPress test suite

Decided 19 December 2026, ported from the Vandrekalender project.

## Decision

PHP tests use PHPUnit without loading WordPress. The few WordPress functions the tested code calls are small stand-ins in `tests/wp-stubs.php`, and classes that would reach the network or a database are fakes in `tests/fakes/`. The official WordPress test suite (`WP_UnitTestCase`, a test database, usually run in Docker) is not used. Pages, blocks and the editor are covered by the separate [site test](../contributing/local-dev.md) in a real browser.

## Why

Tests only protect anything if they run on every change, inside `./validate.sh` and CI ([tests.md](../contributing/tests.md)). Plain PHPUnit runs in about a second with nothing to set up. The WordPress suite needs a database and a WordPress install, which would make `./validate.sh` slow and dependent on Docker, and a check that is slow or fails for setup reasons gets skipped.

## Do not propose

The WordPress test suite, or Docker in `./validate.sh`, to test logic that the stand-ins can cover. When a test hits "Call to undefined function", add a small stand-in.

## Revisit when

A bug happens in code that needs a real database (queries, post saving, REST endpoints). Add the WordPress suite then, for that code only, as a separate command, without removing the fast tests.
