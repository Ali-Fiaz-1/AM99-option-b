<?php defined("ROOT_PATH") or exit; /** @var array $PROCESS @var array $WHY @var array $SITE */ ?>
<section class="band on-dark relative isolate overflow-hidden bg-ink text-white" id="approach">
  <div class="pointer-events-none absolute inset-0 -z-10 hidden md:block" aria-hidden="true">
    <div class="container grid h-full grid-cols-4"><span class="border-l border-white/[.05]"></span><span class="border-l border-white/[.05]"></span><span class="border-l border-white/[.05]"></span><span class="border-x border-white/[.05]"></span></div>
  </div>
  <div class="container">
    <?= sec_head('Our Approach', '03 — How we work', 'text-white/60') ?>

    <div class="mt-12 grid gap-12 md:mt-16 lg:grid-cols-12 lg:gap-10">
      <div class="lg:col-span-5">
        <div class="lg:sticky lg:top-10">
          <h2 class="stmt" data-reveal>From first measurement to final seal — one careful process.</h2>
          <p class="mt-6 max-w-md text-white/60" data-reveal>Every opening is different. We start by understanding your space, then measure, fabricate and install to the exact size — and stay available after the job is done.</p>
          <div class="mt-8 flex flex-wrap gap-2" data-reveal>
            <?= btn('Get a Free Quote', 'contact-us/', 'gold') ?>
            <?= btn('Call Us', $SITE['phone_href'], 'line-light', ['icon' => 'phone', 'arrow' => false]) ?>
          </div>
        </div>
      </div>

      <ol class="lg:col-span-7" data-stagger>
        <?php foreach ($PROCESS as [$num, $title, $text]): ?>
          <li class="step" data-reveal>
            <span class="font-mono text-label text-gold">Step <?= e($num) ?></span>
            <h3 class="text-h3 font-light"><?= e($title) ?></h3>
            <p class="text-white/60"><?= e($text) ?></p>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>

    <!-- Why choose us: mullion grid with gold corner ticks -->
    <div class="mt-20 md:mt-28">
      <p class="label text-white/60" data-reveal>Why choose AM99</p>
      <ul class="mt-6 grid border-l border-t border-white/10 sm:grid-cols-2 lg:grid-cols-4" data-stagger>
        <?php foreach ($WHY as [$ico, $title, $text]): ?>
          <li class="why-cell ticks border-b border-r border-white/10" data-reveal>
            <span class="grid h-11 w-11 place-items-center border border-gold/40 text-gold"><?= icon($ico, 'h-5 w-5') ?></span>
            <h3 class="mt-8 text-xl"><?= e($title) ?></h3>
            <p class="mt-3 text-[0.9375rem] leading-relaxed text-white/55"><?= e($text) ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
