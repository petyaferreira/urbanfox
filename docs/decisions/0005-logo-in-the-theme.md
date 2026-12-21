# 0005: The logo is an SVG file in the theme, not the Site Logo block

Decided 19 September 2026.

## Decision

The logo mark is `assets/img/site-mark.svg` in the theme. The `site-brand` and `site-brand-footer` patterns print it inline through `urbanfox_inline_svg()`.

## Why

- The Site Logo block stores an attachment ID in the database, so the logo must be uploaded on local, staging and production, with a different ID in each. A file deploys with the code and is the same everywhere.
- An inline SVG needs no extra request. The Urban Fox mark keeps its own colours (a white fox with black lines), so one file works on dark and light backgrounds. Because it is inlined in both the header and the footer, it must not contain `id` attributes.

## Do not propose

Switching to the Site Logo block, or uploading the logo to the media library.

## Revisit when

A client needs to change the logo without a deploy.
