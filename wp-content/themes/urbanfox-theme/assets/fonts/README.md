# Fonts

The site uses one family, **Sofia Sans**, for headings and text. It is by
Lettersoup, a Bulgarian type foundry, and its Cyrillic is drawn in the
Bulgarian shapes by default (д, л, к and others look the way Bulgarian readers
expect). Russian shapes are only an alternate, behind the `locl` feature for
`lang="ru"`, so the site needs no language setting to show Bulgarian forms.

Licence: SIL Open Font License 1.1, see `OFL-SofiaSans.txt`. Free to self-host.

## The files

Four variable woff2 files (weight axis 1 to 1000), committed so a fresh clone
needs no setup step:

```
SofiaSans-latin.woff2           upright, Latin
SofiaSans-cyrillic.woff2        upright, Cyrillic
SofiaSans-Italic-latin.woff2    italic, Latin
SofiaSans-Italic-cyrillic.woff2 italic, Cyrillic
```

They are Google Fonts' own subsets (version 4.101). `theme.json` declares each
one with the same `unicodeRange` Google uses, so a browser downloads the
Cyrillic file only when a page has Cyrillic text, and the Latin file only for
Latin text. WordPress generates the `@font-face` CSS from `theme.json`.

If a file is missing, the site falls back to `system-ui`.

## Updating them

1. Ask Google Fonts for the CSS with a modern browser user agent, so it answers
   with woff2:

   ```bash
   curl -s -A "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36" \
     "https://fonts.googleapis.com/css2?family=Sofia+Sans:ital,wght@0,1..1000;1,1..1000&display=swap"
   ```

2. Download the `latin` and `cyrillic` files for both styles from the `src:`
   urls, and save them under the four names above.
3. If Google changed a `unicode-range`, copy it into the matching `unicodeRange`
   in `theme.json`.
4. Check in DevTools, Network tab, filter by Font: every request goes to your
   own domain, never to `fonts.gstatic.com`.

Add the `latin-ext` subset only if the site gets content in a language that
needs it (Polish, Czech, Turkish and so on): each subset is one more file.

## Self host, do not use the Google CDN

Self hosting means the browser fetches the fonts from your domain. The
alternative is a `<link>` to `fonts.googleapis.com` in the page head, or an
`@import` in CSS, which makes every visitor's browser contact Google directly
and hands Google their IP address.

A German court found that breaches GDPR without consent (LG München I,
3 O 17493/20, January 2022), and Bulgaria falls under the same regulation.
Self hosting avoids the question entirely. Do not add a CDN link.
