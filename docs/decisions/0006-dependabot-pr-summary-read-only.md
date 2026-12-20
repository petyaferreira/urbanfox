# 0006: Dependabot PRs get a summary from a read-only Claude, posted by the workflow

Decided 3 November 2026.

## Decision

`dependabot-summary.yml` posts one comment on each Dependabot PR: **What changed** and **Check after merging**. Claude only gets `Read`, `Grep` and `Glob`, and cannot read outside the repo's own files. The workflow posts the comment, after refusing text that looks like a token or is too long. The full Claude review skips Dependabot PRs.

## Why

- Release notes are written outside the project. A crafted one could ask Claude to run a command or repeat a secret in the comment. Without a shell, network or GitHub access, Claude can only read and answer.
- The full review would only see a version number and a lockfile. The build and the site test are the real test of an update.

## Do not propose

- Giving Claude `Bash`, `gh` or a GitHub token so it can post the comment itself.
- Putting the release notes into a shell command or the prompt, instead of files Claude reads.
- Running the full review on Dependabot PRs.

## Revisit when

`claude-code-action` can post a comment without giving Claude a tool or token that can write.
