# Fail loudly at the right layer

Stop where the problem is first known, with a message that names what is missing and how to fix it. A silent fallback moves the problem to a place where nobody can see the cause.

- **Fix the cause, not the symptom.** A longer timeout, a retry or a default value is only a temporary step, with an issue for the real fix.
- **A `catch` that continues logs the error** and says what the visitor or editor is missing because of it.

## Example

The first step of `deploy.yml` checks all five `DEPLOY_*` secrets, names the missing ones and says where to add them, instead of letting SSH fail later with an unhelpful error.

The last step of the same workflow shows the opposite. It listed the wrong folders on the server and failed every time, but ended in `|| true`, so nobody saw it. The `|| true` is gone: a missing folder after a deploy now fails the run.

Do not write `|| true`, an empty `catch`, or a silent `return` around something that should work.

## Related

- [Normalized source of truth](normalized-source-of-truth.md)
