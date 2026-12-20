# 0003: Node 24 everywhere, set once in `.nvmrc`

Decided 3 November 2026.

## Decision

The theme and plugin build on Node 24 everywhere. The version is written once, in `.nvmrc`. CI and the deploy read it (`node-version-file`), `nvm use` reads it locally, and `update.sh` stops when the installed version does not match. The file holds a version number, not an alias such as `lts/*`, which `update.sh` cannot compare.

## Why

`@wordpress/scripts` 37 needs Node `^22.22.2 || ^24.15.0 || >=26`, while CI and the deploy used Node 20. npm only warns about an unsupported version, so the build still passed.

## Do not propose

A Node version written into a workflow, or a second Node version in CI.

## Revisit when

Node 24 nears its end of life (April 2028), or a build tool needs a newer Node.
