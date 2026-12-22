# Decisions

Decisions already taken, so nobody proposes the opposite again without knowing why. Check here before proposing a change to how the project is set up, built or run. To change a decision, ask Petya; if the answer is yes, update the record (or mark it replaced) in the same PR as the change.

| # | Decision | Date |
|---|---|---|
| [0001](0001-one-root-name.md) | Every name derives from one root string, never an abbreviation | 7 Sep 2026 |
| [0002](0002-swiper-bundled-from-npm.md) | Swiper is bundled from npm with an exact version, not copied or loaded from a CDN | 3 Nov 2026 |
| [0003](0003-node-version-in-nvmrc.md) | Node 24 everywhere, set once in `.nvmrc` | 3 Nov 2026 |
| [0004](0004-deploy-is-opt-in.md) | Deploying is off until `DEPLOY_ENABLED` is set | 15 Sep 2026 |
| [0005](0005-logo-in-the-theme.md) | The logo is an SVG file in the theme, not the Site Logo block | 19 Sep 2026 |
| [0006](0006-dependabot-pr-summary-read-only.md) | Dependabot PRs get a summary from a read-only Claude; the workflow posts it | 3 Nov 2026 |
| [0007](0007-no-branch-protection.md) | No branch protection on `main`; checks are information, the deploy and the merge script are the gates | 19 Dec 2026 |
| [0008](0008-agents-merge-low-risk-prs.md) | Agents merge low-risk PRs, only through `./merge-low-risk.sh` | 19 Dec 2026 |
| [0009](0009-github-rest-only-in-the-cloud.md) | In the cloud, agents use the GitHub REST API only | 19 Dec 2026 |
| [0010](0010-finish-pr-leftovers-before-merge.md) | Finish a PR's leftover steps before it is merged | 19 Dec 2026 |
| [0011](0011-php-84-everywhere.md) | One PHP version everywhere, 8.4 by default | 19 Dec 2026 |
| [0012](0012-unit-tests-without-wordpress.md) | Tests run with plain PHPUnit and stand-ins, not the WordPress test suite | 19 Dec 2026 |
| [0013](0013-translation-tools-from-composer.md) | WP-CLI's translation commands come from Composer | 19 Dec 2026 |
| [0014](0014-polylang-for-multilingual-sites.md) | Polylang (free) is in every project. Replaced on Urbanfox by [0019](0019-translatepress-for-urbanfox.md) | 19 Dec 2026 |
| [0015](0015-no-checking-hooks-in-claude-code.md) | No Claude Code hooks that check code; `./validate.sh` and the pre-commit hook do that | 19 Dec 2026 |
| [0016](0016-daily-cleanup-from-session-start-hook.md) | The first Claude Code session of the day removes merged worktrees, from a `SessionStart` hook | 19 Dec 2026 |
| [0017](0017-favicon-in-the-theme.md) | The favicon ships in the theme, not through the Site Icon setting | 21 Dec 2026 |
| [0018](0018-woocommerce-for-rental-orders.md) | WooCommerce runs the rental catalogue and the quote orders, without online payment | 22 Dec 2026 |
| [0019](0019-translatepress-for-urbanfox.md) | TranslatePress (free) replaces Polylang on Urbanfox, for Bulgarian and English | 22 Dec 2026 |
| [0020](0020-nordicway-hosting.md) | Urban Fox is hosted on Nordicway, on Polina's own account | 22 Dec 2026 |
| [0021](0021-latin-addresses.md) | Addresses are Bulgarian words in Latin letters, the same in both languages | 22 Dec 2026 |

0001 to 0016 come from the template. Project decisions start at 0017.

## Format

A record is written in the same PR as the change that makes the decision. It is only for a decision that would otherwise be proposed again; something easy to reverse needs no record ([two-way doors](../principles/two-way-doors.md)). A new record is the next number, `NNNN-short-name.md`.

```markdown
# NNNN: <the decision, as a statement>

Decided <date> (<issue or PR link>).

## Decision
## Why
## Do not propose
## Revisit when
```
