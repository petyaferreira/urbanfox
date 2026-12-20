# Tasks and issues

Open this when starting work, picking the next task, or finding a problem outside the current task.

GitHub Issues is the project's only to do list. There is no separate board tool.

- **Something found during work that is not part of the current task** is fixed now, filed as an issue, or dropped. Never a note in a doc, a TODO in code, or a remark in chat such as "worth improving, can wait": that is none of the three. Every issue is a card someone has to work later, so the bar is high:
  - **Fix it in the current PR** when it is small, low-risk and in files the PR already changes. Say so in the PR description. Example: a stale line in a doc the PR already edits.
  - **File an issue** only when all three hold: it is real (checked, not only guessed), it will matter again (not a one-off), and the next agent can act on it without this session: what is wrong, where, and how to see it. Do not file one-off confusion, nits that only matter to this session, or guesses.
  - **Search first**: `gh issue list --state open --search "<words>"`. If an open issue covers it, comment there instead of filing a second one.
  - Do not ask Petya before filing: create it with `gh issue create` (a clear title, what is wrong or wanted, where it was found, and labels), and tell Petya its number and title in the next message. If it turns out not to be a problem, say so instead.
  - **Write it so another agent can do it alone**, in one small PR: one change, the files involved, and how to check it is done. Split a bigger job into issues that each stand on their own; if one must wait for another, say which in its first line.
  - **Add `agent-ready` yourself** when the issue meets the bar above and needs nothing only Petya can give: no decision from her, no secret or setting outside the repo. A browser check is not a reason to leave it off: Petya checks every change in the browser herself before it goes to production. Otherwise leave it off and say why in the message to Petya.
- **Work starts from an issue.** Read the issue (`gh issue view <n>`) before starting. If Petya asks for something that has no issue yet, create one first.
- **Branches** for issue work branch from `main`: `fix/<issue>-<short-name>` for bugs, `feature/<issue>-<short-name>` otherwise (for example `fix/30-slider-focus`).
- **PRs** say `Closes #<n>` in the description, so merging closes the issue. A PR that does only part of an issue says `Part of #<n>` instead, and the PR for the last step says `Closes #<n>`.
  - **After opening a PR, run the [review loop](pull-requests.md#review-loop)** (wait for the review, fix or answer each comment, at most 3 rounds) before telling Petya it is ready.
  - **When the last step is not our PR** (a Dependabot PR, or something only Petya does, like a setting or her own machine), nothing closes the issue. Whoever finishes or confirms the last step closes it by hand: `gh issue close <n> --comment "<which PR or action did each step>"`. Before starting work on, or reporting on, an issue with steps, check which are already done; if all are, close it instead of leaving it open.
  - **Keep a multi step issue's body current**: when a step is done, say so there, and when only agent work is left, add `agent-ready` (see above).
- **Priority comes from the project board** if the project has one ([project-setup.md](project-setup.md)). Columns: Backlog, Agent, Petya, In Progress, Done.
  - **Agent:** next work for agents. The top card in **Agent** is the issue an agent in a session takes (`gh project item-list <number> --owner <owner> --format json`, items come in board order; locally only, see [decision 0009](../decisions/0009-github-rest-only-in-the-cloud.md)). A card labelled `needs-decision` is skipped; ask Petya instead. Take a card to an open PR with green checks and `Verdict: no findings`, then go straight to the next card without asking. Merge it yourself only when it is low risk ([pull-requests.md → Risk categories](pull-requests.md#risk-categories)); Petya merges the rest in her own time.
  - **Petya:** next work only Petya can do: content in the editor, decisions, production, her own machine. Agents do not pick these up; they may prepare them when she asks.
  - Petya puts cards in these columns and sets their order; do not reorder cards, and do not move them by hand unless she asks. The board's built in workflows move a card to **In Progress** when a PR says `Closes #<n>`, and to **Done** when it merges.
  - Without a board, work the issues labelled `agent-ready`, oldest first (`./gh-rest.sh agent-ready`).
- **Labels:** `bug`, `enhancement`, `documentation`, the project's areas (`frontend` and `admin` to start with, see `setup-labels.sh`), `needs-decision` (Petya decides before any work starts), `agent-ready` (an agent may work it alone) and `later` (wanted, but not now; Petya moves it when it is time).
- **Docs describe how things work now.** Open work in a doc is a one line link to its issue, not a to do list. When an issue is closed, update the doc so it describes the finished behaviour and remove the link.
- **Plan files** (`docs/plans/<feature>-plan.md`) are only for features that need several PRs. A plan links to its issue, and gets a short status note when a step is done, dropped or moved. When the last step is merged, the topic docs describe the result and the plan moves to `docs/history/`.
