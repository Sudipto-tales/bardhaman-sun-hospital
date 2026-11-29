<?php
$tel = static fn (array $p): string => 'tel:' . $p['digits'];
$url = static fn (string $path = ''): string => e(base_url($path));
?>
<section class="pre-foot">
  <div class="wrap">
    <div class="pre-foot__grid">
      <a class="pf pf--c2" href="<?= e($tel($site['emergency'])) ?>" translate="no"><i class="fa-solid fa-truck-medical"></i><span><small>Emergency, 24×7</small><b><?= e($site['emergency']['number']) ?></b></span></a>
      <button class="pf pf--c1" type="button" data-open="dlg-book"><i class="fa-solid fa-calendar-check"></i><span><small>Book a visit</small><b>Request a call-back</b></span></button>
      <a class="pf pf--c3" href="https://wa.me/<?= e(ltrim($site['whatsapp'], '+')) ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i><span><small>Message us</small><b>WhatsApp reception</b></span></a>
      <a class="pf pf--c4" href="<?= $url('contact') ?>#map"><i class="fa-solid fa-diamond-turn-right"></i><span><small>Find us</small><b>Directions &amp; map</b></span></a>
    </div>
  </div>
</section>

<footer class="foot">
  <div class="wrap">
    <div class="foot__grid" style="--cols:<?= count($columns) + 1 ?>">
      <div>
        <div class="foot__brand" translate="no"><img src="<?= e($site['logo']) ?>" alt=""><b><?= e($site['name']) ?></b></div>
        <p>Specialist care in Bardhaman, so families don’t have to travel to Kolkata. <?= e(implode(', ', $site['address'])) ?>.</p>
<?php if ($site['social']): ?>
        <div class="foot__social">
<?php foreach ($site['social'] as $s): ?>
          <a href="<?= e($s['url']) ?>" aria-label="<?= e($s['label']) ?>" target="_blank" rel="noopener"><i class="<?= e($s['icon']) ?>"></i></a>
<?php endforeach; ?>
        </div>
<?php endif; ?>
      </div>
<?php foreach ($columns as $col): ?>
      <div><h4><?= e($col['title']) ?></h4><ul>
<?php foreach ($col['links'] as $link): ?>
        <li><a href="<?= e($link['href']) ?>"><?= e($link['label']) ?></a></li>
<?php endforeach; ?>
      </ul></div>
<?php endforeach; ?>
      <div><h4>Contact</h4><ul translate="no">
<?php if ($site['reception']['number'] !== ''): ?>
        <li><a href="<?= e($tel($site['reception'])) ?>"><i class="fa-solid fa-phone"></i> <?= e($site['reception']['number']) ?></a></li>
<?php endif; ?>
        <li><a href="<?= e($tel($site['emergency'])) ?>"><i class="fa-solid fa-truck-medical"></i> <?= e($site['emergency']['number']) ?></a></li>
<?php if ($site['email'] !== ''): ?>
        <li><a href="mailto:<?= e($site['email']) ?>"><i class="fa-solid fa-envelope"></i> <?= e($site['email']) ?></a></li>
<?php endif; ?>
<?php foreach (array_slice($hours, 0, 2) as $h): ?>
        <li><i class="fa-solid fa-clock"></i> <?= e($h['label']) ?>: <?= e($h['value']) ?></li>
<?php endforeach; ?>
      </ul></div>
    </div>
<?php if ($departments): ?>
    <div class="foot__depts">
<?php foreach ($departments as $d): ?>
      <a href="<?= $url($d['id']) ?>"><i class="fa-solid <?= e($d['icon'] ?: 'fa-hospital') ?>"></i> <?= e(bento_short_name($d['name'])) ?></a>
<?php endforeach; ?>
      <a href="<?= $url('departments') ?>" class="is-all">All departments <i class="fa-solid fa-arrow-right"></i></a>
    </div>
<?php endif; ?>
    <div class="foot__base"><span>© <?= date('Y') ?> <?= e($site['name']) ?>, Bardhaman</span><span><a href="<?= $url('terms') ?>">Terms</a> · <a href="<?= $url('privacy') ?>">Privacy</a> · <a href="<?= $url('sitemap.xml') ?>">Sitemap</a><?= $site['regNo'] !== '' ? ' · Reg. No. ' . e($site['regNo']) : '' ?></span></div>
  </div>
</footer>

<div class="fab">
  <a class="call" href="<?= e($tel($site['emergency'])) ?>" aria-label="Call emergency"><i class="fa-solid fa-phone"></i></a>
  <a class="wa" href="https://wa.me/<?= e(ltrim($site['whatsapp'], '+')) ?>" target="_blank" rel="noopener" aria-label="WhatsApp us"><i class="fa-brands fa-whatsapp"></i></a>
</div>
