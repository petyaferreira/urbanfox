# Frontend

> Source of truth for blocks, patterns, block styles and the theme.

## Where CSS and JS go

| Folder | What | Built to |
|---|---|---|
| `urbanfox-core/blocks/` | Block sources (block.json, edit.js, view.js, render.php, style.scss) | `build/blocks/` |
| `urbanfox-theme/resources/` | Theme JS and SCSS | `public/` |

Both outputs are gitignored, and CI builds them on deploy. Never edit them by hand.

Blocks are registered from `build/blocks`, not `blocks/`: nothing appears in the editor until the plugin is built.

`public/screen.css` is also loaded inside the editor canvas (`add_editor_style()` in `functions.php`), so a front-end style shows up in the editor without extra work. Styles only for the editor go in `resources/scss/editor.scss`.

## Blocks

| Block | What it does |
|---|---|
| `urbanfox/slider` | Four behaviours: `normal`, `marquee`, `vertical`, `hero-progress`. Built on Swiper, started by the Interactivity API in `view.js` |
| `urbanfox/slider-slide` | One slide. Only allowed inside `urbanfox/slider` |
| `urbanfox/link-box` | Turns everything inside it into one link. No other links or buttons inside it |

**Adding a block:** a new folder in `blocks/` with a `block.json`. `Urbanfox_Blocks::register_blocks()` picks up every built block by itself. Set `"category": "urbanfox"` and `"textdomain": "urbanfox-core"`, and add the block to `tests/site/blocks.html`, or the [site test](../README.md#site-test) fails.

**Directives take no suffix unless WordPress documents one.** `data-wp-init--setup` stopped working in WordPress 7.2 and no slider started. It is `data-wp-init`.

**The plugin never names a palette colour**, so it keeps working after a project replaces the palette. The slider reads two CSS variables, set at the top level of `resources/scss/screen.scss`, and falls back to the text colour:

```scss
:root {
  --slider-accent-color: var(--wp--preset--color--fjord);
  --slider-progress-color: var(--wp--preset--color--meadow);
}
```

A new block that needs a colour from the theme does the same.

## Third-party libraries

Install from npm with an exact version (`"swiper": "14.5.0"`, not `^14.5.0`) and bundle into the block that uses it. Never a CDN and never a copy in `assets/vendor/` ([decision 0002](decisions/0002-swiper-bundled-from-npm.md)).

## Block and pattern category

Every block and pattern of ours goes in the project category, slug `urbanfox`, so it is easy to find in the inserter.

- **Blocks:** `Urbanfox_Blocks::register_category()` registers it first in the list; each `block.json` sets `"category": "urbanfox"`.
- **Patterns:** `urbanfox_register_pattern_category()` in the theme's `functions.php`; each pattern has `Categories: urbanfox` in its header. It runs on `init` at priority 9 because theme patterns register at the default priority, and a pattern naming a category that does not exist yet is dropped from the category list. Add `featured` next to `urbanfox` to also show it under Featured.

Patterns that only exist for a template part have `Inserter: no`.

## Block style variations

JSON partials in `wp-content/themes/urbanfox-theme/styles/blocks/`.

- Plain declarations go in the JSON. Use SCSS only when the rule needs a media query or a selector the JSON cannot express: WordPress strips `@media` out of block style JSON `css`.
- Never split one style across both. `05-no-padding-mobile.json` has an empty `"css": ""` and all its rules are in `screen.scss`. The empty key is deliberate: the variation needs it to register.
- Ship only variations the project uses. They appear in the client's editor as options to pick.

## Design tokens

Colours, type and spacing live in `theme.json`. The palette in the template is a starting point, not a design: a new project replaces it before building pages.

A removed colour slug fails silently. After changing the palette, search for the old slugs and repoint the two slider variables above:

```bash
grep -rnE 'forest|fern|meadow|amber|golden|bark|cream|pebble|charcoal|fjord' \
  wp-content/themes/urbanfox-theme/{parts,patterns,resources}
```

## Fonts

Self-hosted woff2 files, declared in `theme.json`. How to replace them, and why not the Google CDN: the theme's [assets/fonts/README.md](../wp-content/themes/urbanfox-theme/assets/fonts/README.md).

## Logo

Two files, inlined through `urbanfox_inline_svg()`: `assets/img/site-mark-head.svg` (the fox's head) by the `site-brand` pattern in the header, and `assets/img/site-mark.svg` (the full fox) by `site-brand-footer`. At the header's 50px the full fox is too busy to read, so the header shows only the head. Replace the files to change the logo. Not the Site Logo block ([decision 0005](decisions/0005-logo-in-the-theme.md)).

The mark is Polina's geometric fox in its own colours, not `currentColor`: the fox is white with black lines, so it works on light and dark backgrounds alike. Neither file may contain `id` attributes (no `clipPath`, `mask` or gradients with an id): if a file is ever inlined twice on one page, the ids would clash.

The favicon (`favicon.ico`, `favicon.svg`, `apple-touch-icon.png`) is in `assets/img/favicon/` and printed by `urbanfox_favicon()` in `functions.php`. A Site Icon set under Settings → General replaces it ([decision 0017](decisions/0017-favicon-in-the-theme.md)).

`screenshot.png` in the theme root is the cover shown under Appearance → Themes (1200×900). When you replace it, raise `Version` in `style.css`: WordPress loads the cover as `screenshot.png?ver=<Version>`, so with the same version browsers keep showing the old image.

`urbanfox_inline_svg()` prints the file unescaped: only pass it a path written in theme code.

## Editor styles for non-admins

`urbanfox_editor_global_styles()` in `functions.php` hands the editor the `theme.json` styles up front, so editors who are not administrators do not see the page jump from raw HTML to the real layout. `isGlobalStyles` must stay `false` there, however wrong it looks; the comment in the function says why.
