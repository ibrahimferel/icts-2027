# Content Inventory, ICTS 2027 (Phase 1)

Last updated: 2026-12-07. Owner: Thoriq, Ferel.

## How to read this file

Verification status values:

- **Confirmed 2027**: given by the project brief from the organizing team (2026-12-07). Safe to publish once the Chair approves the wording.
- **Verified legacy**: seen in a source listed below. True for a past edition. Not valid for 2027 until confirmed.
- **Pending**: officially undecided or not yet supplied. Must show "To be announced" on the site, never a guess.
- **Unverified**: seen only in a source with an unknown capture date. Needs a second source.

## Sources checked

| ID | Source | Result (2026-12-07) |
|---|---|---|
| S1 | GitHub repo `kemasathariq/ICTS-2027` (then named `ICTS-2026`), `main` @ `4130c80` | Read in full. Content is ICTS **2023** (14th edition) |
| S2 | Live site `https://elib.its.ac.id/conf/icts/` | **Down.** Returned `504 Gateway Time-out` (nginx/1.10.3) when opened in a browser at about 18:14 UTC |
| S3 | Cached copies of S2 served by a web fetch tool (capture date unknown) | Home, guidelines and registration show ICTS **2025** (15th edition). Committee and program schedule still show 2023 |
| S4 | ITS Informatics news post "Call for Papers ICTS 2025", published 2025-03-27 ([link](https://www.its.ac.id/informatika/en/call-for-papers-icts-2025-ai-for-now-and-next-delivering-solutions-and-driving-vision/)) | 2025 theme, dates, venue, chair, EDAS link |
| S5 | cPanel account and backups | **Not accessible.** Server is down and no credentials were shared |
| S6 | Internet Archive (Wayback Machine) | **Not checked.** The tool needs the team's explicit go-ahead to use archive.org |
| S7 | Photos uploaded by the team on 2026-12-07 | General Chair and TPC portraits |

Key finding: production (S3) is newer than the repository (S1). The 2025 code and assets exist only on the cPanel server or its backups. Recovering them requires S5.

## 1. Confirmed ICTS 2027 information

| Content | Value | Source | Approval needed |
|---|---|---|---|
| Name | International Conference on Information and Communication Technology and Systems (ICTS) 2027 | Brief | Chair: confirm edition number (see note 1) |
| Dates | 29 to 30 September 2027 | Brief | No |
| Location | Lombok, Indonesia | Brief | Chair: venue name and co-host, if any |
| Slogan | "Empowering the Future through Intelligent and Connected Technologies" | Brief | No |
| General Chair | Dr. Kelly Rossa Sungkono, S.Kom., M.Kom. | Brief, photo S7 | Chair: affiliation line and photo use |
| Technical Program Committee | Nurul Fajrin Ariyani, S.Kom., M.Sc. | Brief, photo S7 | Chair: affiliation line and photo use |
| Student Committee | Ibrahim Ferel (Institut Teknologi Sepuluh Nopember, Indonesia); Kemas Muhammad Athariq (Institut Teknologi Sepuluh Nopember, Indonesia) | Brief | No |

Note 1: S3 and S4 call 2025 the 15th edition. The 2027 edition number is **not confirmed**. Do not print "16th" until the Chair confirms it.

## 2. Pending items (must display as "To be announced")

| Content | Status | Owner to supply |
|---|---|---|
| Registration fees (all categories) | Pending, not confirmed | General Chair |
| Important dates (submission, notification, camera ready, registration) | Pending, not confirmed | General Chair / TPC |
| **Full committee list** (organizing, scientific/TPC members, publication, steering) | **Pending. Data not yet received.** Only Chair, TPC and two student committee members are known. Committee page must keep the legacy lists hidden and show the known names plus a "Full committee to be announced" note | General Chair, via Thoriq |
| Committee affiliations and photos (other than the two uploaded) | Pending | General Chair |
| Keynote speakers | Pending | General Chair |
| Venue name and map | Pending (only "Lombok, Indonesia" is known) | General Chair |
| Host and co-host institutions | Pending | General Chair |
| IEEE technical co-sponsorship for 2027 | Pending. Past editions were IEEE TCS; 2027 status unknown | General Chair |
| EDAS conference page URL for 2027 | Pending | TPC |
| IEEE PDF eXpress conference ID for 2027 | Pending (2025 used 67612X per S3) | TPC |
| Offline / online (hybrid) format | Pending | General Chair |
| Contact email | Pending. Legacy is icts.if@its.ac.id | General Chair |
| Official ICTS 2027 logo and brand colors | Pending | General Chair / design team |
| Sponsors and partners | Pending | External Relations |
| Google Analytics property to use | Pending (legacy `G-WSRWN3075V`) | Dev team |

## 3. Recovered legacy content and proposed 2027 action

| Content | Original source | Current status | Proposed 2027 update | Verification | Approval |
|---|---|---|---|---|---|
| "What is ICTS" description | S1 (2023), S3 (2025) | Verified legacy | Reuse structure, rewrite with 2027 facts. Remove "co-located with CyberDas 2023" | Verified legacy | Chair approves final text |
| Organizer: Department of Informatics, ITS | S1, S3, S4 | Verified legacy | Keep if still true for 2027 | Needs confirmation | Chair |
| Publication in IEEE Xplore and Scopus | S1, S3, S4 | Verified legacy | Keep only if IEEE TCS is approved for 2027. Use cautious wording ("will be submitted for consideration") | Needs confirmation | Chair |
| Conference scope (25 topics) | S1, S3 (same list) | Verified legacy | Reuse as draft; may be refocused on the 2027 slogan | Verified legacy | TPC |
| Submission guidelines (4 to 6 pages, IEEE template, blind review, English, iThenticate under 30%) | S1, S3 | Verified legacy | Reuse as draft | Verified legacy | TPC |
| List of IEEE Xplore proceedings | S1 (2014 to 2021), S3 adds 2023 | Verified legacy (links in S1 point to ieeexplore.ieee.org) | Keep, add 2023 and 2025 links once found | 2023 and 2025 links not yet verified | No |
| Registration how-to (EDAS steps, PDF eXpress) | S1 (2023), S3 (2025) | Verified legacy | Reuse steps, update conference name, IDs and links | Needs 2027 IDs | TPC |
| 2023 fees (IDR 1,750,000 to 2,000,000; USD 175 to 200 early bird) | S1 `guideline.blade.php` | Outdated | **Remove.** Replace with "Registration fees will be announced" | n/a | Chair |
| 2023 program schedule (4 Oct 2023, rooms, Zoom links) | S1, S3 | Outdated | **Remove or hide** until 2027 program exists. Keep page as "Program to be announced" | n/a | Chair |
| 2023 keynote speakers (Rana, Ahmad, Kadobayashi) | S1 | Outdated | Remove | n/a | No |
| 2025 keynote speakers (Igarashi, Suciati, Datta, Lee) | S3 | Unverified (cache) | Do not use for 2027. Could feed a "Past editions" section if approved | Unverified | Chair |
| 2023 committee (Baskoro, Ratih, 39 scientific members) | S1 | Outdated | Replace with 2027 data. Scientific list kept only as reference for the Chair | n/a | Chair |
| 2025 General Chair: Ratih Nur Esti Anggraini, Ph.D. | S4 | Verified legacy | History only | Verified | No |
| 2025 theme "AI for Now and Next: Delivering Solutions and Driving Vision", 12 to 13 Nov 2025, Sanur, Bali, co-host Universitas Udayana | S4 | Verified legacy | History only ("Past editions") | Verified | Chair, if shown |
| 2023 slogan "Securing the future, one byte at a time" | S1 footer | Outdated | Replace with 2027 slogan | n/a | No |
| Location text and Google Map (ITS Informatics building, Surabaya) | S1 | Outdated | Replace with Lombok venue when known | n/a | Chair |
| Footer address (Dept. of Informatics, ITS, Jl. Teknik Kimia, Sukolilo, Surabaya 60111) | S1 | Verified legacy | Keep as secretariat address if still correct | Needs confirmation | Chair |
| ICTS 2023 logo, mascots, hero images | S1 assets | Outdated branding | Replace with 2027 identity | n/a | Chair |
| 2025 images, logo and code | S3 (not downloadable, server down) | **Not recovered** | Recover from cPanel backup | Blocked by S5 | n/a |

## 4. Content to remove or replace in code

Every "2023" string, `icts2023.edas.info`, all `its.id/ICTS2023*` links, CyberDas 2023 block, 2023 fees, 2023 schedule table, 2023 speakers, 2023 committee, the "Dr. Baskoro Adi Pratomo (General Chair)" footer line in all 5 views, and the 2023 logo files.

## 5. Access needed to finish recovery

1. cPanel access for the elib.its.ac.id account, or a full backup (home directory `.tar.gz` and any MySQL dump). From: whoever manages the ITS elib server.
2. Specifically the folder that serves `/conf/icts/` (the 2025 version of `resources/views` and `public/assets`).
3. Confirmation from the team that the Internet Archive may be used as a secondary source.
4. The ICTS 2025 logo and photo originals, if kept by the 2025 committee.
