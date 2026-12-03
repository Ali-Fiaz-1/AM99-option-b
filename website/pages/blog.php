<?php defined("ROOT_PATH") or exit;
/** Blog index. */
$page_title = 'Blog | Window, Door & Glass Advice | AM99 Lahore';
$page_desc  = 'Advice on choosing, caring for and upgrading your windows, doors and glass in Lahore.';
$body_class = 'page-blog';
require ROOT_PATH . '/includes/header.php';

$hero = ['title' => 'News, Tips & Updates', 'intro' => 'Advice on choosing, caring for and upgrading your windows and doors.', 'image' => 'page-blog-banner', 'eyebrow' => 'Blog',
    'crumbs' => [['Home', ''], ['Blog', null]], 'compact' => true, 'facts' => false];
require ROOT_PATH . '/partials/page-hero.php';

$featured = $POSTS[0];
$cats = array_values(array_unique(array_merge(...array_map(fn($p) => $p['cats'], $POSTS))));
?>


<section class="band bg-paper">
  <div class="container">
    <?= sec_head('Featured article', 'Blog', 'text-ink/60') ?>
    <!-- Featured -->
    <a href="<?= e(url($featured['url'])) ?>" class="ticks group mt-12 grid overflow-hidden bg-ink text-white md:mt-16 lg:grid-cols-12" data-reveal>
      <span class="relative block aspect-[16/10] overflow-hidden lg:col-span-7 lg:aspect-auto lg:min-h-[460px]">
        <?= media($featured['img'], ['alt' => $featured['title'], 'class' => 'zoom-img absolute inset-0 h-full w-full object-cover', 'sizes' => '(min-width:1024px) 58vw, 100vw', 'eager' => true]) ?>
        <span class="absolute left-0 top-0 bg-gold px-3 py-1.5 font-mono text-[0.625rem] uppercase tracking-[0.12em] text-ink">Featured</span>
      </span>
      <span class="flex flex-col justify-between gap-8 p-6 md:p-10 lg:col-span-5">
        <span>
          <span class="flex flex-wrap items-center gap-3 font-mono text-label uppercase text-white/55"><time datetime="<?= e($featured['iso']) ?>"><?= e($featured['date']) ?></time><span class="h-1 w-1 rotate-45 bg-gold"></span><?= (int) $featured['read'] ?> min read</span>
          <span class="mt-5 block text-[clamp(1.8rem,3vw,2.6rem)] font-light leading-[1.08] tracking-tight"><?= e($featured['title']) ?></span>
          <span class="mt-4 block text-white/65"><?= e($featured['excerpt']) ?></span>
        </span>
        <span class="inline-flex items-center gap-2 font-mono text-label uppercase text-gold">Read the article <?= icon('arrow', 'h-3.5 w-3.5 transition-transform group-hover:translate-x-1') ?></span>
      </span>
    </a>

    <!-- Filter -->
    <div class="mt-20 flex flex-wrap items-end justify-between gap-6 border-t border-ink/15 pt-8">
      <h2 class="text-h2 font-light" data-reveal>All articles</h2>
      <div class="no-scrollbar flex max-w-full overflow-x-auto border border-ink/15" role="tablist" aria-label="Filter articles" data-reveal>
        <button type="button" role="tab" aria-selected="true" class="proj-filter is-active shrink-0 border-r border-ink/15 px-5 py-3 font-mono text-[0.6875rem] uppercase tracking-[0.1em]" data-post-filter="all">All</button>
        <?php foreach ($cats as $c): ?><button type="button" role="tab" aria-selected="false" class="proj-filter shrink-0 border-r border-ink/15 px-5 py-3 font-mono text-[0.6875rem] uppercase tracking-[0.1em] last:border-r-0" data-post-filter="<?= e($c) ?>"><?= e($c) ?></button><?php endforeach; ?>
      </div>
    </div>
    <div class="mt-10 grid gap-x-6 gap-y-14 md:grid-cols-2 lg:grid-cols-3" data-post-grid>
      <?php foreach ($POSTS as $post): ?>
        <div data-post-cats="<?= e(implode('|', $post['cats'])) ?>"><?php require ROOT_PATH . '/partials/post-card.php'; ?></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
$quote = ['title' => 'Have a Question About Your Project?', 'intro' => 'Send us your questions or dimensions and our team will get back to you with advice and a free quote.', 'index' => 'Contact', 'source' => 'blog'];
require ROOT_PATH . '/sections/home/contact.php';
require ROOT_PATH . '/includes/footer.php';
