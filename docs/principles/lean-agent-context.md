# Keep agent context lean

Agents load guidance on demand. Keep the entry map small, put detail one link away in focused pages, and do not repeat a rule in several files.

## Rules

- `CLAUDE.md` is a map. Every agent reads it on every task, so a line belongs there only if almost every task needs it.
- An agent opens the map, then a folder's `index.md`, then only the page the task needs. Each index says when to open each page.
- One rule, one place. Link to it instead of copying it.
- Setup done once per project is in `README.md`. How things work and how we work is in `docs/`.
- When behaviour changes, update the page that owns it in the same PR.
- When the same mistake comes up twice, prefer something that catches it (a check, a script) over another line of docs.

## Example

`CLAUDE.md` used to hold the commands, the conventions and the file tree, about 200 lines read on every task. It is now a short map, and the block conventions are in [frontend.md](../frontend.md), opened only when the task is about blocks.

## Related

- [Examples over prose](examples-over-prose.md)
