<?php defined("ROOT_PATH") or exit;
/**
 * Section header: ◆ label row with hairline + index, then heading and optional intro side by side.
 * @var array $sh  label, index?, title, intro?, dark? (bool), align? ('split'|'stack')
 */
$dark  = !empty($sh['dark']);
$stack = ($sh['align'] ?? 'split') === 'stack';
?>
<?= sec_head($sh['label'], $sh['index'] ?? '', $dark ? 'text-white/60' : 'text-ink/60') ?>
<div class="mt-12 grid gap-6 md:mt-16 lg:grid-cols-12 lg:items-end lg:gap-8">
  <h2 class="text-h2 font-light text-balance <?= $stack ? 'lg:col-span-9' : 'lg:col-span-7' ?>" data-reveal><?= e($sh['title']) ?></h2>
  <?php if (!empty($sh['intro'])): ?>
    <p class="<?= $dark ? 'text-white/60' : 'text-ink/65' ?> <?= $stack ? 'max-w-2xl lg:col-span-8' : 'lg:col-span-4 lg:col-start-9' ?>" data-reveal><?= e($sh['intro']) ?></p>
  <?php endif; ?>
</div>
