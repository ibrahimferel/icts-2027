# Design System, ICTS 2027 (PROPOSAL, not approved)

Status: draft for General Chair review. Nothing here is final until approved (see `CHAIR_REVIEW_PACKAGE.md`).
Last updated: 2026-12-07.

## 1. Starting point: existing branding

| Element | 2023 site (repo) | Notes |
|---|---|---|
| Primary | `#3D2874` deep purple | Also the background of `logo-header.png` (most common pixel color `rgb(61,40,116)`) |
| Secondary | `#E2FF56` lime | Used for headings and buttons |
| Extra | `#4EF1E0` cyan, `#090116` near black | Declared, rarely used |
| Fonts | Poppins, Space Grotesk (named but not loaded) | |
| Style | Mascots, large rounded shapes, very large uppercase headings | 2023 edition identity |

The 2025 logo and colors could not be recovered (server down). The 2027 logo does not exist yet in the repo. **The final palette depends on the official ICTS 2027 logo.** The proposal below keeps the ICTS purple for continuity and swaps the lime for calmer accents that suit an academic audience.

## 2. Design principles

1. Clarity first: facts (dates, deadlines, fees, links) are easy to find in under 10 seconds.
2. Calm and credible: restrained motion, no glow effects, no heavy gradients.
3. Readable for all ages: body text 16 to 18 px, line height 1.6, strong contrast.
4. Mobile first, same content on every device.
5. Honest status: undecided information is labelled "To be announced", never filled with placeholders that look official.

## 3. Color tokens (proposal)

Contrast ratios computed with the WCAG 2 relative luminance formula. AA needs 4.5:1 for normal text and 3:1 for large text ([WCAG 2.2, SC 1.4.3](https://www.w3.org/TR/WCAG22/#contrast-minimum)).

| Token | Hex | Use | Contrast check |
|---|---|---|---|
| `brand-900` | `#2B1B5C` | Header, footer, hero background | White text 14.85:1 |
| `brand-700` | `#3D2874` | Headings on light backgrounds, legacy continuity | On `#F4F1FA`: 10.72:1, on white 11.97:1 |
| `brand-50` | `#F4F1FA` | Light section backgrounds | |
| `accent-700` | `#0E7490` | Primary buttons, links | White text 5.36:1 |
| `accent-800` | `#155E75` | Button hover | White text 7.27:1 |
| `highlight` | `#C9A227` | Small highlights on dark backgrounds only (dates, labels) | On `brand-900`: 6.14:1 |
| `ink` | `#0F172A` | Body text | On white 17.85:1 |
| `muted` | `#475569` | Secondary text | On `#F8FAFC` 7.24:1 |
| `surface` | `#FFFFFF` / `#F8FAFC` | Page and card backgrounds | |
| `line` | `#E2E8F0` | Borders, dividers | Decorative only |

Alternative for the Chair: keep the 2023 lime `#E2FF56` as the highlight (13.2:1 on `brand-900`). It passes contrast but reads as playful rather than academic.

## 4. Typography (proposal)

- Family: **Plus Jakarta Sans** for headings and body (open source, OFL license, by the Indonesian foundry Tokotype, [source repo](https://github.com/tokotype/PlusJakartaSans)). Self hosted (WOFF2) so the site does not depend on a third party at runtime. Fallback stack: `system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif`.
- Alternative: Inter, same approach.

| Style | Mobile | Desktop | Weight | Line height |
|---|---|---|---|---|
| Display (hero title) | 36 px | 56 px | 700 | 1.1 |
| H1 | 30 px | 44 px | 700 | 1.2 |
| H2 | 24 px | 32 px | 700 | 1.25 |
| H3 | 20 px | 22 px | 600 | 1.3 |
| Body | 16 px | 18 px | 400 | 1.6 |
| Small / meta | 14 px | 14 px | 500 | 1.5 |

No all-caps paragraphs. Uppercase only for short labels with letter spacing.

## 5. Spacing, grid and containers

- Spacing scale: Tailwind 4 px scale. Section padding `py-16` mobile, `py-24` desktop.
- Container: `max-w-7xl` (1280 px) with `px-4 sm:px-6 lg:px-8`. Text blocks max 70 characters wide (`max-w-prose`).
- Grid: 4 columns mobile, 8 tablet, 12 desktop, gap 16 to 32 px.
- Breakpoints: Tailwind defaults `sm 640`, `md 768`, `lg 1024`, `xl 1280`.

## 6. Components

| Component | Rules |
|---|---|
| Header | See `RESPONSIVE_AUDIT.md`, "Proposed header solution" |
| Button, primary | `accent-700` background, white text, 44 px min height, 8 px radius, visible focus ring |
| Button, secondary | White or transparent with 1 px border |
| Links | Underlined in body text, never only color |
| Card | White, 1 px `line` border, 12 px radius, 24 px padding, no heavy shadow |
| Info row ("key facts") | Date, location, format, submission status. Pattern adapted from Gen AI Hack's label and value rows |
| Timeline | Vertical list on mobile, horizontal on desktop. Every date shows "To be announced" until confirmed |
| Committee card | Photo (1:1, rounded), name with titles, role, affiliation |
| Status badge | "Confirmed", "To be announced", "Closed" with text, not color alone |
| Footer | Organizer, address, contact, quick links, IEEE or partner logos when approved |

## 7. Motion

- Only opacity and small translate transitions, 150 to 250 ms.
- No scale on hover for images or iframes.
- Respect `prefers-reduced-motion: reduce` by turning transitions off.

## 8. Images

- Portraits cropped 1:1, at least 400 px, served as WebP or optimized JPEG with `width`/`height` set.
- Decorative images use `alt=""` and `aria-hidden`. Content images get descriptive alt text.
- Large originals (for example the 5875 px PNGs) are never served directly.

## 9. Reference analysis (what to adapt, what to avoid)

References were read as page structure on 2026-12-07. We do not copy their visuals, text or code.

| Pattern | Seen in | Adapt for ICTS? |
|---|---|---|
| Short anchor navigation (Scope, Roadmap, Partners) | 1ENGAGE | Yes: Home, About, Call for Papers, Important Dates, Committee, Registration, Venue |
| Hero with date and venue line plus 1 to 2 clear calls to action | Both | Yes: "29 to 30 September 2027, Lombok, Indonesia" plus "Call for Papers" |
| Key facts as label and value rows | Gen AI Hack | Yes |
| Vertical dated timeline with phase labels | 1ENGAGE | Yes, with "To be announced" states |
| Partner tiers as logo groups with captions | Both | Yes, once sponsors are confirmed |
| FAQ as question headings with answers | Gen AI Hack | Yes, for submission and registration questions |
| Collapsed mobile menu ("Open menu" control) | Gen AI Hack | Yes |
| Dark theme (`#04041c`, `#080808`) | Both | No. Light theme with dark header and footer reads more academic |
| Countdown timer, scroll-driven intro, camera demo, carousels | Both | No. Distracting and not needed for an academic audience |

Sources: [1ENGAGE Martech Hackathon 2026](https://event.1engage.ai/martechhack2026#scope), [Gen AI Hack Indonesia](https://genaihack.id).
