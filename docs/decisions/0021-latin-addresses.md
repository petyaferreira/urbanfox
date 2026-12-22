# 0021: Addresses are Bulgarian words in Latin letters, the same in both languages

Decided 22 December 2026 with Petya ([#26](https://github.com/petyaferreira/urbanfox/pull/26)).

## Decision

Every page, category and product address is the Bulgarian word written in Latin letters, following the official Bulgarian transliteration (ъ → a, щ → sht, ю → yu, and ия at the end of a word → ia): `/katalog/sadove/`, `/vaprosi/`. English pages use the same address under `/en/`. A filter in `urbanfox-core` transliterates Cyrillic titles into the address automatically, so a new product needs no hand-typed address.

## Why

- The main audience is Bulgarian; Bulgarian words match the page and what visitors search for.
- Cyrillic addresses turn into long `%D0%BA…` strings when copied into a message or an email.
- Free TranslatePress ([0019](0019-translatepress-for-urbanfox.md)) cannot translate addresses; that needs the paid SEO Pack. So both languages share one address.
- Addresses are a one-way door ([two-way doors](../principles/two-way-doors.md)): changing them later needs redirects for every page.

## Do not propose

Cyrillic or English addresses, or a transliteration plugin, without asking Petya.

## Revisit when

English visitors matter enough to pay for the TranslatePress SEO Pack; then English pages get English addresses, with redirects from the old ones.
