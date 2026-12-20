# 0015: No Claude Code hooks that check code; the pre-commit hook and `./validate.sh` do that

Decided 19 December 2026, ported from the Vandrekalender project.

## Decision

No checking hooks in `.claude/settings.json`, such as one that runs PHPCS after every edit.

## Why

The pre-commit hook already covers PHPCS and Prettier, and `./validate.sh` checks everything in one command that CI runs too. So the check works the same for every agent and person, in any tool, not only in Claude Code.

## Do not propose

Claude Code hooks that run PHPCS, Prettier or builds. Add a check to `./validate.sh` instead ([harness-engineering.md](../contributing/harness-engineering.md)).

The one hook is not a check: the `SessionStart` hook that runs the daily cleanup ([0016](0016-daily-cleanup-from-session-start-hook.md)).

## Revisit when

A check is needed that cannot run as a command at commit or validate time.
