# Urbanfox

WordPress project: block theme `wp-content/themes/urbanfox-theme`, block plugin `wp-content/plugins/urbanfox-core`, local Docker stack. Before choosing a colour, font size or button style, or building a pattern, template or part, read the [design system](docs/design/design-system.md).

- `./validate.sh` and `./site-test.sh` both pass before a change is ready. CI runs the same scripts, and staging deploys only when Validate passes.
- Never push to `main`, never force push. Every PR goes through the [review loop](docs/contributing/pull-requests.md#review-loop) before you report it done. Merge only low-risk PRs, only with `./merge-low-risk.sh`; Petya merges the rest ([risk categories](docs/contributing/pull-requests.md#risk-categories)).
- Before Petya tests or merges a PR, including one you only check out or explain, do its "not done" steps that need no input from her on the PR branch ([leftover steps](docs/contributing/pull-requests.md#review-loop)).
- Found a real problem outside the current task? File the issue yourself and tell Petya the number. Never ask her first ([rules](docs/contributing/tasks-and-issues.md)).
- Never abbreviate the project name, not even as a prefix: a rename would miss it.
- Every user-facing string goes through a translation function.

This file is a map. Open only the page the task needs:

- [docs/contributing/](docs/contributing/index.md): issues, PRs and review loop, code standards, local dev, working with Petya
- [docs/principles/](docs/principles/index.md): how we build
- [docs/design/](docs/design/index.md): colours, fonts, buttons, logo: the design system
- [docs/decisions/](docs/decisions/index.md): check before proposing a change to the setup
- [docs/](docs/index.md): blocks, theme, deployment, code map
