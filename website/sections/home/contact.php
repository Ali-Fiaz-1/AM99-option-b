<?php defined("ROOT_PATH") or exit;
/** @var array $SITE @var array $SERVICES */
$sent = isset($_GET['sent']);
$quote = $quote ?? [];
$q_title = $quote['title'] ?? 'Request a Free Quote';
$q_intro = $quote['intro'] ?? 'Share a few details and our team will call you back to discuss your windows, doors and glass.';
$q_service = $quote['service'] ?? '';
$q_index = $quote['index'] ?? 'Contact';
$q_source = $quote['source'] ?? 'home';
$formErr = isset($_GET['error']);
?>
<section class="band on-dark relative isolate overflow-hidden bg-ink text-white" id="contact">
  <div class="pointer-events-none absolute inset-0 -z-10 hidden md:block" aria-hidden="true">
    <div class="container grid h-full grid-cols-4"><span class="border-l border-white/[.05]"></span><span class="border-l border-white/[.05]"></span><span class="border-l border-white/[.05]"></span><span class="border-x border-white/[.05]"></span></div>
  </div>
  <div class="container">
    <?= sec_head('Get in touch', $q_index, 'text-white/60') ?>

    <div class="mt-12 grid gap-12 md:mt-16 lg:grid-cols-12 lg:gap-10">
      <!-- Info + map -->
      <div class="lg:col-span-5">
        <h2 class="stmt" data-reveal><?= e($q_title) ?></h2>
        <p class="mt-6 max-w-md text-white/60" data-reveal><?= e($q_intro) ?></p>

        <ul class="mt-10 border-t border-white/10" data-reveal>
          <li class="flex gap-4 border-b border-white/10 py-4"><?= icon('pin', 'mt-0.5 h-5 w-5 shrink-0 text-gold') ?><span class="text-white/80"><?= e($SITE['address']) ?></span></li>
          <li class="flex gap-4 border-b border-white/10 py-4"><?= icon('phone', 'mt-0.5 h-5 w-5 shrink-0 text-gold') ?><a href="<?= e($SITE['phone_href']) ?>" class="link-u text-white/80 hover:text-white"><?= e($SITE['phone']) ?></a></li>
          <li class="flex gap-4 border-b border-white/10 py-4"><?= icon('clock', 'mt-0.5 h-5 w-5 shrink-0 text-gold') ?><span class="text-white/80"><?= e($SITE['hours']) ?></span></li>
        </ul>
        <div class="mt-6 grid grid-cols-2 gap-2 sm:flex sm:flex-wrap" data-reveal>
          <?= btn('WhatsApp', $SITE['whatsapp'], 'wa', ['ext' => true, 'icon' => 'whatsapp', 'arrow' => false, 'class' => 'w-full sm:w-auto']) ?>
          <?= btn('Call Now', $SITE['phone_href'], 'line-light', ['icon' => 'phone', 'arrow' => false, 'class' => 'w-full sm:w-auto']) ?>
        </div>

        <!-- Google map (iframe loads only when scrolled near) -->
        <div class="mt-10 border border-white/10" data-reveal>
          <div class="aspect-[16/10] w-full bg-deep" data-map="<?= e($SITE['map_embed']) ?>" data-map-title="Map showing AM99 Office, AR Complex, Ring Road, Lahore">
            <div class="flex h-full items-center justify-center font-mono text-label uppercase text-white/40">Map loads on scroll…</div>
          </div>
          <div class="flex items-center justify-between gap-4 border-t border-white/10 px-4 py-2">
            <span class="flex items-center gap-2 text-sm text-white/70"><?= icon('google', 'h-4 w-4') ?> Find us on Google</span>
            <a href="<?= e($SITE['map_link']) ?>" target="_blank" rel="noopener" class="link-u py-3 font-mono text-label uppercase text-gold">Directions →</a>
          </div>
        </div>
      </div>

      <!-- Form -->
      <div class="lg:col-span-6 lg:col-start-7">
        <form action="<?= e(url('api/contact.php')) ?>" method="post" class="ticks relative border border-white/10 bg-deep/60 p-6 md:p-10" data-contact-form novalidate data-reveal>
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="source" value="<?= e($q_source) ?>">
          <input type="hidden" name="return" value="<?= e(strtok($_SERVER['REQUEST_URI'] ?? '/', '?')) ?>">
          <div class="absolute -left-[9999px]" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

          <p class="label mb-6 text-white/50">Quote request</p>
          <div class="grid gap-x-6 gap-y-7 sm:grid-cols-2">
            <div class="field sm:col-span-2">
              <input type="text" id="f-name" name="name" placeholder=" " required maxlength="120" autocomplete="name">
              <label for="f-name">Full Name *</label>
              <p class="err">Please enter your name.</p>
            </div>
            <div class="field">
              <input type="tel" id="f-phone" name="phone" placeholder=" " required maxlength="30" autocomplete="tel" inputmode="tel">
              <label for="f-phone">Phone *</label>
              <p class="err">Please enter a valid phone number.</p>
            </div>
            <div class="field">
              <input type="email" id="f-email" name="email" placeholder=" " maxlength="160" autocomplete="email">
              <label for="f-email">Email</label>
              <p class="err">Please enter a valid email address.</p>
            </div>
            <div class="field sm:col-span-2">
              <select id="f-service" name="service">
                <option value=""></option>
                <?php foreach ($SERVICES as $svc): ?>
                  <optgroup label="<?= e($svc['title']) ?>">
                    <?php foreach ($svc['items'] as [$label]): ?><option<?= $label === $q_service ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
                  </optgroup>
                <?php endforeach; ?>
              </select>
              <label for="f-service">Service</label>
              <span class="pointer-events-none absolute right-0 top-7 text-white/50"><?= icon('chev', 'h-4 w-4') ?></span>
            </div>
            <div class="field sm:col-span-2">
              <textarea id="f-message" name="message" rows="4" placeholder=" " maxlength="3000" class="resize-none"></textarea>
              <label for="f-message">Message</label>
            </div>
          </div>

          <div class="mt-9 flex flex-wrap items-center justify-between gap-5">
            <p class="max-w-xs text-xs text-white/45">We only use your details to respond to your enquiry.</p>
            <button type="submit" class="btn btn-gold" data-submit><span data-submit-text>Send Request</span><span class="ar"><?= icon('arrow', 'h-4 w-4') ?></span></button>
          </div>

          <div class="mt-6 border px-4 py-3 text-sm <?= $sent ? 'border-gold/40 bg-gold/10 text-gold-300' : ($formErr ? 'border-red-400/40 bg-red-400/10 text-red-200' : 'hidden') ?>" data-form-status role="status" aria-live="polite">
            <?= $sent ? 'Thank you — your request has been received. Our team will call you back shortly.' : ($formErr ? 'Sorry, we could not send your request. Please call us on ' . e($SITE['phone']) . '.' : '') ?>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
