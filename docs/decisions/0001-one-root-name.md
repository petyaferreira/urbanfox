# 0001: Every name derives from one root string

Decided 7 September 2026, in the first version of the template.

## Decision

The project name exists in three forms and nothing else: `urbanfox` (folders, text domains, block namespace, function and hook prefixes, option keys, package names), `URBANFOX` (PHP constants) and `Urbanfox` (class prefixes, `@package`, display names). No abbreviation anywhere: not in a function prefix, a CSS class, an option key or a shortcode. The name has no hyphen, because it is part of PHP function names; the template's rename script refuses one ([#78](https://github.com/petyaferreira/panbase/issues/78)).

## Why

A rename searches for the full name, so it silently misses an abbreviation. The project this template came from had a two-letter prefix in two places, and no search found them.

## Do not propose

A short prefix because the full name is long. Hyphenated names with an underscore form for PHP: that is a fourth form for every rename and search to get right.

## Revisit when

Never for new code. Renaming a live site is a separate job with a database migration ([two-way doors](../principles/two-way-doors.md)).
