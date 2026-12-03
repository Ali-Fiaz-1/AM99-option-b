/* AM99 Windows & Doors — Option B. Light, dependency-free (Lenis optional). */
(() => {
  'use strict';
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));
  const root = document.documentElement;
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = matchMedia('(hover: hover) and (pointer: fine)').matches;

  /* ---------- Smooth scroll (Lenis — light, optional) ---------- */
  let lenis = null;
  if (window.Lenis && !reduce) {
    lenis = new window.Lenis({ duration: 1.05, easing: (t) => 1 - Math.pow(1 - t, 3.2), smoothWheel: true });
    const raf = (t) => { lenis.raf(t); requestAnimationFrame(raf); };
    requestAnimationFrame(raf);
  }
  const scrollTo = (target) => {
    if (lenis) lenis.scrollTo(target, { offset: 0 });
    else (typeof target === 'number' ? window.scrollTo({ top: target, behavior: reduce ? 'auto' : 'smooth' }) : target.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth' }));
  };

  /* ---------- Menu card (pill) ---------- */
  const menu = $('#menu');
  const toggle = $('[data-menu-toggle]');
  const label = $('[data-menu-label]');
  let lastFocus = null;
  const setMenu = (open) => {
    root.classList.toggle('menu-open', open);
    toggle?.setAttribute('aria-expanded', String(open));
    if (label) label.textContent = open ? 'Close' : 'Menu';
    if (open) {
      lastFocus = document.activeElement;
      lenis?.stop();
      setTimeout(() => $('.menu-link', menu)?.focus({ preventScroll: true }), 60);
    } else {
      lenis?.start();
      if (location.hash === '#menu') history.replaceState(null, '', location.pathname + location.search);
      lastFocus?.focus?.({ preventScroll: true });
    }
  };
  if (menu && toggle) {
    toggle.addEventListener('click', (e) => { e.preventDefault(); setMenu(!root.classList.contains('menu-open')); });
    $$('[data-menu-close]').forEach((el) => el.addEventListener('click', (e) => { e.preventDefault(); setMenu(false); }));
    document.addEventListener('keydown', (e) => {
      if (!root.classList.contains('menu-open')) return;
      if (e.key === 'Escape') setMenu(false);
      if (e.key === 'Tab') { // keep focus inside the card + pill
        const f = $$('a[href],button,summary', menu).concat(toggle).filter((x) => x.offsetParent !== null);
        const first = f[0], last = f[f.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });
    if (location.hash === '#menu') setMenu(true);
  }

  /* ---------- In-page anchors ---------- */
  $$('a[href^="#"]').forEach((a) => {
    const id = a.getAttribute('href');
    if (id.length < 2 || id === '#menu' || id === '#main') return;
    a.addEventListener('click', (e) => {
      const t = $(id);
      if (!t) return;
      e.preventDefault();
      if (root.classList.contains('menu-open')) setMenu(false);
      scrollTo(t);
    });
  });

  /* ---------- Live "Open now / Closed" from Lahore hours (Mon–Sat 9–18) ---------- */
  const statusEls = $$('[data-status]');
  if (statusEls.length) {
    const update = () => {
      let day, hour;
      try {
        const parts = new Intl.DateTimeFormat('en-GB', { timeZone: 'Asia/Karachi', weekday: 'short', hour: 'numeric', minute: 'numeric', hour12: false }).formatToParts(new Date());
        const get = (t) => parts.find((p) => p.type === t)?.value;
        day = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].indexOf(get('weekday'));
        hour = (+get('hour') % 24) + (+get('minute')) / 60;
      } catch (_) { return; }
      const open = day >= 1 && day <= 6 && hour >= 9 && hour < 18;
      let text = 'Open now';
      if (!open) {
        const opensToday = day >= 1 && day <= 6 && hour < 9;
        text = opensToday ? 'Opens 9 AM' : (day === 6 || day === 0 ? 'Opens Mon 9 AM' : 'Opens 9 AM');
        if (day === 6 && hour >= 18) text = 'Opens Mon 9 AM';
      }
      statusEls.forEach((el) => {
        const dot = $('[data-status-dot]', el); const t = $('[data-status-text]', el);
        dot?.classList.toggle('is-open', open); dot?.classList.toggle('is-closed', !open);
        if (t) t.textContent = text;
      });
    };
    update(); setInterval(update, 60000);
  }

  /* ---------- Day / Dusk mood (CSS filter on hero photos) ---------- */
  $$('[data-mood-toggle]').forEach((b) => {
    const sync = () => b.setAttribute('aria-pressed', String(root.dataset.mood === 'dusk'));
    sync();
    b.addEventListener('click', () => {
      const next = root.dataset.mood === 'dusk' ? 'day' : 'dusk';
      root.dataset.mood = next;
      try { localStorage.setItem('am99-mood', next); } catch (_) { /* private mode */ }
      sync();
    });
  });

  /* ---------- Reveal on scroll (IntersectionObserver; content stays visible without JS) ---------- */
  if ('IntersectionObserver' in window && !reduce) {
    $$('[data-stagger]').forEach((p) => $$(':scope > [data-reveal], :scope > [data-mask]', p).forEach((el, i) => el.style.setProperty('--i', i % 6)));
    const io = new IntersectionObserver((entries) => entries.forEach((en) => {
      if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
    }), { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    root.classList.add('anim-ready');
    $$('[data-reveal],[data-mask]').forEach((el) => io.observe(el));
    // Anything already on screen (or skipped by a fast jump) never stays hidden
    addEventListener('load', () => setTimeout(() => $$('[data-reveal]:not(.is-in),[data-mask]:not(.is-in)').forEach((el) => {
      const r = el.getBoundingClientRect(); if (r.top < innerHeight && r.bottom > 0) el.classList.add('is-in');
    }), 400));
  }

  /* ---------- Count-up stats ---------- */
  const counters = $$('[data-count]');
  if (counters.length && 'IntersectionObserver' in window && !reduce) {
    const fmt = new Intl.NumberFormat('en-US');
    const io = new IntersectionObserver((entries) => entries.forEach((en) => {
      if (!en.isIntersecting) return;
      io.unobserve(en.target);
      const el = en.target; const end = +el.dataset.count; const t0 = performance.now(); const dur = 1400;
      const tick = (t) => { const p = Math.min(1, (t - t0) / dur); el.textContent = fmt.format(Math.round(end * (1 - Math.pow(1 - p, 3)))); if (p < 1) requestAnimationFrame(tick); };
      el.textContent = '0'; requestAnimationFrame(tick);
    }), { threshold: 0.6 });
    counters.forEach((c) => io.observe(c));
  }

  /* ---------- Projects: hovered row shows its photo in the in-flow frame (never fixed / never sticks) ---------- */
  const plist = $('[data-proj-list]');
  const frame = $('[data-proj-frame]');
  if (plist && frame) {
    const imgs = $$('[data-frame]', frame);
    const nameEl = $('[data-frame-name]');
    const rows = $$('[data-proj]', plist);
    const show = (i) => {
      imgs.forEach((im) => im.classList.toggle('is-on', im.dataset.frame === String(i)));
      rows.forEach((r) => r.classList.toggle('is-active', r.dataset.proj === String(i)));
      if (nameEl) nameEl.textContent = $('.proj-name', rows[i])?.textContent || '';
    };
    rows.forEach((r) => { r.addEventListener('mouseenter', () => show(r.dataset.proj)); r.addEventListener('focus', () => show(r.dataset.proj)); });
    plist.addEventListener('mouseleave', () => rows.forEach((r) => r.classList.remove('is-active')));
    // Preload the frame images once the section is near so hover swaps are instant
    if (finePointer) new IntersectionObserver(([en], o) => { if (en.isIntersecting) { imgs.forEach((im) => { im.loading = 'eager'; }); o.disconnect(); } }, { rootMargin: '600px 0px' }).observe(frame);
  }

  /* ---------- Reviews (native scroll-snap + arrow buttons) ---------- */
  const track = $('[data-rev-track]');
  if (track) {
    const step = () => (track.firstElementChild?.getBoundingClientRect().width || 300) + 20;
    $('[data-rev-next]')?.addEventListener('click', () => {
      const max = track.scrollWidth - track.clientWidth - 4;
      track.scrollTo({ left: track.scrollLeft >= max ? 0 : track.scrollLeft + step(), behavior: 'smooth' });
    });
    $('[data-rev-prev]')?.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
  }

  /* ---------- FAQ accordion (CSS grid-rows transition) ---------- */
  $$('[data-faq]').forEach((wrap) => {
    const items = $$('.faq-item', wrap);
    const set = (item, open) => { item.classList.toggle('is-open', open); $('.faq-btn', item).setAttribute('aria-expanded', String(open)); };
    items.forEach((item) => $('.faq-btn', item).addEventListener('click', () => {
      const willOpen = !item.classList.contains('is-open');
      items.forEach((o) => { if (o !== item) set(o, false); });
      set(item, willOpen);
    }));
  });
  const faqSearch = $('[data-faq-search]');
  if (faqSearch) {
    const empty = $('[data-faq-empty]');
    faqSearch.addEventListener('input', () => {
      const q = faqSearch.value.trim().toLowerCase();
      let any = false;
      $$('.faq-item').forEach((it) => { const on = !q || it.textContent.toLowerCase().includes(q); it.style.display = on ? '' : 'none'; if (on) any = true; });
      $$('[data-faq-group]').forEach((g) => { g.style.display = q ? 'none' : ''; });
      empty?.classList.toggle('hidden', any);
    });
  }

  /* ---------- Lazy map + lazy autoplay video ---------- */
  $$('[data-map]').forEach((box) => {
    new IntersectionObserver(([en], obs) => {
      if (!en.isIntersecting) return;
      obs.disconnect();
      const f = document.createElement('iframe');
      f.src = box.dataset.map; f.title = box.dataset.mapTitle || 'Map'; f.loading = 'lazy';
      f.referrerPolicy = 'no-referrer-when-downgrade'; f.allowFullscreen = true;
      f.className = 'h-full w-full border-0 ' + (box.hasAttribute('data-map-light') ? 'grayscale-[.35]' : 'grayscale-[.85] invert-[.9] hue-rotate-180 contrast-[.9]');
      box.innerHTML = ''; box.appendChild(f);
    }, { rootMargin: '400px 0px' }).observe(box);
  });
  $$('[data-autoplay-video]').forEach((video) => {
    let loaded = false;
    new IntersectionObserver(([en]) => {
      if (en.isIntersecting) {
        if (!loaded) { $$('source[data-src]', video).forEach((s) => { s.src = s.dataset.src; }); video.load(); loaded = true; }
        if (!reduce) video.play().catch(() => {});
      } else if (loaded) video.pause();
    }, { rootMargin: '200px 0px', threshold: 0.1 }).observe(video);
  });

  /* ---------- Contact form (CSRF + honeypot handled server-side) ---------- */
  $$('select').forEach((s) => { const sync = () => s.classList.toggle('has-value', !!s.value); s.addEventListener('change', sync); sync(); });
  $$('[data-contact-form]').forEach((form) => {
    const status = $('[data-form-status]', form);
    const btnText = $('[data-submit-text]', form);
    const btn = $('[data-submit]', form);
    const showStatus = (msg, ok) => {
      status.textContent = msg;
      status.className = 'mt-6 border px-4 py-3 text-sm ' + (ok ? 'border-gold/40 bg-gold/10 text-gold-300' : 'border-red-400/40 bg-red-400/10 text-red-200');
    };
    const rules = {
      name: (v) => v.trim().length >= 2,
      phone: (v) => /^[+\d][\d\s\-()]{6,}$/.test(v.trim()),
      email: (v) => v.trim() === '' || /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()),
    };
    const validate = () => {
      let ok = true;
      Object.entries(rules).forEach(([name, fn]) => {
        const input = form.elements[name]; const valid = fn(input.value);
        input.closest('.field').classList.toggle('is-invalid', !valid);
        input.setAttribute('aria-invalid', String(!valid));
        if (!valid && ok) { input.focus(); ok = false; }
      });
      return ok;
    };
    form.addEventListener('input', (e) => e.target.closest('.field')?.classList.remove('is-invalid'));
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (!validate()) return;
      btn.disabled = true;
      const original = btnText.textContent;
      btnText.textContent = 'Sending…';
      try {
        const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
        const data = await res.json().catch(() => ({}));
        if (res.ok && data.ok) { showStatus(data.message || 'Thank you — your request has been received.', true); form.reset(); $('select', form).forEach((s) => s.classList.toggle('has-value', !!s.value)); }
        else showStatus(data.message || 'Sorry, something went wrong. Please call us instead.', false);
      } catch (_) { showStatus('Network error — please try again or call us.', false); }
      finally { btn.disabled = false; btnText.textContent = original; }
    });
  });

  /* ---------- Floating actions ---------- */
  const fabs = $$('[data-fab]');
  if (fabs.length) {
    let on = null;
    const check = () => { const s = scrollY > innerHeight * 0.6 && scrollY + innerHeight < document.documentElement.scrollHeight - 160; if (s !== on) { on = s; fabs.forEach((f) => f.classList.toggle('is-on', s)); } };
    addEventListener('scroll', check, { passive: true }); check();
    $('[data-to-top]')?.addEventListener('click', () => scrollTo(0));
  }

  /* ---------- Inner pages: filters, copy link, reading progress ---------- */
  const filterBy = (buttons, attr, items, split) => buttons.forEach((b) => b.addEventListener('click', () => {
    buttons.forEach((x) => { x.classList.toggle('is-active', x === b); x.setAttribute('aria-selected', String(x === b)); });
    const f = b.getAttribute(attr);
    $$(items).forEach((c) => { const cats = (c.dataset.cats || c.dataset.postCats || '').split(split); c.classList.toggle('is-hidden', !(f === 'all' || cats.includes(f))); });
    lenis?.resize();
  }));
  filterBy($$('[data-filter]'), 'data-filter', '.proj-card', ' ');
  filterBy($$('[data-post-filter]'), 'data-post-filter', '[data-post-cats]', '|');

  $$('[data-copy-link]').forEach((b) => b.addEventListener('click', async () => {
    try { await navigator.clipboard.writeText(b.dataset.copyLink); b.classList.add('!bg-gold'); setTimeout(() => b.classList.remove('!bg-gold'), 1200); } catch (_) { /* no clipboard */ }
  }));

  const rp = $('[data-read-progress]');
  const art = $('.prose-am');
  if (rp && art) {
    const upd = () => { const r = art.getBoundingClientRect(); const p = Math.min(1, Math.max(0, (innerHeight * 0.3 - r.top) / (r.height - innerHeight * 0.4))); rp.style.transform = `scaleX(${p})`; };
    addEventListener('scroll', upd, { passive: true }); upd();
  }

  /* ---------- Lightbox (images grouped by data-lightbox, or a single video) ---------- */
  const lbLinks = $$('[data-lightbox]');
  const videoBtns = $$('[data-video-open]');
  if (lbLinks.length || videoBtns.length) {
    const lb = document.createElement('div');
    lb.className = 'lb';
    lb.setAttribute('role', 'dialog'); lb.setAttribute('aria-modal', 'true'); lb.setAttribute('aria-label', 'Image viewer');
    lb.innerHTML = '<div class="lb-stage" data-lb-stage></div>'
      + '<button type="button" class="lb-close grid h-12 w-12 place-items-center" aria-label="Close"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M6 6l12 12M18 6 6 18"/></svg></button>'
      + '<div class="lb-bar"><button type="button" class="grid h-11 w-11 place-items-center hover:bg-white/10" data-lb-prev aria-label="Previous">←</button>'
      + '<span class="min-w-0 truncate px-3 text-sm" data-lb-cap></span><span class="shrink-0 font-mono text-[0.625rem] uppercase tracking-[0.12em] text-white/60" data-lb-count></span>'
      + '<button type="button" class="grid h-11 w-11 place-items-center hover:bg-white/10" data-lb-next aria-label="Next">→</button></div>';
    document.body.appendChild(lb);
    const stage = $('[data-lb-stage]', lb); const cap = $('[data-lb-cap]', lb); const count = $('[data-lb-count]', lb);
    let items = []; let idx = 0; let back = null;
    const render = () => {
      const it = items[idx];
      stage.innerHTML = '';
      if (it.video) {
        const v = document.createElement('video');
        v.src = it.video; v.poster = it.poster || ''; v.controls = true; v.playsInline = true; v.preload = 'metadata';
        stage.appendChild(v);
      } else {
        const im = new Image(); im.src = it.src; im.alt = it.cap || ''; im.decoding = 'async'; stage.appendChild(im);
      }
      cap.textContent = it.cap || '';
      count.textContent = items.length > 1 ? `${idx + 1} / ${items.length}` : '';
      $$('[data-lb-prev],[data-lb-next]', lb).forEach((b) => { b.style.visibility = items.length > 1 ? 'visible' : 'hidden'; });
    };
    const open = (list, i) => { items = list; idx = Math.max(0, i); back = document.activeElement; render(); lb.classList.add('is-open'); lenis?.stop(); document.body.style.overflow = 'hidden'; setTimeout(() => $('.lb-close', lb).focus(), 50); };
    const close = () => { lb.classList.remove('is-open'); lenis?.start(); document.body.style.overflow = ''; setTimeout(() => { stage.innerHTML = ''; }, 400); back?.focus?.(); };
    const step = (d) => { idx = (idx + d + items.length) % items.length; render(); };
    lbLinks.forEach((a) => a.addEventListener('click', (e) => {
      e.preventDefault(); e.stopPropagation();
      const group = $$(`[data-lightbox="${a.dataset.lightbox}"]`);
      open(group.map((g) => ({ src: g.href, cap: g.dataset.caption })), group.indexOf(a));
    }));
    videoBtns.forEach((b) => b.addEventListener('click', () => open([{ video: b.dataset.videoOpen, poster: b.dataset.videoPoster, cap: b.dataset.videoCap || 'Commercial Glass Entrance — door operation' }], 0)));
    $('.lb-close', lb).addEventListener('click', close);
    $('[data-lb-prev]', lb).addEventListener('click', () => step(-1));
    $('[data-lb-next]', lb).addEventListener('click', () => step(1));
    lb.addEventListener('click', (e) => { if (e.target === lb || e.target === stage) close(); });
    document.addEventListener('keydown', (e) => {
      if (!lb.classList.contains('is-open')) return;
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowLeft') step(-1);
      if (e.key === 'ArrowRight') step(1);
    });
    let sx = null;
    lb.addEventListener('touchstart', (e) => { sx = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', (e) => { if (sx === null) return; const dx = e.changedTouches[0].clientX - sx; if (Math.abs(dx) > 50 && items.length > 1) step(dx < 0 ? 1 : -1); sx = null; });
  }
})();
