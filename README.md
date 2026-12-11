# ICTS 2027 Website

Official website of the **International Conference on Information and Communication Technology and Systems (ICTS) 2027**, 29 to 30 September 2027, Lombok, Indonesia.

> Status (2026-12-08): content updated to ICTS 2027 and mobile header fixed (merged in PR #20). Visual redesign waits for General Chair approval. Live preview: https://icts-2027-preview.vercel.app (Vercel project `icts-2027-preview`). See [docs/CHAIR_REVIEW_PACKAGE.md](docs/CHAIR_REVIEW_PACKAGE.md).

## Quick links

| Document | Purpose |
|---|---|
| [docs/PROJECT_OVERVIEW.md](docs/PROJECT_OVERVIEW.md) | Goals, team, phases, current status |
| [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) | Stack, structure, technical debt |
| [docs/CONTENT_INVENTORY.md](docs/CONTENT_INVENTORY.md) | Every content item, its source and approval status |
| [docs/RESPONSIVE_AUDIT.md](docs/RESPONSIVE_AUDIT.md) | UI and mobile header findings |
| [docs/DESIGN_SYSTEM.md](docs/DESIGN_SYSTEM.md) | Proposed colors, type, components |
| [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md) | Vercel (interim) and cPanel (final) |
| [docs/DEVELOPMENT_LOG.md](docs/DEVELOPMENT_LOG.md) | Dated log of every phase |
| [docs/TEAM_WORKFLOW.md](docs/TEAM_WORKFLOW.md) | How the board, issues, PRs and dev log fit together |
| [docs/GITHUB_SETUP.md](docs/GITHUB_SETUP.md) | Branch protection, labels, workflow |
| [CONTRIBUTING.md](CONTRIBUTING.md) | How to work on this repo |

## Stack

Laravel 9.52.5 (PHP 8.0 on cPanel), Blade views, Tailwind CSS (currently via CDN). No database. Paper submission and registration happen on EDAS.

## Run locally

```bash
# Option 1: Docker (matches production PHP 8.0)
docker compose up
# open http://localhost:8000

# Option 2: local PHP 8.0 to 8.2 with Composer
cd public_html/conf/icts
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

The lock file does not install on PHP 8.3 or newer (`nette/schema` limit). Use PHP 8.0 to 8.2.

## Tests

```bash
cd public_html/conf/icts
php vendor/bin/phpunit
```

## Team

Thoriq and Ferel: full-stack development and operations.
