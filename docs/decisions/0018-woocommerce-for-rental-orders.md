# 0018: WooCommerce runs the rental catalogue and the quote orders

Decided 22 December 2026 with Petya ([#23](https://github.com/petyaferreira/urbanfox/issues/23)).

## Decision

Urban Fox rents party equipment. The catalogue (rental items, categories, packages) and the orders are WooCommerce (free), with online payment switched off. A customer fills a quote list (WooCommerce's cart, renamed), sends a request (checkout with no payment step), and Polina confirms, edits and follows the order in WooCommerce's orders screen. What WooCommerce lacks is our own code in `urbanfox-core`: the extra services as fees with prices Polina sets, the extra order statuses, the event and handover dates at checkout, and an email to Polina and the customer on every saved change to an order. No paid WooCommerce extension is used.

## Why

- Polina must be able to add and remove items and packages in an order, change or drop fees, and see the totals recalculate. WooCommerce's orders screen already does this, with order notes and emails. Built ourselves, the order editor alone would be weeks of work and ours to maintain.
- Prices are copied into each order line, so a later catalogue price change never changes an existing order.
- What Urban Fox may want later (prices per day, live availability, online payment by card) exists as WooCommerce extensions, free or paid, instead of as more code of ours.
- The cost is weight: a large plugin with frequent updates, which Dependabot and the weekly site test cover like any other Composer dependency.

## Do not propose

Our own post types and order editor for the catalogue and orders, or a paid WooCommerce extension, without asking Petya.

## Revisit when

Urban Fox needs something WooCommerce cannot do without a paid extension, or WooCommerce gets in the way more than it helps (for example styling the block theme around it costs more than the order editor saved).
