<?php defined("ROOT_PATH") or exit; /** @var array $POSTS */ ?>
<section class="band bg-paper" id="insights">
  <div class="container">
    <?= sec_head('Latest insights', '10 — From the blog', 'text-ink/60') ?>
    <div class="mt-12 flex flex-wrap items-end justify-between gap-6 md:mt-16">
      <h2 class="text-h2 max-w-2xl font-light text-balance" data-reveal>Guides for choosing windows, doors and glass</h2>
      <div data-reveal><?= btn('Read the Blog', 'blog/', 'line') ?></div>
    </div>
    <div class="mt-12 grid gap-12 md:mt-14 md:grid-cols-3 md:gap-6" data-stagger>
      <?php foreach (array_slice($POSTS, 0, 3) as $post) require ROOT_PATH . '/partials/post-card.php'; ?>
    </div>
  </div>
</section>
