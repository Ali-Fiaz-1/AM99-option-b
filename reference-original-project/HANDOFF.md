# AM99 Windows & Doors — Project Handoff

> Written 2026-11-26 for the next Claude session (second account). Read this fully before doing anything.
> Everything here was verified at the time of writing; re-check live state before relying on it.

---

## 1. What this project is

Rebuild of the **AM99 Windows & Doors** website (Lahore, Pakistan — aluminium/uPVC windows & doors, glass work, installations).
The client is "AM99 Group of Companies (Pvt.) Ltd." The person you are working with builds this for the client under
**Systematic IT Solutions**. Their boss uses an **iPhone 16 Pro Max (viewport 440×956)** — **always test that size**.

- **Stack:** PHP 8 (no framework), compiled Tailwind CSS 3.4, GSAP 3.12.5 + ScrollTrigger + Lenis (CDN), MySQL (for enquiries only).
- **Reference design:** https://fluid.glass/ (warm paper + charcoal, mono labels, big light headings), restyled with the AM99 gold.
- **Staging/old site used for structure & menu:** https://mediumblue-coyote-487421.hostingersite.com/ (WordPress/Elementor).
- **Content source:** Google Doc "AM99 Web Content" (id `1CobLd8zKQeYmxCLPMu73l0EOfBtowmwR2fM5k0HFvo0`); exported copy at `tools/am99-web-content.md`.
- **LIVE SITE:** https://dear-lawngreen-pigeon-65.hostingersite.com/  (deployed 2026-11-26, verified working).

## 2. Current status (what is DONE)

- All **30 pages built and deployed**: Home, About, Services, 3 category pages, 16 service pages, Projects, Blog (+4 articles), Contact, FAQs, 404.
- Glass-door → replaced by **misted-glass loader** (first visit: logo wiped clear as page loads, gold frame, drips; later pages: mist clears in CSS).
- **iOS-style "liquid glass"** UI across header, menus, cards, buttons, forms, lightbox.
- Quote form works live (saves to a protected log file, see §6 for MySQL).
- Full QA passed: every page, 360–1920px widths, spacing, tap targets, forms, menus, filters, lightbox, FAQ, slider, security.
- Live site verified: 30/30 pages 200, 162/162 assets 200, HTTPS redirect, private files blocked, gzip + 1-year cache + security headers.

## 3. What is LEFT TO DO (priority order)

1. **Finish the MySQL + email setup (in progress, NOT done).**
   - `includes/config.local.php` does **not** exist on the server yet. The user was to create a MySQL DB in Hostinger hPanel
     (Databases → Management) and run the setup script, but it had not completed when this handoff was written.
   - The script is already on the server (outside web root): `~/domains/dear-lawngreen-pigeon-65.hostingersite.com/setup-db.sh`
     (source: `tools/setup-db.sh`). It prompts for DB name / user / password (hidden) / notify email, tests the connection,
     creates the `enquiries` table, and writes `includes/config.local.php` (chmod 600). Run by the user:
     `ssh -t pexdel "bash ~/domains/dear-lawngreen-pigeon-65.hostingersite.com/setup-db.sh"`
   - **Never ask the user to paste the DB password into chat.** Let them type it into that script.
   - After it succeeds: submit a real test enquiry on the live site, confirm the row in MySQL, confirm the notification email
     arrives (ask the user — you cannot read their inbox; `mail()` is available on the server), then **delete the test row**.
     If email does not arrive, switch to authenticated SMTP via Hostinger mailbox settings.
   - Until configured, enquiries are appended to `public_html/storage/enquiries.log` (blocked from web) — none are lost.
     **Check that log for real enquiries before/after enabling MySQL** and tell the user.
2. **Google reviews (optional):** needs a Google Cloud API key (Places API (New)) + the business **Place ID**, put in
   `config.local.php` under `'google' => ['api_key'=>..., 'place_id'=>...]`. Until then the 3 fallback reviews from the old site show.
   They look like placeholders — client should provide real ones.
3. **Client sign-off needed:** stats (500 / 1,200 / 450 / 20 — copied from old site), the 3 testimonials, project tags
   (kept to what is visible in photos), blog articles (copied from staging; their stock photos replaced with our own images).
4. **Confirm Google Map renders on the live Contact page** (it could not render inside the preview pane; frame/URL are correct).
5. **Favicon:** `/favicon.ico` plain URL returned a cached CDN 404 right after deploy; a real file exists at the site root and serves
   with a cache-bust. Should clear by itself — recheck.
6. Optional polish ideas the user hasn't asked for: self-host GSAP/Lenis/fonts instead of CDNs; real DB-backed admin to view enquiries.

## 4. Things the user explicitly asked for / rejected (respect these)

- **Logo:** only the white + gold logo (`D:\AM99\AM99-Windows-and-Door-Footer.png` → `website/assets/img/logo-am99.png`). No other logo.
- Footer must **not** say "branch". The footer's "Part of AM99 Group of Companies…" line was **removed** at the user's request.
- **Removed on request** (do not re-add): giant "AM99" outline text in hero/footer and the outline word behind every inner-page banner,
  the custom gold cursor ring, the scroll-"bend" effect on the header (tried SVG filter → stair-steps, tried vector path → abandoned;
  header is the plain rounded glass capsule), sliding-door loader (replaced by misted glass).
- About page still mentions "AM99 Group" in 2 places (story paragraph from the content doc + a "Part of AM99 Group" card in the
  leadership section). User was offered removal of these and has **not** answered — ask before changing.
- Mobile menu mirrors the client's screenshot: grouped service cards (Windows and Doors / Glass Work / Other Installations).
- "Areas" section intentionally skipped.
- Header "Get a Quote" button: realistic brass-pill style (user rejected the first plastic 3D version).
- Heavy animation is fine but must be smooth; lazy-load images; keep it fast. Design should look modern and premium.
- Services mega-menu must be well blurred (text behind must not show through) — already fixed; don't break it.
- Project hover-photo must never stick on screen (fixed: pointer position checked on scroll/move/leave).

## 5. Project layout

```
D:\AM99\
  HANDOFF.md, CLAUDE.md          ← this file + pointer
  AM99-website-upload-v2.zip     ← latest deployable build (see §8 for how to rebuild). AM99-website-upload.zip = OLD, ignore.
  AM99-Website-Images\           ← client media pack (webp + Image_Placement.csv with alt text) + a 2.6 MB entrance-door MP4
  Client\                        ← client's raw photos
  tools\                         ← build-content.php, prep-inner-images.php, qa-crawl.php, setup-db.sh, am99-web-content.md
  .claude\launch.json            ← preview server config "am99-php" (php -S 127.0.0.1:8099 -t website website/index.php)
  website\                       ← THE SITE (source of truth)
    index.php                    ← front controller/router (dev server needs index.php as router arg)
    .htaccess                    ← rewrite to index.php, blocks private dirs, cache/gzip/security headers
    includes\  config.php (settings), config.local.php (server-only, NOT in zip), data.php (menu/services/FAQs/stats/posts/projects),
               content.php (router + content layer), functions.php (img(), icon(), url()...), header.php, footer.php, google_reviews.php
    pages\     home, about, services, category, service, projects, blog, post, contact, faqs, 404, sitemap, robots
    partials\  page-hero, section-head, why, process, faq, service-card, post-card, explore, cta-band
    sections\home\  hero, about, ticker, services, why, process, stats, projects, reviews, faq, insights, contact
                    (contact.php is the reusable quote section used on every page)
    content\   pages.json (parsed from the doc), media.json (image sizes + alt text), posts\*.html (blog bodies)
    api\contact.php   ← form handler (CSRF, honeypot, validation, MySQL, log fallback, optional email)
    database\schema.sql, storage\ (log, google cache; web-blocked)
    assets\css\app.css (BUILT), assets\js\main.js (all motion/interactions), assets\img (webp + "-sm" 720w variants, logo, favicons), assets\video
    src\input.css (Tailwind source + all custom CSS), tailwind.config.js, package.json
```

Every folder with internal files has its own `.htaccess` deny, and every internal PHP file starts with
`defined("ROOT_PATH") or exit;` (belt and braces — the PHP dev server ignores .htaccess, Apache/LiteSpeed honours it).

## 6. Hosting & deployment (IMPORTANT — read the warning)

- **SSH:** saved alias **`pexdel`** in `C:\Users\itsal\.ssh\config` → host 147.93.23.47, port 65002, user `u705161774`, key auth
  (`~/.ssh/hostinger_pexdel`). Use `ssh -o BatchMode=yes pexdel '...'` and `scp`. No rsync on this machine. `unzip` exists on the server.
- ⚠️ **That Hostinger account hosts ~50 unrelated client domains.** `~/public_html` is a **symlink to a different site (organicrankers.com)**.
  **Only ever write inside** `~/domains/dear-lawngreen-pigeon-65.hostingersite.com/public_html`. Never touch other domain folders,
  never read other sites' configs. Backups live in `~/domains/dear-lawngreen-pigeon-65.hostingersite.com/_backup/` (outside web root:
  original Hostinger `default.php` + the deployed zip).
- Web server is LiteSpeed behind Hostinger's CDN (`hcdn`); `.htaccess` is honoured. Server PHP 8.5, has mbstring, pdo_mysql, mysqli, curl.
- **Redeploy procedure** (what was done):
  1. `cd D:\AM99\website && npm run build` (rebuilds `assets/css/app.css`).
  2. Build zip (PowerShell, forward-slash paths via tar so Linux unzips cleanly): copy `website` to a staging folder with
     `robocopy /E /XD node_modules src .claude /XF package.json package-lock.json tailwind.config.js .gitignore config.local.php enquiries.log google-reviews.json`,
     then `tar.exe -a -c -f D:\AM99\AM99-website-upload-v2.zip *` from inside the staging folder.
  3. `scp D:\AM99\AM99-website-upload-v2.zip pexdel:domains/dear-lawngreen-pigeon-65.hostingersite.com/_deploy.zip`
  4. `ssh pexdel` → `unzip -oq _deploy.zip -d public_html`, then chmod dirs 755 / files 644 (`storage` 755).
     `config.local.php` is excluded from the zip so redeploys never overwrite it. `favicon.ico` was uploaded separately (exists on server).
  5. Verify: `php tools/qa-crawl.php https://dear-lawngreen-pigeon-65.hostingersite.com` (slow remotely — it also takes long; parallel curl
     of the sitemap URLs + `/assets/*` is faster) and do a visual check.
- If the user later moves to their own domain: set `'base_url'` only if in a subfolder; the sitemap/robots use the request host automatically.

## 7. Local development & testing

- Preview server: tool `preview_start` with name `am99-php` → http://localhost:8099 (needs `index.php` router arg — already in launch.json).
- Rebuild CSS after changing classes/CSS: `cd website && npm run build` (Tailwind CLI; `npm run dev` watches).
- Windows PHP is `C:\xampp\php\php.exe` (PHP 8.2.12 local). **Git Bash `/tmp` is not visible to Windows PHP** — use real Windows-style paths.
- The Browser pane **pauses animation frames/timers when hidden**, so screenshots can show mid-animation or stale frames.
  To inspect a finished state, force reveals in JS:
  `document.querySelectorAll('[data-reveal],.split-line>span,[data-hero-fade]').forEach(e=>{e.style.opacity=1;e.style.transform='none'})`
  and hide `#loader`. Don't mistake that throttling for a bug (several false alarms happened).
- `sessionStorage.clear()` + reload to see the first-visit loader again (`am99-intro` flag).
- **QA tools:** `php tools/qa-crawl.php http://127.0.0.1:8099` (links/assets/anchors/titles/H1/alt/dupes). Responsive audit was done with an
  in-browser iframe script at widths 360/390/430/440/768/1024/1440/1920 (checks real overflow ignoring intentionally clipped areas,
  clipped text, tap targets). Note `html{overflow-x:clip}` hides page-level `scrollWidth` — measure element rects instead.
- A safety check blocks some `rm`/delete-style shell commands; use simple explicit paths (`rm -f /exact/path`) and avoid fancy compound ones.

## 8. Content pipeline

- Edit copy for the 16 service pages / categories / services / about in the Google Doc → export as Markdown to `tools/am99-web-content.md`
  → `php tools/build-content.php` (writes `website/content/pages.json`).
- Images: `php tools/prep-inner-images.php` copies/optimises from `AM99-Website-Images` into `website/assets/img` (+`-sm.webp`) and writes
  `content/media.json` (dimensions + alt text from the client's `Image_Placement.csv`).
- Menu, home copy, FAQs, stats, projects, blog post list, "related services": `website/includes/data.php`.
- Blog article bodies: `website/content/posts/{slug}.html`.
- The doc's "Windows and Doors" section is actually uPVC copy; the Windows & Doors **category page** therefore uses the Services-page
  section copy (same as staging does). Don't "fix" this without asking.
- Project filter shows only categories that have client photos (All / Windows and Doors / Glass Work). Staging's other filters used stock photos — intentionally not copied.

## 9. Design system (so new work matches)

- **Colours:** ink `#14181C` (dark), paper `#F2EFEA` / paper-2 `#E9E4DC`, gold `#D6B15B` (logo gold; 600 `#B8913C`, 700 `#94732B`), slate dusk tones.
- **Fonts:** Geist (body/headings, weights 300–600), Geist Mono (labels, uppercase, wide tracking) via Google Fonts.
- **Glass classes (src/input.css):** `.liquid` (on photos/dark), `.liquid-deep` (menus/panels), `.liquid-light` (on paper), `.liquid-chip`, `.glass-pill`, `.glass-sheen`.
  Buttons: `.btn` + `.btn-gold|.btn-ink|.btn-ghost-light|.btn-ghost-dark|.btn-3d`.
- **Dark sections are inset rounded panels** (`mx-2 my-2 rounded-[1.75rem] md:mx-4 md:my-4 md:rounded-[2.5rem]`) so gaps match side margins.
  Don't stack two same-coloured full-bleed sections (creates a huge empty band) — alternate paper / paper-2.
- **Motion:** content is hidden for reveal only when JS+GSAP are present (`html.anim-ready`), so it degrades gracefully. Reveal via
  `data-reveal`, `data-split` (word mask), `data-clip`, `data-parallax`, `data-fill`, `data-count`. Respect `prefers-reduced-motion`.
- Arch ("window") image frames: `.arch` + `.arch-line`. Avoid any `grid` without explicit columns overflowing: base rule
  `.grid{grid-template-columns:minmax(0,1fr)}` prevents long nowrap labels from widening the page on phones. Keep `.btn` labels short.

## 10. Known gotchas learned the hard way

- A CSS `filter` on an element makes it a "backdrop root": child `backdrop-filter` stops seeing the page. That is why the header uses a separate
  `.hdr-glass` blur layer and why SVG-filter effects on the header were abandoned.
- `feDisplacementMap` moves whole pixels → stair-stepped edges at DPR 1. Don't use it for subtle smooth bends.
- GSAP overrides CSS `transform`; for elements centred with transforms use the separate `translate:` property.
- Form redirect target `return` is validated (`^/[A-Za-z0-9/_-]*$`, no `//`) to avoid open redirects.
- The PHP built-in server ignores `.htaccess`, so "private" folders look reachable locally — on Hostinger they are blocked (verified 404/403).

## 11. First steps for the next session

1. Read this file; then `ssh -o BatchMode=yes pexdel 'ls -A ~/domains/dear-lawngreen-pigeon-65.hostingersite.com/public_html/includes'`
   — if `config.local.php` is listed, the DB setup finished; otherwise continue §3 item 1.
2. Check `storage/enquiries.log` on the server for any real enquiries captured meanwhile.
3. Ask the user which of §3 they want next. Keep replies plain-language; the user is a developer/agency owner who prefers short, concrete updates.
