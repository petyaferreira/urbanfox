# 0014: Polylang (free) is in every project

Decided 19 December 2026 with Petya.

**On Urbanfox this is replaced by [0019](0019-translatepress-for-urbanfox.md):** WooCommerce needs translating, and free Polylang can't do that.

## Decision

Polylang (free) is a Composer dependency (`wpackagist-plugin/polylang`) of the template, so every project starts multilingual. Most projects are for Denmark or Bulgaria, where the site needs its local language and English. Which language is the default (no URL prefix) and which are secondary is a per project setting in Polylang, decided when a project starts ([i18n.md](../i18n.md)). All source strings in code are English; each language is a translation of them.

## Why

Adding a language plugin to a site that is already built means redoing URLs and strings. Starting with it costs one plugin and one setup step. Polylang keeps slugs and content per language and works with block themes. A project that really is single language can leave the plugin deactivated, or remove it from `composer.json`, in its own PR.

## Do not propose

Another multilingual plugin (WPML, TranslatePress, Weglot), or hardcoded text in one language in PHP or JS.

## Revisit when

A project needs something the free Polylang cannot do (translated slugs in the editor are the usual one), or Polylang stops supporting the block theme setup.
