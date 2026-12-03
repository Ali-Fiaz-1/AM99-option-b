<?php defined("ROOT_PATH") or exit; /** @var array $SITE */ ?>
<section class="relative isolate overflow-hidden bg-deep text-white" id="visit">
  <div class="absolute inset-0 -z-10">
    <?= img('proj-glass-entrance', 'Commercial double glass entrance doors with fixed side glazing', ['class' => 'h-full w-full object-cover opacity-60', 'sizes' => '100vw']) ?>
    <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(11,16,18,.92)_0%,rgba(11,16,18,.55)_55%,rgba(11,16,18,.35)_100%)]"></div>
  </div>
  <div class="container grid min-h-[78svh] items-end gap-10 py-20 md:py-28 lg:grid-cols-12 lg:gap-8">
    <div class="lg:col-span-7">
      <p class="label text-white/70" data-reveal>05 — Visit our office</p>
      <h2 class="stmt mt-6" data-reveal>A place to see frames, glass and finishes up close.</h2>
      <p class="mt-6 max-w-lg text-white/65" data-reveal>Drop by to talk through your project, compare aluminium and uPVC systems and see glass samples before you decide — or book a site visit and we’ll come to you.</p>
    </div>

    <div class="ticks border border-white/10 bg-paper p-6 text-ink md:p-8 lg:col-span-5 lg:col-start-8 xl:col-span-4 xl:col-start-9" data-reveal>
      <div class="flex items-center justify-between gap-4">
        <span class="label text-ink/55">AM99 Office</span>
        <span class="flex items-center gap-2 font-mono text-[0.625rem] uppercase tracking-[0.1em] text-ink/70" data-status><span class="status-dot" data-status-dot></span><span data-status-text>Mon–Sat 9–6</span></span>
      </div>
      <p class="mt-6 text-xl leading-snug"><?= e($SITE['address']) ?></p>
      <dl class="mt-6 space-y-2 border-t border-ink/10 pt-5 text-[0.9375rem] text-ink/70">
        <div class="flex justify-between gap-4"><dt>Monday – Saturday</dt><dd class="text-ink">9:00 AM – 6:00 PM</dd></div>
        <div class="flex justify-between gap-4"><dt>Sunday</dt><dd class="text-ink">Closed</dd></div>
        <div class="flex justify-between gap-4"><dt>Phone</dt><dd><a href="<?= e($SITE['phone_href']) ?>" class="link-u text-ink"><?= e($SITE['phone']) ?></a></dd></div>
      </dl>
      <div class="mt-7 grid grid-cols-2 gap-2">
        <?= btn('Directions', $SITE['map_link'], 'ink', ['ext' => true, 'class' => 'w-full', 'ar' => 'arrow-ur']) ?>
        <?= btn('WhatsApp', $SITE['whatsapp'], 'line', ['ext' => true, 'icon' => 'whatsapp', 'arrow' => false, 'class' => 'w-full']) ?>
      </div>
    </div>
  </div>
</section>
