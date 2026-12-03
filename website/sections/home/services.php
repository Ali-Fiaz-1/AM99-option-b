<?php defined("ROOT_PATH") or exit; /** @var array $SERVICES */
$total = array_sum(array_map(fn($s) => count($s['items']), $SERVICES));
?>
<section class="band bg-paper" id="services">
  <div class="container">
    <?= sec_head('Services', '04 — Everything we install', 'text-ink/60') ?>

    <div class="mt-12 grid gap-12 md:mt-16 lg:grid-cols-12 lg:gap-10">
      <div class="lg:col-span-4">
        <div class="lg:sticky lg:top-10">
          <h2 class="text-h2 font-light text-balance" data-reveal><?= $total ?> specialist services under one roof</h2>
          <p class="mt-6 max-w-sm text-ink/65" data-reveal>Windows and doors, glass work and architectural installations for homes, offices and commercial buildings across Lahore.</p>
          <div class="mt-8" data-reveal><?= btn('All Services', 'services/', 'ink') ?></div>
          <div class="relative mt-12 hidden aspect-[3/4] max-w-[300px] lg:block" data-mask>
            <div class="arch absolute inset-0"><?= img('gallery-gold-grid', 'Decorative gold grid in a white residential window', ['class' => 'h-full w-full object-cover', 'sizes' => '300px']) ?></div>
          </div>
        </div>
      </div>

      <div class="flex flex-col gap-12 lg:col-span-8 lg:gap-16">
        <?php $g = 0; foreach ($SERVICES as $svc): $g++; ?>
          <div class="grid gap-4 md:grid-cols-[13rem_minmax(0,1fr)] md:gap-8" data-reveal>
            <div>
              <span class="font-mono text-label uppercase text-gold-700"><?= chr(64 + $g) ?> / <?= count($svc['items']) ?> services</span>
              <h3 class="mt-2 text-h3 font-light"><a href="<?= e(url($svc['url'])) ?>" class="link-u"><?= e($svc['title']) ?></a></h3>
            </div>
            <ul class="border-b border-ink/15">
              <?php foreach ($svc['items'] as [$label, $href]): ?>
                <li><a href="<?= e(url($href)) ?>" class="svc-row"><span><?= e($label) ?></span><?= icon('arrow-ur', 'h-4 w-4') ?></a></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
