# Project setup outside the repo

Open this when setting up a new project from the template, or checking an existing one.

Most of the agent setup travels with the repo: `CLAUDE.md`, `docs/`, `validate.sh`, `pr-risk.sh`, `merge-low-risk.sh`, `gh-rest.sh`, `setup-labels.sh`, `cleanup-merged.sh`, `preview.sh`, `.github/`, `.claude/settings.json`. The parts below live in GitHub and claude.ai, so a copy of the repo does not bring them. The first steps after creating a repo from the template are in [README.md → Starting a new project](../../README.md#starting-a-new-project); this page adds what the agent workflow needs.

- [ ] **Board** (optional). A GitHub Project (user project) with a Status field: Backlog, Agent, Petya, In Progress, Done. Built in workflows, all on: Auto-add to project, Auto-add sub-issues to project, Item added to project (→ Backlog), Pull request linked to issue (→ In Progress), Item closed (→ Done), Pull request merged (→ Done), Auto-close issue. **Make a copy** of an existing board for a new project: it copies the views, fields and workflows but not the auto-add workflow, which must be pointed at the new repo again. Without a board, agents work `agent-ready` issues oldest first ([tasks-and-issues.md](tasks-and-issues.md)).
- [ ] **Labels.** Replace the example areas in `setup-labels.sh` with this project's own, then run `./setup-labels.sh` (needs `gh` logged in for the repo; safe to run again). `dependencies`, `javascript` and `php` are created by Dependabot and are not in the script.
- [ ] **Repo secret** `CLAUDE_CODE_OAUTH_TOKEN`, used by `claude-code-review.yml` and `claude.yml`. How to set it: [README.md → Claude review setup](../../README.md#claude-review-setup). `merge-low-risk.sh` merges nothing until the review check has passed, so a project without this secret has no agent merges.
- [ ] **Claude GitHub App** installed on the repo. The review bot needs it.
- [ ] **Branch protection stays off** ([decision 0007](../decisions/0007-no-branch-protection.md)). The merge script and the deploy's `needs: validate` are the gates.
- [ ] **Dependabot alerts and security updates** are repo settings, off in a new repo. The commands are in [README.md → Dependabot](../../README.md#dependabot).
- [ ] **Deploy** is off until `DEPLOY_ENABLED` is set ([decision 0004](../decisions/0004-deploy-is-opt-in.md), [README.md → Deploy setup](../../README.md#deploy-setup)).
