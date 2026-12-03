<?php defined("ROOT_PATH") or exit;
/** About Us — "About us" section of the content doc. */
$A = $CONTENT['about'];
$page_title = 'About AM99 | 20 Years of Glass, Window & Door Solutions in Lahore';
$page_desc  = mb_strimwidth($A['intro'], 0, 158, '…');
$body_class = 'page-about';
require ROOT_PATH . '/includes/header.php';

$hero = ['title' => $A['title'], 'intro' => $A['intro'], 'image' => 'page-about-banner','eyebrow' => '20 years of experience',
    'crumbs' => [['Home', ''], ['About Us', null]]];
require ROOT_PATH . '/partials/page-hero.php';

$P = $A['paras']; // 0 idea, 1 experience, 2 today, 3 group+leader, 4 lahore, 5 success
?>

<!-- Story -->
<section class="band bg-paper">
  <div class="container">
    <?= sec_head('Our Story', '20 years of experience', 'text-ink/60') ?>
    <h2 class="stmt mx-auto mt-14 max-w-5xl text-center md:mt-20" data-reveal><?= e($A['h2']) ?></h2>

    <div class="mt-16 grid gap-14 md:mt-24 lg:grid-cols-12 lg:gap-10">
      <div class="lg:col-span-5">
        <div class="lg:sticky lg:top-10">
          <div class="grid grid-cols-12 items-end gap-3 sm:gap-4">
            <div class="arch col-span-7 aspect-[3/4]" data-mask><?= media('page-about-intro', ['class' => 'h-full w-full object-cover', 'sizes' => '(min-width:1024px) 24vw, 58vw']) ?></div>
            <div class="col-span-5 flex flex-col gap-3 sm:gap-4">
              <div class="ticks flex aspect-square flex-col justify-between bg-ink p-4 text-white" data-reveal>
                <span class="font-mono text-[0.5625rem] uppercase tracking-[0.12em] text-white/55">Since day one</span>
                <span><span class="block text-[clamp(2rem,4vw,3.25rem)] font-light leading-none"><span data-count="20">20</span><span class="text-gold">+</span></span><span class="mt-1 block font-mono text-[0.5625rem] uppercase tracking-[0.12em] text-white/60">Years</span></span>
              </div>
              <div class="arch aspect-[3/4]" data-mask style="--i:1"><?= media('about-arched-interior', ['alt' => 'Pair of white arched windows installed in a cream residential room', 'class' => 'h-full w-full object-cover object-[62%_50%]', 'sizes' => '20vw']) ?></div>
            </div>
          </div>
        </div>
      </div>
      <div class="lg:col-span-6 lg:col-start-7">
        <p class="text-[clamp(1.35rem,2.2vw,1.75rem)] font-light leading-snug" data-reveal><?= e($P[0]) ?></p>
        <?php foreach (array_slice($P, 1, 2) as $p): ?><p class="mt-6 text-ink/70" data-reveal><?= e($p) ?></p><?php endforeach; ?>
        <blockquote class="mt-10 border-l-2 border-gold bg-paper-2 p-6 md:p-8" data-reveal>
          <p class="text-ink/75"><?= e($P[3]) ?></p>
        </blockquote>
        <?php foreach (array_slice($P, 4) as $p): ?><p class="mt-6 text-ink/70" data-reveal><?= e($p) ?></p><?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php $stats_idx = 'Since day one'; require ROOT_PATH . '/sections/home/stats.php'; ?>

<!-- Leadership -->
<section class="band bg-paper-2">
  <div class="container">
    <?= sec_head('Our Promise', 'AM99 Windows & Doors', 'text-ink/60') ?>
    <div class="mt-12 grid items-center gap-12 md:mt-16 lg:grid-cols-12">
      <div class="lg:col-span-6">
        <p class="stmt" data-reveal><?= e($A['tagline']) ?></p>
      </div>
      <div class="lg:col-span-5 lg:col-start-8">
        <div class="ticks border border-ink/10 bg-paper p-3" data-reveal>
          <div class="relative aspect-[4/3] overflow-hidden"><?= media('proj-medical-complex', ['class' => 'h-full w-full object-cover', 'sizes' => '(min-width:1024px) 40vw, 100vw']) ?></div>
          <div class="p-4 pt-5">
            <span class="font-mono text-[0.625rem] uppercase tracking-[0.12em] text-gold-700">Part of</span>
            <p class="mt-2 text-xl font-light"><?= e($SITE['parent']) ?></p>
            <p class="mt-2 text-sm text-ink/60">All projects undertaken by AM99 Group contribute to and enhance the portfolio, experience, and credibility of AM99 Windows and Doors.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
$why = ['title' => 'Thoughtful Design. Quality Workmanship. Professional Installation.', 'intro' => 'Choosing the right glass and window company matters. AM99 focuses on practical solutions, careful execution, and dependable project assistance to help bring your ideas to life.',
    'items' => array_map(fn($w) => ['t' => $w[1], 'd' => $w[2], 'icon' => $w[0]], $WHY), 'index' => 'The AM99 difference'];
require ROOT_PATH . '/partials/why.php';

$explore = ['title' => 'Complete Glass, Window & Door Solutions Under One Roof', 'label' => 'What We Do', 'bg' => 'bg-paper'];
require ROOT_PATH . '/partials/explore.php';

$quote = ['index' => 'Contact', 'source' => 'about'];
require ROOT_PATH . '/sections/home/contact.php';
require ROOT_PATH . '/includes/footer.php';
