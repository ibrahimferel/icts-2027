# ICTS 2027 Website: Review Package for the General Chair

Prepared by: Thoriq and Ferel (web team). Date: 7 December 2026.
Purpose: get decisions before we change the website. Nothing below has been published.

Legend: **[FACT]** verified, **[PROPOSAL]** our recommendation, needs your decision.

## 1. Condition of the current website

- [FACT, updated 8 Dec 2026] The 5 pages now show ICTS 2027 content (dates, chair, TPC, slogan; fees and other dates marked "to be announced") and work on phones. When this package was first written the code was still the **ICTS 2023** site: 5 pages (Home, Committee, Submission Guidelines, Registration Guidelines, Program Schedule).
- [FACT] The live site at elib.its.ac.id/conf/icts is **down** (server error 504 on 7 Dec 2026).
- [FACT] Older saved copies of the live site show it was partly updated to **ICTS 2025** (home, guidelines, registration), but that 2025 version is **not** in our code repository. It only exists on the cPanel server or its backups.
- [FACT] The site runs on software versions that no longer receive security updates (Laravel 9 since Feb 2024, PHP 8.0 since Nov 2023).
- [FACT] On phones and tablets the menu does not collapse and the top bar covers 20 to 50 % of the screen.

## 2. Content we could recover

- [FACT] From the 2023 code: conference description, 25 scope topics, submission rules (4 to 6 pages, IEEE template, blind review, iThenticate under 30 %), IEEE Xplore proceedings list, EDAS registration steps, secretariat address.
- [FACT] From the ITS Informatics news post (27 Mar 2025): ICTS 2025 was the 15th edition, theme "AI for Now and Next: Delivering Solutions and Driving Vision", 12 to 13 Nov 2025, Sanur, Bali, co-hosted by Universitas Udayana, General Chair Ratih Nur Esti Anggraini, Ph.D.
- [FACT] Not recovered: 2025 images, logo and page code (needs cPanel access).

## 3. Proposed ICTS 2027 content

- [FACT] Will be shown as confirmed: name, 29 to 30 Sep 2027, Lombok, slogan, General Chair, TPC, two student committee members, and your two photos.
- [PROPOSAL] Shown as "To be announced": fees, important dates, keynote speakers, venue, full committee.
- [PROPOSAL] Removed: all 2023 fees, schedule, speakers, Zoom links, the 2023 committee, the CyberDas 2023 block.
- [PROPOSAL] Kept as draft text for your edit: description, scope topics, submission rules, registration steps.

## 4. Responsive problems found

- [FACT] Pages have no mobile viewport setting, so phones show a shrunken desktop page with oversized text.
- [FACT] No collapsible menu, top bar too tall on phones and tablets, one page scrolls sideways, no keyboard focus styles.

## 5. Proposed header and navigation

- [PROPOSAL] Logo left, menu right. On phones and tablets: a "Menu" button that opens a clean list with large tap targets. On laptops: one row of links plus a "Call for Papers" button. Works with touch, mouse and keyboard. Same header on every page.

## 6. Proposed visual direction

- [PROPOSAL] Light, calm academic layout with a dark purple header and footer, keeping the ICTS purple from past editions.
- [PROPOSAL] Replace the bright lime and mascots with a teal accent for buttons and a small gold highlight for dates.
- [PROPOSAL] One clean font (Plus Jakarta Sans, an open source Indonesian typeface), readable sizes for all ages.
- [PROPOSAL] Sections: Hero (dates, place, call for papers), About, Scope, Important Dates (timeline), Keynotes, Committee, Submission and Registration, Venue, Partners, FAQ, Footer.
- [PROPOSAL] No countdown timers, heavy animation or dark theme.

## 7. Decisions we need from you

1. Approve the visual direction in section 6, or name changes.
2. Is there an official ICTS 2027 logo and color guide? If yes, please share the files.
3. Edition number for 2027 (2025 was the 15th).
4. May we show your photo and the TPC photo, and with what affiliation line?
5. Wording of the "About ICTS" text, organizer, and whether IEEE technical co-sponsorship is planned for 2027.
6. Should we add a "Past editions" section (2014 to 2025)?
7. Upgrade of the website software to a supported version (Laravel 13) before the event: approve in principle?

## 8. Missing information and access

| Need | From |
|---|---|
| cPanel login or a full backup of the elib server (for the 2025 version) | ITS server admin |
| Full committee list with affiliations and photos | General Chair |
| Fees, important dates, keynote speakers, venue, co-host | General Chair |
| EDAS 2027 link, PDF eXpress ID, contact email | TPC / General Chair |
| ICTS 2027 logo and partner logos | General Chair |
| Permission to use the Internet Archive as a backup source | Web team decision |
| Hosting account for the interim Vercel site | Web team |
