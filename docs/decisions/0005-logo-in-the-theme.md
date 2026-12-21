# 0005: The logo is an SVG file in the theme, not the Site Logo block

Decided 19 September 2026.

## Decision

The logo is SVG files in the theme: `assets/img/site-mark-head.svg` in the header (`site-brand` pattern) and `assets/img/site-mark.svg` in the footer (`site-brand-footer`). The patterns print them inline through `urbanfox_inline_svg()`.

## Why

- The Site Logo block stores an attachment ID in the database, so the logo must be uploaded on local, staging and production, with a different ID in each. A file deploys with the code and is the same everywhere.
- An inline SVG needs no extra request. The Urban Fox mark keeps its own colours (a white fox with black lines), so one file works on dark and light backgrounds. The files must not contain `id` attributes, which would clash if a file were inlined twice on one page.

## Do not propose

Switching to the Site Logo block, or uploading the logo to the media library.

## Revisit when

A client needs to change the logo without a deploy.
