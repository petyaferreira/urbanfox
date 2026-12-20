# 0007: No branch protection on `main`

Decided 19 December 2026, ported from the Vandrekalender project.

## Decision

`main` has no branch protection rules and no required status checks. Agents never push to `main`, and merge only low-risk PRs through `./merge-low-risk.sh`, which refuses unless every check is green ([0008](0008-agents-merge-low-risk-prs.md)). Petya merges the rest.

## Why

Petya sometimes pushes small things straight to `main` (package updates, for example), and merges a PR that changes the review workflow while its `claude-review` check is red by design ([pull-requests.md](../contributing/pull-requests.md#review-loop)). Required checks would block both.

## What follows from it

Checks are information, not gates. A red check does not stop a merge. What protects staging is the deploy: it only runs after `./validate.sh` passes on that commit (`needs: validate` in `ci.yml`). What stops an agent from merging a red PR is `merge-low-risk.sh`, which refuses by default.

## Do not propose

Required status checks, required reviews, or "protect main" settings.

## Revisit when

A second person gets merge rights, or agents merge more than low-risk PRs (0008).
