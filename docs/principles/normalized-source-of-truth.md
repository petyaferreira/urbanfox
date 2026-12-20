# Normalized source of truth

Keep each fact in one place. Everything else reads it from there, or computes it.

## Example

The Node version is written once, in `.nvmrc`. `nvm use`, `update.sh`, `ci.yml` and `deploy.yml` all read that file:

```yaml
node-version-file: .nvmrc
```

Before, the workflows had their own number (20), which `@wordpress/scripts` no longer supported. npm only warns about that, so the build stayed green ([decision 0003](../decisions/0003-node-version-in-nvmrc.md)).

The same goes for design: a colour is defined in `theme.json` and used as `var(--wp--preset--color--<slug>)`, never as a copied hex value. And for docs: link to the page that owns a rule instead of repeating it.

## Related

- [Fail loudly at the right layer](fail-loudly.md)
