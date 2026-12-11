# GitHub Setup Guide

These are settings for the repository owner to apply in the GitHub web UI. They were **not** applied automatically. Each needs a deliberate decision.

## 1. Files already prepared in this repo

| File | Purpose |
|---|---|
| `.github/workflows/ci.yml` | Hygiene checks, PHPUnit on PHP 8.0 and 8.2, route smoke test, Pint (non-blocking), composer audit (non-blocking) |
| `.github/workflows/scheduled-audit.yml` | Weekly dependency audit, Monday 08:00 WIB |
| `.github/dependabot.yml` | Weekly Composer and monthly Actions update PRs, Laravel majors ignored |
| `.github/pull_request_template.md` | Checklist for accuracy, testing, docs, security |
| `.github/ISSUE_TEMPLATE/*` | Bug report, content update, development task |
| `.github/CODEOWNERS` | Review ownership (Thoriq and Ferel, `@ibrahimferel`) |
| `CONTRIBUTING.md`, `SECURITY.md`, `CHANGELOG.md` | Team rules |

## 2. Branch protection for `main` (recommended)

Settings, Rules, Rulesets, New branch ruleset, target `main`:

- Restrict deletions: on
- Block force pushes: on
- Require a pull request before merging: on, 1 approval, dismiss stale approvals on new commits, require review from Code Owners
- Require status checks to pass: `Repository hygiene`, `Tests (PHP 8.0)`, `Tests (PHP 8.2)` (these names appear after CI has run once)
- Require conversation resolution: on
- Require linear history: on (fits squash merge)
- Bypass list: repository admin only, for emergencies

Docs: [About rulesets](https://docs.github.com/en/repositories/configuring-branches-and-merges-in-your-repository/managing-rulesets/about-rulesets).

## 3. Repository settings

- General, Pull Requests: allow squash merging only, "Automatically delete head branches" on.
- Collaborators: add Ferel with Write access.
- Security: enable Dependabot alerts, Dependabot security updates, secret scanning, and private vulnerability reporting.
- Actions, General: workflow permissions "Read repository contents".
- Description and topics: "Official website of ICTS 2027", topics `laravel`, `conference`, `ieee`.

## 4. Labels

See `docs/TEAM_WORKFLOW.md` for the label set in use (area, blocked, owner, phase).

## 5. Project board (optional)

GitHub Projects board with columns: Backlog, Ready, In progress, In review, Blocked, Done. Steps are in `docs/TEAM_WORKFLOW.md`. Chair approval is tracked with the `needs-chair-approval` and `blocked/chair` labels. One field "Owner" (Thoriq / Ferel) and one field "Phase" (0 to 5).

## 6. Vercel connection

Import the repo in Vercel, set Root Directory to `public_html/conf/icts`, add environment variables from `docs/DEPLOYMENT.md`. Vercel then builds a Preview for every PR and Production for `main`. No GitHub secret is needed for this route.

## 7. Repository name

The repository was renamed from `ICTS-2026` to `ICTS-2027` on 2026-12-07 to match the event. GitHub redirects the old URL, but Vercel and cPanel store the repo URL, so check both after the rename. The Vercel project was renamed to `icts-2027-preview`.
