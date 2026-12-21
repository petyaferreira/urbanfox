# 0017: The favicon ships in the theme, not through the Site Icon setting

Decided 21 December 2026 ([#15](https://github.com/petyaferreira/urbanfox/issues/15)).

## Decision

`favicon.ico`, `favicon.svg` and `apple-touch-icon.png` are in the theme's `assets/img/favicon/`. `urbanfox_favicon()` in `functions.php` prints their tags in `<head>`, but only when no Site Icon is set under Settings → General.

## Why

- Same reason as the logo ([decision 0005](0005-logo-in-the-theme.md)): the Site Icon is an upload stored in the database, so it would have to be set on local, staging and production separately. A file deploys with the code.
- The theme can ship an SVG favicon and a multi-size `.ico`, drawn and tested for small sizes. WordPress makes its Site Icon sizes from one square image.
- Checking `has_site_icon()` first means a Site Icon set later still works, without two sets of icon tags fighting in the page.

## Do not propose

Uploading the favicon as the Site Icon in each environment, or printing the theme's favicon even when a Site Icon is set.

## Revisit when

A client needs to change the favicon without a deploy.
