# Dependabot watches every dependency file

Every folder with a committed `package.json` or `composer.json` has an entry in `.github/dependabot.yml`. A dependency nobody watches stays on the version it was added with, and its security fixes go unnoticed.

Nothing checks this automatically, so check it when you add a folder.

## Example

Swiper used to be a copy in `assets/vendor/`, where nothing said when it needed an update. On the day it moved to npm, it also went from 12.0.3 to 12.1.2 for a critical security fix.

## Rules

- **Adding** a `package.json` or `composer.json`: add its `directory` to `dependabot.yml` in the same PR. **Moving or removing** one: update its entry.
- **Commit the lockfiles.** They hold the exact versions, and Dependabot updates them.
- **Pin exact versions** for libraries that ship to visitors (`"swiper": "14.5.0"`, not `^14.5.0`).
- **No CDN and no copied libraries.** Dependabot cannot watch them.
- **A new repo** needs Dependabot alerts and security updates switched on. They are repo settings and do not come with the template. Commands, and the secret for the summary comment: [README.md → Dependabot](../../README.md#dependabot).

## Related

- [0002: Swiper is bundled from npm](../decisions/0002-swiper-bundled-from-npm.md)
- [0006: Dependabot PR summary from a read-only Claude](../decisions/0006-dependabot-pr-summary-read-only.md)
