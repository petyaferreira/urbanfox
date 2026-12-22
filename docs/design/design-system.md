# Design system

Open this before choosing a colour, font size or button style, building a pattern, template or part, or changing `theme.json`.

The values live in `wp-content/themes/urbanfox-theme/theme.json`. This page says which one to use where. Use the presets (`var:preset|color|primary`, `has-primary-background-color`, `var(--wp--preset--color--primary)`); never type a hex code or a font name into a pattern, part or stylesheet.

## The look in one line

Warm and lively. Orange leads, purple and teal are the supporting colours, all three taken from Polina's geometric fox. A warm off-white page, black text, one sans-serif family.

The colours may still change after Petya talks to Polina. That is why slugs name a job (`primary`, `secondary`), not a hue: a new orange is a one-line change in `theme.json`, and no pattern needs editing. Never rename a slug: a removed slug fails silently in every block that uses it.

## Colours

| Slug | Hex | Name in the editor | Use it for |
|---|---|---|---|
| `ink` | `#111111` | Ink | Body text, headings, footer background |
| `paper` | `#FAF7F2` | Paper | Page background, header background |
| `white` | `#FFFFFF` | White | Text on dark fills, form fields |
| `surface` | `#EFE9E0` | Sand | Cards, quiet bands |
| `line` | `#D1D1D1` | Line grey | Borders and dividers only, never text |
| `muted` | `#5F5F5F` | Muted grey | Small print, captions, meta lines |
| `primary` | `#D87C34` | Orange | Default buttons, fills, highlights. Black text on it, never white |
| `primary-text` | `#9C4C17` | Orange for text | Links, orange words on light backgrounds |
| `primary-soft` | `#F8E9DC` | Orange light | Section backgrounds |
| `secondary` | `#733983` | Purple | Calls to action that must stand apart from the default orange button, badges, purple words. White text on it |
| `secondary-soft` | `#F1EAF4` | Purple light | Section backgrounds |
| `tertiary` | `#54ACB7` | Teal | Fills and decorative shapes. Black text on it, never white, never as text |
| `tertiary-text` | `#1F6F79` | Teal for text | Teal words, or a teal button with white text |
| `tertiary-soft` | `#E3F0F1` | Teal light | Section backgrounds |

**The logo's orange and teal are too light for text.** `primary` is 3.1:1 on white and `tertiary` 2.6:1; body text needs 4.5:1. They are fills with black text on them. For orange or teal words use `primary-text` or `tertiary-text`.

### Pairs that pass

Text needs 4.5:1 against its background (WCAG AA). These are checked. Check any other pair with a WCAG contrast checker before using it.

| Background | Text that passes |
|---|---|
| `paper`, `white`, `surface`, any `*-soft` | `ink`, `muted`, `primary-text`, `secondary`, `tertiary-text` (all 4.8:1 or more) |
| `primary`, `tertiary` | `ink` only (6.2:1, 7.2:1) |
| `secondary`, `tertiary-text`, `primary-text`, `muted` | `white` only (6.4:1 or more) |
| `ink` | `white`, `primary` (6.2:1), `paper` |

On an `ink` or `secondary` background, set the text colour to `white` on the block: `screen.scss` then makes its links inherit white instead of the orange link colour.

### How much colour

- One strong colour per section. A band can be `secondary-soft` with a purple button; it should not also have orange cards and a teal badge.
- Orange is the default: plain buttons and links are orange without any setting. Reach for purple or teal on purpose, for the one call to action that must stand out or to tell two kinds of section apart.
- Large areas use `paper`, `surface` or a `*-soft` tint, never a full-strength colour behind long text.

## Typography

One family: **Sofia Sans**, self-hosted, weights 1 to 1000 in one variable file, upright and italic. It has full Cyrillic in Bulgarian letter shapes by default. Files, licence and how to update them: the theme's `assets/fonts/README.md`.

| Element | Size preset | Weight | Line height |
|---|---|---|---|
| Body | `medium` (18px) | 400 | 1.55 |
| H1 | `5-extra-large` (36 to 56px, fluid) | 800 | 1.1 |
| H2 | `4-extra-large` (32 to 48px) | 800 | 1.1 |
| H3 | `3-extra-large` (28 to 40px) | 800 | 1.15 |
| H4 | `2-extra-large` (24 to 32px) | 800 | 1.2 |
| H5 | `extra-large` (24px) | 800 | 1.3 |
| H6 | `large` (20px) | 800 | 1.3 |
| Small print | `small` (14px), colour `muted` | 400 | |

Body text is 18px because Sofia Sans is narrow and reads small at 16px. Headings have `-0.01em` letter spacing. Bold in text is 700. Do not add a second family: the brand is the fox, and one family keeps every page consistent.

## Buttons and links

- **Button** (`core/button`, set globally in `theme.json`): orange fill, black text, weight 700, pill shape. Hover and focus: black fill, white text.
- **Secondary call to action:** the same button with background `secondary` and text `white`. A teal button is `tertiary-text` with `white`.
- **Links** are `primary-text` and underlined; on hover and focus they turn `ink`. Keep the underline: colour alone does not mark a link for everyone.
- Every tap target is at least 44×44px (`screen.scss` already does this for buttons and form fields).

## Spacing and layout

Unchanged from the template: content width 800px, wide width 1376px, spacing presets `small` to `extra-large` in `theme.json`. Cards and sections use `medium-clamp` padding and a 1rem corner radius.

## Logo

The geometric fox by Polina keeps its own colours (white fox, black lines, orange, purple, teal and grey): never recolour it or put it on a busy photo.

- **Header:** the fox's head plus the site name in Sofia Sans 800, on `paper`. The full fox is too busy at header size. Decided with Petya on 22 December 2026.
- **Footer:** the full fox, on `ink`.
- Files, and why they are in the theme: [frontend.md → Logo](../frontend.md#logo).

## Changing the design

- **A colour:** change its `color` in `theme.json`, keep the slug, and check the pairs table above still holds. Update this page in the same PR.
- **A new colour:** add a slug named by its job, add it to both tables here.
- **The font:** follow `assets/fonts/README.md`; keep the slug `sofia-sans` or update every `var:preset|font-family|…` in `theme.json`.
