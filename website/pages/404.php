<?php defined("ROOT_PATH") or exit;
$page_title = 'Page Not Found | AM99 Windows & Doors';
$page_desc  = 'The page you were looking for could not be found.';
$body_class = 'page-404';
require ROOT_PATH . '/includes/header.php';
?>
<section class="relative isolate flex min-h-[100svh] items-end overflow-hidden bg-deep text-white">
  <div class="absolute inset-0 -z-20"><?= media('page-projects-banner', ['class' => 'hero-img h-full w-full object-cover opacity-45', 'eager' => true]) ?></div>
  <div class="absolute inset-0 -z-10 bg-gradient-to-b from-deep/60 to-deep"></div>
  <div class="pointer-events-none absolute inset-0 -z-10 hidden md:block" aria-hidden="true">
    <div class="container grid h-full grid-cols-4"><span class="border-l border-white/10"></span><span class="border-l border-white/10"></span><span class="border-l border-white/10"></span><span class="border-x border-white/10"></span></div>
  </div>
  <div class="container pb-[calc(var(--pill-h)+3rem+env(safe-area-inset-bottom))] pt-32">
    <p class="label text-white/70" data-hero style="--i:0">Error 404</p>
    <h1 class="mt-5 max-w-[16ch] text-display font-light text-balance" data-hero style="--i:1">This page isn’t here.</h1>
    <div class="mt-8 grid gap-6 border-t border-white/15 pt-6 md:grid-cols-12 md:items-end" data-hero style="--i:2">
      <p class="text-white/65 md:col-span-5">The link may be old or mistyped. Try one of these instead.</p>
      <div class="flex flex-wrap gap-2 md:col-span-7 md:justify-end">
        <?= btn('Back to Home', '', 'gold') ?>
        <?= btn('Our Services', 'services/', 'line-light') ?>
        <?= btn('Contact Us', 'contact-us/', 'line-light') ?>
      </div>
    </div>
  </div>
</section>
<?php require ROOT_PATH . '/includes/footer.php';
