# Fail loudly at the right layer

Fail where the missing fact can still be named, and say how to fix it. A quiet fallback hides what was missing, and the problem shows up later somewhere else.

## Example

The first step of `deploy.yml` checks all five `DEPLOY_*` secrets, names the missing ones and says where to add them, instead of letting SSH fail later with an unhelpful error.

The last step of the same workflow shows the opposite. It listed the wrong folders on the server and failed every time, but ended in `|| true`, so nobody saw it. The `|| true` is gone: a missing folder after a deploy now fails the run.

Do not write `|| true`, an empty `catch`, or a silent `return` around something that should work.

## Related

- [Normalized source of truth](normalized-source-of-truth.md)
