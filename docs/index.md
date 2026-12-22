# How Urbanfox works

These pages describe the project as it is now (source of truth). Open the one the task needs.

| Topic | Page |
|---|---|
| Blocks, patterns, block styles, design tokens, fonts, logo, where CSS and JS go | [frontend.md](frontend.md) |
| Languages: TranslatePress, translation functions, generating `.po`/`.mo`/`.json` files | [i18n.md](i18n.md) |
| CI, deploy, environments, installing plugins, email | [deployment.md](deployment.md) |
| First-time setup: new project, deploy keys, Claude review, Dependabot settings | [README.md](../README.md) |

Add a page here when the project gets a topic of its own (a data model, user roles, URL structure), and give it a row.

## Other folders

| Folder | What is in it |
|---|---|
| [contributing/](contributing/index.md) | How we work: PRs, code standards, local dev |
| [principles/](principles/index.md) | Rules for how we build, each with an example from this repo |
| [design/](design/index.md) | The design system: colours, fonts, buttons, logo. Page designs |
| [decisions/](decisions/index.md) | Decisions already taken, with the reason. Check before proposing a big change |
| [plans/](plans/index.md) | Plans for work that needs several PRs: the site plan |
| [business/](business/index.md) | Not about code: the plan summary for Polina |

Create these only when there is something to put in them, each with an `index.md`:

| Folder | What goes in it |
|---|---|
| `history/` | Frozen: finished plans and old specs. Never a description of the code now |

## Code map

```
wp-content/plugins/urbanfox-core/
├── urbanfox-core.php          ← bootstrap: constants, requires, wp_mail_from fallback,
│                               rewrite rules flushed when a slug changes
├── languages/                ← translation files, Bulgarian (docs/i18n.md)
├── includes/class-language-command.php ← `wp urbanfox setup-languages` (docs/i18n.md)
├── includes/class-blocks.php ← registers the blocks from build/blocks and the block category
├── includes/class-latin-slugs.php ← Bulgarian titles become Latin addresses (docs/decisions/0021-latin-addresses.md)
└── blocks/                   ← slider, slider-slide, link-box → build/blocks

wp-content/themes/urbanfox-theme/
├── theme.json                ← design tokens (docs/design/design-system.md)
├── functions.php             ← assets, editor styles, pattern category, urbanfox_inline_svg()
├── templates/, parts/        ← FSE page templates, header + footer
├── patterns/                 ← block patterns, incl. the site brand in header and footer
├── styles/blocks/            ← block style variations (JSON)
├── assets/                   ← fonts, logo mark, favicon
└── resources/                ← theme JS/SCSS → public/

.github/
├── dependabot.yml                    ← one entry per package.json and composer.json
└── workflows/
    ├── ci.yml                        ← ./validate.sh on every push to main and every PR; staging deploy on main
    ├── site-test.yml                 ← ./site-test.sh on every PR, and weekly with the newest WordPress
    ├── deploy.yml                    ← reusable deploy, staging + production
    ├── claude-code-review.yml        ← reviews every PR except Dependabot's
    ├── claude.yml                    ← answers @claude in issues and PRs
    └── dependabot-summary.yml        ← short summary comment on Dependabot PRs

.claude/settings.json                 ← shared agent permissions (no merging by hand, no pushes to main) and the daily cleanup hook

tests/                                ← PHPUnit tests without WordPress (bootstrap, wp-stubs, fakes)
tests/site/                           ← the site test: pages, blocks and editor in a real browser
validate.sh                           ← the single check that a change is ready (CI runs it too)
pr-risk.sh                            ← risk category of a PR, from the files it changes
merge-low-risk.sh                     ← the only way an agent merges, low-risk PRs only
gh-rest.sh                            ← GitHub calls through REST only (works in cloud sessions)
setup-labels.sh                       ← creates the issue labels
cleanup-merged.sh                     ← removes merged worktrees and their previews, once a day
preview.sh                            ← shows a worktree's branch in the browser
*.sh                                  ← other local scripts (contributing/local-dev.md)
```
