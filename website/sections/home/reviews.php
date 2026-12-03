<?php defined("ROOT_PATH") or exit;
/** @var array $REVIEWS @var array $SITE @var array|null $GREVIEWS */
$live = $GREVIEWS && !empty($GREVIEWS['reviews']);
$cards = $live
    ? $GREVIEWS['reviews']
    : array_map(fn($r) => ['rating' => 5, 'text' => $r[0], 'name' => $r[1], 'photo' => '', 'author_url' => '', 'when' => $r[2], 'url' => ''], $REVIEWS);
$readUrl  = $GREVIEWS['maps_url'] ?? $SITE['map_link'];
$writeUrl = $GREVIEWS['write_url'] ?? $SITE['map_link'];
?>
<section class="band overflow-hidden bg-paper" id="reviews">
  <div class="container">
    <?= sec_head('Client stories', '08 — Google reviews', 'text-ink/60') ?>

    <div class="mt-12 grid gap-8 md:mt-16 lg:grid-cols-12 lg:items-end">
      <div class="lg:col-span-6">
        <h2 class="stmt" data-reveal>What our clients say about working with AM99.</h2>
      </div>
      <div class="flex flex-col gap-5 lg:col-span-5 lg:col-start-8" data-reveal>
        <!-- Google rating summary -->
        <a href="<?= e($readUrl) ?>" target="_blank" rel="noopener" class="group flex items-center gap-4 border border-ink/15 p-4 transition-colors hover:border-ink">
          <span class="grid h-12 w-12 shrink-0 place-items-center bg-white"><?= icon('google', 'h-6 w-6') ?></span>
          <?php if ($GREVIEWS && $GREVIEWS['count'] > 0): ?>
            <span class="min-w-0 flex-1">
              <span class="flex flex-wrap items-center gap-x-3"><span class="text-3xl font-light leading-none"><?= e(number_format($GREVIEWS['rating'], 1)) ?></span><?= stars($GREVIEWS['rating']) ?></span>
              <span class="mt-1 block text-sm text-ink/60"><?= e(number_format($GREVIEWS['count'])) ?> reviews on Google</span>
            </span>
          <?php else: ?>
            <span class="min-w-0 flex-1">
              <span class="block">Google Business Profile</span>
              <span class="mt-0.5 block text-sm text-ink/60">Read our reviews on Google</span>
            </span>
          <?php endif; ?>
          <?= icon('arrow-ur', 'h-4 w-4 shrink-0 text-ink/40 transition-transform group-hover:rotate-45') ?>
        </a>
        <div class="flex flex-wrap items-center justify-between gap-3">
          <div class="flex gap-2">
            <?= btn('Write a Review', $writeUrl, 'ink', ['ext' => true, 'arrow' => false]) ?>
            <?= btn('Read All', $readUrl, 'line', ['ext' => true, 'ar' => 'arrow-ur', 'aria' => 'Read all reviews on Google']) ?>
          </div>
          <div class="hidden gap-2 sm:flex">
            <button type="button" class="grid h-12 w-12 place-items-center border border-ink/20 transition-colors hover:bg-ink hover:text-paper" data-rev-prev aria-label="Previous review"><?= icon('arrow', 'h-4 w-4 rotate-180') ?></button>
            <button type="button" class="grid h-12 w-12 place-items-center border border-ink/20 transition-colors hover:bg-ink hover:text-paper" data-rev-next aria-label="Next review"><?= icon('arrow', 'h-4 w-4') ?></button>
          </div>
        </div>
      </div>
    </div>

    <div class="no-scrollbar -mx-5 mt-12 flex snap-x snap-mandatory gap-3 overflow-x-auto scroll-px-5 px-5 pb-2 md:-mx-8 md:mt-16 md:gap-5 md:scroll-px-8 md:px-8" data-rev-track data-lenis-prevent-horizontal>
      <?php foreach ($cards as $r): ?>
        <figure class="review-card ticks w-[86%] shrink-0 snap-start sm:w-[calc(50%-10px)] lg:w-[calc(33.333%-14px)]">
          <div class="flex items-center justify-between">
            <?= stars((float) $r['rating']) ?>
            <?= icon('google', 'h-5 w-5') ?>
          </div>
          <blockquote class="mt-6 flex-1 text-[1.125rem] font-light leading-snug md:text-[1.25rem]">
            <p class="line-clamp-[8]">“<?= e($r['text']) ?>”</p>
          </blockquote>
          <figcaption class="mt-8 flex items-center gap-4 border-t border-ink/10 pt-5">
            <?php if ($r['photo']): ?>
              <img src="<?= e($r['photo']) ?>" alt="" width="44" height="44" loading="lazy" referrerpolicy="no-referrer" class="h-11 w-11 rounded-full object-cover">
            <?php else: ?>
              <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-ink text-gold"><?= e(mb_substr($r['name'], 0, 1)) ?></span>
            <?php endif; ?>
            <span class="min-w-0">
              <?php if ($r['author_url']): ?>
                <a href="<?= e($r['author_url']) ?>" target="_blank" rel="noopener nofollow" class="block truncate hover:underline"><?= e($r['name']) ?></a>
              <?php else: ?>
                <span class="block truncate"><?= e($r['name']) ?></span>
              <?php endif; ?>
              <span class="block text-sm text-ink/55"><?= e($r['when']) ?></span>
            </span>
          </figcaption>
        </figure>
      <?php endforeach; ?>

      <!-- Write-a-review card -->
      <div class="ticks flex w-[86%] shrink-0 snap-start flex-col justify-between bg-ink p-6 text-white sm:w-[calc(50%-10px)] md:p-8 lg:w-[calc(33.333%-14px)]">
        <div>
          <span class="inline-flex items-center gap-2 bg-white px-3 py-1.5 text-sm text-ink"><?= icon('google', 'h-4 w-4') ?> Google Reviews</span>
          <p class="mt-8 text-2xl font-light leading-snug">Worked with AM99? Share your experience on Google.</p>
          <p class="mt-3 text-sm text-white/55">Your feedback helps other homeowners and businesses in Lahore choose with confidence.</p>
        </div>
        <div class="mt-10 flex flex-col gap-2">
          <?= btn('Write a Review', $writeUrl, 'gold', ['ext' => true, 'class' => 'w-full']) ?>
          <?= btn('Read All Reviews', $readUrl, 'line-light', ['ext' => true, 'class' => 'w-full', 'ar' => 'arrow-ur']) ?>
        </div>
      </div>
    </div>

    <?php if ($live): ?>
      <p class="mt-6 text-xs text-ink/45">Reviews from Google, shown as published on our Google Business Profile.</p>
    <?php endif; ?>
  </div>
</section>
