# Examples over prose

Show one example that matches the current code. When a procedure has several steps, make it a script. A page about a procedure keeps three things: when it applies, the command, and what failure looks like.

## Example

Getting up to date after a `git pull` takes six commands in three folders. It is one script:

- **When:** after every `git pull`, including after merging Dependabot PRs.
- **Command:** `./update.sh`
- **Failure:** it stops at the first step that fails. On the wrong Node version it says which one it wants and to run `nvm use`.

## Related

- [Keep agent context lean](lean-agent-context.md)
