<?php
$tone = $tone ?? 'grad';
$actions = $actions ?? [];
?>
<section class="sec"<?= !empty($id) ? ' id="' . e($id) . '"' : '' ?>>
  <div class="wrap">
    <div class="cta cta--<?= e($tone) ?>">
      <div class="cta__txt">
<?php if (!empty($eyebrow)): ?>
        <span class="eyebrow"><?= e($eyebrow) ?></span>
<?php endif; ?>
        <h2><?= $title ?></h2>
<?php if (!empty($text)): ?>
        <p><?= e($text) ?></p>
<?php endif; ?>
      </div>
      <div class="cta__btns">
<?php foreach ($actions as $i => $a): ?>
<?php $cls = 'btn ' . ($i === 0 ? 'btn--white' : 'btn--ghost'); ?>
<?php if (!empty($a['open'])): ?>
        <button class="<?= $cls ?>" type="button" data-open="<?= e($a['open']) ?>"<?= !empty($a['pick']) ? ' data-pick="' . e($a['pick']) . '"' : '' ?>><i class="fa-solid <?= e($a['icon'] ?? 'fa-calendar-check') ?>"></i> <?= e($a['label']) ?></button>
<?php else: ?>
        <a class="<?= $cls ?>" href="<?= e($a['href']) ?>"<?= str_starts_with((string) $a['href'], 'tel:') ? ' translate="no"' : '' ?>><i class="fa-solid <?= e($a['icon'] ?? 'fa-arrow-right') ?>"></i> <?= e($a['label']) ?></a>
<?php endif; ?>
<?php endforeach; ?>
      </div>
      <i class="fa-solid <?= e($icon ?? 'fa-heart-pulse') ?> cta__art" aria-hidden="true"></i>
    </div>
  </div>
</section>
