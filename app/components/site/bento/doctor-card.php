<?php
$days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
$search = mb_strtolower(implode(' ', [$d['name'], $d['spec'], $d['qual'], $d['deptName']]));
?>
<article class="doc" id="<?= e($d['slug']) ?>" style="--tone:var(--<?= e($d['tone']) ?>)" data-doc-card data-dept="<?= e($d['dept']) ?>" data-days="<?= e(implode(',', $d['days'])) ?>" data-q="<?= e($search) ?>">
  <div class="doc__top"><?php if ($d['deptName'] !== ''): ?><span class="doc__dept"><?= e($d['deptName']) ?></span><?php endif; ?><span class="av-lg"><?php if ($d['photo'] !== ''): ?><img src="<?= e($d['photo']) ?>" alt="" loading="lazy"><?php else: ?><?= e(bento_initials($d['name'])) ?><?php endif; ?></span></div>
  <div class="doc__body">
    <h3><?= e($d['name']) ?></h3>
    <span class="doc__spec"><?= e($d['spec']) ?></span>
<?php if ($d['qual'] !== ''): ?>
    <span class="doc__q"><?= e($d['qual']) ?></span>
<?php endif; ?>
<?php if ($d['days']): ?>
    <span class="doc__days" aria-label="OPD days: <?= e(implode(', ', $d['days'])) ?>"><?php foreach ($days as $day): ?><i<?= in_array($day, $d['days'], true) ? ' class="on"' : '' ?>><?= $day[0] ?></i><?php endforeach; ?></span>
<?php endif; ?>
    <div class="doc__btns"><button type="button" data-doc="<?= e($d['slug']) ?>">Profile</button><?php if ($d['book']): ?><button type="button" class="solid" data-doc="<?= e($d['slug']) ?>" data-direct>Book</button><?php endif; ?></div>
  </div>
</article>
