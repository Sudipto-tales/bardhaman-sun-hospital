<?php
$street = $site['address'][1] ?? ($site['address'][0] ?? '');
?>
<a class="skip" href="#top">Skip to content</a>
<div class="strip" translate="no">
  <div class="wrap">
    <a class="strip__sos" href="tel:<?= e($site['emergency']['digits']) ?>"><i class="fa-solid fa-truck-medical"></i> Emergency 24×7: <?= e($site['emergency']['number']) ?></a>
    <div class="strip__info">
<?php if ($street !== ''): ?>
      <span><i class="fa-solid fa-location-dot"></i> <?= e(trim($street . ', Bardhaman', ', ')) ?></span>
<?php endif; ?>
<?php if ($site['reception']['number'] !== ''): ?>
      <a href="tel:<?= e($site['reception']['digits']) ?>"><i class="fa-solid fa-phone"></i> <?= e($site['reception']['number']) ?></a>
<?php endif; ?>
<?php if ($site['email'] !== ''): ?>
      <a href="mailto:<?= e($site['email']) ?>"><i class="fa-solid fa-envelope"></i> <?= e($site['email']) ?></a>
<?php endif; ?>
    </div>
  </div>
</div>

<header class="header">
  <div class="wrap">
    <a class="brand" href="<?= e(base_url('/')) ?>" translate="no">
      <img src="<?= e($site['logo']) ?>" alt="">
      <span><b><?= e($site['name']) ?></b><small>Multispeciality · Bardhaman</small></span>
    </a>
    <nav class="nav" aria-label="Main">
<?php foreach ($nav as $item): ?>
      <a href="<?= e($item['href']) ?>"<?= $item['active'] ? ' aria-current="page"' : '' ?><?= $item['external'] ? ' target="_blank" rel="noopener"' : '' ?>><?= e($item['label']) ?></a>
<?php endforeach; ?>
    </nav>
    <div class="langdd" translate="no">
      <button class="langdd__btn" type="button" aria-haspopup="true" aria-expanded="false" aria-label="Language"><i class="fa-solid fa-globe"></i><span class="langdd__cur">বাংলা</span><i class="fa-solid fa-chevron-down langdd__chev"></i></button>
      <div class="langdd__list" role="menu" hidden>
        <button type="button" role="menuitemradio" data-lang="bn"><b>বাংলা</b><small>Bengali</small></button>
        <button type="button" role="menuitemradio" data-lang="en"><b>English</b><small>English</small></button>
        <button type="button" role="menuitemradio" data-lang="as"><b>অসমীয়া</b><small>Assamese</small></button>
      </div>
    </div>
    <button class="btn btn--grad" data-open="dlg-book"><i class="fa-solid fa-calendar-check"></i><span>Book appointment</span></button>
    <button class="burger" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="menu"><i class="fa-solid fa-bars"></i></button>
  </div>
</header>

<nav class="menu" id="menu" aria-label="Mobile">
  <button class="menu__x" type="button" aria-label="Close menu"><i class="fa-solid fa-xmark"></i></button>
<?php foreach ($nav as $item): ?>
  <a href="<?= e($item['href']) ?>"<?= $item['active'] ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a>
<?php endforeach; ?>
  <div class="menu__foot">
    <a class="btn btn--grad" href="tel:<?= e($site['emergency']['digits']) ?>" translate="no"><i class="fa-solid fa-truck-medical"></i> <?= e($site['emergency']['number']) ?></a>
    <div class="lang" role="group" aria-label="Language" translate="no">
      <button type="button" data-lang="bn">বাংলা</button><button type="button" data-lang="en">English</button><button type="button" data-lang="as">অসমীয়া</button>
    </div>
  </div>
</nav>
