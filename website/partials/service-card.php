<?php defined("ROOT_PATH") or exit;
/**
 * Service card with image.
 * @var array $card  slug, title?, desc?, cat_label?, num?, size? ('lg'|'md'), dark? (bool)
 */
$s  = service_index()[$card['slug']];
$lg = ($card['size'] ?? 'md') === 'lg';
$dk = !empty($card['dark']);
?>
<a href="<?= e(url($s['url'])) ?>" class="group block" data-reveal>
  <div class="relative overflow-hidden <?= $lg ? 'aspect-[4/5]' : 'aspect-[4/3]' ?>">
    <?= media('svc-' . $card['slug'] . '-feature', ['class' => 'zoom-img h-full w-full object-cover', 'sizes' => '(min-width:1024px) 33vw, (min-width:640px) 50vw, 100vw']) ?>
    <span class="absolute left-0 top-0 bg-paper px-3 py-1.5 font-mono text-[0.625rem] uppercase tracking-[0.12em] text-ink"><?= e($card['cat_label'] ?? $GLOBALS['SERVICES'][$s['cat']]['title']) ?></span>
    <span class="absolute bottom-0 right-0 grid h-11 w-11 place-items-center bg-deep text-white transition-colors group-hover:bg-gold group-hover:text-ink"><?= icon('arrow-ur', 'h-4 w-4') ?></span>
  </div>
  <div class="mt-5 flex items-baseline gap-3">
    <?php if (!empty($card['num'])): ?><span class="font-mono text-label <?= $dk ? 'text-gold' : 'text-gold-700' ?>"><?= e($card['num']) ?></span><?php endif; ?>
    <h3 class="text-[1.4rem] font-light leading-tight tracking-tight transition-colors <?= $dk ? 'group-hover:text-gold' : 'group-hover:text-gold-700' ?>"><?= e($card['title'] ?? $s['label']) ?></h3>
  </div>
  <?php if (!empty($card['desc'])): ?><p class="mt-2.5 line-clamp-3 text-[0.9375rem] leading-relaxed <?= $dk ? 'text-white/60' : 'text-ink/65' ?>"><?= e($card['desc']) ?></p><?php endif; ?>
  <span class="mt-4 inline-flex items-center gap-2 border-b <?= $dk ? 'border-white/30' : 'border-ink/30' ?> pb-1 font-mono text-label uppercase">Explore service<?= icon('arrow', 'h-3.5 w-3.5 transition-transform group-hover:translate-x-1') ?></span>
</a>
