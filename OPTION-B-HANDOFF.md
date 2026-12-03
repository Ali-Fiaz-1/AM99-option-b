# AM99 — Option B (editorial / fluid-glass-style) — HANDOFF

Built 2026-11-27 in `D:\AM99-01\website`. Option A (`D:\AM99`, live) was not touched.
**Deliverable:** `D:\AM99-01\AM99-option-b-final.zip` (10.2 MB, 226 files, forward-slash paths).
**Deployed 2026-11-27** to https://adaptive-antiquewhite-woodpecker-85.hostingersite.com/ (folder `~/domains/adaptive-antiquewhite-woodpecker-85.hostingersite.com/public_html`, the only folder written; Hostinger's `default.php` and the zip are in `../_backup/`). Verified: 200 on all page types, private paths 404, no PHP warnings, form rejects missing CSRF. Still to do on the server: create `includes/config.local.php` (DB, Google keys, notify email) and run `tools/setup-db.sh` yourself — until then enquiries fall back to `storage/enquiries.log`.

---

## 1. What was built

Same engine as Option A (router, data, 30 URLs, SEO tags, FAQ schema, quote form, Google-reviews connector). Only the presentation layer changed.

| Area | Option B |
|---|---|
| Navigation | Top bar (logo centre, live open/closed status + phone left, Get a Quote right) that scrolls away; **floating pill bottom-centre** (Day/Dusk · Menu · live status) opening a **dark menu card**: 7 links + 3 service groups (desktop columns / phone fold-out cards) + phone, WhatsApp, hours, quote. Works without JS via `#menu`. |
| Homepage (13 sections) | Hero → About statement → Collection tiles → Approach (4 steps + 4 "why") → 16 services list → Visit our office → Featured projects (rows + photo frame + mosaic) → Stats → Google reviews → FAQs → Insights → CTA banner → Quote form + map |
| Inner pages | Page hero partial, services (3 categories + 16 services), about, projects (filter + lightbox + video), blog + 4 posts, contact, FAQs (search), 404 |
| Footer | Photo + dark card (menu, services, address/phone/hours, quote) + © / Systematic IT Solutions credit |
| Differentiation from fluid.glass | AM99 gold; Hanken Grotesk + JetBrains Mono; arch-topped "window" masks; window-mullion hairlines; gold corner ticks; numbered ◆ labels; live open status; Day/Dusk toggle; all copy/photos/logo are AM99's |

Client answers (2026-11-27): hero = photo only · **Lenis smooth scroll ON** · deploy later.

## 2. Run / rebuild

- Preview: `am99-01-php` (`.claude/launch.json`) → http://localhost:8100 (`C:\xampp\php\php.exe -S 127.0.0.1:8100 -t website website/index.php`).
- After changing classes/CSS: `cd website && npm run build`.
- QA: `php tools/qa-crawl.php http://127.0.0.1:8100` → must print **NO ISSUES** (it did on both the working copy and the extracted zip).
- Windows PHP can't see Git Bash `/tmp`; Git Bash `tar` can't read `.zip` (use PowerShell `tar.exe`).

## 3. File map (what is new vs. kept)

- **Rewritten:** `includes/header.php`, `includes/footer.php`, `sections/home/*` (hero, about, collection, approach, services, office, projects, stats, reviews, faq, insights, cta, contact), `partials/*` (page-hero, section-head, service-card, why, process, cta-band, explore, faq, post-card), `pages/*` templates, `src/input.css`, `tailwind.config.js`, `assets/js/main.js`.
- **Added helpers** in `includes/functions.php`: `btn()` (editorial button) and `sec_head()` (◆ label row).
- **Kept as-is:** `index.php`, `.htaccess`, `includes/config.php|content.php|data.php|google_reviews.php`, `api/contact.php`, `content/`, `database/`, `tools/`, `pages/sitemap.php|robots.php`.
- **Removed:** Option A loader, glass (`.liquid*`) styles, GSAP/ScrollTrigger, parallax, giant outline text, custom cursors, `split_words()/fill_words()`.

## 4. Gotchas (learned the hard way)

- `btn()` builds `btn-<variant>` at runtime → Tailwind can't see it. Variants are in `safelist` in `tailwind.config.js`; add new ones there or they render unstyled.
- `partials/faq.php` must not use `$S` (service pages use `$S`); it uses `$fs`.
- Tailwind 3 can't `@apply group` — put `group` in the markup.
- Reveal animation hides content only after `main.js` adds `html.anim-ready` (needs IntersectionObserver, not reduced-motion). The pane/headless pause rAF — force with `document.querySelectorAll('[data-reveal],[data-mask]').forEach(e=>e.classList.add('is-in'))` when screenshotting.
- `html{overflow-x:clip}` hides page-level `scrollWidth`; audit element rects instead.
- PHP built-in server ignores `.htaccess`; private folders are blocked on Hostinger by `.htaccess` + the `defined("ROOT_PATH") or exit;` guards (templates return an empty 200 locally when hit directly).

## 5. Phase 3 results

**Responsive** — in-browser iframe audit of all 31 URLs at 360 / 390 / 430 / 440 / 768 / 1024 / 1440 / 1920: **clean** (no overflow, no clipped text, tap targets ≥ 40px). Fixes made during the audit: footer/breadcrumb tap sizes, long section index truncation.

**Performance** (this machine: i5-8250U laptop with antivirus + Chrome running, headless Chrome, no GPU)

| Metric | Result |
|---|---|
| Home HTML / CSS / JS (gzip) | 118 KB (18) / 56 KB (11) / 19 KB (6) — within the §7 budget (HTML <150, CSS <70, JS <40) |
| Home, normal speed | load ≈ 1.5 s · **LCP ≈ 0.9 s** · CLS 0.003 · TBT ≈ 0.3 s · 0 long tasks while scrolling |
| Service page, phone 440×956 | load ≈ 1.5 s · LCP ≈ 0.9 s · CLS 0 · 627 KB transferred |
| Hero | `fetchpriority=high`, `-m` 23 KB mobile / 43 KB desktop WebP, preloaded |
| Render-blocking | Google Fonts CSS made non-blocking (`media=print` + swap, `<noscript>` fallback) — LCP 1.97 s → ~0.9 s |

- **4× CPU throttle: inconclusive on this machine.** Results were extremely noisy (identical 2× runs ranged 4.6–10.5 s; turning animations/blur off made no difference) because the test PC is already slow and busy. **Please re-run on a normal PC:** Chrome DevTools → Lighthouse (mobile) on `/` and a service page, then Performance → 4× slowdown while scrolling. Target: mobile Performance ≥ 85.
- **Lighthouse was not run** (not installed here; it needs a one-off download).
- Lenis adds a little scroll cost (≈ +20% long tasks in an A/B). To switch it off: remove the `lenis` `<script>` line in `includes/footer.php` — `main.js` falls back to native scrolling automatically.
- Self-hosting the two fonts (and Lenis) would remove the last third-party requests; not done.

**Security** — private folders have deny `.htaccess` + root rewrite rule; all include/partial/section/page files carry the ROOT_PATH guard (`config.local.example.php` is a harmless example); `api/contact.php` rejects missing CSRF (419), keeps honeypot + 30 s rate limit + service allow-list + redirect validation. Security headers in `.htaccess` unchanged.

## 6. Still open / needs the client

1. **Stats** (500+, 1,200+, 450+, 20+) — carried from Option A, unconfirmed.
2. **Reviews** — 3 placeholder cards until `google.api_key` + `google.place_id` are set in `includes/config.local.php` (copy `config.local.example.php`). Rating/count then appear automatically.
3. **Hero video** — not used (photo chosen); `assets/video/glass-entrance.mp4` is only used on Projects.
4. **Lighthouse + 4× throttle run** on a normal PC (see above).
5. "Part of AM99 Group of Companies" appears only on About (Leadership card), as in Option A; it is **not** in the footer (rejected previously). Confirm before using it elsewhere.
6. Areas section intentionally skipped (as in Option A).

## 6b. Naming note + late QA (2026-11-27, evening)

- **Naming:** in the client's chat this fluid-style build (`adaptive-antiquewhite-woodpecker-85.hostingersite.com`) is called **"Option A"**;
  the liquid-glass site at `dear-lawngreen-pigeon-65.hostingersite.com` is called "Option B" and is **finalised/approved by the client — do not change it.**
  (Inside this folder the docs still say "Option B" for the fluid-style build; same project.)
- Live re-check of this build: 30/30 pages 200, one H1 each, no PHP errors, 137/137 referenced assets load, private paths 404/403, HTTPS redirect,
  no phone overflow/clipping at 440 (all 30 pages) and 360 (24 pages), menu pill/card + Escape OK, Google map renders, quote form works end to end
  (service pre-selected, validation, saved). Owner name removed (Our Promise section).
- **Fix made locally + in `AM99-option-b-final.zip`, NOT yet uploaded:** `assets/js/main.js` — after a successful form submit the form reset left the pre-selected
  service floating over its "SERVICE" label (`has-value` class was removed instead of re-synced). One line; upload `main.js` to
  `~/domains/adaptive-antiquewhite-woodpecker-85.hostingersite.com/public_html/assets/js/main.js`.
- A QA test enquiry ("LIVE QA Test (Option A)") sits in that server's `public_html/storage/enquiries.log` — delete the file (protected, harmless).
- Still blocked on the user/client: MySQL + notify email for this domain (`tools/setup-db.sh` currently targets the *other* domain's folder — change its `SITE=` path first),
  Google Places key + Place ID, stats/review confirmation, Lighthouse run on a normal PC.

## 7. Deploy (when the user names a target)

Follow `reference-original-project/HANDOFF.md` §6, but **only write inside the exact folder the user names** — the `pexdel` Hostinger account holds ~50 unrelated sites, `~/public_html` is a symlink to another client's site, and Option A lives at `dear-lawngreen-pigeon-65.hostingersite.com` (never overwrite). Steps: `scp` the zip → `unzip -oq` into the target → dirs 755 / files 644 (`storage` writable) → create `includes/config.local.php` on the server (DB creds, Google keys, `notify_email`) → run `tools/setup-db.sh` **on the server yourself** (never paste passwords in chat) → crawl the live URL. If the site sits in a subfolder set `'base_url'` in `config.local.php`.

## 8. Zip contents

Excluded: `node_modules`, `src/`, `package*.json`, `tailwind.config.js`, `.claude`, `config.local.php`, logs, `README.md`, and unused assets (loader SVGs, hero-2/3, old about/contact images). The working copy keeps them. Rebuild recipe: `robocopy` the `website` folder to a staging dir with those exclusions, then `tar.exe -a -c -f AM99-option-b-final.zip *` from inside it (PowerShell).
