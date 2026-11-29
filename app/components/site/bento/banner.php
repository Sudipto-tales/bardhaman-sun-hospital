<?php
$crumb = $crumb ?? [];
$chips = array_values(array_filter(array_map('trim', (array) ($chips ?? []))));
$actions = $actions ?? [];
$stats = array_slice($stats ?? [], 0, 4);
$image = trim((string) ($image ?? ''));
$tone = $tone ?? 'deep';
$icon = $icon ?? '';
$statTones = ['c1', 'c4', 'c3', 'c2'];
?>
<section class="phero phero--<?= e($tone) ?><?= $image === '' ? ' phero--noimg' : '' ?><?= mb_strlen(strip_tags(html_entity_decode((string) $title))) > 40 ? ' phero--long' : '' ?>">
  <div class="wrap">
<?php if ($crumb): ?>
    <nav class="crumbs" aria-label="Breadcrumb"><ol>
      <li><a href="<?= e(base_url('/')) ?>"><i class="fa-solid fa-house"></i><span class="sr-only">Home</span></a></li>
<?php foreach ($crumb as $i => $c): ?>
      <li><?php if (!empty($c['href']) && $i < count($crumb) - 1): ?><a href="<?= e($c['href']) ?>"><?= e($c['label']) ?></a><?php else: ?><span aria-current="page"><?= e($c['label']) ?></span><?php endif; ?></li>
<?php endforeach; ?>
    </ol></nav>
<?php endif; ?>
    <div class="phero__grid">
      <div class="phero__main">
        <div class="phero__rays" aria-hidden="true"></div>
<?php if ($icon !== ''): ?>
        <i class="fa-solid <?= e($icon) ?> phero__art" aria-hidden="true"></i>
<?php endif; ?>
<?php if (!empty($eyebrow)): ?>
        <span class="eyebrow"><?= e($eyebrow) ?></span>
<?php endif; ?>
        <h1><?= $title ?></h1>
<?php if (!empty($lead)): ?>
        <p class="phero__lead"><?= $lead ?></p>
<?php endif; ?>
<?php if ($actions): ?>
        <div class="phero__actions">
<?php foreach ($actions as $i => $a): ?>
<?php $cls = 'btn ' . ($a['style'] ?? ($i === 0 ? 'btn--grad' : 'btn--ghost')); ?>
<?php if (!empty($a['open'])): ?>
          <button class="<?= e($cls) ?>" type="button" data-open="<?= e($a['open']) ?>"<?= !empty($a['pick']) ? ' data-pick="' . e($a['pick']) . '"' : '' ?>><?php if (!empty($a['icon'])): ?><i class="fa-solid <?= e($a['icon']) ?>"></i> <?php endif; ?><?= e($a['label']) ?></button>
<?php else: ?>
          <a class="<?= e($cls) ?>" href="<?= e($a['href']) ?>"<?= str_starts_with((string) $a['href'], 'tel:') ? ' translate="no"' : '' ?>><?php if (!empty($a['icon'])): ?><i class="fa-solid <?= e($a['icon']) ?>"></i> <?php endif; ?><?= e($a['label']) ?></a>
<?php endif; ?>
<?php endforeach; ?>
        </div>
<?php endif; ?>
<?php if ($chips): ?>
        <div class="chips phero__chips"><?php foreach ($chips as $c): ?><span><?= e($c) ?></span><?php endforeach; ?></div>
<?php endif; ?>
      </div>
<?php if ($image !== ''): ?>
      <figure class="phero__img"><img src="<?= e($image) ?>" alt="<?= e($imageAlt ?? '') ?>" fetchpriority="high"><?php if (!empty($badge)): ?><figcaption class="phero__badge"><b><?= e($badge['value']) ?></b><?= e($badge['label']) ?></figcaption><?php endif; ?></figure>
<?php elseif (!empty($side)): ?>
      <div class="phero__side"><?= $side ?></div>
<?php endif; ?>
<?php foreach ($stats as $i => $s): ?>
<?php $v = (string) ($s['value'] ?? ''); ?>
      <div class="tile tile--<?= $statTones[$i % 4] ?> phero__stat">
<?php if (!empty($s['icon'])): ?>
        <span class="tile__ico"><i class="fa-solid <?= e($s['icon']) ?>"></i></span>
<?php endif; ?>
        <span class="tile__big"<?= ctype_digit($v) ? ' data-count="' . e($v) . '" data-suffix="' . e((string) ($s['suffix'] ?? '')) . '"' : '' ?>><?= e($v . ($s['suffix'] ?? '')) ?></span>
        <span class="tile__label"><?= e($s['label'] ?? '') ?></span>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>
