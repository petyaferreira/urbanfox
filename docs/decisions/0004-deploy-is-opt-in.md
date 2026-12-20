# 0004: Deploying is off until `DEPLOY_ENABLED` is set

Decided 15 September 2026.

## Decision

The staging deploy in `ci.yml` only runs when the repository variable `DEPLOY_ENABLED` is `true`. Set it last, when the server exists and the five `DEPLOY_*` secrets are in place. The build job always runs. The template repo has no server and never sets the variable.

## Why

A new repo has no server yet. A deploy job that fails on every push until someone sets it up teaches people to ignore red builds.

## Do not propose

Removing the variable, or letting the deploy run and fail until the secrets are there.

## Revisit when

A project's host no longer uses this workflow.
