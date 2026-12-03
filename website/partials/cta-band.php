<?php defined("ROOT_PATH") or exit;
/**
 * Boxed CTA banner (fluid-style "banner CTA") — dark card with photo.
 * @var array $cta  title, paras [], image, button?, url?, bg?
 */
?>
<section class="<?= e($cta['bg'] ?? 'bg-paper-2') ?> py-16 md:py-24">
  <div class="container">
    <div class="ticks grid overflow-hidden bg-ink text-white lg:grid-cols-12" data-reveal>
      <div class="relative aspect-[16/9] lg:order-2 lg:col-span-5 lg:aspect-auto">
        <?= media($cta['image'], ['class' => 'absolute inset-0 h-full w-full object-cover', 'sizes' => '(min-width:1024px) 40vw, 100vw']) ?>
      </div>
      <div class="p-6 py-10 sm:p-10 md:p-14 lg:col-span-7">
        <p class="label text-white/60">Start your project</p>
        <h2 class="mt-6 max-w-2xl text-[clamp(1.8rem,3.4vw,3rem)] font-light leading-[1.08] tracking-tight text-balance"><?= e($cta['title']) ?></h2>
        <?php foreach ($cta['paras'] as $p): ?><p class="mt-4 max-w-lg text-white/60"><?= e($p) ?></p><?php endforeach; ?>
        <div class="mt-9 flex flex-wrap gap-2">
          <?= btn($cta['button'] ?? 'Request a Quote', $cta['url'] ?? '#contact', 'gold') ?>
          <?= btn('WhatsApp', $GLOBALS['SITE']['whatsapp'], 'line-light', ['ext' => true, 'icon' => 'whatsapp', 'arrow' => false]) ?>
        </div>
      </div>
    </div>
  </div>
</section>
