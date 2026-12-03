<?php defined("ROOT_PATH") or exit;
/** Projects — client photographs only, with category filter and a lightbox. */
$page_title = 'Our Projects | Window, Door & Glass Installations in Lahore | AM99';
$page_desc  = 'A look at the windows, doors and glass work AM99 designs, fabricates and installs for homes and businesses in Lahore.';
$body_class = 'page-projects';
require ROOT_PATH . '/includes/header.php';

$hero = ['title' => 'Our Projects', 'intro' => 'A look at the windows, doors and glass work we design, fabricate and install.', 'image' => 'page-projects-banner', 'eyebrow' => 'Selected work',
    'crumbs' => [['Home', ''], ['Projects', null]], 'compact' => true];
require ROOT_PATH . '/partials/page-hero.php';

$used = array_unique(array_merge(...array_map(fn($p) => $p[2], $PROJECT_LIST)));
$filters = array_merge(['all' => 'All'], array_intersect_key(array_map(fn($s) => $s['menu'], $SERVICES), array_flip($used)));
?>

<section class="band bg-paper">
  <div class="container">
    <?php $sh = ['label' => 'Our Projects', 'index' => count($PROJECT_LIST) . ' projects', 'title' => 'Recent Window & Door Installations', 'intro' => 'All projects undertaken by AM99 Group will contribute to and enhance the portfolio, experience, and credibility of AM99 Windows and Doors.']; require ROOT_PATH . '/partials/section-head.php'; ?>

    <!-- Filter -->
    <div class="no-scrollbar mt-12 flex max-w-full overflow-x-auto border border-ink/15" role="tablist" aria-label="Filter projects" data-reveal style="width:max-content">
      <?php foreach ($filters as $k => $label): ?>
        <button type="button" role="tab" class="proj-filter shrink-0 border-r border-ink/15 px-5 py-3 font-mono text-[0.6875rem] uppercase tracking-[0.1em] transition-colors last:border-r-0 <?= $k === 'all' ? 'is-active' : '' ?>" data-filter="<?= e($k) ?>" aria-selected="<?= $k === 'all' ? 'true' : 'false' ?>"><?= e($label) ?></button>
      <?php endforeach; ?>
    </div>

    <!-- Project grid -->
    <div class="mt-12 grid gap-x-6 gap-y-12 md:grid-cols-2 lg:grid-cols-12" data-proj-grid>
      <?php foreach ($PROJECT_LIST as $i => [$name, $type, $cats, $imgs, $alt]):
          $video = ($PROJECT_LIST[$i][5] ?? '') === 'video';
          $span = [0 => 'lg:col-span-7', 1 => 'lg:col-span-5', 2 => 'lg:col-span-5', 3 => 'lg:col-span-7', 4 => 'lg:col-span-12'][$i] ?? 'lg:col-span-6';
          $group = 'p' . $i; ?>
        <article class="proj-card group <?= $span ?>" data-cats="<?= e(implode(' ', $cats)) ?>" data-reveal>
          <a href="<?= e(asset('img/' . $imgs[0] . '.webp')) ?>" class="relative block overflow-hidden <?= $i === 1 || $i === 2 ? 'arch' : '' ?>" data-lightbox="<?= e($group) ?>" data-caption="<?= e($name) ?>" aria-label="View photos of <?= e($name) ?>">
            <?= media($imgs[0], ['alt' => $alt, 'class' => 'zoom-img w-full object-cover ' . ($i === 1 || $i === 2 ? 'aspect-[4/4.4]' : 'aspect-[16/11]') . ($i === 4 ? ' lg:aspect-[21/8]' : ''), 'sizes' => '(min-width:1024px) 60vw, 100vw']) ?>
            <span class="absolute bottom-0 left-0 bg-paper px-3 py-1.5 font-mono text-[0.625rem] uppercase tracking-[0.12em] text-ink"><?= count($imgs) ?> photos<?= $video ? ' · video' : '' ?></span>
            <span class="absolute bottom-0 right-0 grid h-11 w-11 place-items-center bg-deep text-white transition-colors group-hover:bg-gold group-hover:text-ink"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg></span>
          </a>
          <div class="mt-5 flex flex-wrap items-start justify-between gap-x-6 gap-y-3">
            <div>
              <span class="font-mono text-label text-gold-700">0<?= $i + 1 ?> · <?= e($type) ?></span>
              <h3 class="mt-1.5 text-h3 font-light"><?= e($name) ?></h3>
            </div>
            <span class="flex flex-wrap gap-1.5"><?php foreach ($cats as $c): ?><span class="chip text-ink/60"><?= e($SERVICES[$c]['menu']) ?></span><?php endforeach; ?></span>
          </div>
          <?php foreach (array_slice($imgs, 1) as $extra): ?>
            <a href="<?= e(asset('img/' . $extra . '.webp')) ?>" class="hidden" data-lightbox="<?= e($group) ?>" data-caption="<?= e($name) ?>" aria-hidden="true" tabindex="-1"></a>
          <?php endforeach; ?>
          <?php if ($video): ?>
            <button type="button" class="btn btn-line mt-5" data-video-open="<?= e(asset('video/glass-entrance.mp4')) ?>" data-video-poster="<?= e(asset('img/video-poster.webp')) ?>">
              <span><?= icon('play', 'h-4 w-4 fill-current') ?>Watch the door in operation</span>
            </button>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Installation gallery -->
<section class="band on-dark bg-ink text-white">
  <div class="container">
    <?php $sh = ['label' => 'On Site', 'index' => count($PROJECT_GALLERY) . ' photos', 'title' => 'From the Installation Gallery', 'intro' => 'Windows, entrances and details photographed by our team on site across Lahore.', 'dark' => true]; require ROOT_PATH . '/partials/section-head.php'; ?>
    <div class="mt-14 columns-2 gap-3 md:columns-3 md:gap-4 lg:columns-4">
      <?php foreach ($PROJECT_GALLERY as $g): ?>
        <a href="<?= e(asset('img/' . $g . '.webp')) ?>" class="group relative mb-3 block break-inside-avoid overflow-hidden md:mb-4" data-lightbox="gallery" data-caption="<?= e(media_alt($g)) ?>" data-reveal>
          <?= media($g, ['class' => 'zoom-img w-full', 'sizes' => '(min-width:1024px) 25vw, 50vw']) ?>
          <span class="absolute bottom-0 right-0 grid h-9 w-9 place-items-center bg-deep/80 opacity-0 transition-opacity group-hover:opacity-100"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
$explore = [];
require ROOT_PATH . '/partials/explore.php';

$quote = ['title' => 'Planning a Project?', 'intro' => 'Tell us what you need and our team will get back to you with a free quote.', 'index' => 'Contact', 'source' => 'projects'];
require ROOT_PATH . '/sections/home/contact.php';
require ROOT_PATH . '/includes/footer.php';
