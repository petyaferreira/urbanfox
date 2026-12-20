# Two-way and one-way doors

A two-way door is cheap to reverse: ship it and change it if it is wrong. A one-way door is expensive to undo once it reaches production. Spend the review there, and ask Petya before walking through one.

## Example

Renaming the project is a two-way door on a fresh copy of the template and a one-way door on a live site. Block names such as `urbanfox/slider` are stored inside post content, post types in `wp_posts`, option keys in `wp_options`. Renaming them in code without migrating the database breaks all three, which is why the template's rename script is only for new projects.

## Which door is it

- **One-way, once the site has content:** block names, a block's saved HTML (`save.js`) and attributes, post type and taxonomy slugs, URLs, option and meta keys, style variation slugs, palette and spacing slugs used in content, deleting anything on production.
- **Two-way:** SCSS, `render.php` markup, patterns (content already inserted is a copy), docs, CI steps.

## Related

- [Decisions](../decisions/index.md): record a "no" there when someone would otherwise propose it again
- [Clean up after every change](cleanup.md)
