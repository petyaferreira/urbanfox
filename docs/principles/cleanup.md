# Clean up after every change

When you replace or remove something, remove everything that belonged to the old version in the same change:

- Dead code: unused functions, constants, imports, CSS, npm and Composer packages, options nothing reads any more.
- Names and comments that describe the old behaviour.
- Docs in `docs/`, `README.md` and `CLAUDE.md` that describe it.

Before calling a change done, `git grep` the old names and go through every hit. If a leftover has to wait for a later PR, say so in the PR description. Never leave commented-out code "just in case"; git history keeps it.

## Example

When Swiper moved from a copy in `assets/vendor/` to npm, the same change removed the copied files and the PHP that registered them, and `CLAUDE.md` got the new rule for libraries. Nothing was left that pointed at the old folder.

## Related

- [Two-way and one-way doors](two-way-doors.md)
