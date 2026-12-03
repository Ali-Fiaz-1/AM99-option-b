<?php defined("ROOT_PATH") or exit; /** @var array $STATS */ ?>
<section class="on-dark relative bg-ink py-16 text-white md:py-24" id="numbers">
  <div class="container">
    <?= sec_head('In numbers', $stats_idx ?? '07 — Since day one', 'text-white/60') ?>
    <dl class="mt-10 grid grid-cols-2 border-l border-white/10 md:mt-14 lg:grid-cols-4" data-stagger>
      <?php foreach ($STATS as [$num, $suffix, $label]): ?>
        <div class="flex flex-col-reverse justify-between gap-6 border-r border-white/10 px-4 py-2 md:px-7" data-reveal>
          <dt class="font-mono text-label uppercase text-white/55"><?= e($label) ?></dt>
          <dd class="text-[clamp(2.6rem,6vw,5.25rem)] font-light leading-none tracking-tight"><span data-count="<?= (int) $num ?>"><?= number_format($num) ?></span><span class="text-gold"><?= e($suffix) ?></span></dd>
        </div>
      <?php endforeach; ?>
    </dl>
  </div>
</section>
