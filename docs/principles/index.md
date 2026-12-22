# Engineering principles

Short rules for how we build. Each page is one rule with a real example from this repo. Open only the page the task needs.

| Principle | When to open it |
|---|---|
| [Clean up after every change](cleanup.md) | Replacing or removing anything: a library, function, block, behaviour or name |
| [Normalized source of truth](normalized-source-of-truth.md) | Writing the same value in a second place |
| [Fail loudly at the right layer](fail-loudly.md) | A secret, file or install could be missing and the code could carry on quietly |
| [Two-way and one-way doors](two-way-doors.md) | Changing block names, URLs, stored data or anything on production |
| [Examples over prose](examples-over-prose.md) | Writing docs, or a procedure with several steps |
| [Dependabot watches every dependency file](dependabot-for-dependencies.md) | Adding, moving or removing a `package.json` or `composer.json`, or adding a library |
| [Keep agent context lean](lean-agent-context.md) | Editing `CLAUDE.md` or an `index.md`, or deciding where a rule belongs |

How we work: [../contributing/](../contributing/index.md). How the project works: [../index.md](../index.md).

## Where this comes from

The structure (a small map, principles, decision records, one check command) and most of these rules are inspired by [Kody](https://github.com/kody-hq/kody) by Kent C. Dodds. The text here is our own. Kody has [its own license](https://github.com/kody-hq/kody/blob/main/LICENSE) that limits commercial use, so take ideas from it, not text or code.
