# 0010: Finish a PR's leftover steps before it is merged

Decided 19 December 2026, ported from the Vandrekalender project.

## Decision

A PR whose description lists steps that were not done, and that an agent can do, is not ready. The agent that next works with the PR does them on the PR branch before Petya tests or merges it. That includes an agent that was only asked to check the PR out or explain it. Steps only Petya can do stay flagged in the description and are named to her plainly before she merges. Leftovers are never moved to a follow up issue just because the review called them "not a merge blocker". The rule is in `CLAUDE.md`, so every agent reads it, with the details in [pull-requests.md → Review loop](../contributing/pull-requests.md#review-loop).

## Why

An agent that runs in the cloud sometimes cannot finish a step (anything that needs Docker, for example), so it writes it under "Not done" in the PR. Nothing handed that on. In the project this rule comes from, a merged PR was missing a translation file and a line of page setup. The review bot called them not a merge blocker, a local agent that could have done both only mentioned them in side notes, and the two steps then took a follow up issue and two more PRs. A rule only in `pull-requests.md` would not have helped: an agent asked "what is this PR about" never opens that page.

## Do not propose

A follow up issue as the default home for a PR's unfinished steps.

## Revisit when

Agents get an environment that can do everything a local session can, so PRs no longer arrive with agent doable leftovers.
