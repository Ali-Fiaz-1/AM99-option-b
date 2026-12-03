<?php defined("ROOT_PATH") or exit;
/** Services overview — "Services" section of the content doc. */
$P = $CONTENT['services_page'];
$page_title = $P['title'] . ' | AM99';
$page_desc  = mb_strimwidth($P['intro'], 0, 158, '…');
$body_class = 'page-services';
require ROOT_PATH . '/includes/header.php';

$hero = ['title' => $P['title'], 'intro' => $P['intro'], 'image' => 'page-services-banner', 'eyebrow' => '16 services · 3 specialisms',
    'crumbs' => [['Home', ''], ['Services', null]]];
require ROOT_PATH . '/partials/page-hero.php';
$keys = array_keys($SERVICES);
?>

<!-- Lead -->
<section class="band bg-paper">
  <div class="container">
    <?= sec_head('All Services', 'Under one roof', 'text-ink/60') ?>
    <div class="mt-12 grid gap-12 md:mt-16 lg:grid-cols-12">
      <div class="lg:col-span-6">
        <h2 class="text-h2 font-light text-balance" data-reveal><?= e($P['lead']['h2']) ?></h2>
        <!-- Photo trio + figures -->
        <figure class="mt-10 md:mt-14" data-reveal>
          <div class="grid grid-cols-5 gap-3">
            <div class="arch col-span-3 aspect-[4/5]"><?= media('card-windows-and-doors', ['class' => 'h-full w-full object-cover', 'sizes' => '(min-width:1024px) 28vw, 60vw']) ?></div>
            <div class="col-span-2 flex flex-col gap-3">
              <div class="relative flex-1 overflow-hidden"><?= media('card-glass-work', ['class' => 'absolute inset-0 h-full w-full object-cover', 'sizes' => '20vw']) ?></div>
              <div class="relative flex-1 overflow-hidden"><?= media('card-other-installations', ['class' => 'absolute inset-0 h-full w-full object-cover', 'sizes' => '20vw']) ?></div>
            </div>
          </div>
          <figcaption class="mt-3 grid grid-cols-3 border-l border-t border-ink/10 text-center">
            <?php foreach ([['20', '+', 'Years'], ['16', '', 'Services'], ['3', '', 'Specialisms']] as [$n, $suf, $l]): ?>
              <span class="border-b border-r border-ink/10 py-4"><span class="block text-[clamp(1.5rem,2.4vw,2.1rem)] font-light leading-none"><?= $n ?><span class="text-gold-600"><?= $suf ?></span></span><span class="mt-1.5 block font-mono text-[0.5625rem] uppercase tracking-[0.12em] text-ink/55"><?= $l ?></span></span>
            <?php endforeach; ?>
          </figcaption>
        </figure>
      </div>
      <div class="self-start lg:sticky lg:top-10 lg:col-span-5 lg:col-start-8">
        <?php foreach ($P['lead']['paras'] as $p): ?><p class="lead mb-5 text-ink/75" data-reveal><?= e($p) ?></p><?php endforeach; ?>
        <!-- Specialism index -->
        <div class="mt-8 border-t border-ink/15">
          <?php $n = 0; foreach ($SERVICES as $k => $svc): $n++; ?>
            <a href="#<?= e($k) ?>" class="group flex items-center gap-4 border-b border-ink/15 py-3" data-reveal>
              <span class="h-14 w-14 shrink-0 overflow-hidden"><?= media('card-' . $k, ['class' => 'zoom-img h-full w-full object-cover', 'sizes' => '56px']) ?></span>
              <span class="flex-1"><span class="block font-mono text-[0.625rem] uppercase tracking-[0.12em] text-gold-700">0<?= $n ?> · <?= count($svc['items']) ?> services</span><span class="mt-0.5 block text-lg"><?= e($svc['menu']) ?></span></span>
              <span class="grid h-9 w-9 place-items-center border border-ink/15 transition-colors group-hover:border-ink group-hover:bg-ink group-hover:text-paper"><?= icon('chev', 'h-4 w-4') ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
$why = ['title' => 'Thoughtful Design. Quality Workmanship. Professional Installation.', 'intro' => 'Choosing the right glass and window company matters. AM99 focuses on practical solutions, careful execution, and dependable project assistance to help bring your ideas to life.',
    'items' => array_map(fn($w) => ['t' => $w[1], 'd' => $w[2], 'icon' => $w[0]], $WHY), 'index' => 'The AM99 difference'];
require ROOT_PATH . '/partials/why.php';
?>

<?php foreach ($P['groups'] as $gi => $g): $k = $keys[$gi]; $svc = $SERVICES[$k]; $dark = $gi === 1; ?>
  <section id="<?= e($k) ?>" class="band <?= $dark ? 'on-dark bg-ink text-white' : ($gi === 2 ? 'bg-paper' : 'bg-paper-2') ?>">
    <div class="container">
      <?php $sh = ['label' => $svc['title'], 'index' => '0' . ($gi + 1) . ' / 03', 'title' => $g['h2'], 'intro' => $g['intro'], 'dark' => $dark]; require ROOT_PATH . '/partials/section-head.php'; ?>
      <div class="mt-14 grid gap-x-6 gap-y-12 md:mt-16 md:grid-cols-2 <?= count($g['items']) > 4 ? 'lg:grid-cols-3' : 'xl:grid-cols-4' ?>" data-stagger>
        <?php foreach ($svc['items'] as $i => [$label, $href]):
            $card = ['slug' => basename(rtrim($href, '/')), 'desc' => $g['items'][$i]['d'] ?? '', 'num' => str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT), 'dark' => $dark];
            require ROOT_PATH . '/partials/service-card.php';
        endforeach; ?>
      </div>
      <div class="mt-12" data-reveal><?= btn('View ' . $svc['menu'], $svc['url'], $dark ? 'gold' : 'ink') ?></div>
    </div>
  </section>
<?php endforeach; ?>

<?php
$quote = ['index' => 'Contact', 'source' => 'services'];
require ROOT_PATH . '/sections/home/contact.php';
require ROOT_PATH . '/includes/footer.php';
