# Responsive and UI/UX Audit (Phase 2)

Audit date: 2026-12-07. Code audited: `main` @ `4130c80` (ICTS 2023 views).

## Method

1. Read all 5 views and compared the header markup across files.
2. Rendered all 5 pages with Playwright (Chromium) at 320, 375, 390, 430, 768, 1024, 1280 and 1440 px. Widths below 1024 were emulated as touch phones/tablets (`isMobile: true`), because that is how real phones treat a page without a viewport tag.
3. Measured the layout viewport width, `scrollWidth` (horizontal overflow), header height, logo height and link font size on every page and width.

Limits of this test: the Tailwind CDN is blocked in the audit environment, so CSS was compiled locally with Tailwind 3.4.19 and the same inline config. Fonts were not available (the site does not load them either). Thin outline boxes visible around nav items in the screenshots come from this audit setup, not from the live site. Measurements of size and overflow are not affected. Screenshots: `docs/assets/audit/`.

## Root cause of the mobile header problem

**No page has `<meta name="viewport" content="width=device-width, initial-scale=1">`.** Without it, mobile browsers lay the page out on a virtual screen about 980 px wide and then shrink it to fit the phone. The 2023 code compensated by giving mobile huge sizes (`text-4xl`, `text-9xl`, logo `h-36`) and switching to the desktop layout only at `lg:` (1024 px). The result on real devices:

| Width tested | Layout width the browser used | Header height | Share of screen covered by sticky header |
|---|---|---|---|
| 320 to 430 (phones) | 980 px | 514 to 527 px (layout px) | 20 to 29 % |
| 768 (tablet) | 980 px | 514 to 522 px | **50 to 51 %** |
| 1024 and up | real width | 88 px | 10 % |

Source: `docs/assets/audit/metrics-2026-12-07.json` (raw numbers for every page and width).

## Header and navigation problems

| # | Problem | Evidence |
|---|---|---|
| H1 | No viewport meta tag, so phones render at 980 px and scale down | all 5 views, `<head>` |
| H2 | No mobile menu. All 4 links are always shown stacked below the logo, with `space-y-8` and `my-12`. No toggle button exists | `<nav>` block, line 40 to 70 in every view |
| H3 | Header is `sticky top-0` and stays 514 px tall (layout px) on phones and tablets, covering up to half of a tablet screen while scrolling | measurements above |
| H4 | Only one breakpoint (`lg`, 1024 px). Tablet portrait (768) gets the phone layout, small laptops get the full desktop row | 5 to 7 `sm:`/`md:` uses per file versus 26 to 58 `lg:` uses |
| H5 | At 1024 px the 4 links with `space-x-16` fill the full width, the last link ends 16 px from the edge | `home-1024.png` |
| H6 | Logo uses `ml-10` inside a `px-8` container, so it is not aligned with page content | nav markup |
| H7 | No active page indicator, no `aria-current`, no `aria-label` on `<nav>`, no skip link | nav markup |
| H8 | Hover effect `hover:scale-105` is the only feedback. No visible keyboard focus style | nav markup |
| H9 | Header markup copied in 5 files, so any fix must be applied 5 times | `diff` of line 1 to 70 |

## Other layout problems

| # | Problem | Evidence |
|---|---|---|
| L1 | Horizontal overflow on the committee page: an `absolute px-10` hero text box ends at 1008 px in a 980 px layout and at 1040 px in a 1024 px window | Playwright element scan |
| L2 | Hero uses `h-screen` plus absolutely positioned text, so text can overlap or leave a large empty area depending on screen height | `home-375.png` shows a large empty block above "CALL FOR PAPERS" |
| L3 | Decorative images are hidden on mobile with `invisible` (they still take space and download) instead of `hidden` | hero `<img>` tags |
| L4 | Content images have no `width`/`height`, so the page jumps while loading | all `<img>` |
| L5 | The program schedule is a very wide table with no horizontal scroll container | `rundown.blade.php` |
| L6 | Map iframe has `hover:scale-105` and invalid `style={border: 0;}` | `welcome.blade.php` |

## Typography and color

- `font-family: Poppins` and `Space Grotesk` are named without fallbacks and never loaded. Devices without those fonts show the browser default (often serif). Screenshots show serif rendering.
- Headings use `text-6xl` to `text-9xl` on mobile. With the viewport fix these become far too large and must be re-scaled.
- Contrast is good: white on `#3D2874` is 11.97:1, `#E2FF56` on `#3D2874` is 10.64:1 (computed with the WCAG 2 relative luminance formula). Both pass WCAG AA and AAA for normal text.
- The lime `#E2FF56` and mascot illustrations are part of the 2023 edition identity, not a permanent ICTS brand.

## Accessibility

- `<html>` has no `lang` attribute.
- Buttons nested inside links (`<a><button>`), which is invalid HTML and confuses screen readers.
- Content images use `alt=""` or `alt="icts"`.
- Broken link: `rundown.blade.php:148` `<a href "https://its.id/ICTS2023Keynote">` (missing `=`).
- No reduced motion handling for the scale animations.

## Proposed header solution (needs Chair approval for the visual part)

1. Add the viewport meta tag on every page through one shared layout.
2. One `partials/header.blade.php` used by all pages.
3. Layout: logo left, links right, both inside the same `max-w-7xl px-4 sm:px-6 lg:px-8` container as the page content.
4. Breakpoints:
   - below 1024 px: logo plus a 44x44 px menu button. The button opens a full width panel below the header with large tap targets (min 44 px high). Button has `aria-expanded`, `aria-controls`, and a text label "Menu". Panel closes on Escape, on link click and on outside tap. Body scroll locks while open.
   - 1024 px and up: horizontal link row with `gap-6` to `gap-8`, not `space-x-16`, plus one primary call to action ("Submit paper", linking to EDAS once the 2027 link exists).
5. Header height about 64 px on mobile, 72 to 80 px on desktop. Stays sticky but small.
6. Current page marked with `aria-current="page"` and a visible underline.
7. Visible focus ring (`focus-visible:outline`) on every link and button.
8. Small JavaScript (Alpine.js or about 30 lines of plain JS). Proposed: plain JS, to avoid a new dependency.

## Proposed breakpoints

Use Tailwind defaults: `sm` 640, `md` 768, `lg` 1024, `xl` 1280, `2xl` 1536 ([Tailwind v3 responsive design](https://v3.tailwindcss.com/docs/responsive-design)). Design mobile first. Test widths: 320, 375, 390, 430, 768, 1024, 1280, 1440.

## Acceptance checks for Phase 5

At every test width: `document.documentElement.scrollWidth <= window.innerWidth`, header height within the targets above, menu opens and closes with touch, mouse and keyboard, no element overlaps the logo, no console errors.
