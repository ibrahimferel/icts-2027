# Team Workflow: Board, Issues, Pull Requests and Dev Log

How Thoriq and Ferel track work. Keep it simple and keep it current.

## The four pieces

| Piece | Answers the question | Where |
|---|---|---|
| Issue | What needs doing, and why? | GitHub Issues |
| Board | What state is each issue in? | GitHub Projects (kanban) |
| Pull request | How was it done, and was it reviewed? | GitHub Pull Requests |
| Dev log | What happened, what was decided, what was tested? | `docs/DEVELOPMENT_LOG.md` |

Flow: one issue, one branch, one pull request. The PR says `Closes #N`, so the issue closes when the PR merges and the board moves it to Done. After merging, add an entry to the dev log.

## Board columns

Backlog, Ready, In progress, In review, Blocked, Done.

- **Backlog**: known work, not yet prioritised.
- **Ready**: clear enough to start, nothing blocking it.
- **In progress**: someone is working on it. Only one person per issue.
- **In review**: PR is open and waiting for the other person.
- **Blocked**: waiting on something outside our control. Say what in a comment.
- **Done**: merged, or decided and recorded.

## Labels

- Area: `area/frontend`, `area/backend`, `area/devops`, `area/content`, `area/docs`.
- Blockers: `blocked/chair` (waiting on the General Chair), `blocked/access` (waiting on a server, account or username), `status/blocked`.
- Owner: `owner/thoriq`, `owner/ferel`. Also set the GitHub assignee.
- Phase: `phase/1-foundation`, `phase/2-content`, `phase/3-qa`.
- `needs-chair-approval`: any new UI or architecture direction. It goes to the General Chair as a proposal with supporting data before we adopt it.

## Rules

1. Every piece of work has an issue before a branch exists.
2. Branch names: `feat/...`, `fix/...`, `docs/...`, `content/...`.
3. The author does not merge their own PR. The other person reviews.
4. Never state conference facts that the Chair has not confirmed. Use "To be announced".
5. Do not change Vercel or cPanel settings without agreement from both of us.
6. Each merged PR gets a dev log entry: changes, files, decisions, tests and results, outstanding items. See the existing entries for the format.

## One-time setup the repository owner does in the GitHub web UI

Creating a Projects board needs the GitHub GraphQL API, which automated sessions here cannot use, so the board is created by hand:

1. Profile or repo, Projects, New project, template Board. Name it "ICTS 2027 Website".
2. Rename the Status options to: Backlog, Ready, In progress, In review, Blocked, Done.
3. Add the fields Owner (Thoriq, Ferel) and Phase (1 to 3), optional.
4. In the project, Workflows, turn on "Auto-add to project" for this repository, and "Item closed" to set Done.
5. Link the project to the repository (Project settings, Manage access, or repository Projects tab).
6. Add all open issues once.

Docs: [About Projects](https://docs.github.com/en/issues/planning-and-tracking-with-projects/learning-about-projects/about-projects).
