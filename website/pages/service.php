<?php defined("ROOT_PATH") or exit;
/** Service detail page — content from the AM99 Web Content doc (content/pages.json). */
$slug = $ROUTE['params']['slug'];
$S    = service_index()[$slug];
$C    = $CONTENT['services'][$slug];
$CAT  = $SERVICES[$S['cat']];

$page_title = $C['title'] . ' | AM99 Windows & Doors';
$page_desc  = mb_strimwidth($C['intro'], 0, 158, '…');
$body_class = 'page-service';

$siblings = array_values(array_filter($CAT['items'], fn($i) => basename(rtrim($i[1], '/')) !== $slug));
$related  = array_values(array_filter(array_map('service_by_label', $RELATED[$slug] ?? [])));
$procTitle = $C['process']['h2'] ?: 'Our ' . $S['label'] . ' Installation Process';
$overview = $C['overview'];

require ROOT_PATH . '/includes/header.php';

$hero = [
    'title' => $C['title'], 'intro' => $C['intro'], 'image' => 'svc-' . $slug . '-banner',
    'eyebrow' => $CAT['title'],
    'crumbs' => [['Home', ''], ['Services', 'services/'], [$CAT['menu'], $CAT['url']], [$S['label'], null]],
];
require ROOT_PATH . '/partials/page-hero.php';
?>

<!-- Overview -->
<section class="band bg-paper">
  <div class="container">
    <?= sec_head('Overview', $CAT['title'], 'text-ink/60') ?>
    <div class="mt-12 grid gap-12 md:mt-16 lg:grid-cols-12 lg:gap-10">
      <!-- Imagery: arch-topped "window" + three facts on a mullion grid -->
      <div class="lg:col-span-5">
        <div class="lg:sticky lg:top-10">
          <figure>
            <div class="arch relative aspect-[4/5] bg-paper-3" data-mask>
              <?= media('svc-' . $slug . '-feature', ['class' => 'h-full w-full object-cover', 'sizes' => '(min-width:1024px) 40vw, 100vw']) ?>
            </div>
            <figcaption class="mt-3 flex items-center justify-between gap-3 font-mono text-label uppercase text-ink/55"><span class="truncate"><?= e($S['label']) ?></span><span class="shrink-0">Lahore</span></figcaption>
          </figure>
          <ul class="mt-6 grid grid-cols-3 border-l border-t border-ink/10" data-reveal>
            <?php foreach ([['design', 'Custom design'], ['fabric', 'Made to measure'], ['install', 'Expert fitting']] as [$ic, $t]): ?>
              <li class="flex flex-col items-start gap-3 border-b border-r border-ink/10 p-3 sm:p-4">
                <span class="text-gold-700"><?= icon($ic, 'h-5 w-5') ?></span>
                <span class="text-[0.8125rem] leading-tight sm:text-sm"><?= e($t) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>

      <!-- Copy -->
      <div class="lg:col-span-6 lg:col-start-7">
        <h2 class="text-[clamp(1.9rem,3.4vw,3rem)] font-light leading-[1.06] tracking-tight text-balance" data-reveal><?= e($overview['h2']) ?></h2>
        <?php foreach ($overview['paras'] as $i => $p): ?>
          <p class="<?= $i === 0 ? 'lead mt-8 text-ink/85' : 'mt-5 text-ink/70' ?>" data-reveal><?= e($p) ?></p>
        <?php endforeach; ?>

        <?php if ($overview['list']): ?>
          <div class="ticks mt-10 border border-ink/10 bg-paper-2 p-6 md:p-8" data-reveal>
            <h3 class="label text-ink/60"><?= e($overview['list_title'] ?: 'Options') ?></h3>
            <ul class="mt-5 grid gap-x-6 sm:grid-cols-2">
              <?php foreach ($overview['list'] as $li): ?>
                <li class="flex items-start gap-3 border-t border-ink/10 py-3 text-[0.9375rem] leading-snug">
                  <span class="mt-0.5 shrink-0 text-gold-700"><?= icon('check', 'h-4 w-4') ?></span><?= e($li) ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <div class="mt-10 flex flex-wrap gap-2" data-reveal>
          <?= btn('Get a Free Quote', '#contact', 'ink') ?>
          <?= btn('WhatsApp', $SITE['whatsapp'], 'line', ['ext' => true, 'icon' => 'whatsapp', 'arrow' => false]) ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
$why = ['label' => 'Why AM99', 'index' => $S['label'], 'title' => $C['why']['h2'], 'items' => $C['why']['items']];
require ROOT_PATH . '/partials/why.php';

$proc = ['title' => $procTitle, 'intro' => $C['process']['intro'], 'steps' => $C['process']['steps'], 'index' => '4 steps'];
require ROOT_PATH . '/partials/process.php';
?>

<!-- More from this category + related -->
<section class="band bg-paper-2">
  <div class="container">
    <?php $sh = ['label' => 'More from ' . $CAT['menu'], 'index' => count($CAT['items']) . ' services', 'title' => 'More from ' . $CAT['menu'], 'intro' => 'Explore other ' . strtolower($CAT['title']) . ' solutions we design, fabricate and install in Lahore.']; require ROOT_PATH . '/partials/section-head.php'; ?>
    <div class="mt-14 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3" data-stagger>
      <?php foreach (array_slice($siblings, 0, 3) as $i => [$label, $href]):
          $sl = basename(rtrim($href, '/'));
          $card = ['slug' => $sl, 'desc' => $CONTENT['services'][$sl]['intro'] ?? '', 'num' => '0' . ($i + 1)];
          require ROOT_PATH . '/partials/service-card.php';
      endforeach; ?>
    </div>

    <?php if ($related): ?>
      <div class="mt-20 border-t border-ink/15 pt-8" data-reveal>
        <div class="flex flex-wrap items-end justify-between gap-4">
          <div>
            <span class="label text-ink/60">Often paired with</span>
            <h3 class="mt-3 text-h3 font-light">Other services you may need</h3>
          </div>
          <?= btn('All Services', 'services/', 'line') ?>
        </div>
        <div class="mt-8 grid gap-3 md:grid-cols-3">
          <?php foreach ($related as $r): ?>
            <a href="<?= e(url($r['url'])) ?>" class="group flex items-center gap-4 border border-ink/10 bg-paper p-2.5 pr-4 transition-colors hover:border-ink">
              <span class="h-16 w-16 shrink-0 overflow-hidden"><?= media('svc-' . $r['slug'] . '-feature', ['class' => 'zoom-img h-full w-full object-cover', 'sizes' => '64px']) ?></span>
              <span class="min-w-0 flex-1">
                <span class="block font-mono text-[0.625rem] uppercase tracking-[0.12em] text-ink/50"><?= e($SERVICES[$r['cat']]['title']) ?></span>
                <span class="mt-1 block leading-snug"><?= e($r['label']) ?></span>
              </span>
              <?= icon('arrow-ur', 'h-4 w-4 shrink-0 text-ink/40 transition-transform group-hover:rotate-45 group-hover:text-gold-700') ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php
$faq = ['title' => 'Answers to Common Questions', 'items' => array_map(fn($f) => [$f['q'], $f['a']], $C['faq']['items']), 'image' => 'svc-' . $slug . '-banner', 'index' => $S['label'], 'bg' => 'bg-paper'];
require ROOT_PATH . '/partials/faq.php';

if ($C['cta']['h2']) {
    $cta = ['title' => $C['cta']['h2'], 'paras' => $C['cta']['paras'], 'image' => 'svc-' . $slug . '-banner'];
    require ROOT_PATH . '/partials/cta-band.php';
}

$quote = ['title' => 'Request a Free Quote', 'intro' => 'Tell us about your ' . strtolower($S['label']) . ' project and our team will call you back to discuss measurements, options and pricing.', 'service' => $S['label'], 'index' => 'Contact', 'source' => $slug];
require ROOT_PATH . '/sections/home/contact.php';

require ROOT_PATH . '/includes/footer.php';
