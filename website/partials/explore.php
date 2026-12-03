<?php defined("ROOT_PATH") or exit;
/**
 * "Explore what we offer" — the three service categories as staggered tiles (arch / square / arch).
 * @var array $explore  title?, label?, bg?
 */
$blurbs = [
    'windows-and-doors' => 'Customised UPVC and aluminium windows and doors, including thermal break systems and main entrance doors.',
    'glass-work' => 'Double glazed, laminated, decorative and mirror glass, stained glass panels and curtain wall glazing.',
    'other-installations' => 'Conservatories, skylights, office partitions, railings, shower cabins and construction services.',
];
?>
<section class="band <?= e($explore['bg'] ?? 'bg-paper-2') ?>">
  <div class="container">
    <?php $sh = ['label' => $explore['label'] ?? 'What We Install', 'title' => $explore['title'] ?? 'Explore Our Services', 'intro' => 'Everything is measured on site, fabricated to size and installed by our own team.']; require __DIR__ . '/section-head.php'; ?>
    <div class="mt-14 grid items-start gap-x-5 gap-y-10 md:mt-20 md:grid-cols-3" data-stagger>
      <?php $n = 0; foreach ($GLOBALS['SERVICES'] as $key => $svc): $n++; ?>
        <a href="<?= e(url($svc['url'])) ?>" class="group block <?= $n === 2 ? 'md:mt-24' : '' ?>" data-reveal>
          <span class="tile <?= $n === 2 ? '' : 'arch' ?> block aspect-[4/5]">
            <?= media('card-' . $key, ['class' => 'absolute inset-0', 'sizes' => '(min-width:768px) 33vw, 100vw']) ?>
            <span class="absolute inset-x-4 bottom-4 z-[1] flex items-end justify-between gap-3">
              <span class="font-mono text-[0.625rem] uppercase tracking-[0.12em] text-gold">0<?= $n ?> · <?= count($svc['items']) ?> services</span>
              <span class="grid h-9 w-9 shrink-0 place-items-center border border-white/30 transition-colors group-hover:border-gold group-hover:bg-gold group-hover:text-ink"><?= icon('arrow-ur', 'h-4 w-4') ?></span>
            </span>
          </span>
          <h3 class="mt-5 text-h3 font-light transition-colors group-hover:text-gold-700"><?= e($svc['title']) ?></h3>
          <p class="mt-2 text-[0.9375rem] text-ink/65"><?= e($blurbs[$key]) ?></p>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
