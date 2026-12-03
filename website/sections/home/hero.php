<?php defined("ROOT_PATH") or exit; /** @var array $SITE @var array|null $GREVIEWS */ ?>
<section class="relative isolate flex min-h-[100svh] flex-col overflow-hidden bg-deep text-white" id="hero">
  <!-- Full-bleed photo (Day / Dusk mood is a CSS filter toggled from the pill) -->
  <div class="absolute inset-0 -z-20 overflow-hidden">
    <picture class="hero-zoom block h-full w-full">
      <source media="(max-width: 767px)" srcset="<?= e(asset('img/hero-1-m.webp')) ?>">
      <img src="<?= e(asset('img/hero-1.webp')) ?>" alt="Contemporary residence with dark-framed windows and glazed doors at dusk" width="1280" height="720" fetchpriority="high" decoding="async" class="hero-img h-full w-full object-cover">
    </picture>
  </div>
  <div class="absolute inset-0 -z-10 bg-[linear-gradient(180deg,rgba(11,16,18,.6)_0%,rgba(11,16,18,.08)_28%,rgba(11,16,18,.3)_58%,rgba(11,16,18,.94)_100%)]"></div>
  <div class="hero-shade hero-shade-dusk absolute inset-0 -z-10"></div>
  <!-- Window-mullion hairlines aligned to the grid -->
  <div class="pointer-events-none absolute inset-0 -z-10 hidden md:block" aria-hidden="true">
    <div class="container grid h-full grid-cols-4"><span class="border-l border-white/10"></span><span class="border-l border-white/10"></span><span class="border-l border-white/10"></span><span class="border-x border-white/10"></span></div>
  </div>

  <div class="container flex flex-1 flex-col justify-end pb-[calc(var(--pill-h)+2.5rem+env(safe-area-inset-bottom))] pt-32 md:pb-[calc(var(--pill-h)+3rem)]">
    <p class="label text-white/80" data-hero style="--i:0">Glass · Windows · Doors — Lahore</p>
    <h1 class="mt-5 max-w-[15ch] text-display font-light text-balance md:mt-7" data-hero style="--i:1">Glass, Windows &amp; Door Solutions in Lahore</h1>

    <div class="mt-7 grid gap-7 border-t border-white/15 pt-6 md:mt-10 md:grid-cols-12 md:items-end md:gap-8 md:pt-8" data-hero style="--i:2">
      <p class="max-w-xl text-[1.0625rem] leading-relaxed text-white/75 md:col-span-6 md:text-lg">Custom glass installations, aluminium and uPVC windows, doors and architectural solutions — designed, fabricated and installed around your space.</p>
      <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap md:col-span-6 md:justify-end">
        <?= btn('Free Quote', 'contact-us/', 'gold', ['class' => 'w-full sm:w-auto', 'aria' => 'Get a free quote']) ?>
        <?= btn('Call Now', $SITE['phone_href'], 'line-light', ['icon' => 'phone', 'arrow' => false, 'class' => 'w-full sm:w-auto']) ?>
      </div>
    </div>

    <div class="mt-8 flex items-center justify-between gap-6 font-mono text-[0.625rem] uppercase tracking-[0.14em] text-white/55 md:mt-10" data-hero style="--i:3">
      <a href="#about" class="flex items-center gap-3 hover:text-white"><span class="scroll-cue" aria-hidden="true"></span>Scroll to explore</a>
      <?php if ($GREVIEWS && $GREVIEWS['count'] > 0): ?>
        <a href="<?= e($GREVIEWS['maps_url']) ?>" target="_blank" rel="noopener" class="flex items-center gap-2 hover:text-white"><?= icon('google', 'h-3.5 w-3.5') ?><?= e(number_format($GREVIEWS['rating'], 1)) ?> · <?= e(number_format($GREVIEWS['count'])) ?> reviews</a>
      <?php else: ?>
        <span class="text-right">20+ years · 500+ projects</span>
      <?php endif; ?>
    </div>
  </div>
</section>
