<?php defined("ROOT_PATH") or exit; /** @var array $SITE */ ?>
<section class="bg-paper-2 py-16 md:py-24" id="start">
  <div class="container">
    <div class="ticks grid overflow-hidden bg-ink text-white lg:grid-cols-12" data-reveal>
      <div class="relative aspect-[16/9] lg:order-2 lg:col-span-5 lg:aspect-auto">
        <?= media('page-about-intro', ['class' => 'absolute inset-0 h-full w-full object-cover', 'sizes' => '(min-width:1024px) 40vw, 100vw']) ?>
      </div>
      <div class="p-6 py-10 sm:p-10 md:p-14 lg:col-span-7">
        <p class="label text-white/60">Start your project</p>
        <h2 class="stmt mt-6 max-w-2xl">Every great installation begins with understanding your space.</h2>
        <p class="mt-6 max-w-lg text-white/60">Share your requirements and our team will arrange measurements and help you choose the right materials before quoting.</p>
        <div class="mt-9 flex flex-wrap gap-2">
          <?= btn('Our Approach', '#approach', 'line-light') ?>
          <?= btn('Get a Free Quote', 'contact-us/', 'gold') ?>
        </div>
      </div>
    </div>
  </div>
</section>
