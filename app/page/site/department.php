<?php
$d = $department;
$name = (string) $d['name'];
$short = bento_short_name($name);
$url = static fn (string $path = ''): string => e(base_url($path));
$conditions = bento_list((array) ($d['conditions'] ?? []));
$checks = bento_list((array) ($d['checks'] ?? []));
$paragraphs = bento_list((array) ($d['introBody'] ?? []), 'paragraph');
$procedures = array_values(array_filter((array) ($d['procedures'] ?? []), static fn ($p) => trim((string) ($p['title'] ?? '')) !== ''));
$badge = (array) ($d['badge'] ?? []);
$title = trim((string) ($d['titleLead'] ?? '')) !== ''
    ? e($d['titleLead']) . (trim((string) ($d['titleStrong'] ?? '')) !== '' ? ' <strong>' . e($d['titleStrong']) . '</strong>' : '')
    : e($name);

$stats = $counters ?: array_values(array_filter([
    $doctors ? ['value' => (string) count($doctors), 'label' => count($doctors) === 1 ? 'Consultant' : 'Consultants', 'icon' => 'fa-user-doctor'] : null,
    $procedures ? ['value' => (string) count($procedures), 'label' => 'Procedures & clinics', 'icon' => 'fa-kit-medical'] : null,
    $conditions ? ['value' => (string) count($conditions), 'label' => 'Conditions treated', 'icon' => 'fa-notes-medical'] : null,
    ['value' => '24×7', 'label' => 'Emergency cover', 'icon' => 'fa-truck-medical'],
]));

App::render('site/bento/banner', [
    'crumb' => [['label' => 'Departments', 'href' => base_url('departments')], ['label' => $name]],
    'eyebrow' => $name,
    'title' => $title,
    'lead' => e(strip_tags((string) ($d['lead'] ?? ''))),
    'tone' => $tone,
    'icon' => $d['icon'] ?: 'fa-hospital',
    'image' => (string) ($d['banner'] ?? ''),
    'imageAlt' => $name . ' at The Sun Hospital',
    'chips' => bento_list((array) ($d['chips'] ?? [])),
    'actions' => [
        ['open' => 'dlg-book', 'pick' => $d['id'], 'label' => 'Book in ' . $short, 'icon' => 'fa-calendar-check', 'style' => 'btn--white'],
        $doctors ? ['href' => '#team', 'label' => 'Meet the team', 'icon' => 'fa-user-doctor'] : ['href' => 'tel:' . $site['reception']['digits'], 'label' => $site['reception']['number'], 'icon' => 'fa-phone'],
    ],
    'stats' => $stats,
]);

if ($paragraphs || $checks): ?>
<section class="sec" id="overview">
  <div class="wrap">
    <div class="intro">
      <article class="tile intro__txt">
        <span class="eyebrow" style="color:var(--<?= e($tone) ?>)">About the department</span>
        <h2><?= trim((string) ($d['introTitle'] ?? '')) !== '' ? strip_tags((string) $d['introTitle'], '<strong><em>') : e($name) ?></h2>
<?php foreach ($paragraphs as $p): ?>
        <p><?= e($p) ?></p>
<?php endforeach; ?>
<?php if ($checks): ?>
        <ul class="checks"><?php foreach ($checks as $c): ?><li><?= e($c) ?></li><?php endforeach; ?></ul>
<?php endif; ?>
      </article>
      <div class="intro__side">
<?php if (!empty($d['introImg'])): ?>
        <figure class="tile t-photo" style="margin:0;min-height:280px"><img src="<?= e(site_url((string) $d['introImg'])) ?>" alt="<?= e($name) ?>" loading="lazy"></figure>
<?php endif; ?>
<?php if (!empty($badge['title'])): ?>
        <article class="tile tile--c2">
          <span class="live-dot">Act fast</span>
          <h3 style="font-size:1.5rem;font-weight:800"><i class="fa-solid <?= e($badge['icon'] ?? 'fa-truck-medical') ?>"></i> <?= e($badge['title']) ?></h3>
          <p><?= e($badge['text'] ?? '') ?></p>
          <a class="btn btn--white" href="tel:<?= e($site['emergency']['digits']) ?>" translate="no"><i class="fa-solid fa-phone"></i> <?= e($site['emergency']['number']) ?></a>
        </article>
<?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php endif;

if ($procedures): ?>
<section class="sec" id="procedures">
  <div class="wrap">
    <div class="sec-head"><div><span class="eyebrow" style="color:var(--<?= e($tone) ?>)">What we do</span><h2>Procedures &amp; clinics</h2></div><p>Diagnosis, treatment and follow-up — under one roof.</p></div>
    <div class="bento bento--feat">
<?php foreach ($procedures as $i => $p): ?>
      <article class="tile feat feat--num s4<?= $i === 0 ? ' tile--' . e($tone) : '' ?>">
        <span class="tile__ico"<?= $i === 0 ? '' : ' style="background:color-mix(in srgb,var(--' . e($tone) . ') 14%,white);color:var(--' . e($tone) . ')"' ?>><i class="fa-solid <?= e($p['icon'] ?? 'fa-kit-medical') ?>"></i></span>
        <h3><?= e($p['title']) ?></h3>
        <p><?= e($p['text'] ?? '') ?></p>
      </article>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif;

if ($conditions): ?>
<section class="sec" id="conditions">
  <div class="wrap">
    <div class="bento" style="grid-auto-rows:auto">
      <article class="tile s8" style="padding:clamp(24px,3.4vw,44px)">
        <span class="eyebrow" style="color:var(--<?= e($tone) ?>)">Conditions</span>
        <h2 style="font-size:clamp(1.7rem,3vw,2.4rem)"><?= e(($d['conditionsTitle'] ?? '') ?: 'Conditions we treat') ?></h2>
<?php if (!empty($d['conditionsLead'])): ?>
        <p class="muted"><?= e($d['conditionsLead']) ?></p>
<?php endif; ?>
        <div class="chips chips--lg" style="margin-top:8px"><?php foreach ($conditions as $c): ?><span><i class="fa-solid fa-circle-check" style="color:var(--<?= e($tone) ?>)"></i> <?= e($c) ?></span><?php endforeach; ?></div>
      </article>
      <article class="tile tile--deep s4" style="justify-content:flex-end">
        <span class="tile__ico"><i class="fa-solid fa-calendar-check"></i></span>
        <h3 style="font-size:1.6rem;font-weight:800">No referral needed</h3>
        <p style="opacity:.9">If your symptom is on this list, book the <?= e($short) ?> clinic directly.</p>
        <button class="btn btn--grad" data-open="dlg-book" data-pick="<?= e($d['id']) ?>"><i class="fa-solid fa-calendar-check"></i> Book in <?= e($short) ?></button>
      </article>
    </div>
  </div>
</section>
<?php endif;

if ($doctors): ?>
<section class="sec" id="team">
  <div class="wrap">
    <div class="sec-head"><div><span class="eyebrow" style="color:var(--<?= e($tone) ?>)">Your doctors</span><h2>The <?= e($short) ?> team</h2></div><a class="btn btn--line" href="<?= $url('doctors') ?>?department=<?= e(rawurlencode($d['id'])) ?>">All doctors</a></div>
    <div class="docs docs--grid">
<?php foreach ($doctors as $doc) {
    App::render('site/bento/doctor-card', ['d' => $doc]);
} ?>
    </div>
  </div>
</section>
<?php endif;

if ($testimonials): ?>
<section class="sec" id="stories">
  <div class="wrap">
    <div class="sec-head"><div><span class="eyebrow" style="color:var(--<?= e($tone) ?>)">Patient stories</span><h2>From the <?= e($short) ?> ward</h2></div></div>
    <div class="bento" style="grid-auto-rows:auto">
<?php $quotes = array_slice($testimonials, 0, 3); $spans = [1 => ['s12'], 2 => ['s6', 's6'], 3 => ['s6', 's3', 's3']][count($quotes)]; ?>
<?php foreach ($quotes as $i => $t): ?>
      <figure class="tile quote <?= $spans[$i] ?><?= $i === 0 ? ' tile--' . e($tone) : '' ?>" style="margin:0">
        <span class="stars" style="--fill:<?= ((int) ($t['rating'] ?: 5)) * 20 ?>%" role="img" aria-label="<?= (int) ($t['rating'] ?: 5) ?> out of 5 stars"><span>★★★★★</span><span aria-hidden="true">★★★★★</span></span>
        <blockquote>“<?= e($t['text']) ?>”</blockquote>
        <footer><span class="av"><?= e(mb_substr($t['name'], 0, 1)) ?></span><span><b><?= e($t['name']) ?></b><small><?= e($t['role'] ?? '') ?></small></span></footer>
      </figure>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif;

App::render('site/bento/faq', ['faqs' => $faqs, 'site' => $site, 'title' => $short . ': common questions']);

if ($related): ?>
<section class="sec" id="related">
  <div class="wrap">
    <div class="sec-head"><div><span class="eyebrow">Explore</span><h2>Other departments</h2></div><a class="btn btn--line" href="<?= $url('departments') ?>">All departments</a></div>
    <div class="bento" style="grid-auto-rows:auto">
<?php foreach ($related as $r): $rt = $tones[$r['id']] ?? 'c1'; ?>
      <a class="tile tile--link s3 m-half" href="<?= $url($r['id']) ?>" style="min-height:170px">
        <span class="tile__go"><i class="fa-solid fa-arrow-right"></i></span>
        <span class="tile__ico" style="background:color-mix(in srgb,var(--<?= $rt ?>) 14%,white);color:var(--<?= $rt ?>)"><i class="fa-solid <?= e($r['icon'] ?: 'fa-hospital') ?>"></i></span>
        <h3 style="margin-top:auto"><?= e($r['name']) ?></h3>
      </a>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif;
