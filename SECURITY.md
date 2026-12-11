# Security Policy

## Reporting

Please do not open a public issue for security problems. Use GitHub private vulnerability reporting
("Security" tab, "Report a vulnerability") or contact the maintainers directly.

Include the affected URL or file, steps to reproduce and the impact. We aim to acknowledge reports within 3 working days.

## Scope

The ICTS website code in this repository. Paper submission, registration and payment run on EDAS, which is outside this repository.

## Baseline rules

- Secrets live only in host environment settings (Vercel, cPanel), never in git.
- Production runs with `APP_DEBUG=false`.
- Dependencies are audited in CI (`composer audit`) and weekly.
