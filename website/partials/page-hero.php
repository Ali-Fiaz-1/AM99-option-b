<?php defined("ROOT_PATH") or exit;
/**
 * Inner-page banner — full-bleed photo, headline lower-left, hairline row with intro + actions.
 * @var array $hero  title, intro, image, crumbs [[label, url|null]...], eyebrow?, facts? (bool), facts_list?, compact? (bool), cta?, cta_url?
 */
$crumbs  = $hero['crumbs'] ?? [];
$facts   = $hero['facts'] ?? true;
$compact = !empty($hero['compact']);
$HS = $GLOBALS['SITE'];
?>
<section class="relative isolate flex <?= $compact ? 'min-h-[68svh] md:min-h-[600px]' : 'min-h-[86svh] md:min-h-[720px]' ?> flex-col overflow-hidden bg-deep text-white" id="top">
  <div class="absolute inset-0 -z-20 overflow-hidden">
    <div class="hero-zoom h-full w-full"><?= media($hero['image'], ['class' => 'hero-img h-full w-full object-cover', 'eager' => true, 'priority' => true, 'sizes' => '100vw']) ?></div>
  </div>
  <div class="absolute inset-0 -z-10 bg-[linear-gradient(180deg,rgba(11,16,18,.75)_0%,rgba(11,16,18,.25)_32%,rgba(11,16,18,.45)_62%,rgba(11,16,18,.95)_100%)]"></div>
  <div class="hero-shade hero-shade-dusk absolute inset-0 -z-10"></div>
  <div class="pointer-events-none absolute inset-0 -z-10 hidden md:block" aria-hidden="true">
    <div class="container grid h-full grid-cols-4"><span class="border-l border-white/10"></span><span class="border-l border-white/10"></span><span class="border-l border-white/10"></span><span class="border-x border-white/10"></span></div>
  </div>

  <div class="container flex flex-1 flex-col pb-[calc(var(--pill-h)+2.5rem+env(safe-area-inset-bottom))] pt-[calc(92px+env(safe-area-inset-top))] md:pt-[120px]">
    <?php if ($crumbs): ?>
      <nav aria-label="Breadcrumb" data-hero style="--i:0">
        <ol class="flex max-w-full flex-wrap items-center gap-x-2 gap-y-1 border-y border-white/15 py-2.5 font-mono text-[0.625rem] uppercase tracking-[0.12em] text-white/60">
          <?php foreach ($crumbs as $i => [$label, $href]): ?>
            <li class="flex min-w-0 items-center gap-2">
              <?php if ($i): ?><span class="h-[5px] w-[5px] shrink-0 rotate-45 bg-gold" aria-hidden="true"></span><?php endif; ?>
              <?php if ($href !== null): ?><a href="<?= e(url($href)) ?>" class="-my-3.5 inline-block py-3.5 hover:text-white"><?= e($label) ?></a><?php else: ?><span class="truncate text-white" aria-current="page"><?= e($label) ?></span><?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ol>
      </nav>
    <?php endif; ?>

    <div class="mt-auto pt-14">
      <?php if (!empty($hero['eyebrow'])): ?><p class="label text-white/80" data-hero style="--i:1"><?= e($hero['eyebrow']) ?></p><?php endif; ?>
      <h1 class="mt-5 max-w-[20ch] text-[clamp(2.3rem,5.2vw,5rem)] font-light leading-[1.02] tracking-[-0.032em] text-balance" data-hero style="--i:1"><?= e($hero['title']) ?></h1>

      <div class="mt-7 grid gap-7 border-t border-white/15 pt-6 md:mt-9 lg:grid-cols-12 lg:items-end lg:gap-8" data-hero style="--i:2">
        <div class="lg:col-span-7">
          <?php if (!empty($hero['intro'])): ?><p class="max-w-2xl text-base leading-relaxed text-white/75 md:text-lg"><?= e($hero['intro']) ?></p><?php endif; ?>
          <div class="mt-6 grid grid-cols-2 gap-2 sm:flex sm:flex-wrap">
            <?= btn($hero['cta'] ?? 'Free Quote', $hero['cta_url'] ?? '#contact', 'gold', ['class' => 'w-full sm:w-auto']) ?>
            <?= btn('Call Now', $HS['phone_href'], 'line-light', ['icon' => 'phone', 'arrow' => false, 'class' => 'w-full sm:w-auto']) ?>
          </div>
        </div>
        <?php if ($facts): ?>
          <ul class="hidden border-t border-white/15 font-mono text-[0.6875rem] uppercase tracking-[0.1em] text-white/75 lg:col-span-4 lg:col-start-9 lg:block">
            <?php foreach (($hero['facts_list'] ?? ['On-site measurement', 'In-house fabrication', 'Professional installation', 'Residential & commercial']) as $i => $f): ?>
              <li class="flex items-center justify-between gap-3 border-b border-white/15 py-2.5"><span><?= e($f) ?></span><span class="text-gold">0<?= $i + 1 ?></span></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
