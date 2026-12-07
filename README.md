# Worldbrand Classic Signs — Website

Client website for **Worldbrand Classic Signs (WCS)**, Durban, built by **Talent Learn Consult (TLC)**.
This repository on GitHub is the single source of truth for the site.

- **LIVE since 2 Dec 2026:** https://worldbrandclassicsigns.co.za (Xneelo, Basic package, TLC account)
- **Old preview link** (https://dionpather-afk.github.io/worldbrand-classic-signs/) now forwards every page to the live site.
- **Live domain:** https://worldbrandclassicsigns.co.za (registered on Xneelo by TLC, Dec 2026)
- **Delivery route:** TLC Website Delivery Blueprint, Route B (code-first): GitHub Pages preview → client approval + deposit → domain + Xneelo hosting → deploy → client sign-off → Dion's go-ahead → live.

## Look & feel
Black background with brushed-chrome headings and neon accents, taken from the new WCS logo:
neon pink `#ff2bd6`, neon red `#ff2d55`, lime `#c8ff2e`, yellow `#f6ff5a`.
Fonts (self-hosted, SIL Open Font License): Anton (headings), Tilt Neon (neon script), Inter (body).

## Pages (17)
Home · About · Services · 3D Fabricated Signs · Billboards · Pylon Signs · Perspex Signs · Lightboxes ·
Digital Printing · Wallpaper & Wall Branding · Vehicle Branding · Projects · Clients · Get a Quote ·
Contact · Privacy Policy (POPIA) · 404

## Content sources
- All company text is from the client's Company Profile (2024), lightly edited and typo-corrected.
- 34 project photos are the client's own, extracted from the Company Profile.
- 4 more real jobs supplied by Dion on 11 Nov 2026: Bio Tech Fuel & Gas (pylon), Phoenix Tyres, Atlas Battery, Seaview Liquors.
- Contact details confirmed by Dion (11 Nov 2026): 25 Sedgemoor Pl, Woodlands, Durban, 4004 · +27 81 400 2417 · info@worldbrandsigns.co.za

## ⚠️ Demo content to replace before going live
| Item | Where | Status |
|---|---|---|
| 3 client testimonials | Home page "What clients say" (marked **Demo content**) | Placeholder — need real reviews from client |
| Facebook link | Removed for now | Need the real Facebook page URL from client, then re-add |
| Instagram / TikTok | Footer + Contact page | Verified 11 Nov 2026: @worldbrandsigns and @worldbrands1 are the client's accounts |
| Business hours | Not shown | Ask client if they want them listed |
| Client logo images | Clients page uses neon text names, not logos | Optional: client to send logos + confirm permission |

## How to edit / build
All pages are generated from `_build/build.py` (content and page data live at the top of that file).
```bash
python3 _build/build.py          # preview build (noindex, GitHub Pages paths)
python3 _build/build.py --live   # live build for www.worldbrandsigns.co.za (indexable, sitemap)
```
Styles: `assets/css/style.css` · Behaviour: `assets/js/main.js` · Images: `assets/img/`

## Forms
The quote and contact forms do **not** store any data. They build a pre-filled WhatsApp message to +27 81 400 2417.
No server, database or secrets are needed.

## Security
- Static site only — no server code, no passwords, no API keys.
- Content-Security-Policy blocks third-party scripts; only Google Maps is allowed (as an embedded map).
- Preview build is set to `noindex` so Google does not index the demo.

## Rollback plan
Every change is a Git commit, and each release is saved as its own branch (`release/v1.0-preview`, …).
To roll back: `git checkout release/v1.0-preview -- .` then commit and push to `main` (or `git revert <commit>`). GitHub Pages redeploys in about a minute.
On Xneelo: keep the previous release zip; re-upload it to roll back.

## Release history
| Version | Date | Notes |
|---|---|---|
| v1.0-preview | 11 Nov 2026 | Proposal on GitHub Pages |
| v1.1 | 11 Nov 2026 | 4 real jobs added |
| v2.1.1 | 7 Dec 2026 | Cache-busting: CSS/JS links carry ?v= version so returning visitors get the new styling at once (fixed oval logo still showing for people with the old cached file). Bump ASSET_V in _build/build.py on every release |
| v2.1 | 2 Dec 2026 (live 7 Dec) | Speed: WebP images in 2 sizes, 650 KB logo replaced by 10–60 KB versions, image sizes set. SEO/AEO: FAQ page + home FAQ, structured data on every page (business, breadcrumbs, services, FAQ), Twitter/OG tags, llms.txt, sitemap dates. Security: CSP header, HSTS incl. subdomains, COOP, security.txt, server signature off, backup page blocked. Mobile: long email wraps on 320 px phones. Lighthouse mobile: 94–98 speed, 100 accessibility/best practice/SEO |
| v2.0-live | 2 Dec 2026 | Live on worldbrandclassicsigns.co.za. Demo reviews removed, info@worldbrandclassicsigns.co.za, .htaccess (https, www, 404, security, caching) |

## How to deploy an update to Xneelo (no passwords in GitHub)
1. Edit content in `_build/build.py`, then run `python3 _build/build.py` (preview) and `python3 _build/build.py --live` (writes `_dist/`).
2. Zip `_dist/` (split images into a second zip if over 3.8 MB), named with date and time.
3. Xneelo Control Panel → worldbrandclassicsigns.co.za → File Manager → `public_html` → create a hidden test folder → upload → Extract (each zip extracts into its own folder named after the zip) → test.
4. Backup first: select the live files → Compress (zip, name without dots). Xneelo's File Manager CANNOT overwrite (only Skip/Cancel/Rename), and bulk moves out of public_html can stall — so delete the old live files, then select all files in the tested folder → Move → `public_html` (about 1 minute offline).
   Bump `ASSET_V` before building so browsers don't keep an old cached stylesheet.
5. Re-test live: all pages, 404, http→https, www→main address, phone size. Delete the test folder.

## Rollback
- Holding page kept on the server as `holding-page-backup.html`.
- Every release is a branch on GitHub (`release/...`); rebuild from that branch and redeploy with the steps above.

### v2.2 — 7 Dec 2026 — forms email info@ + optional WhatsApp
- New `send.php` (built from `_build/send.php`): emails Contact and Quote form enquiries to info@worldbrandclassicsigns.co.za via Xneelo PHP mail().
- Protections: POST only, own-site origin check, hidden spam trap, 3-second minimum, 5 sends per 10 min per visitor (hashed IP), length limits, one-line header fields, Reply-To only if a valid email.
- After sending, the customer gets an "Also send on WhatsApp" button; if email fails, a "Send on WhatsApp" fallback (typed message kept).
- Privacy page and FAQ wording updated. ASSET_V = 220.
- Rollback: delete send.php; restore v2.1.1 HTML + assets/js/main.js + assets/css/style.css (branch release/v2.1.1).
