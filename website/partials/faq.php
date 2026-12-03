<?php defined("ROOT_PATH") or exit;
/**
 * FAQ accordion with FAQPage schema.
 * @var array $faq  title, intro?, items [[q, a]...], image?, label?, index?, search? (bool), groups? [[name, items]], bg?
 */
$groups = $faq['groups'] ?? [['', $faq['items']]];
$all = array_merge(...array_map(fn($g) => $g[1], $groups));
$n = 0;
$fs = $GLOBALS['SITE'];
?>
<section class="band <?= e($faq['bg'] ?? 'bg-paper') ?>" id="faqs">
  <div class="container">
    <?= sec_head($faq['label'] ?? 'FAQs', $faq['index'] ?? '', 'text-ink/60') ?>
    <div class="mt-12 grid gap-12 md:mt-16 lg:grid-cols-12 lg:gap-10">
      <div class="lg:col-span-4">
        <div class="lg:sticky lg:top-10">
          <h2 class="text-h2 font-light text-balance" data-reveal><?= e($faq['title']) ?></h2>
          <p class="mt-6 text-ink/65" data-reveal><?= e($faq['intro'] ?? 'Planning new windows or doors? Here are the questions we hear most often. Still unsure? Our team is one call away.') ?></p>
          <div class="mt-8 flex flex-wrap gap-2" data-reveal>
            <?= btn($fs['phone'], $fs['phone_href'], 'ink', ['icon' => 'phone', 'arrow' => false]) ?>
            <?= btn('WhatsApp', $fs['whatsapp'], 'line', ['icon' => 'whatsapp', 'arrow' => false, 'ext' => true]) ?>
          </div>
          <?php if (!empty($faq['more'])): ?>
            <a href="<?= e(url('faqs/')) ?>" class="link-u mt-6 inline-block font-mono text-label uppercase text-gold-700" data-reveal>View all FAQs →</a>
          <?php endif; ?>
          <?php if (!empty($faq['image'])): ?>
            <div class="relative mt-12 hidden aspect-[4/5] max-w-[320px] lg:block" data-mask>
              <div class="arch absolute inset-0"><?= media($faq['image'], ['class' => 'h-full w-full object-cover', 'sizes' => '320px']) ?></div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="lg:col-span-7 lg:col-start-6">
        <?php if (!empty($faq['search'])): ?>
          <label class="mb-8 flex items-center gap-3 border border-ink/15 bg-white/50 px-5 py-3.5 focus-within:border-ink" data-reveal>
            <svg class="h-5 w-5 shrink-0 text-ink/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <span class="sr-only">Search questions</span>
            <input type="search" placeholder="Search — e.g. double glazing, measurement, hours" class="w-full bg-transparent text-base outline-none placeholder:text-ink/40" data-faq-search>
          </label>
          <p class="mb-6 hidden text-ink/60" data-faq-empty>No questions match. <a href="<?= e(url('contact-us/')) ?>" class="link-u text-ink">Ask our team →</a></p>
        <?php endif; ?>
        <div data-faq>
          <?php foreach ($groups as [$gname, $items]): ?>
            <?php if ($gname): ?><h3 class="mb-2 mt-10 font-mono text-label uppercase tracking-[0.14em] text-gold-700 first:mt-0" data-faq-group><?= e($gname) ?></h3><?php endif; ?>
            <?php foreach ($items as [$q, $a]): $open = $n === 0; ?>
              <div class="faq-item <?= $open ? 'is-open' : '' ?>">
                <h3>
                  <button type="button" class="faq-btn" aria-expanded="<?= $open ? 'true' : 'false' ?>" aria-controls="faq-<?= $n ?>" id="faq-q-<?= $n ?>">
                    <span class="flex gap-4 md:gap-5"><span class="mt-1.5 font-mono text-label text-gold-700"><?= str_pad((string) ($n + 1), 2, '0', STR_PAD_LEFT) ?></span><span><?= e($q) ?></span></span>
                    <span class="faq-icon" aria-hidden="true"></span>
                  </button>
                </h3>
                <div class="faq-panel" id="faq-<?= $n ?>" role="region" aria-labelledby="faq-q-<?= $n ?>">
                  <div><p class="max-w-2xl pb-6 pl-9 text-ink/70 md:pl-11"><?= e($a) ?></p></div>
                </div>
              </div>
            <?php $n++; endforeach; ?>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
  <script type="application/ld+json"><?= json_encode([
      '@context' => 'https://schema.org', '@type' => 'FAQPage',
      'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $all),
  ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</section>
