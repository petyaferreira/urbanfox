# 0019: TranslatePress (free) replaces Polylang on Urbanfox

Decided 22 December 2026 with Petya ([#24](https://github.com/petyaferreira/urbanfox/issues/24)). Replaces [0014](0014-polylang-for-multilingual-sites.md) for this project.

## Decision

The site is Bulgarian (default, no URL prefix) and English (`/en/`). The page content and WooCommerce are translated with TranslatePress, free version, instead of Polylang. Theme and plugin strings stay as before: English in the code, translated with `.po` and `.mo` files.

## Why

- WooCommerce runs the catalogue and the orders ([0018](0018-woocommerce-for-rental-orders.md)). Free Polylang cannot translate WooCommerce: that needs Polylang for WooCommerce, which in December 2026 is sold only in the Polylang Business Pack (from €139 a year). Petya wants no paid plugins.
- TranslatePress free works with WooCommerce and allows one extra language: Bulgarian plus English is all the site needs. Each product exists once, with one price and one stock count; its text is translated in place.
- Without either paid add-on, Polylang would need our own code to keep two copies of every product in step and to switch the cart, checkout and emails by language: fragile, and broken by WooCommerce updates.

## Limits we accept

- English pages keep the Bulgarian slug under `/en/` (for example `/en/naem-na-masi/`). Slugs are in Latin letters, so they still read and share well.
- Per-language meta titles and descriptions are in the paid SEO Pack. Search traffic in Sofia is Bulgarian, which is fully covered.
- A third language would need the paid version.

## Do not propose

Going back to Polylang, or another multilingual plugin, for Urbanfox without asking Petya.

## Revisit when

The site needs a third language, translated English slugs or meta for English SEO, or TranslatePress free stops working with WooCommerce or the block theme.
