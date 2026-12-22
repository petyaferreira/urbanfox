# Pull requests

Every PR starts from an issue ([tasks-and-issues.md](tasks-and-issues.md)), goes through the two sections below, and is merged according to its [risk category](#risk-categories). One change per PR. Features split into steps in a plan file also follow [Planned features](#planned-features).

## Before opening a PR

- `./validate.sh` passes (it runs on the host, not in Docker), and so does `./site-test.sh`. See [code-standards.md](code-standards.md).
- Test the change on the local Docker stack. For anything visible, look at the page itself: the site test does not see changes in spacing or colour. Verify frontend changes with a screenshot of each state plus a computed style probe of a known good element (`getComputedStyle`, `getBoundingClientRect()`), never with element counts alone.
- Say in the PR description what you tested and what you could not test.
- When a test shows the change doing something wrong, find the cause and fix it in this PR. Do not write it down as a known limitation without having looked. If it really cannot be fixed here, file an issue ([tasks-and-issues.md](tasks-and-issues.md)) in the same session.
- Update the docs the change affects. If it replaces or removes something, search for the old names ([cleanup.md](../principles/cleanup.md)).
- If it chose one approach over a real alternative that someone could propose again, add a [decision record](../decisions/index.md#format) in the same PR and name it in the PR description. Do not wait to be asked.
- A new `package.json` or `composer.json` gets an entry in `.github/dependabot.yml` ([dependabot-for-dependencies.md](../principles/dependabot-for-dependencies.md)). `./validate.sh` fails without it.
- Say in the PR description whether the change is a **two-way or a one-way door** ([what that means](../principles/two-way-doors.md)), so Petya knows where to spend her review.
- Stage files by path (`git add <file>`), never `git add -A` or `git add .`: there may be untracked work in the checkout that is not yours.
- Remove any preview container you started for the check ([local-dev.md → Clean up what you start](local-dev.md#clean-up-what-you-start)). Once the PR is merged, remove its worktree and local branch too.

## Review loop

1. Opening or updating a PR starts the Claude review (`claude-code-review.yml`). Wait for the checks: `./gh-rest.sh pr-checks <number>` (or `gh pr checks <number> --watch` on a local machine).
2. Read the review with `./gh-rest.sh pr-review <number>`: the last summary, then the inline comments.
3. Treat comments as suggestions, not orders. Fix the ones that are correct. If you disagree, reply with the reason and leave the code.
4. Push the fixes to the same branch and check the new review.
5. Stop after 3 rounds and ask Petya what to do.
6. If an earlier PR in a [stack](#planned-features) changes after later PRs exist, tell Petya and rebase the later branches on top of it.

**Check that there is a summary comment.** A PR that changes `claude-code-review.yml` is not reviewed, and its `claude-review` check is red by design. Keep such a change in its own small PR and ask Petya to read it. Details: [README.md → A PR the review bot cannot review](../../README.md#a-pr-the-review-bot-cannot-review).

**Post comments from a file.** `.claude/settings.json` denies `gh api *merge*`, and the pattern also matches the word in a comment's text, so a comment written inline can be blocked. Use `./gh-rest.sh comment <PR> <body-file>`. Issue and PR bodies come from a file too (`--body-file <file>` locally; `./gh-rest.sh pr-create <title> <body-file>` in the cloud, where `gh pr create` fails, see [decision 0009](../decisions/0009-github-rest-only-in-the-cloud.md)).

**Finish a PR's leftover steps before it is merged.** When a PR description says a step an agent can do was not done (usually because it ran in the cloud without Docker: `./wp.sh` checks, tests on the local stack, docs to update), the agent that picks up the PR, for example to check it out for Petya to test, does it on the PR branch, pushes, updates the description, and only then reports the PR ready. When you report a PR ready on Petya's machine, remove its worktree and switch the main checkout to the PR branch (if `git status` is clean): the main checkout is what localhost serves, so that is where Petya tests. Steps only Petya can do (clicking in the browser, a yes for production) stay flagged in the description; tell her about them plainly before she merges, not in a side note. Steps that a plan puts in a later PR are not leftovers. Never move a leftover to a follow up issue just because the review called it "not a merge blocker". Why: [decision 0010](../decisions/0010-finish-pr-leftovers-before-merge.md).

## Risk categories

`./pr-risk.sh <PR>` says how risky a PR is, from the files it changes. The agent does not decide; the script does, and a PR takes the highest category of its files. Why: [decision 0008](../decisions/0008-agents-merge-low-risk-prs.md).

| Category | Files | Merged by |
|---|---|---|
| Low | Docs that describe the product: `docs/*.md`, `docs/business/`, `docs/history/`, `docs/design/`, `README.md` | The agent, with `./merge-low-risk.sh <PR>` |
| Medium | Theme and plugin code, `docs/plans/` | Petya |
| High | The guardrails: `CLAUDE.md`, `docs/contributing/`, `docs/principles/`, `docs/decisions/`, `validate.sh`, `phpunit.xml.dist`, `composer.*`, `package*.json`, `.github/`, `.githooks/`, `.claude/`, `phpcs.xml`, `tests/`, these scripts, and any file not listed | Petya, reviewing carefully |

For a low risk PR, when the review loop is done, run `./merge-low-risk.sh <PR>`. It merges only when the PR is open, not a draft, targets `main`, is low risk, and on its head commit Validate and `claude-review` passed and the review summary ends with `Verdict: no findings`. Otherwise it says why and merges nothing: fix that, or leave the PR for Petya. Never merge any other way (`.claude/settings.json` blocks `gh pr merge`). Merged PRs get the `auto-merged` label, so Petya can check them: `gh pr list --state merged --label auto-merged`.

To keep a PR low risk, keep product docs out of PRs that touch anything else.

## Planned features

For features split into small steps in a plan file ([tasks-and-issues.md](tasks-and-issues.md)). Do one PR (one step) at a time.

- Branch names: `feature/<feature>-<step number>-<short name>`, for example `feature/gallery-1-block`.
- Step 1 branches from `main` and its PR targets `main`.
- Every later step branches from the previous step's branch, and its PR targets that branch (`gh pr create --base <previous branch>`). This is a stacked PR, so each PR only shows its own changes.
- Only do the step you were asked to do. Do not start the next step.

## Dependabot PRs

The Claude review skips them. `dependabot-summary.yml` posts a comment instead: **What changed** and **Check after merging**. Do not merge while Site test is red. After merging, run `./update.sh` and do what the comment says to check.
