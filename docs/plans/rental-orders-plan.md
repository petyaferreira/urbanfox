# Plan: rental catalogue and quote orders

Issue: [#23](https://github.com/petyaferreira/urbanfox/issues/23). Why WooCommerce: [decision 0018](../decisions/0018-woocommerce-for-rental-orders.md). What the site needs from it: [site-plan.md](site-plan.md), Phase 2.

A customer fills a quote list and sends a request, with no payment. Polina confirms it, edits it and follows it in WooCommerce's orders screen. One step is one issue and one PR.

## Steps

| Step | Issue | After | Status |
|---|---|---|---|
| 1. Install WooCommerce, store settings, quote list and request pages | [#48](https://github.com/petyaferreira/urbanfox/issues/48) | | Not started |
| 2. Categories and an example catalogue | [#49](https://github.com/petyaferreira/urbanfox/issues/49) | #48, #28 | Not started |
| 3. Packages | [#50](https://github.com/petyaferreira/urbanfox/issues/50) | #49 | Not started |
| 4. Request form: dates and guest count | [#51](https://github.com/petyaferreira/urbanfox/issues/51) | #48 | Not started |
| 5. Extra services with prices | [#52](https://github.com/petyaferreira/urbanfox/issues/52) | #51 | Not started |
| 6. Refundable deposit | [#53](https://github.com/petyaferreira/urbanfox/issues/53) | #52 | Not started |
| 7. Order statuses | [#54](https://github.com/petyaferreira/urbanfox/issues/54) | #48 | Not started |
| 8. Email on every order change | [#55](https://github.com/petyaferreira/urbanfox/issues/55) | #50, #53, #54 | Not started |
| 9. WooCommerce's blocks in the design system | [#56](https://github.com/petyaferreira/urbanfox/issues/56) | #53 | Not started |

After step 1, the steps 2, 4 and 7 can go on side by side. The catalogue templates (#31) and patterns (#33) wait for step 3.

## Order statuses

| Polina sees | Stored as | Whose | Can the lines be edited |
|---|---|---|---|
| New request (Нова заявка) | `on-hold` | WooCommerce, renamed | Yes |
| Confirmed (Потвърдена) | `processing` | WooCommerce, renamed | Yes |
| Handed over (Предадена) | `handed-over` | Ours | Yes |
| Returned (Върната) | `returned` | Ours | Yes |
| Closed (Приключена) | `completed` | WooCommerce, renamed | No |
| Cancelled (Отказана) | `cancelled` | WooCommerce | No |

Four of WooCommerce's own statuses are reused instead of making six new ones, because its reports, emails and order screen already know them.

## Deposit

A fixed amount per order, €20 to start, that Polina sets next to the service prices. It is shown as its own refundable line and is **not** added to the price. Polina can change or remove it per order, and ticks "deposit returned". Paid in cash or by transfer at handover.

## Names that cannot change later

They are stored on orders and products ([two-way doors](../principles/two-way-doors.md)). Use exactly these.

| What | Name |
|---|---|
| Addresses | catalogue `/katalog/`, category `/katalog/<category>/`, item and package `/artikul/<item>/`, quote list `/oferta/`, request `/zapitvane/` |
| Category slugs | `sadove`, `masi-i-stolove`, `shatri`, `komplekti` |
| Product meta | `_urbanfox_min_quantity`, `_urbanfox_guests`, `_urbanfox_package_contents` |
| Request form fields | `urbanfox/event-date`, `urbanfox/handover-date`, `urbanfox/return-date`, `urbanfox/guest-count`, `urbanfox/handover`, `urbanfox/setup`, `urbanfox/washing`, `urbanfox/delivery-address` |
| Order meta | `_urbanfox_deposit`, `_urbanfox_deposit_returned` |
| Options | `urbanfox_price_delivery`, `urbanfox_price_setup`, `urbanfox_price_washing`, `urbanfox_deposit` |

**Packages have one public page, `/komplekti/`.** The `komplekti` category also gets WooCommerce's own page at `/katalog/komplekti/`; it redirects to `/komplekti/`, so there are not two pages with the same content. #31 builds the page and the redirect.

## Choices every step follows

- **Store settings come from a command, not from clicking.** They live in the database, which a deploy does not carry. `wp urbanfox setup-store` (step 1) makes them on local, the test site, staging and production alike. What must always hold, such as no payment, is code instead.
- **Only WooCommerce's block cart and checkout**, never the old shortcodes. The form fields and the live totals are built on them.
- **Orders are read and written through WooCommerce's functions** (`wc_get_orders()`, `$order->get_meta()`), never `get_post_meta()`: orders are not stored as posts.
- **Prices are read on the server**, never taken from the browser.
- **Our code goes in `urbanfox-core/includes/`**, one class per step, and does nothing when WooCommerce is not active. The theme only holds how it looks.

## What WooCommerce does by default that we must change

Read in the source of WooCommerce 11.4.1 on 22 December 2026, not yet tried on a site:

- An order that needs no payment is marked **paid** and in progress. Step 1 makes it a new request with no paid date.
- The lines of an order can only be edited while it is pending or on hold. Step 7 opens the other statuses.
- Changes to order lines are saved in the background, before Polina presses Update. Step 8 compares with what was last emailed.
- Order attribution is on and sets cookies. Step 1 turns it off, so the site needs no cookie banner.
- A checkout field of type date exists, with a minimum and maximum, so no date picker of our own is needed.
- WooCommerce has a Bulgarian language pack. Only our own strings and the renamed ones need a translation.

## Not in this plan

Prices per day, live availability, online payment, customer accounts and packages built from stock items. WooCommerce has extensions for them if they are needed later.
