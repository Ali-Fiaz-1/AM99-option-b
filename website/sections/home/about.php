<?php defined("ROOT_PATH") or exit; /** @var array $ABOUT_POINTS */ ?>
<section class="band bg-paper" id="about">
  <div class="container">
    <?= sec_head('About AM99', '01 — Who we are', 'text-ink/60') ?>

    <h2 class="stmt mx-auto mt-14 max-w-5xl text-center md:mt-20" data-reveal>Bringing Quality Glass and Window Solutions to Every Space</h2>
    <p class="lead mx-auto mt-7 max-w-2xl text-center text-ink/65" data-reveal>AM99 provides glass, aluminium, uPVC window and door solutions, and specialised installations for residential and commercial properties in Lahore — turning your requirements into practical, well-finished results.</p>
    <div class="mt-9 flex justify-center" data-reveal><?= btn('Who We Are', 'about-us/', 'ink') ?></div>

    <ul class="mt-16 grid grid-cols-2 border-l border-t border-ink/10 md:mt-24 lg:grid-cols-4" data-stagger>
      <?php foreach ($ABOUT_POINTS as $i => $pt): ?>
        <li class="flex min-h-[7.5rem] flex-col justify-between gap-4 border-b border-r border-ink/10 p-4 md:p-6" data-reveal>
          <span class="font-mono text-label text-gold-700">0<?= $i + 1 ?></span>
          <span class="text-[1.0625rem] leading-snug md:text-xl"><?= e($pt) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
