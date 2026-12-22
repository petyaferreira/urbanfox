# Two-way and one-way doors

Some changes can be undone with one more PR (two-way). Others cannot be undone once they reach production, or only at a high price (one-way). Review time goes to the second kind, and Petya says yes before we do one. Every PR description says which kind it is.

## Example

Renaming the project is a two-way door on a fresh copy of the template and a one-way door on a live site. Block names such as `urbanfox/slider` are stored inside post content, post types in `wp_posts`, option keys in `wp_options`. Renaming them in code without migrating the database breaks all three, which is why the template's rename script is only for new projects.

## Which door is it

- **One-way, once the site has content:** block names, a block's saved HTML (`save.js`) and attributes, post type and taxonomy slugs, URLs, option and meta keys, style variation slugs, palette and spacing slugs used in content, deleting anything on production.
- **Two-way:** SCSS, `render.php` markup, patterns (content already inserted is a copy), docs, CI steps.

## Related

- [Decisions](../decisions/index.md): record a "no" there when someone would otherwise propose it again
- [Clean up after every change](cleanup.md)
