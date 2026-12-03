<?php defined("ROOT_PATH") or exit;
/**
 * "Why choose" band — dark, mullion grid cells with gold corner ticks.
 * @var array $why  label?, index?, title, intro?, items [[t, d, icon?]...]
 */
$items = $why['items'];
$cols  = count($items) === 4 ? 'sm:grid-cols-2 lg:grid-cols-4' : 'md:grid-cols-3';
$icons = ['design', 'fabric', 'install', 'support'];
?>
<section class="band on-dark relative isolate overflow-hidden bg-ink text-white">
  <div class="pointer-events-none absolute inset-0 -z-10 hidden md:block" aria-hidden="true">
    <div class="container grid h-full grid-cols-4"><span class="border-l border-white/[.05]"></span><span class="border-l border-white/[.05]"></span><span class="border-l border-white/[.05]"></span><span class="border-x border-white/[.05]"></span></div>
  </div>
  <div class="container">
    <?php $sh = ['label' => $why['label'] ?? 'Why Choose Us', 'index' => $why['index'] ?? '', 'title' => $why['title'], 'intro' => $why['intro'] ?? '', 'dark' => true]; require __DIR__ . '/section-head.php'; ?>
    <ul class="mt-14 grid border-l border-t border-white/10 md:mt-20 <?= $cols ?>" data-stagger>
      <?php foreach ($items as $i => $it): ?>
        <li class="why-cell ticks flex flex-col border-b border-r border-white/10" data-reveal>
          <div class="flex items-start justify-between">
            <span class="grid h-11 w-11 place-items-center border border-gold/40 text-gold"><?= icon($it['icon'] ?? $icons[$i % 4], 'h-5 w-5') ?></span>
            <span class="font-mono text-label text-white/35"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          </div>
          <h3 class="mt-8 text-xl leading-snug"><?= e($it['t']) ?></h3>
          <p class="mt-3 text-[0.9375rem] leading-relaxed text-white/55"><?= e($it['d']) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
