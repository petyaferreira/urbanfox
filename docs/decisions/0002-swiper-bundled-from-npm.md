# 0002: Swiper is bundled from npm, not copied or loaded from a CDN

Decided 3 November 2026.

## Decision

Swiper is an npm dependency of the core plugin with an exact version, imported in the slider's `view.js` and bundled into the block. Its stylesheet goes into the block's `style-index.css`. Any other third-party library that ships to visitors is added the same way.

## Why

- A copy in `assets/vendor/` or a CDN link tells nobody when it needs a security fix. With npm, Dependabot opens a PR. The copied version (12.0.3) turned out to need a critical fix, which came in 12.1.2.
- The exact version means an upgrade only happens through a PR.

## Do not propose

A CDN link, a copied file in `assets/vendor/`, or a version range such as `^14.5.0`.

## Revisit when

A library we need is not published on npm.
