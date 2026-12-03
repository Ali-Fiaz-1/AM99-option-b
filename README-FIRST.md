# AM99 — OPTION B: "Fluid-Glass-style" redesign

> **For the Claude session opened in `D:\AM99-01`. Read this whole file first, then do the work. Written 2026-11-27.**
> The finished original site (Option A) lives in `D:\AM99` and is **already live — do not modify it.**
> This folder is a copy for building a second design option for the same client.

---

## 0. THE ONE PROMPT the user will paste

> Read `README-FIRST.md` in this folder and build Option B exactly as it describes. Start with Phase 1 (header, footer, homepage),
> show me, then continue to the inner pages. Ask me only what the file says to ask. Keep animations light so it runs smoothly on normal PCs.

(Everything you need to follow that prompt is below.)

---

## 1. The client's request (exact message)

> "Sir isi website ko duplicate kar lain with some animations and smaller changes in it to make it look unique then the original one"
> — website: **https://fluid.glass/** (the client sent the same line twice)

The user's own explanation (translated from Urdu/English mix):
- Keep the finished AM99 site in `D:\AM99` untouched. This is an **extra option** for the client.
- Copy the **layout, sections and theme of fluid.glass** — that site only has about 9 sections — and **add AM99's own requirements**:
  **Google (GMB) reviews, contact form, CTAs, services**, and the other details AM99 needs.
- Add some **animations**, but **normal/light ones — not heavy**, because heavy animation lags on normal computers.
- Make it look **unique, not an exact clone**: smaller design changes so it is its own thing.
- Final deliverable: **a final zip of the finished Option B project placed in `D:\AM99-01`.**

## 2. What is in this folder

```
D:\AM99-01\
  README-FIRST.md                 ← this brief (the only file you must read before starting)
  CLAUDE.md                       ← points Claude Code to this file automatically
  AM99-base-project.zip           ← UNTOUCHED snapshot of the finished Option A project (backup / reference — never edit)
  website\                        ← WORKING COPY of the site. All Option B work happens here. Runs as-is (node_modules included).
  tools\                          ← build-content.php, prep-inner-images.php (paths already pointed at D:\AM99-01), qa-crawl.php, setup-db.sh
  source-media\                   ← raw client photos + the media pack + white/gold logo (AM99-logo-white-gold.png)
  reference-original-project\     ← HANDOFF.md + WHAT-WE-DID.md of Option A (history, design rules, deploy notes)
  .claude\launch.json             ← preview server "am99-01-php" on http://localhost:8100
```

Run it: use the `am99-01-php` preview config (port 8100). Rebuild CSS after changing classes: `cd website && npm run build`.
(Windows PHP: `C:\xampp\php\php.exe`. Git Bash `/tmp` is invisible to Windows PHP — use real paths.)

## 3. Ground rules (non-negotiable)

1. **Never touch `D:\AM99`.** Work only in `D:\AM99-01`. (`AM99-base-project.zip` is the pristine fallback.)
2. **Never deploy over the existing live site.** Option A lives at `https://dear-lawngreen-pigeon-65.hostingersite.com/`.
   For Option B **ask the user where to deploy** (new Hostinger domain/subdomain, or a subfolder) *before* uploading anything.
   SSH alias `pexdel` exists (see `reference-original-project/HANDOFF.md` §6) but **that account hosts ~50 unrelated client sites** and its
   default `~/public_html` points to a different site — only ever write inside the one folder the user names.
3. **Do not copy fluid.glass's copy, photos, video, logo or fonts.** Recreate its *structure, layout and visual language* only
   (the client wants it "unique"). All text, images, video and the logo must be **AM99's own** (content doc, client photos, media pack).
   Fluid uses the commercial font Aeonik — use a free font instead (see §6).
4. **Performance first — "normal" animation only** (the user was explicit). Budget in §7.
5. **Test phones at 440×956** (the boss's iPhone 16 Pro Max) plus 360/390/768/1024/1440/1920.
6. **Never ask the user to paste passwords/keys into chat** (DB setup uses `tools/setup-db.sh` run by the user on the server).
7. Plain, short updates to the user; show Phase 1 before building everything.

## 4. Architecture decision: keep the engine, replace the skin

The site is deliberately split so a redesign is cheap:

**KEEP as-is (the engine & content — already tested):**
`index.php` (router), `.htaccess`, `includes/config.php · content.php · functions.php · google_reviews.php · data.php`
(menu, services, FAQs, stats, projects, posts, site details), `content/` (pages.json, media.json, blog bodies),
`api/contact.php` + `database/schema.sql`, `pages/sitemap.php · robots.php`, `tools/`, all 30 URLs and SEO tags.

**REPLACE / REWRITE (the presentation layer):**
`includes/header.php`, `includes/footer.php`, `sections/home/*`, `partials/*`, `pages/*.php` templates (markup/layout),
`src/input.css` (new design tokens + components), `assets/js/main.js` (new, lighter), plus `tailwind.config.js` tokens.

Keep every URL, page title/description, FAQ schema, the quote form behaviour (CSRF, honeypot, service pre-select, `return` path),
the Google-reviews connector, and the guards (`defined("ROOT_PATH") or exit;`) and folder `.htaccess` denies.

## 5. fluid.glass blueprint → AM99 mapping (observed 2026-11-27)

How fluid.glass is built: matte/flat editorial look, **sharp corners (0 radius)**, big light headings (weight 400), tiny uppercase
**mono labels** with a ◆ marker and hairline rules, warm off-white + charcoal alternating bands, full-bleed photography.
Smooth scrolling is **Lenis**; there is **no WebGL/canvas**. Fonts: Aeonik Pro + Aeonik Mono. Colours: ink `#212325`, paper `#F3F0EC`,
deep dark `#0B1012`, accent amber `#F1A400`, white at 60% for secondary text. Page = ~9 sections:

| # | fluid.glass section | What it looks like | AM99 version for Option B |
|---|---|---|---|
| 0 | **Navigation** | Brand wordmark top-centre; small "Get a quote" top-right; **floating pill fixed bottom-centre** (a small control + "Menu") that opens a **dark card** with big links (About, Collection, Projects, Approach, Contact), secondary links, phone, email and a "Get a quote" button | Same *pattern*, AM99 content: logo top-centre, "Get a Quote" top-right, bottom pill → card with **Home · About · Services · Projects · Blog · FAQs · Contact**, **Services expanded as the 3 groups** (Windows & Doors / Glass Work / Other Installations with their items), phone `0322 4593283`, WhatsApp, hours. Mobile: grouped service cards like the client's screenshot. Keep a real top bar fallback for no-JS. **No custom cursor** (see §8). |
| 1 | **Hero** (`home-header`) | Full-bleed video/photo, headline lower-centre in white, "Scroll to explore", short intro line "Glazing specialists…" | Full-bleed AM99 photo (dusk residence) — optional short muted lazy video (the entrance-door clip is in `source-media`). H1 **"Glass, Windows & Door Solutions in Lahore"**, intro from content doc, buttons Get a Free Quote / Call. Light fade-up only. |
| 2 | **About statement** (`text-cta`) | Paper background, ◆ label, one huge centred statement, black "WHO WE ARE" button | "Bringing Quality Glass and Window Solutions to Every Space" statement (copy in doc) + button → About. |
| 3 | **Product collection** | Label row + statement + paragraph + "Product overview" button; **staggered image tiles with category names overlaid** (Doors, Windows, Additional, Structural) | The 3 categories (Windows & Doors, Glass Work, Other Installations) + a 4th tile (e.g. Curtain Wall Glazing or "All services") as staggered tiles linking to category pages. |
| 4 | **Showroom banner** (`banner-showroom`) | Dark band, large photo/video, left statement "A place where precision and creativity connect.", **address card** | "Visit our office": AR Complex, Near NetSol, Service Lane, Ring Road, Lahore · Mon–Sat 9–6 · Directions button · (map only loads when scrolled near). |
| 5 | **Featured projects** | Label, statement, "View projects"; **list of project rows** (name · tag chips · chevron) that dim until hover, then an image mosaic | `$PROJECT_LIST` in `includes/data.php` (client photos only). Rows + hover image reveal (CSS/IntersectionObserver, must hide reliably — see §8) + 2-image mosaic (`assets-duo`). |
| 6 | **Google reviews** | "Client stories", heading, **rating "5.0 / 59 reviews"**, horizontally scrolling cards (avatar, name, stars, text, Google logo, Read more) | **GMB reviews** — reuse `includes/google_reviews.php` (live Places API when key + Place ID are set, otherwise the fallback cards in `data.php`), rating summary, scroll-snap cards, **Write a review** + **Read all reviews** buttons. |
| 7 | **Banner CTA** | Boxed card: label, "Every great build begins with understanding", buttons "Our approach" / "Get in touch" | CTA band: "Every great installation begins with understanding your space" → **Our approach** (process) + **Get a Free Quote**. |
| 8 | **Footer** | Image with a dark card (menu, contact, quote button) + bottom bar (©, socials, privacy/terms, "Crafted by") | Footer card: quick links, services, address/phone/hours, socials (Facebook, Instagram, WhatsApp), "Get a Free Quote". Bottom bar: © year AM99 Windows & Doors · Design & Developed by Systematic IT Solutions (`https://systematicitsolutions.com/`). |

**AM99-only sections to ADD** (fluid.glass doesn't have them; the client needs them) — place them between the fluid-style sections:
- **Why choose us** (4 reasons: Custom Design, In-House Fabrication, Skilled Installers, Dedicated Support) and **Our process** (4 steps) → can be merged into the "Our approach" idea.
- **Stats strip** (500+ / 1,200+ / 450+ / 20+ — still unconfirmed by client).
- **FAQs** (the 7 on the home page, searchable list on `/faqs/`).
- **Contact / quote form section** with address, WhatsApp, phone, and the lazy Google map — reuse `sections/home/contact.php` logic (it is parameterised and used on every page).
- **Latest insights** (blog cards), **services list** with all 16 services reachable.
- Floating **WhatsApp** button + back-to-top (keep).
- (Areas section: still intentionally skipped.)

Suggested homepage order: Hero → About statement → Collection tiles → Why/Approach → Services list (16) → Office banner → Projects (rows + mosaic) → Stats → GMB reviews → FAQs → Insights → CTA banner → Contact form → Footer.

## 6. Making it "unique, not a clone" (small design changes to apply)

The goal is *same bones, own personality*. Do these (adjust taste, keep the premium editorial feel):
- **Palette:** keep AM99 gold `#D6B15B` (logo gold; 600 `#B8913C`, 700 `#94732B`) as the accent instead of fluid's amber; warm paper `#F2EFEA`, ink `#14181C`.
  Alternate paper / paper-2 / dark bands (never two identical bands stacked — it makes huge empty gaps).
- **Fonts:** not Aeonik. Use a free grotesk + mono pair — current site uses **Geist + Geist Mono**; for Option B pick a *different* pairing so the two options feel distinct
  (e.g. Instrument Sans / Hanken Grotesk + JetBrains Mono or IBM Plex Mono). Self-host or Google Fonts; `display=swap`.
- **Shape language:** fluid is square-cornered. Make AM99's signature different: **arch-topped "window" image masks** (`border-radius: 999px 999px 0 0`)
  on some tiles, **window-mullion hairline grids** as section dividers/backgrounds, thin gold corner ticks on cards.
- **Labels:** keep the ◆ + mono uppercase label pattern but use AM99 gold diamonds and numbered section indexes ("01 — …").
- **Nav details:** floating pill gets a small gold dot + live "Open now / Closed" status from the hours (cheap JS) — a nice unique touch.
- **A "Day / Dusk" toggle** (fluid's pill has a small control) → simple CSS filter on the hero image or a data-theme swap; no extra weight.
- **Project rows:** hover reveals the photo in a fixed-size frame beside the row (no cursor-following).
- Do **not** reuse the Option A "liquid glass" look everywhere (that was Option A's identity and is GPU-heavy). Matte surfaces + hairlines + maybe glass on the nav pill only.

## 7. Performance & animation budget ("normal, not heavy")

- **Allowed:** CSS transitions, fade-up reveal via **IntersectionObserver**, simple hover states, scroll-snap review carousel, a gentle image scale on hover,
  one subtle hero entrance, count-up stats, accordion for FAQs, optional **small** GSAP usage (or none).
- **Not allowed:** WebGL/canvas/3D, SVG filters (feDisplacementMap etc.), scroll-scrubbed parallax on many layers, big stacked `backdrop-filter` blurs,
  JS cursor followers, page-transition overlays, long heavy loaders. (Option A's loader and glass effects are *not* to be copied.)
- **Smooth scroll:** prefer **native scroll**. If Lenis is wanted for the fluid feel, keep it optional (`lenis` is light but test on a weak machine) — default off.
- **Loading:** lazy-load below-fold images, `-sm` 720w variants for phones (`img()` helper already does srcset), hero image `fetchpriority=high`, video lazy + poster,
  Google map iframe only when near viewport, fonts `swap`. Page HTML < ~150 KB, CSS < ~70 KB, JS < ~40 KB (excluding CDN libs).
- **Targets:** Lighthouse mobile Performance ≥ 85 on Home and a service page; no layout shift; test with **4× CPU throttle** — scrolling must stay smooth.
- Respect `prefers-reduced-motion`. Content must be visible without JS (only hide-for-reveal once JS is confirmed — pattern already in Option A: `html.anim-ready`).

## 8. Things the user already REJECTED on Option A (don't repeat)

- Giant "AM99" outline text in hero/footer/page banners.
- The line "Part of AM99 Group of Companies (Pvt.) Ltd." in the footer (and never the word "branch"). Ask before mentioning the group anywhere else.
- A custom gold cursor ring / cursor follower.
- A bending/stair-stepped header-on-scroll effect.
- A different logo — **only the white + gold logo** (`source-media/AM99-logo-white-gold.png`, already at `website/assets/img/logo-am99.png`).
- Project hover photo that sticks on screen (must hide on scroll/leave/blur — the fixed pointer-check logic is in `assets/js/main.js` of Option A).
- **The owner's name (and an "Owner" card) must not appear anywhere on the site** — the user had it removed from Option A on 2026-11-27.
  The doc sentence "Under the leadership of …" is already reworded in `content/pages.json` and `tools/am99-web-content.md` in this folder.
- Long unbreakable button labels (they pushed a page wider than a phone) — keep CTA labels short; `.grid{grid-template-columns:minmax(0,1fr)}` base rule exists for a reason.

## 9. Content, assets & data (all reusable)

- Business details (phone, WhatsApp, address, hours, socials, map URLs, developer credit) → `$SITE` in `website/includes/data.php`.
- Menu / service tree → `$SERVICES`, `$NAV`; FAQs → `$FAQS`, `$FAQ_PAGE`; projects → `$PROJECT_LIST`; blog → `$POSTS` + `content/posts/*.html`; stats, reviews, process, "why" → same file.
- Copy for 16 service pages, 3 categories, services, about → `content/pages.json` (generated from the Google Doc: `tools/am99-web-content.md` → `php tools/build-content.php`).
- Images are processed WebP in `website/assets/img` (+ `-sm`), alt text in `content/media.json`. More raw material in `source-media/`.
- Existing 30 pages: Home, About, Services, 3 categories, 16 services, Projects, Blog + 4 posts, Contact, FAQs, 404 (+ sitemap.xml, robots.txt).
  **Option B must cover the same pages** (re-skinned), not only the homepage.

## 10. Work plan (phased — show the user after Phase 1)

**Phase 1 — Foundation + Homepage (stop and show the user):**
1. Design tokens in `tailwind.config.js` / `src/input.css` (palette, fonts, spacing, hairlines, arch mask, labels, buttons).
2. New `header.php` (top logo + quote button + floating pill + menu card + mobile grouped menu) and `footer.php`.
3. Homepage sections per §5 with light animations. Test at 440×956 + desktop. Fix anything found.

**Phase 2 — Inner pages (same templates, new skin):** service, category, services, about, projects (filter + photo viewer), blog + post, contact, faqs, 404.
Reuse the data/router; restyle `partials/` and `pages/`.

**Phase 3 — QA, package, (optionally) deploy:**
1. `php tools/qa-crawl.php http://127.0.0.1:8100` (links, assets, anchors, titles, one H1, alt) → must say NO ISSUES.
2. Responsive audit at 360/390/430/440/768/1024/1440/1920 (no overflow, no clipped text, tap targets ≥ 40px), spacing, forms, menus, FAQ, carousel, filters, lightbox.
3. Performance check (§7). Security: internal folders blocked, forms CSRF/honeypot.
4. **Build the final zip** → `D:\AM99-01\AM99-option-b-final.zip` (exclude `node_modules`, `src`, `package*.json`, `tailwind.config.js`, `.claude`, `config.local.php`, logs;
   use `tar.exe -a -c` from a staging folder so entries use forward slashes — recipe in `reference-original-project/HANDOFF.md` §6).
5. Update this folder's docs: write `OPTION-B-HANDOFF.md` (what was built, how to run, how to deploy, what's open).
6. Deploy only if/where the user says (see rule 2 in §3).

## 11. Ask the user ONLY these at the start (assume defaults if they don't answer)

1. **Where should Option B be deployed?** (default: don't deploy yet; deliver the zip.)
2. **Hero:** photo only (default) or short muted video loop?
3. **Smooth scrolling (Lenis):** off by default for performance — OK?

## 12. Definition of done

- Visually reads as **fluid.glass-style** (same section architecture and editorial feel) but **clearly AM99 and not a clone** (§6).
- All §5 sections present incl. **GMB reviews, contact form, CTAs, services, FAQs, process, projects**; all 30 pages work.
- Light animation only; smooth on a normal PC and on iPhone 16 Pro Max; Lighthouse targets met.
- QA crawl clean; `AM99-option-b-final.zip` created in `D:\AM99-01`; `OPTION-B-HANDOFF.md` written; `D:\AM99` untouched.
