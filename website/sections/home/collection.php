<?php defined("ROOT_PATH") or exit; /** @var array $SERVICES */
$tiles = [];
$n = 0;
foreach ($SERVICES as $key => $svc) {
    $tiles[] = [$svc['title'], $svc['url'], 'card-' . $key, count($svc['items']) . ' services', media_alt('card-' . $key) ?: $svc['alt']];
}
$tiles[] = ['Curtain Wall Glazing', 'services/glass-work/curtain-wall-glazing/', 'svc-curtain-wall-glazing-feature', 'Façades', 'Commercial building with a full-height curtain wall glass façade'];
?>
<section class="band bg-paper-2" id="collection">
  <div class="container">
    <?= sec_head('Our Collection', '02 — What we make', 'text-ink/60') ?>

    <div class="mt-12 grid gap-8 md:mt-16 lg:grid-cols-12 lg:items-end">
      <h2 class="stmt lg:col-span-7" data-reveal>Windows, doors and glass — made to measure for every opening.</h2>
      <div class="lg:col-span-4 lg:col-start-9" data-reveal>
        <p class="text-ink/65">From slim aluminium frames and insulated uPVC to laminated, decorative and double-glazed glass — choose a category to see every system we fabricate and install.</p>
        <div class="mt-6"><?= btn('Product Overview', 'services/', 'line') ?></div>
      </div>
    </div>

    <div class="mt-14 grid grid-cols-2 items-start gap-3 md:mt-20 md:gap-5 lg:grid-cols-4" data-stagger>
      <?php foreach ($tiles as $i => [$title, $href, $img, $meta, $alt]): $arch = $i % 2 === 0; ?>
        <a href="<?= e(url($href)) ?>" class="tile group <?= $arch ? 'arch' : 'mt-14 md:mt-24' ?> aspect-[3/4]" data-reveal>
          <?= img($img, $alt, ['class' => 'absolute inset-0', 'sizes' => '(min-width:1024px) 25vw, 50vw']) ?>
          <span class="absolute inset-x-3 bottom-3 z-[1] flex items-end justify-between gap-2 md:inset-x-5 md:bottom-5">
            <span class="min-w-0"><span class="block font-mono text-[0.625rem] uppercase tracking-[0.12em] text-gold">0<?= $i + 1 ?> · <?= e($meta) ?></span>
            <span class="mt-1 block text-[1.0625rem] leading-tight md:text-2xl"><?= e($title) ?></span></span>
            <span class="grid h-9 w-9 shrink-0 place-items-center border border-white/30 transition-colors group-hover:border-gold group-hover:bg-gold group-hover:text-ink"><?= icon('arrow-ur', 'h-4 w-4') ?></span>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
