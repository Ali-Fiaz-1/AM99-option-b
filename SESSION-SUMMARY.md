# AM99 Option B — What We Did (session summary)

Written for a new Claude session / account. Read this first, then `README-FIRST.md` (the original brief) and `OPTION-B-HANDOFF.md` (full technical detail).

## 1. The project in one paragraph

AM99 Windows & Doors (Lahore) already has a finished website, **Option A**, in `D:\AM99`. The client asked for a second option that copies the **layout and feel of https://fluid.glass/** but is clearly AM99's own (own copy, photos, logo, fonts), with animations that stay **light** so it runs on normal PCs. That is **Option B**, built in `D:\AM99-01\website`.

## 2. Which folder / link is which (this was confusing — read carefully)

| Name | Folder | Live link | Notes |
|---|---|---|---|
| **Option A** (original, finalized by the client) | `D:\AM99` | https://dear-lawngreen-pigeon-65.hostingersite.com/ | **Never modify.** |
| **Option B** (new fluid-glass style, built by us) | `D:\AM99-01\website` | https://adaptive-antiquewhite-woodpecker-85.hostingersite.com/ | Deployed 2026-11-27. |

The user's team chat had these two labels **swapped** (Option A given as `adaptive-…`, Option B as `dear-lawngreen-…`). A teammate (Isha Ahmed) replied "Complete the 1st one … asap". It was **not confirmed** which site "the 1st one" means or what is missing. Ask the user before touching either site.

Rules from `CLAUDE.md`: work only in `D:\AM99-01\website`; never modify `D:\AM99`; never deploy over the `dear-lawngreen-pigeon-65` site; the Hostinger account (SSH alias `pexdel`) holds ~50 unrelated sites, so write only into the exact folder the user names; never ask the user to paste passwords in chat.

## 3. What was done (all complete)

**Phase 1 — foundation + homepage**
- New design system: AM99 gold, Hanken Grotesk + JetBrains Mono, square buttons, arch-topped "window" image masks, window-frame hairlines, gold corner ticks, numbered ◆ labels.
- New navigation: top bar (logo centre, live open/closed status, Get a Quote) + **floating pill bottom-centre** (Day/Dusk toggle · Menu · live status) opening a dark **menu card** with all pages and the 3 service groups (16 services); phone gets fold-out service cards.
- New footer (photo + dark card) and a 13-section homepage: hero, about statement, collection tiles, approach/why, 16-service list, visit-our-office, featured projects, stats, Google reviews, FAQs, blog, CTA banner, quote form + map.
- New light `assets/js/main.js` (no GSAP): reveal-on-scroll via IntersectionObserver, count-up, FAQ accordion, review scroller, lazy map, form validation, lightbox, live open/closed status, Day/Dusk, **Lenis smooth scroll ON**.

**Phase 2 — inner pages** (all 30 URLs re-skinned): services overview, 3 category pages, 16 service pages, about, projects (filter + photo viewer + door video), blog + 4 posts, contact, FAQs (search), 404. Leftover Option A styles removed.

**Phase 3 — QA, package, deploy**
- Responsive audit of all 31 URLs at 360/390/430/440/768/1024/1440/1920: clean.
- `tools/qa-crawl.php`: **NO ISSUES** on the working copy and on the extracted zip.
- Security checks passed (private folders blocked, PHP guards, form rejects missing CSRF).
- Google Fonts made non-blocking (LCP ≈ 2 s → ≈ 0.9 s unthrottled).
- Built `D:\AM99-01\AM99-option-b-final.zip` (10.2 MB).
- **Deployed** to the `adaptive-antiquewhite-woodpecker-85` site only (Hostinger's `default.php` backed up in `~/domains/adaptive-antiquewhite-woodpecker-85.hostingersite.com/_backup/`).

**After deploy:** the user asked to **remove the owner's name from the whole site**. Done and live (About page Leadership card and the story sentence). Zip rebuilt afterwards.

## 4. User decisions

- Deploy target: the `adaptive-…` site (named by the user after first choosing "don't deploy yet").
- Hero: photo only (no video). Smooth scroll: Lenis on.
- Owner name: removed everywhere.
- Rejected earlier on Option A (don't bring back): giant outline "AM99" text, "Part of AM99 Group" in the footer, custom cursor, bending header, any logo other than the white/gold one, sticky project hover photo.

## 5. Still open

1. **Which "1st one" does Isha mean, and what is missing?** (see §2) — unanswered.
2. **Server setup on the adaptive site (user does it, no passwords in chat):** create `includes/config.local.php` (DB, Google API key + Place ID, notify email) and run `tools/setup-db.sh` on the server. Until then quote-form enquiries are only saved to `storage/enquiries.log`.
3. **Google reviews:** the 3 cards are placeholders until the API key and Place ID are set.
4. **Stats** (500+, 1,200+, 450+, 20+) are unconfirmed by the client.
5. **"AM99 Group of Companies (Pvt.) Ltd."** still appears on the About page (Part of card + story). Ask whether to remove it.
6. **Lighthouse not run**; the 4× CPU throttle test was unreliable on the dev laptop. Re-run Lighthouse (mobile) on a normal PC; target ≥ 85.
7. The live QA crawl on the adaptive site timed out (slow remote); live pages were spot-checked instead.

## 6. How to run / rebuild / redeploy

- Preview: `am99-01-php` in `.claude/launch.json` → http://localhost:8100 (`C:\xampp\php\php.exe -S 127.0.0.1:8100 -t website website/index.php`).
- After changing classes/CSS: `cd website && npm run build`.
- QA: `php tools/qa-crawl.php http://127.0.0.1:8100`.
- Zip: `robocopy` `website` to a staging folder excluding `node_modules`, `src`, `package*.json`, `tailwind.config.js`, `.claude`, `config.local.php`, logs, `README.md`; then `tar.exe -a -c -f AM99-option-b-final.zip *` from inside it (PowerShell; Git Bash tar cannot read zips).
- Redeploy a single changed file: `scp` it into `~/domains/adaptive-antiquewhite-woodpecker-85.hostingersite.com/public_html/<path>` via `pexdel`, then `chmod 644`.

## 7. Gotchas

- `btn()` variants must be in the Tailwind `safelist` (`tailwind.config.js`) or buttons render unstyled.
- `partials/faq.php` must not use the variable `$S` (service pages use it).
- Tailwind 3 can't `@apply group`.
- Content hides for reveal only after JS adds `html.anim-ready`; force reveals with `document.querySelectorAll('[data-reveal],[data-mask]').forEach(e=>e.classList.add('is-in'))` when screenshotting.
- PHP's built-in server ignores `.htaccess`, so private folders look reachable locally; on Hostinger they return 404.

## 8. Key files

- `README-FIRST.md` — original brief · `OPTION-B-HANDOFF.md` — full technical handoff · this file — short summary
- `AM99-option-b-final.zip` — deployable package · `AM99-base-project.zip` — untouched Option A snapshot
- `website/` — Option B source · `reference-original-project/` — Option A history · `tools/` — content/QA scripts
