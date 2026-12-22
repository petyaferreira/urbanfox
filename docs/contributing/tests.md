# Tests

Open this when you change PHP logic (it may need a test), add a test, or `./validate.sh` fails on `tests`.

```bash
./vendor/bin/phpunit                          # all tests, about a second
./vendor/bin/phpunit --filter test_category   # one test by name
```

`./validate.sh` runs them, so CI does too, and the staging deploy waits for them.

## What they are for

They check that **our PHP code** still does what it did: input in, value out. Pages, blocks and the editor are checked by the site test (`./site-test.sh`) in a real browser, and a new block is added there.

## How they run

PHPUnit, without WordPress, a database, Docker or the network ([decision 0012](../decisions/0012-unit-tests-without-wordpress.md)):

- `tests/bootstrap.php` loads the plugin files under test directly. Add a `require` there for each new class you test.
- `tests/wp-stubs.php` has small stand-ins for the WordPress functions that code calls. A test that reaches an unstubbed function fails with "Call to undefined function": add a stand-in that does what WordPress does for that input, nothing more.
- `tests/fakes/` replaces classes that would reach the network or a database.
- `tests/fixtures/` (create it when needed) holds saved copies of real responses, kept as fetched. Update expected values by reading the source, not by copying what the code now outputs.
- Test code follows the same PHPCS rules as the plugin (`phpcs.xml` includes `tests/`, except `tests/site/`). Exceptions are `phpcs:ignore` comments with the reason.

Code that needs a real database (queries, saving posts, REST endpoints) is not covered.

## When a PR needs a test

A PR that changes PHP logic the stand-ins can run (parsing, mappings, building query args) adds or extends a test in the same PR. Write it first or alongside, and break the code once on purpose to see it go red. Not covered, so not required: code that needs a database, templates (`render.php`) and front-end JS. Say in the PR description how those were tested.

`tests/` is a high [risk category](pull-requests.md#risk-categories) file set: that only decides who merges, it is not a reason to skip the test. If the test truly cannot be written now, file an issue ([tasks-and-issues.md](tasks-and-issues.md)).

A fix for a bug the tests can reach gets one test that fails without the fix. Production code has nothing that exists only for tests: no "am I in a test" check, no function or endpoint only a test uses. If a test needs that, change how the test reaches the code.

Never change an expected value just to make a failing test pass. A failing test means either the code broke (fix the code) or the expectation was wrong (change it on purpose, say why in the PR).

`tests/Blocks/BlockCategoryTest.php` is a small example to copy.
