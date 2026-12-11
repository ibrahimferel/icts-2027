# Contributing

## Workflow

Inspect, document, propose, review, get approval, implement, test, document results.

1. Open or pick an issue (use the templates). Assign an owner: Thoriq or Ferel.
2. Create a branch from `main`:
   - `feat/<short-name>` new feature or UI work
   - `fix/<short-name>` bug fix
   - `content/<short-name>` conference information
   - `docs/<short-name>`, `ci/<short-name>`, `chore/<short-name>`
3. Commit with [Conventional Commits](https://www.conventionalcommits.org/en/v1.0.0/):
   `feat(header): add accessible mobile menu`, `content(committee): add 2027 general chair`.
4. Open a pull request. Fill in the template. CI must pass. One approving review from the other developer.
5. Content that is official conference information needs General Chair approval, recorded in the PR.
6. Squash merge into `main`. Delete the branch after merge.

## Rules

- Never commit `.env`, credentials, backups or personal data.
- Never force-push to `main`. Never rewrite shared history.
- Never publish unconfirmed conference information. Use "To be announced".
- Update `docs/DEVELOPMENT_LOG.md` in every PR that changes behaviour, content or infrastructure.
- Keep code compatible with PHP 8.0 and 8.2 until the upgrade is approved.

## Development log entry format

```markdown
### YYYY-MM-DD, <phase>, <author>
- Changes: what and why
- Files: paths
- Decisions: what was decided, by whom
- Issues found:
- Tests: commands run and results
- Outstanding:
```
