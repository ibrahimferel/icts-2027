# Deployment and Operations

Last updated: 2026-12-08. Status: Vercel preview live (Option A), serving `main`. cPanel not yet deployed.

## 1. Current situation

| Item | State |
|---|---|
| Target production host | cPanel (ITS elib server, `elib.its.ac.id/conf/icts/`) |
| Production status | Down. `504 Gateway Time-out` from nginx/1.10.3 on 2026-12-07 about 18:14 UTC |
| Interim host | Vercel project `icts-2027-preview` (renamed from `icts-2026-preview` on 2026-12-08), until cPanel is back |
| Preview link for the Chair | https://icts-2027-preview.vercel.app (public, no Vercel login) |
| Repository | `kemasathariq/ICTS-2027` (renamed from `ICTS-2026` on 2026-12-07) |
| App | Laravel 9.52.5, no database, 5 content pages |
| Lock file PHP range | 8.0.2 up to below 8.3 (`nette/schema v1.2.3` blocks 8.3) |

## 2. Vercel options (researched)

Vercel has no built-in PHP runtime. There are two documented routes:

| Option | How | PHP | Fits current lock file? | Notes |
|---|---|---|---|---|
| A. Community PHP runtime `vercel-php` | `api/index.php` entry plus `vercel.json` `functions` runtime | `vercel-php@0.6.2` = PHP 8.2, `@0.4.5` = 8.0, up to `@0.9.0` = 8.5 | **Yes, with `@0.6.2` (PHP 8.2)** | Maintained by the `vercel-community` GitHub org, MIT license, not presented as an official Vercel product. Serverless, read-only filesystem except `/tmp` ([README](https://github.com/vercel-community/php/blob/master/README.md)) |
| B. Official container route (Docker + FrankenPHP) | `Dockerfile`, `Caddyfile`, `vercel.json` container service | Example uses PHP 8.4 | **No**, needs the framework upgrade first | Vercel guide published 2026-09-03, updated 2026-10-29 ([Vercel KB](https://vercel.com/kb/guide/laravel-php-with-docker)). Non-durable filesystem, external stores for sessions and cache |

**Recommendation:** use Option A with `vercel-php@0.6.2` for the interim site, because it runs the current code without a framework upgrade. Laravel 9 officially supports PHP 8.0 to 8.2, so 8.2 is inside its range. Move to Option B (or keep A with a newer runtime) after the Laravel 13 upgrade is approved.

### Option A configuration (in the repo since the 2027 content update)

Vercel project **Root Directory**: `public_html/conf/icts`.

`api/index.php`:

```php
<?php
// Vercel entry point. Forwards every request to Laravel's front controller.
require __DIR__ . '/../public/index.php';
```

`vercel.json`:

```json
{
  "functions": { "api/index.php": { "runtime": "vercel-php@0.6.2" } },
  "routes": [
    { "src": "/assets/(.*)", "dest": "/public/assets/$1" },
    { "src": "/favicon.ico", "dest": "/public/favicon.ico" },
    { "src": "/robots.txt", "dest": "/public/robots.txt" },
    { "src": "/(.*)", "dest": "/api/index.php" }
  ]
}
```

Environment variables (set in the Vercel dashboard, never in git):

| Variable | Value | Why |
|---|---|---|
| `APP_KEY` | generated with `php artisan key:generate --show` | Encryption key |
| `APP_ENV` | `production` | |
| `APP_DEBUG` | `false` | Never show stack traces publicly |
| `APP_URL` | the Vercel or final domain | |
| `LOG_CHANNEL` | `stderr` | Logs go to Vercel runtime logs (filesystem is read-only) |
| `LOG_LEVEL` | `warning` | |
| `VIEW_COMPILED_PATH` | `/tmp` | Only writable path in serverless |
| `APP_CONFIG_CACHE`, `APP_ROUTES_CACHE`, `APP_SERVICES_CACHE`, `APP_PACKAGES_CACHE`, `APP_EVENTS_CACHE` | `/tmp/config.php`, `/tmp/routes.php`, `/tmp/services.php`, `/tmp/packages.php`, `/tmp/events.php` | Same reason |
| `CACHE_DRIVER` | `array` | No persistent cache needed |
| `SESSION_DRIVER` | `cookie` | No server storage |

Local check (2026-12-07): the `api/index.php` entry file was run with PHP's built-in server and the environment variables above. `/`, `/committee` and `/program-schedule` returned 200 and an unknown path returned 404. This was PHP 8.3 with platform checks skipped, not a real Vercel run. The `/tmp` and `stderr` values follow the pattern posted in the [Vercel Community thread on Laravel](https://community.vercel.com/t/hosting-a-laravel-api-on-vercel/163). The exact routes for static assets must be confirmed with a Preview deployment before anything is promoted.

Open questions for Vercel:

1. Which Vercel account or team owns the project (personal Hobby, or a Pro team)? Vercel's Hobby plan has usage caps (for example 100 GB fast data transfer and 1,000,000 function invocations per month) ([Hobby plan](https://vercel.com/docs/plans/hobby)). Whether an institutional conference site is allowed on Hobby under Vercel's fair use and terms is something I cannot confirm from the pages I read. Please check [Vercel Terms](https://vercel.com/legal/terms#fair-use) or use a Pro team.
2. Domain: stay on `*.vercel.app` for now, or point a subdomain? DNS for its.ac.id is managed by ITS.

## 3. Keeping it portable to cPanel

- Code stays plain Laravel. Vercel specific files (`api/index.php`, `vercel.json`, `.vercelignore`) are ignored by cPanel.
- CI tests on PHP 8.0 (current cPanel) and 8.2 (Vercel) so nothing breaks either host.
- When the server is back, check which PHP versions cPanel MultiPHP offers. That decides the upgrade path.

### Recommended cPanel layout (safer than the current one)

Current layout puts the whole Laravel app inside `public_html/conf/icts/`, with a redirect to `public/`. Safer layout:

```
/home/<account>/icts-app/          Laravel app (outside the web root)
/home/<account>/public_html/conf/icts  -> symlink or copy of icts-app/public
```

If the host does not allow this, add deny rules in `public_html/conf/icts/.htaccess` for `.env`, `storage/`, `vendor/`, `composer.*`, `artisan` and confirm with `curl -I` that they return 403.

### cPanel deployment options (to decide when access returns)

1. cPanel "Git Version Control" pulling from GitHub plus a `.cpanel.yml` deploy script.
2. GitHub Actions deploy over SSH or FTP (needs credentials stored as GitHub secrets).
3. Manual upload of a release zip built by CI.

## 4. Environments

| Environment | Branch | Host | Purpose |
|---|---|---|---|
| Local | any | `docker compose up` (PHP 8.0) or `php artisan serve` | Development |
| Preview | every pull request | Vercel Preview | Review by the team and the Chair |
| Production | `main` | Vercel (interim), cPanel (final) | Public site |

## 5. Release, rollback, backup

- Release: merge an approved PR into `main`. Tag releases `v2027.MM.DD-N` and add a line to `CHANGELOG.md`.
- Rollback on Vercel: promote the previous deployment (instant rollback). On cPanel: redeploy the previous tag.
- Backups: the site has no database. Git is the source of truth for code and content. Before the first cPanel deploy, take a full cPanel backup and store it outside the server.
- Migrations: none today. If a database is added later, run migrations as a separate, reviewed step, never on boot.

## 6. Logging and monitoring

- Production: `APP_DEBUG=false`, `LOG_LEVEL=warning`. On Vercel, `LOG_CHANNEL=stderr`. On cPanel, `LOG_CHANNEL=daily` with `LOG_DAILY_DAYS=14`.
- Uptime: a free external uptime check on `/` (tool to be chosen by the team).
- Error monitoring service (for example Sentry): optional, needs approval because it sends data to a third party.

## 7. Production checklist

- [ ] `APP_DEBUG=false`, `APP_ENV=production`
- [ ] `APP_KEY` set in host settings, not in git
- [ ] No `.env` in git (already in `.gitignore`)
- [ ] `.env`, `storage/`, `vendor/` not reachable over HTTP (cPanel)
- [ ] HTTPS on
- [ ] Analytics ID confirmed
- [ ] All CI checks green
- [ ] Chair approval recorded in the PR
