<?php defined("ROOT_PATH") or exit;
/** Contact Us. */
$page_title = 'Contact AM99 Windows & Doors | Lahore';
$page_desc  = 'Call, message or visit the AM99 office on Ring Road, Lahore. Monday to Saturday, 9:00 AM to 6:00 PM.';
$body_class = 'page-contact';
require ROOT_PATH . '/includes/header.php';

$hero = ['title' => 'Contact Us', 'intro' => 'Call, message or visit our Lahore office and our team will get back to you.', 'image' => 'page-contact-banner', 'eyebrow' => 'Get in touch',
    'crumbs' => [['Home', ''], ['Contact Us', null]], 'compact' => true, 'cta' => 'Send a Request', 'cta_url' => 'contact-us/#contact'];
require ROOT_PATH . '/partials/page-hero.php';

$cards = [
    ['pin', 'Visit Our Office', $SITE['address'], $SITE['map_link'], 'Get directions', true],
    ['phone', 'Call Us', $SITE['phone'], $SITE['phone_href'], 'Call now', false],
    ['whatsapp', 'WhatsApp', 'Message us on WhatsApp', $SITE['whatsapp'], 'Start chat', true],
    ['clock', 'Opening Hours', $SITE['hours'], null, '', false],
];
?>

<section class="band bg-paper">
  <div class="container">
    <?php $sh = ['label' => 'Get in Touch', 'index' => 'Lahore office', 'title' => 'We Would Love to Hear From You', 'intro' => 'Whether it is a single window or a full building, tell us about your project — by phone, WhatsApp, or a visit to our office.']; require ROOT_PATH . '/partials/section-head.php'; ?>

    <div class="mt-14 grid border-l border-t border-ink/10 sm:grid-cols-2 lg:grid-cols-4" data-stagger>
      <?php foreach ($cards as [$ic, $t, $v, $href, $act, $ext]): ?>
        <<?= $href ? 'a href="' . e($href) . '"' . ($ext ? ' target="_blank" rel="noopener"' : '') : 'div' ?> class="ticks group flex flex-col border-b border-r border-ink/10 p-6 transition-colors <?= $href ? 'hover:bg-paper-2' : '' ?>" data-reveal>
          <span class="grid h-12 w-12 place-items-center bg-ink text-gold"><?= icon($ic, 'h-5 w-5') ?></span>
          <span class="mt-8 font-mono text-[0.625rem] uppercase tracking-[0.12em] text-ink/50"><?= e($t) ?></span>
          <span class="mt-2 text-lg leading-snug"><?= e($v) ?></span>
          <?php if ($ic === 'clock'): ?><span class="mt-auto flex items-center gap-2 pt-6 font-mono text-label uppercase text-ink/70" data-status><span class="status-dot" data-status-dot></span><span data-status-text>Mon–Sat 9–6</span></span><?php endif; ?>
          <?php if ($act): ?><span class="mt-auto inline-flex items-center gap-2 pt-6 font-mono text-label uppercase text-gold-700"><?= e($act) ?> <?= icon('arrow', 'h-3.5 w-3.5 transition-transform group-hover:translate-x-1') ?></span><?php endif; ?>
        </<?= $href ? 'a' : 'div' ?>>
      <?php endforeach; ?>
    </div>

    <!-- Map -->
    <div class="relative mt-6 border border-ink/10" data-reveal>
      <div class="aspect-[4/5] w-full bg-paper-3 sm:aspect-[16/8]" data-map="<?= e($SITE['map_embed']) ?>" data-map-title="Map showing AM99 Office, AR Complex, Ring Road, Lahore" data-map-light>
        <div class="flex h-full items-center justify-center font-mono text-label uppercase text-ink/40">Map loads on scroll…</div>
      </div>
      <div class="ticks absolute inset-x-3 bottom-3 flex flex-wrap items-center justify-between gap-4 bg-deep p-4 pl-5 text-white sm:bottom-auto sm:left-auto sm:right-4 sm:top-4 sm:w-[360px] sm:flex-col sm:items-start">
        <span>
          <span class="flex items-center gap-2 font-mono text-[0.625rem] uppercase tracking-[0.12em] text-gold"><?= icon('google', 'h-4 w-4') ?> AM99 Office</span>
          <span class="mt-2 block text-sm text-white/80"><?= e($SITE['address']) ?></span>
        </span>
        <?= btn('Get Directions', $SITE['map_link'], 'gold', ['ext' => true, 'ar' => 'arrow-ur']) ?>
      </div>
    </div>

    <!-- Follow -->
    <div class="mt-6 flex flex-wrap items-center justify-between gap-4 bg-ink p-4 pl-6 text-white" data-reveal>
      <span class="label text-white/60">Follow us</span>
      <span class="flex gap-2">
        <?php foreach ([['facebook', 'AM99 on Facebook'], ['instagram', 'AM99 on Instagram'], ['whatsapp', 'Chat on WhatsApp']] as [$k, $lbl]): ?>
          <a href="<?= e($SITE[$k]) ?>" target="_blank" rel="noopener" class="grid h-12 w-12 place-items-center border border-white/15 transition-colors hover:border-gold hover:bg-gold hover:text-ink" aria-label="<?= e($lbl) ?>"><?= icon($k, 'h-5 w-5') ?></a>
        <?php endforeach; ?>
      </span>
    </div>
  </div>
</section>

<?php
$quote = ['index' => 'Quote', 'source' => 'contact'];
require ROOT_PATH . '/sections/home/contact.php';
require ROOT_PATH . '/includes/footer.php';
