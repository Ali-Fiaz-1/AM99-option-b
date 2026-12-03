<?php defined("ROOT_PATH") or exit;
/**
 * Four-step process — numbered columns on a hairline, gold diamond markers.
 * @var array $proc  title, intro?, steps [[t, d]...], index?
 */
?>
<section class="band bg-paper" id="approach">
  <div class="container">
    <?php $sh = ['label' => 'How It Works', 'index' => $proc['index'] ?? '', 'title' => $proc['title'], 'intro' => $proc['intro'] ?? '']; require __DIR__ . '/section-head.php'; ?>
    <ol class="mt-14 grid gap-0 md:mt-20 md:grid-cols-2 lg:grid-cols-4 lg:gap-6" data-stagger>
      <?php foreach ($proc['steps'] as $i => $st): ?>
        <li class="relative border-t border-ink/15 py-7 lg:pt-10" data-reveal>
          <span class="absolute -top-[4px] left-0 h-[7px] w-[7px] rotate-45 bg-gold" aria-hidden="true"></span>
          <span class="font-mono text-label text-gold-700">Step <?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <h3 class="mt-4 text-h3 font-light"><?= e($st['t']) ?></h3>
          <p class="mt-3 max-w-sm text-[0.9375rem] leading-relaxed text-ink/65"><?= e($st['d']) ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
