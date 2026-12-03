<?php defined("ROOT_PATH") or exit;
/** Blog article. */
$post = $POSTS[$ROUTE['params']['i']];
$body = (string) @file_get_contents(ROOT_PATH . '/content/posts/' . $post['slug'] . '.html');

// Anchor ids for h2s + table of contents
$toc = [];
$body = preg_replace_callback('#<h2>(.*?)</h2>#', function ($m) use (&$toc) {
    $id = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(strip_tags($m[1]))), '-');
    $toc[] = [$id, strip_tags($m[1])];
    return '<h2 id="' . $id . '">' . $m[1] . '</h2>';
}, $body);

$page_title = $post['title'] . ' | AM99 Blog';
$page_desc  = $post['excerpt'];
$body_class = 'page-post';
require ROOT_PATH . '/includes/header.php';

$hero = ['title' => $post['title'], 'intro' => $post['excerpt'], 'image' => $post['img'], 'eyebrow' => implode(' · ', $post['cats']), 'compact' => true, 'facts' => false,
    'crumbs' => [['Home', ''], ['Blog', 'blog/'], [$post['title'], null]]];
require ROOT_PATH . '/partials/page-hero.php';

$shareUrl = (isset($_SERVER['HTTP_HOST']) ? 'https://' . $_SERVER['HTTP_HOST'] : '') . url($post['url']);
$related = array_values(array_filter(array_map('service_by_label', $post['related'])));
$others = array_values(array_filter($POSTS, fn($p) => $p['slug'] !== $post['slug']));
?>
<div class="read-progress" aria-hidden="true"><i data-read-progress></i></div>

<article class="band bg-paper">
  <div class="container grid gap-14 lg:grid-cols-12 lg:gap-10">
    <!-- Aside -->
    <aside class="order-2 lg:order-1 lg:col-span-3">
      <div class="space-y-4 lg:sticky lg:top-10">
        <div class="border-t border-ink/15 pt-4">
          <div class="flex items-center gap-3 font-mono text-label uppercase text-ink/55"><time datetime="<?= e($post['iso']) ?>"><?= e($post['date']) ?></time><span class="h-1 w-1 rotate-45 bg-gold"></span><?= (int) $post['read'] ?> min</div>
          <?php if ($toc): ?>
            <p class="label mt-6 text-gold-700">In this article</p>
            <ol class="mt-3 text-[0.9375rem]">
              <?php foreach ($toc as $n => [$id, $t]): ?>
                <li><a href="#<?= e($id) ?>" class="flex gap-3 border-b border-ink/10 py-2.5 text-ink/70 transition-colors hover:text-ink"><span class="font-mono text-xs text-ink/35"><?= str_pad((string) ($n + 1), 2, '0', STR_PAD_LEFT) ?></span><?= e($t) ?></a></li>
              <?php endforeach; ?>
            </ol>
          <?php endif; ?>
        </div>
        <div class="flex items-center justify-between gap-2 border border-ink/15 p-1.5 pl-4">
          <span class="font-mono text-[0.625rem] uppercase tracking-[0.12em] text-ink/55">Share</span>
          <span class="flex gap-1">
            <a href="https://wa.me/?text=<?= e(rawurlencode($post['title'] . ' ' . $shareUrl)) ?>" target="_blank" rel="noopener" class="grid h-10 w-10 place-items-center bg-paper-2 hover:bg-gold" aria-label="Share on WhatsApp"><?= icon('whatsapp', 'h-4 w-4') ?></a>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= e(rawurlencode($shareUrl)) ?>" target="_blank" rel="noopener" class="grid h-10 w-10 place-items-center bg-paper-2 hover:bg-gold" aria-label="Share on Facebook"><?= icon('facebook', 'h-4 w-4') ?></a>
            <button type="button" class="grid h-10 w-10 place-items-center bg-paper-2 hover:bg-gold" data-copy-link="<?= e($shareUrl) ?>" aria-label="Copy link"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1"/></svg></button>
          </span>
        </div>
      </div>
    </aside>

    <!-- Body -->
    <div class="order-1 lg:order-2 lg:col-span-6">
      <div class="prose-am"><?= $body ?></div>
      <div class="ticks mt-14 border border-ink/10 bg-paper-2 p-6 md:p-8" data-reveal>
        <span class="label text-ink/60">Services in this article</span>
        <div class="mt-5">
          <?php foreach ($related as $r): ?>
            <a href="<?= e(url($r['url'])) ?>" class="group flex items-center gap-4 border-t border-ink/10 py-2.5">
              <span class="h-14 w-14 shrink-0 overflow-hidden"><?= media('svc-' . $r['slug'] . '-feature', ['class' => 'zoom-img h-full w-full object-cover', 'sizes' => '56px']) ?></span>
              <span class="flex-1"><?= e($r['label']) ?></span>
              <?= icon('arrow-ur', 'h-4 w-4 text-ink/40 transition-transform group-hover:rotate-45 group-hover:text-gold-700') ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- CTA card -->
    <div class="order-3 lg:col-span-3">
      <div class="ticks bg-ink p-6 text-white lg:sticky lg:top-10">
        <span class="label text-gold">Free site visit</span>
        <p class="mt-4 text-xl font-light leading-snug">Want advice for your own windows and doors?</p>
        <p class="mt-3 text-sm text-white/60">Our team can visit, measure and suggest options that match your space and budget.</p>
        <div class="mt-6 flex flex-col gap-2">
          <?= btn('Get a Free Quote', '#contact', 'gold', ['class' => 'w-full']) ?>
          <?= btn($SITE['phone'], $SITE['phone_href'], 'line-light', ['icon' => 'phone', 'arrow' => false, 'class' => 'w-full']) ?>
        </div>
      </div>
    </div>
  </div>
</article>

<!-- More articles -->
<section class="band bg-paper-2">
  <div class="container">
    <?= sec_head('Keep reading', 'From the blog', 'text-ink/60') ?>
    <div class="mt-12 flex flex-wrap items-end justify-between gap-6 md:mt-16">
      <h2 class="text-h2 font-light" data-reveal>More guides from AM99</h2>
      <div data-reveal><?= btn('All Articles', 'blog/', 'line') ?></div>
    </div>
    <div class="mt-12 grid gap-x-6 gap-y-14 md:grid-cols-3" data-stagger>
      <?php foreach (array_slice($others, 0, 3) as $post) require ROOT_PATH . '/partials/post-card.php'; ?>
    </div>
  </div>
</section>

<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'BlogPosting', 'headline' => $POSTS[$ROUTE['params']['i']]['title'], 'datePublished' => $POSTS[$ROUTE['params']['i']]['iso'], 'image' => asset('img/' . $POSTS[$ROUTE['params']['i']]['img'] . '.webp'), 'author' => ['@type' => 'Organization', 'name' => $SITE['name']], 'publisher' => ['@type' => 'Organization', 'name' => $SITE['name']]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>

<?php
$quote = ['index' => 'Contact', 'source' => 'blog-post'];
require ROOT_PATH . '/sections/home/contact.php';
require ROOT_PATH . '/includes/footer.php';
