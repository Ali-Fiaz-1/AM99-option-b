<?php defined("ROOT_PATH") or exit; /** @var array $SITE @var array $SERVICES */ ?>
</main>

<footer class="relative isolate overflow-hidden bg-deep text-white" id="siteFooter">
  <!-- Photo behind the footer card -->
  <div class="absolute inset-0 -z-10">
    <?= img('proj-glazed-residence-wide', '', ['class' => 'h-full w-full object-cover opacity-55', 'sizes' => '100vw']) ?>
    <div class="absolute inset-0 bg-gradient-to-b from-deep/30 via-deep/60 to-deep"></div>
  </div>

  <div class="container pt-[clamp(6rem,24vw,22rem)]">
    <div class="ticks border border-white/10 bg-deep/95 p-6 sm:p-8 lg:p-12" data-reveal>
      <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-12 lg:gap-8">
        <div class="lg:col-span-4">
          <a href="<?= e(url()) ?>" aria-label="<?= e($SITE['name']) ?> — Home" class="inline-block">
            <img src="<?= e(asset('img/logo-am99.png')) ?>" alt="<?= e($SITE['name']) ?>" width="707" height="346" loading="lazy" decoding="async" class="h-16 w-auto">
          </a>
          <p class="mt-6 max-w-xs text-white/60"><?= e($SITE['tagline']) ?></p>
          <div class="mt-6 flex gap-2">
            <?php foreach ([['facebook', 'AM99 on Facebook'], ['instagram', 'AM99 on Instagram'], ['whatsapp', 'Chat on WhatsApp']] as [$k, $lbl]): ?>
              <a href="<?= e($SITE[$k]) ?>" target="_blank" rel="noopener" aria-label="<?= e($lbl) ?>" class="grid h-11 w-11 place-items-center border border-white/15 transition-colors hover:border-gold hover:bg-gold hover:text-ink"><?= icon($k, 'h-4 w-4') ?></a>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="lg:col-span-2">
          <h2 class="label mb-4 text-white/45">Menu</h2>
          <ul>
            <?php foreach ([['Home', ''], ['About Us', 'about-us/'], ['Services', 'services/'], ['Projects', 'projects/'], ['Blog', 'blog/'], ['FAQs', 'faqs/'], ['Contact Us', 'contact-us/']] as [$l, $h]): ?>
              <li><a class="foot-link" href="<?= e(url($h)) ?>"><?= e($l) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="lg:col-span-3">
          <h2 class="label mb-4 text-white/45">Services</h2>
          <ul>
            <?php foreach ($SERVICES as $svc): ?>
              <li><a class="foot-link" href="<?= e(url($svc['url'])) ?>"><?= e($svc['title']) ?></a></li>
            <?php endforeach; ?>
            <li><a class="foot-link" href="<?= e(url('services/windows-and-doors/upvc-doors-and-windows/')) ?>">uPVC Doors &amp; Windows</a></li>
            <li><a class="foot-link" href="<?= e(url('services/glass-work/double-glazed-glass/')) ?>">Double Glazed Glass</a></li>
            <li><a class="foot-link text-gold" href="<?= e(url('services/')) ?>">All Services →</a></li>
          </ul>
        </div>

        <div class="lg:col-span-3">
          <h2 class="label mb-4 text-white/45">Visit &amp; Call</h2>
          <ul class="space-y-3 text-[0.9375rem] text-white/70">
            <li class="flex gap-3"><?= icon('pin', 'mt-0.5 h-4 w-4 shrink-0 text-gold') ?><a class="hover:text-gold" href="<?= e($SITE['map_link']) ?>" target="_blank" rel="noopener"><?= e($SITE['address']) ?></a></li>
            <li class="flex gap-3"><?= icon('phone', 'mt-0.5 h-4 w-4 shrink-0 text-gold') ?><a class="hover:text-gold" href="<?= e($SITE['phone_href']) ?>"><?= e($SITE['phone']) ?></a></li>
            <li class="flex gap-3"><?= icon('clock', 'mt-0.5 h-4 w-4 shrink-0 text-gold') ?><span><?= e($SITE['hours']) ?></span></li>
          </ul>
          <?= btn('Get a Free Quote', 'contact-us/', 'gold', ['class' => 'mt-6']) ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Bottom bar -->
  <div class="container">
    <div class="flex flex-col items-center gap-2 py-6 pb-[calc(var(--pill-h)+2.5rem+env(safe-area-inset-bottom))] text-center text-[0.8125rem] text-white/50 md:flex-row md:justify-between md:text-left">
      <p>&copy; <?= date('Y') ?> <?= e($SITE['name']) ?>. All rights reserved.</p>
      <p>Design &amp; Developed by <a href="<?= e($SITE['developer']['url']) ?>" target="_blank" rel="noopener" class="text-gold hover:underline"><?= e($SITE['developer']['name']) ?></a></p>
    </div>
  </div>
</footer>

<!-- Floating actions -->
<a href="<?= e($SITE['whatsapp']) ?>" target="_blank" rel="noopener" aria-label="Chat with AM99 on WhatsApp" class="fab fab-wa h-14 w-14 rounded-full bg-[#25D366] text-white shadow-lg shadow-black/25" data-fab>
  <?= icon('whatsapp', 'h-7 w-7') ?>
</a>
<button type="button" aria-label="Back to top" class="fab fab-top h-12 w-12 border border-ink/10 bg-gold text-ink shadow-lg !right-5" data-fab data-to-top>
  <?= icon('up', 'h-5 w-5') ?>
</button>

<script src="https://unpkg.com/lenis@1.1.13/dist/lenis.min.js" defer></script>
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
</body>
</html>
