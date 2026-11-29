<?php
$url = static fn (string $path = ''): string => e(base_url($path));
$stills = ['video/still-1.jpg', 'image/herobg1.jpg', 'video/still-2.jpg', 'video/still-3.jpg', 'video/still-4.jpg', 'image/herobg2.jpg'];
$still = static fn (int $i): string => base_url('assets/' . $stills[$i % count($stills)]);
$stack = array_slice($facilities, 0, 4);
$rest = array_slice($facilities, 4);

App::render('site/bento/banner', [
    'crumb' => [['label' => 'Facilities']],
    'eyebrow' => count($facilities) . ' services on site',
    'title' => 'Everything you need, <strong>on one campus</strong>',
    'lead' => 'Emergency, theatre, intensive care, laboratory, imaging and pharmacy inside the same building — so a patient never leaves the premises to get what they need.',
    'image' => $bannerImage,
    'imageAlt' => 'The Sun Hospital building',
    'badge' => ['value' => '24×7', 'label' => 'emergency & pharmacy'],
    'actions' => [
        ['href' => base_url('contact') . '#book', 'label' => 'Plan your visit', 'icon' => 'fa-calendar-check'],
        $labDiagnostics ? ['href' => base_url('pathology'), 'label' => 'Book a test', 'icon' => 'fa-flask-vial'] : ['href' => base_url('departments'), 'label' => 'Departments', 'icon' => 'fa-stethoscope'],
    ],
    'stats' => $counters,
]);
?>
<section class="sec" id="overview">
  <div class="wrap">
    <div class="intro">
      <article class="tile intro__txt">
        <span class="eyebrow">Our facilities</span>
        <h2>Infrastructure that <strong>keeps the clock on your side</strong></h2>
        <p>Most avoidable harm in a hospital comes from waiting — for a scan, a theatre, a bed. The building is laid out to remove those gaps: emergency opens onto radiology, and radiology onto the theatre corridor.</p>
        <p>Backup power and water treatment keep dialysis, ICU and theatres running through any outage.</p>
        <ul class="checks"><?php foreach (['Emergency next to radiology', 'Backup power for critical areas', 'Reverse-osmosis water plant', 'Central oxygen and suction', 'Lifts sized for trolleys', 'Accessible on every floor'] as $c): ?><li><?= $c ?></li><?php endforeach; ?></ul>
      </article>
      <div class="intro__side">
        <figure class="tile t-photo" style="margin:0;min-height:300px"><img src="<?= e($introImage ?: $still(2)) ?>" alt="<?= e($introImageAlt) ?>" loading="lazy"></figure>
        <article class="tile tile--deep"><span class="tile__ico"><i class="fa-solid fa-bolt"></i></span><h3 style="font-size:1.4rem;font-weight:800">Never off</h3><p style="opacity:.88">Generator cover for ICU, theatre and dialysis — every hour of the year.</p></article>
      </div>
    </div>
  </div>
</section>

<?php if ($stack): ?>
<section class="sec" id="services">
  <div class="wrap">
    <div class="sec-head"><div><span class="eyebrow">What’s on site</span><h2><?= count($facilities) ?> services, <strong>one roof</strong></h2></div><p>Keep scrolling — each one stops and stacks so you can read it.</p></div>
    <div class="stack">
<?php foreach ($stack as $i => $f): ?>
      <article class="scard" style="--n:<?= $i ?>">
        <div class="scard__body">
          <div class="scard__head"><span class="scard__ico"><i class="fa-solid <?= e($f['icon'] ?: 'fa-hospital') ?>"></i></span><span class="scard__count"><?= $i + 1 ?> / <?= count($facilities) ?></span></div>
          <h3><?= e($f['title']) ?></h3>
          <p><?= e($f['text']) ?></p>
          <div class="scard__btns" style="margin-top:auto"><button class="btn btn--white" data-open="dlg-book"><i class="fa-solid fa-calendar-check"></i> Book a visit</button><a class="btn btn--ghost" href="tel:<?= e($site['reception']['digits']) ?>" translate="no"><i class="fa-solid fa-phone"></i> <?= e($site['reception']['number']) ?></a></div>
        </div>
        <div class="scard__img">
          <img src="<?= e(site_url((string) ($f['image'] ?? ''), $still($i))) ?>" alt="<?= e($f['title']) ?>" loading="lazy">
          <div class="scard__badge"><b><i class="fa-solid <?= e($f['icon'] ?: 'fa-hospital') ?>"></i></b><?= e($f['title']) ?></div>
        </div>
      </article>
<?php endforeach; ?>
    </div>
<?php if ($rest): ?>
    <div class="bento" style="grid-auto-rows:auto">
<?php foreach ($rest as $i => $f): $tone = [0 => 'tile--c1', 5 => 'tile--c4'][$i % 6] ?? ''; ?>
      <article class="tile fac s3 m-half <?= $tone ?>"><span class="tile__ico"><i class="fa-solid <?= e($f['icon'] ?: 'fa-hospital') ?>"></i></span><h3><?= e($f['title']) ?></h3><p<?= $tone ? ' style="color:#fff;opacity:.9"' : '' ?>><?= e($f['text']) ?></p></article>
<?php endforeach; ?>
    </div>
<?php endif; ?>
  </div>
</section>
<?php endif; ?>

<section class="sec" id="visiting">
  <div class="wrap">
    <div class="sec-head"><div><span class="eyebrow">Visiting &amp; admission</span><h2>In plain terms</h2></div><p>Bring a photo ID, previous reports and your insurance card.</p></div>
    <div class="bento" style="grid-auto-rows:auto">
      <article class="tile tile--sun s4"><span class="tile__ico" style="background:var(--deep);color:#fff"><i class="fa-solid fa-user-group"></i></span><h3>Visiting hours</h3><div class="t-hours"><span><b>Wards</b> 5 – 7pm</span><span><b>ICU</b> 6 – 6.30pm</span><span><b>Attendants</b> One per bed</span></div></article>
      <article class="tile tile--c4 s4"><span class="tile__ico"><i class="fa-solid fa-bed"></i></span><h3>Admission desk</h3><p>Open 24 hours. Call ahead and your paperwork is ready when you arrive.</p></article>
      <article class="tile tile--c3 s4"><span class="tile__ico"><i class="fa-solid fa-shield-heart"></i></span><h3>Insurance desk</h3><p>Pre-authorisation raised by our team — cashless with <?= count(bento_partners()) ?> partners.</p></article>
      <article class="tile s3 m-half"><span class="tile__ico"><i class="fa-solid fa-pills"></i></span><h3>Pharmacy</h3><p class="muted">Open 24 hours</p></article>
      <article class="tile s3 m-half"><span class="tile__ico"><i class="fa-solid fa-mug-hot"></i></span><h3>Cafeteria</h3><p class="muted">Snacks and meals for families</p></article>
      <article class="tile s3 m-half"><span class="tile__ico"><i class="fa-solid fa-wheelchair"></i></span><h3>Accessible</h3><p class="muted">Ramps and lifts on every floor</p></article>
      <article class="tile s3 m-half"><span class="tile__ico"><i class="fa-solid fa-wifi"></i></span><h3>For visitors</h3><p class="muted">Wi-Fi and an attendant lounge</p></article>
    </div>
  </div>
</section>

<section class="sec" id="insurance">
  <div class="wrap">
    <div class="sec-head"><div><span class="eyebrow">Cashless</span><h2>Insurance &amp; schemes</h2></div><button class="btn btn--line" data-open="dlg-ins"><i class="fa-solid fa-magnifying-glass"></i> Check your cover</button></div>
    <div class="partners">
      <div class="pt-schemes" id="pt-schemes" style="grid-column:1/-1"></div>
      <article class="tile pt-ins" style="grid-column:1/-1"><div class="pt-ins__head"><h3>Insurers &amp; TPAs</h3></div><div class="pt-grid" id="pt-ins" style="grid-template-columns:repeat(auto-fill,minmax(260px,1fr))"></div></article>
    </div>
  </div>
</section>

<?php App::render('site/bento/cta', [
    'eyebrow' => 'Admissions',
    'title' => 'Planning an admission?',
    'text' => 'Call ahead and the admission desk will have your paperwork and insurance pre-approval ready before you arrive.',
    'icon' => 'fa-bed-pulse',
    'actions' => array_filter([
        ['open' => 'dlg-book', 'label' => 'Book an appointment', 'icon' => 'fa-calendar-check'],
        $callAction ? ['href' => $callAction['href'], 'label' => $callAction['label'], 'icon' => 'fa-phone'] : null,
    ]),
]);
