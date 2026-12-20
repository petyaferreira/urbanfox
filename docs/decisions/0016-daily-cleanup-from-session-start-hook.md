# 0016: The first Claude Code session of the day removes merged worktrees, from a SessionStart hook

Decided 19 December 2026, ported from the Vandrekalender project.

## Decision

A `SessionStart` hook (matcher `startup`) in `.claude/settings.json` runs `./cleanup-merged.sh --session-start`. Only the first new session of the day runs the cleanup, in the background, into a log file. It keeps the worktree that session started in and does nothing in cloud sessions. The hook is a shell command that prints nothing into the session, so it costs no tokens. Details: [local-dev.md → Daily cleanup](../contributing/local-dev.md#daily-cleanup).

## Why

The rule "whoever creates a worktree removes it" only works while that agent is still running. Usually an agent opens a PR, the session ends, and Petya merges later, so nobody is left to clean up, and old worktrees and preview containers pile up.

A nightly launchd job was tried first and never ran: macOS blocks a launchd job from reading `~/Documents`, where the repos live. Full Disk Access for `/bin/bash` would give it to every bash script. A session runs inside the terminal, which already has access.

## Do not propose

- launchd, cron or another scheduler outside the terminal, while the repos are in `~/Documents`: same block.
- Running the cleanup on every session start, or in the foreground: it slows every start, and the output would go into the session.
- The cleanup from a cloud agent: it cannot see this machine.
- `git branch -d` instead of the merged PR check: for a pushed branch it compares with the branch's own upstream, not `main`.

## Revisit when

The repos move out of `~/Documents`, or work moves to cloud sessions only, so there are no local worktrees left to clean up.
