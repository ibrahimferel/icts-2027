# Architecture and Technical Audit (Phase 0)

Status: audit of the repository as it is on `main` at commit `4130c80` (2026-11-17).
Audit date: 2026-12-07. Method: direct file inspection, local rendering, `composer audit --locked`.
Nothing in the application code was changed during this audit.

## 1. Repository structure

```
/
├── docker-compose.yml              Local dev only. php:8.0-cli running `artisan serve` on :8000
└── public_html/                    Mirrors the cPanel web root
    ├── .htaccess                   cPanel PHP handler: ea-php80 (PHP 8.0)
    └── conf/icts/                  The Laravel application (full app inside the web root)
        ├── .htaccess               Only `Options -Indexes`
        ├── index.php               `header('Location: ./public')` redirect
        ├── app/                    Laravel 9 default skeleton (no custom code)
        ├── config/                 Laravel defaults
        ├── database/               Default migrations only (users, password_resets, failed_jobs, tokens)
        ├── public/                 Front controller + assets/img (30 image files)
        ├── resources/views/        5 standalone Blade pages
        ├── routes/web.php          5 closure routes
        └── tests/                  Laravel example tests only
```

Root has no README, no `docs/`, no `.github/`. `public_html/conf/icts/README.md` is the stock Laravel README.

## 2. Technology stack (verified)

| Item | Finding | Evidence |
|---|---|---|
| Framework | Laravel **9.52.5** | `composer.lock`, package `laravel/framework` `v9.52.5` |
| PHP constraint | `^8.0.2` | `composer.json` `require.php` |
| PHP on production | 8.0 | `public_html/.htaccess` handler `ea-php80` |
| PHP ceiling of the lock file | below 8.3 | `composer install` on PHP 8.3.6 fails: `nette/schema v1.2.3 requires php >=7.1 <8.3` |
| CSS | Tailwind via Play CDN `<script src="https://cdn.tailwindcss.com">`, config inline in each page | line 15 to 36 of every view |
| Vite | Configured (`vite.config.js`, `package.json`) but **not used** by any view, no `@vite` directive, no `package-lock.json` | `grep @vite` returns nothing |
| JavaScript | None beyond Google Analytics and the Tailwind CDN script | views |
| Fonts | Config names `Poppins` and `Space Grotesk`, but **no font is loaded** (no `<link>` or `@font-face`) | grep for `fonts.googleapis`, `@font-face` returns nothing |
| Analytics | Google Analytics 4 tag `G-WSRWN3075V`, copied into every page | line 7 of every view |
| Database | None used. `.env.example` defaults to MySQL, but no route touches the DB | routes, no models beyond default `User` |
| Auth | None used. Sanctum installed, `routes/api.php` has default `/api/user` behind `auth:sanctum` | `routes/api.php` |
| External systems | EDAS (paper submission, registration, payment), IEEE PDF eXpress, Zoom links via its.id | views |
| Tests | `tests/Feature/ExampleTest.php`, `tests/Unit/ExampleTest.php` only | `tests/` |
| CI/CD | None | no `.github/` |
| Logging | Laravel default `stack` → `single` file log, `LOG_LEVEL=debug` in `.env.example` | `config/logging.php`, `.env.example` |

## 3. Routes and pages

| Route | View | Page title in code | Lines |
|---|---|---|---|
| `/` | `welcome.blade.php` | ICTS 2023 | 337 |
| `/committee` | `committee.blade.php` | Committees - ICTS 2023 | 317 |
| `/guidelines` | `guideline.blade.php` | Guidelines - ICTS 2023 | 381 |
| `/registration` | `registration.blade.php` | Paper Regist - ICTS 2023 | 298 |
| `/program-schedule` | `rundown.blade.php` | Program Schedule - ICTS 2023 | 1061 |

All routes are closures in `routes/web.php`. Each view is a full HTML document. The first 70 lines (head, Tailwind config, analytics, navbar) are identical across all 5 files apart from `<title>` (checked with `diff`). The footer block is also duplicated in all 5 files.

## 4. Reusable components

None. There is no Blade layout (`@extends`/`@yield`), no components, no partials. Every change to the header, footer or head must be made 5 times.

## 5. Assets

30 files in `public/assets/img/`. 4 are not referenced by any view: `Asset 6.png`, `gold_pama.png` (5875x5875 px), `gold_wanadirga.png` (5875x5875 px), `ticketing_yesplis.png`. Several file names contain spaces (`Asset 5 1.png`). The header logo `logo-header.png` is a 2023 edition logo (purple `#3D2874` with "ICTS 2023"). Hero images and the "Gambar*.svg" files are 2023 mascot illustrations and EDAS screenshots.

## 6. Technical debt and risks

Ordered by impact.

1. **Repository is behind production.** Cached copies of the live site (elib.its.ac.id/conf/icts) show ICTS 2025 text on the home, guidelines and registration pages, while the repo still shows 2023. The 2025 version of the code is not in this repository. See `CONTENT_INVENTORY.md`.
2. **End of life stack.** Laravel 9 security fixes ended 6 Feb 2024 ([Laravel 9 release notes](https://laravel.com/docs/9.x/releases)). PHP 8.0 reached end of life 26 Nov 2023 ([php.net EOL](https://www.php.net/eol.php)).
3. **Known vulnerable dependencies.** `composer audit --locked` reported 86 advisories across 16 packages (run 2026-12-07). Most are reachable only through features this site does not use (for example Guzzle outbound HTTP), but the count will matter to any institutional security review.
4. **Whole application inside the web root.** The cPanel layout puts `conf/icts/` (including `.env`, `storage/logs`, `vendor/`, `composer.lock`) under `public_html`. Only `index.php` redirects to `public/`. Unless the server blocks these paths elsewhere, files like `/conf/icts/.env` or `/conf/icts/storage/logs/laravel.log` may be downloadable. I cannot confirm this because the server is down. It must be checked when access returns.
5. **No viewport meta tag** on any page. This is the root cause of the mobile header problem. See `RESPONSIVE_AUDIT.md`.
6. **Tailwind Play CDN in production.** Tailwind's own docs say the Play CDN "is designed for development purposes only" ([Tailwind v3 Play CDN](https://v3.tailwindcss.com/docs/installation/play-cdn)). It compiles CSS in the browser on every visit and adds a third party dependency.
7. **Duplicated markup** across 5 files (head, nav, footer), so content drifts easily.
8. **Fonts not loaded.** Visitors without Poppins installed see the browser default font (often a serif font).
9. **HTML validity and accessibility:** `<html>` has no `lang`, buttons nested inside links (`<a><button>`), `alt=""` or generic alt text on content images, a broken link attribute in `rundown.blade.php:148` (`<a href "https://...">`, missing `=`), invalid `style={border: 0;}` on the map iframe, `<br></br>`.
10. **Unsafe production defaults in `.env.example`:** `APP_DEBUG=true`, `LOG_LEVEL=debug`. If copied to production, Laravel shows stack traces to the public.
11. **No tests, CI or deploy pipeline.** Changes are not checked before going live.

## 7. Recommendations (for approval, not yet applied)

1. Recover the 2025 production code and content before editing (needs cPanel or a backup).
2. Introduce one Blade layout with `partials/head`, `partials/header`, `partials/footer`, and move conference facts (name, dates, chair, contact) into one config file such as `config/conference.php`, so each fact lives in one place.
3. Add the viewport meta tag and rebuild the header as a proper responsive component (details in `RESPONSIVE_AUDIT.md`).
4. Replace the Play CDN with a compiled Tailwind build through the existing Vite setup, and self host the chosen fonts.
5. Plan the framework upgrade. Target Laravel 13 (security fixes until 17 Mar 2028, PHP 8.3 to 8.5) so the site stays supported through the event on 29 to 30 Sep 2027. Laravel 12 is not enough: its security fixes end 24 Feb 2027 ([Laravel release notes](https://raw.githubusercontent.com/laravel/docs/13.x/releases.md)). This depends on the PHP version the cPanel server can run, which is unknown.
6. Set production defaults: `APP_DEBUG=false`, `LOG_LEVEL=warning` or `error`, daily log rotation.
7. Add CI (prepared in `.github/workflows/ci.yml`) and the documentation set in `docs/`.
