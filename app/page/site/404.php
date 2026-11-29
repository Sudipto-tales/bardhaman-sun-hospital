<?php
$url = static fn (string $path = ''): string => e(base_url($path));
?>
<section class="sec" style="padding-top:clamp(30px,4vw,60px)">
  <div class="wrap">
    <div class="bento" style="grid-auto-rows:auto">
      <article class="tile tile--deep s8 r2 nf" style="justify-content:center;align-items:center;min-height:420px;text-align:center">
        <span class="nf__code">404</span>
        <h1 style="color:#fff;font-size:clamp(1.8rem,3.4vw,2.8rem)">This page isn’t here</h1>
        <p style="opacity:.85;max-width:44ch"><?= e($notFoundMessage ?: 'It may have moved when the website was rebuilt. Everything below still works.') ?></p>
        <div class="dlg__row" style="justify-content:center"><a class="btn btn--grad" href="<?= $url('/') ?>"><i class="fa-solid fa-house"></i> Home page</a><a class="btn btn--ghost" href="<?= $url('contact') ?>">Contact us</a></div>
      </article>
      <a class="tile tile--c2 tile--link s4" href="tel:<?= e($site['emergency']['digits']) ?>"><span class="tile__go"><i class="fa-solid fa-phone"></i></span><span class="tile__ico"><i class="fa-solid fa-truck-medical"></i></span><h3>Emergency, 24×7</h3><p translate="no"><?= e($site['emergency']['number']) ?></p></a>
      <a class="tile tile--c4 tile--link s2 m-half" href="<?= $url('doctors') ?>"><span class="tile__ico"><i class="fa-solid fa-user-doctor"></i></span><h3>Doctors</h3></a>
      <a class="tile tile--c3 tile--link s2 m-half" href="<?= $url('departments') ?>"><span class="tile__ico"><i class="fa-solid fa-stethoscope"></i></span><h3>Departments</h3></a>
    </div>
<?php if ($departments): ?>
    <div class="sec-head" style="margin-top:48px"><h2 style="font-size:clamp(1.6rem,2.6vw,2.2rem)">Looking for a department?</h2></div>
    <div class="chips chips--lg">
<?php foreach ($departments as $i => $d): ?>
      <a href="<?= $url($d['id']) ?>" style="text-decoration:none;padding:9px 14px;border-radius:999px;background:#fff;font-weight:600;font-size:.92rem;display:inline-flex;gap:8px;align-items:center"><i class="fa-solid <?= e($d['icon'] ?: 'fa-hospital') ?>" style="color:var(--<?= bento_tone($i) ?>)"></i> <?= e($d['name']) ?></a>
<?php endforeach; ?>
    </div>
<?php endif; ?>
  </div>
</section>
