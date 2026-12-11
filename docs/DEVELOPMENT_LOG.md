# Development Log

Newest entry first. Format in `CONTRIBUTING.md`.

### 2026-12-08, Align names to ICTS 2027, Thoriq

**Changes**
- Repository renamed on GitHub from `ICTS-2026` to `ICTS-2027` (by Thoriq). Docs now use the new name; older log entries keep the name that was true at the time.
- Vercel project renamed from `icts-2026-preview` to `icts-2027-preview`. The Chair link https://icts-2027-preview.vercel.app now points to the production build of `main`.
- README status, `DEPLOYMENT.md` current situation and the Chair package status line updated to the current state.
- `.env.example`: `APP_NAME` set to "ICTS 2027".
- Work branches now use descriptive prefixes (`feature/`, `docs/`, `architecture/`, `chore/`).

**Not changed**
- `composer.json` package name (`laravel/laravel`), because changing it would need a new lock file.

### 2026-12-08, Mobile header fix and public preview, Thoriq

**Problem**
- On phones and narrow windows the header showed a huge logo and four giant stacked links that filled the whole first screen, and there was no menu button. Body text was also sized for desktop, so pages scrolled sideways on phones.
- Footer partner logos (ITS, Informatics, IEEE Indonesia Section) showed as black boxes in Safari.
- Root cause: no `<meta name="viewport">` tag, so phones rendered at about 980px wide, and the original phone sizes (text-4xl to text-9xl, h-36 logo) were picked to compensate. The footer was one SVG wrapping three PNGs in `<pattern>`, which Safari does not paint in an `<img>`.

**Changes**
- New shared header `resources/views/partials/nav.blade.php`, included by all 5 pages (was copied 5 times). Below 1024px the links fold into a menu button (a `<details>` element, so it works without JavaScript). The current page is highlighted and marked `aria-current="page"`.
- Viewport meta tag added to all pages. Google Fonts link added for Poppins and Space Grotesk, which the Tailwind config already named but never loaded (visitors without these fonts installed saw a serif fallback).
- Hero text block is limited to the screen width on phones.
- Phone-only sizes reduced (for example text-9xl to text-5xl, text-4xl body to text-base, mx-24 side margins to 0). Every desktop (`lg:`) size is unchanged, so the desktop layout is the same. Checked: no sideways scroll at 390px and 768px on all 5 pages.
- Footer logos split into three PNG files in `public/assets/img/footer/` with alt text; `logofooter.svg` removed.
- Tests: `test_page_is_mobile_ready` (5 pages) and `test_header_marks_the_current_page`. Full suite: 20 tests, 71 assertions, OK.

**Vercel**
- Vercel Authentication turned off for project icts-2026-preview (user decision, 2026-12-08), so the Chair can open preview links without a Vercel account. The site holds only public content.

**Not changed**
- Visual redesign, colors and page structure (still waiting for Chair approval).

### 2026-12-07, Phase 4 (priority content update) and Vercel preview, Thoriq

**Changes**
- All 5 pages: page titles, hero subtitle, footer and logo now show ICTS 2027 (29 to 30 September 2027, Lombok, Indonesia), the 2027 slogan and the new General Chair. `<html lang="en">` added.
- Home: rewrote "What is ICTS" without the 2023 edition number or an unconfirmed IEEE claim for 2027 (past IEEE co-sponsorship is stated as history). Removed the CyberDas 2023 block. Important dates image replaced by a text list: conference date confirmed, other dates "To be announced". 2023 keynote speakers and "Supported by" logos replaced by "to be announced". Venue text now says Lombok, venue to be announced; the ITS Surabaya map was removed.
- Committee: General Chair Dr. Kelly Rossa Sungkono, S.Kom., M.Kom. and TPC Nurul Fajrin Ariyani, S.Kom., M.Sc. with new photos (cropped to 600x600 JPG in `public/assets/img/committee/`). Student committee replaced with Ibrahim Ferel and Kemas Muhammad Athariq. Scientific and publication committee lists kept unchanged, as instructed (scientific list still incomplete).
- Submission guidelines: 2023 fees removed ("will be announced"), EDAS 2023 link removed (2027 link to be announced), IEEE paragraph reworded as past editions.
- Registration guidelines: "ICTS 2023" changed to "ICTS 2027", old PDF eXpress conference ID 58770X removed (2027 ID to be announced).
- Program schedule: 2023 schedule table (rooms, Zoom links, paper list) removed; page now says the 2027 schedule will be published once confirmed.
- New interim logo `logo-icts-2027.png`, same style as the 2023 logo with the year changed. It is a placeholder until the official 2027 logo exists.
- Removed 11 image files that were only used by 2023 content (mascots, speakers, 2023 logo, 2023 timeline, old committee photos). They remain in git history.
- Added `tests/Feature/PublicPagesTest.php` (12 checks across the 5 pages).
- Vercel: added `api/index.php`, `vercel.json` (runtime `vercel-php@0.6.2`, PHP 8.2) and `.vercelignore`. In the Vercel project `icts-2026-preview`: Root Directory set to `public_html/conf/icts`, Node 22.x, and production-safe environment variables added (`APP_DEBUG=false`, logs to stderr, caches in `/tmp`, `APP_KEY` stored as a sensitive variable).

**Tests**
- `php vendor/bin/phpunit`: OK, 14 tests, 45 assertions (local, PHP 8.3 with platform checks skipped).
- Rendered all 5 pages at 375 px and 1280 px: no broken images, no page errors, no "2023" text left.

**Not changed (needs approval or data)**
- Mobile header and layout (waits for Chair approval of the design proposal).
- Footer logos (ITS, Informatics, IEEE Indonesia Section) and the secretariat address and email are unchanged. Confirm whether the IEEE logo should stay for 2027.

### 2026-12-07, CI follow-up on PR #1, Thoriq

**Changes**
- `ci.yml`: Pint and composer audit jobs now always finish green and report findings as a warning annotation plus job summary, instead of showing a red X. Reason: on the first CI run (head `4912721`) both jobs showed as failed even though they were meant to be non-blocking, which made the PR look broken.

**Tests**
- First CI run on GitHub: Repository hygiene, Tests (PHP 8.0) and Tests (PHP 8.2) passed. Pint and Dependency audit failed as expected (known baselines).
- Report-only shell logic run locally: both steps exit 0 and print the warning (audit: 86 advisories, 16 packages).

**Issues found**
- An existing Vercel project `icts-2026-preview` is connected to this repo. It built PR #1 as "Ready", but the deployment returns `404 NOT_FOUND` at `/`, because no PHP runtime or root directory is configured. It needs the setup in `DEPLOYMENT.md` before it serves the site.

### 2026-12-07, Phase 0 to 3 (initialization), Thoriq

**Changes**
- Added documentation set: `docs/PROJECT_OVERVIEW.md`, `ARCHITECTURE.md`, `CONTENT_INVENTORY.md`, `RESPONSIVE_AUDIT.md`, `DESIGN_SYSTEM.md`, `DEPLOYMENT.md`, `GITHUB_SETUP.md`, `CHAIR_REVIEW_PACKAGE.md`, this log.
- Added GitHub scaffolding: `.github/workflows/ci.yml`, `.github/workflows/scheduled-audit.yml`, `.github/dependabot.yml`, PR template, 3 issue forms, `CODEOWNERS`.
- Added root `README.md`, `CONTRIBUTING.md`, `SECURITY.md`, `CHANGELOG.md`, root `.gitignore`.
- Added audit evidence: `docs/assets/audit/*.png` and `metrics-2026-12-07.json`.
- **No application code changed.** No commit, push or deployment made in this phase.

**Files affected**: all new files listed above. Nothing under `public_html/` was modified.

**Decisions**
- Interim hosting recommendation: Vercel with the community `vercel-php@0.6.2` runtime (PHP 8.2), because the current lock file cannot install on PHP 8.3 or newer. Needs team confirmation.
- CI tests PHP 8.0 (cPanel) and 8.2 (Vercel). Pint and composer audit are non-blocking until baselines are fixed.
- Framework upgrade target, if approved: Laravel 13 (security fixes to 17 Mar 2028), since Laravel 12 security support ends 24 Feb 2027, before the event.

**Issues identified**
- Repository holds the 2023 site. Production had partial 2025 content that is not in git.
- Production server down (`504 Gateway Time-out`, nginx/1.10.3, about 18:14 UTC).
- No viewport meta tag, no mobile menu, sticky header up to 51 % of a tablet screen, horizontal overflow on `/committee`.
- 86 composer advisories across 16 packages. EOL Laravel 9 and PHP 8.0.
- Whole Laravel app inside the cPanel web root, possible exposure of `.env` and logs (to verify when server returns).
- Broken link `rundown.blade.php:148`.

**Tests performed and results**
- `composer install` on PHP 8.3.6: **failed**, `nette/schema v1.2.3 requires php <8.3`. Repeated with `--ignore-platform-reqs` for local audit only.
- `php artisan route:list`: 5 web routes plus `api/user`, Sanctum and Ignition routes.
- HTTP check via `php artisan serve`: `/`, `/committee`, `/guidelines`, `/registration`, `/program-schedule` returned 200, unknown path 404.
- `php vendor/bin/phpunit`: OK, 2 tests, 2 assertions (example tests only).
- `php vendor/bin/pint --test`: **failed** on 4 files (`app/Console/Kernel.php`, `app/Http/Middleware/RedirectIfAuthenticated.php`, `index.php`, `routes/web.php`).
- `composer audit --locked`: 86 advisories, 16 packages.
- Playwright render of 5 pages at 8 widths: results in `docs/assets/audit/metrics-2026-12-07.json`.
- Vercel entry file simulation with PHP built-in server and `/tmp` environment variables: 200 on 3 pages, 404 on unknown path. Not a real Vercel deployment.
- New workflow YAML files parsed with Python `yaml.safe_load`: OK. The hygiene checks in `ci.yml` were run locally against the repo: pass. Workflows themselves have not run on GitHub yet.

**Outstanding**
- Chair review of `CHAIR_REVIEW_PACKAGE.md`.
- cPanel access or backup for the 2025 version.
- Full committee data (pending, see `CONTENT_INVENTORY.md`).
- Team decision on Vercel account, repository rename, branch protection.
- Commit and push of this documentation, after the team approves.

## 2026-12-07: Collaboration tooling

**Changes**
- Created labels (area, blocked, owner, phase, needs-chair-approval) and issues #6 to #16 for every open task, assigned to Thoriq. Ferel's issues get the `owner/ferel` label and assignee once the GitHub username is known (#9).
- Added `docs/TEAM_WORKFLOW.md` (how board, issues, PRs and this log fit together) and linked it from `README.md` and `docs/GITHUB_SETUP.md`.

**Decisions**
- None needed from the Chair.

**Outstanding**
- The Projects board must be created in the GitHub web UI by the repository owner. Steps are in `docs/TEAM_WORKFLOW.md`, because Projects needs the GraphQL API, which was not available to the automated session.

**Update, same day:** Ferel's GitHub username (`ibrahimferel`) received. Added to `.github/CODEOWNERS`. Still manual: invite Ferel as collaborator with Write access (`docs/GITHUB_SETUP.md` section 3), since a CODEOWNERS entry only works for users with write access.

**Update, same day:** repository renamed to `ICTS-2027`. Updated the security advisory link in `.github/ISSUE_TEMPLATE/config.yml` and `docs/GITHUB_SETUP.md` section 7. The Vercel project is now named `icts-2027-preview`. Other naming fixes are on branch `chore/align-icts-2027-naming`.
