<?php defined("ROOT_PATH") or exit; /** @var array $PROJECTS */ ?>
<section class="band bg-paper-2" id="projects">
  <div class="container">
    <?= sec_head('Featured Projects', '06 — Selected work', 'text-ink/60') ?>

    <div class="mt-12 grid gap-8 md:mt-16 lg:grid-cols-12 lg:items-end">
      <h2 class="stmt lg:col-span-7" data-reveal>Recent window &amp; door installations across Lahore.</h2>
      <div class="lg:col-span-4 lg:col-start-9" data-reveal>
        <p class="text-ink/65">Every frame is measured on site and fabricated to size — from single windows to full façades for homes, offices and commercial buildings.</p>
        <div class="mt-6"><?= btn('View Projects', 'projects/', 'line') ?></div>
      </div>
    </div>

    <div class="mt-14 grid gap-10 md:mt-20 lg:grid-cols-12">
      <!-- Rows: dim until hovered; the hovered row's photo shows in the fixed frame beside the list -->
      <div class="proj-list lg:col-span-7" data-proj-list>
        <?php foreach ($PROJECTS as $i => [$name, $img, $type, $tags, $alt]): ?>
          <a href="<?= e(url('projects/')) ?>" class="proj-row group" data-proj="<?= $i ?>" data-reveal>
            <span class="col-span-3 overflow-hidden lg:hidden"><?= img($img, $alt, ['class' => 'aspect-[16/10] w-full object-cover', 'sizes' => '(min-width:768px) 90vw, 100vw']) ?></span>
            <span class="self-start pt-2 font-mono text-label text-ink/45">0<?= $i + 1 ?></span>
            <span class="min-w-0">
              <span class="proj-name block text-[clamp(1.3rem,2.2vw,2rem)] font-light leading-tight tracking-tight"><?= e($name) ?></span>
              <span class="mt-3 flex flex-wrap gap-1.5">
                <span class="chip text-gold-700"><?= e($type) ?></span>
                <?php foreach ($tags as $t): ?><span class="chip text-ink/60"><?= e($t) ?></span><?php endforeach; ?>
              </span>
            </span>
            <span class="grid h-10 w-10 place-items-center border border-ink/20 transition-colors group-hover:border-ink group-hover:bg-ink group-hover:text-paper"><?= icon('arrow-ur', 'h-4 w-4') ?></span>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="hidden lg:col-span-5 lg:block">
        <div class="sticky top-10">
          <div class="proj-frame arch relative aspect-[4/5] bg-paper-3" data-proj-frame aria-hidden="true">
            <?php foreach ($PROJECTS as $i => $p): ?>
              <?= img($p[1], '', ['sizes' => '40vw', 'class' => $i === 0 ? 'is-on' : '', 'attrs' => 'data-frame="' . $i . '"']) ?>
            <?php endforeach; ?>
          </div>
          <p class="mt-4 flex items-center justify-between font-mono text-label uppercase text-ink/55"><span data-frame-name><?= e($PROJECTS[0][0]) ?></span><span>Lahore</span></p>
        </div>
      </div>
    </div>

    <!-- Duo mosaic -->
    <div class="mt-16 grid grid-cols-12 items-end gap-3 md:mt-24 md:gap-5">
      <div class="col-span-7 overflow-hidden" data-mask>
        <?= img('gallery-residential-entrance', 'White glazed residential entrance doors with side panels', ['class' => 'aspect-[16/11] w-full object-cover object-[50%_35%]', 'sizes' => '58vw']) ?>
      </div>
      <div class="arch col-span-5 aspect-[4/5]" data-mask style="--i:1">
        <?= img('proj-glass-entrance-interior', 'Interior view of a glass entrance with polished pull handles', ['class' => 'h-full w-full object-cover', 'sizes' => '40vw']) ?>
      </div>
    </div>
  </div>
</section>
