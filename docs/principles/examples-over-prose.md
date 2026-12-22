# Examples over prose

A short, real example teaches faster than a paragraph and is easier to keep correct. Take it from the code as it is today. If someone has to follow more than two or three steps, write a script and document the script: when to run it, the command, and how it looks when it fails.

## Example

Getting up to date after a `git pull` takes six commands in three folders. It is one script:

- **When:** after every `git pull`, including after merging Dependabot PRs.
- **Command:** `./update.sh`
- **Failure:** it stops at the first step that fails. On the wrong Node version it says which one it wants and to run `nvm use`.

## Related

- [Keep agent context lean](lean-agent-context.md)
