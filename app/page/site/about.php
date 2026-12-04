<?php
$heading = static fn (array $section, string $fallback): string => trim((string) ($section['data']['title'] ?? '')) ?: $fallback;
$url = static fn (string $path = ''): string => e(base_url($path));
$tones = ['tile--grad', 'tile--deep', 'tile--c3', 'tile--c4', 'tile--c2', 'tile--c1'];
$since = $site['since'];
$orgShown = false;

App::render('site/bento/banner', [
    'crumb' => [['label' => 'About us']],
    'eyebrow' => 'About The Sun',
    'title' => 'Specialist care, <strong>close to home</strong>',
    'lead' => 'A multispeciality hospital in Bardhaman, so families don’t have to travel to Kolkata for heart surgery, a spine operation or a high-risk delivery.',
    'image' => $bannerImage,
    'imageAlt' => 'Inside The Sun Hospital',
    'badge' => $since !== '' ? ['value' => 'Since ' . $since, 'label' => 'caring for Bardhaman'] : null,
    'actions' => [
        ['href' => base_url('departments'), 'label' => 'Explore departments', 'icon' => 'fa-stethoscope'],
        ['href' => base_url('doctors'), 'label' => 'Meet the doctors', 'icon' => 'fa-user-doctor'],
    ],
    'stats' => $counters,
]);

foreach ($sections as $key => $section):
switch ($key):
case 'story': ?>
<section class="sec" id="story">
  <div class="wrap">
    <div class="intro">
      <article class="tile intro__txt r2">
        <span class="eyebrow">Our story</span>
        <h2><?= e($heading($section, 'Built by the district, for the district')) ?></h2>
<?php foreach ($storyBody ?: ['The hospital began with a simple rule: treatment starts before payment is discussed. That rule still shapes how it is run.'] as $p): ?>
        <p><?= e($p) ?></p>
<?php endforeach; ?>
        <div class="dlg__row tile__foot">
          <a class="btn btn--deep" href="<?= $url('facilities') ?>"><i class="fa-solid fa-hospital"></i> See our facilities</a>
          <a class="btn btn--line" href="<?= $url('contact') ?>">Visit us</a>
        </div>
      </article>
      <figure class="tile t-photo intro__img"><img src="<?= e($storyImage) ?>" alt="The Sun Hospital building" loading="lazy"><figcaption><i class="fa-solid fa-location-dot"></i> <?= e(implode(', ', array_slice($site['address'], 1)) ?: implode(', ', $site['address'])) ?></figcaption></figure>
    </div>
    <div class="bento" style="margin-top:var(--gap);grid-auto-rows:auto">
      <div class="tile tile--sun s3 m-half"><span class="tile__big" data-count="<?= (int) $deptCount ?>"><?= (int) $deptCount ?></span><span class="tile__label">Specialities under one roof</span></div>
      <div class="tile tile--tint4 s3 m-half"><span class="tile__ico" style="background:var(--c4);color:#fff"><i class="fa-solid fa-clock"></i></span><h3>24×7 emergency</h3><p class="muted">Treatment starts before payment.</p></div>
      <div class="tile tile--tint3 s3 m-half"><span class="tile__ico" style="background:var(--c3);color:#fff"><i class="fa-solid fa-language"></i></span><h3>Bangla first</h3><p class="muted">Doctors explain in the language you’re comfortable in.</p></div>
      <div class="tile tile--tint1 s3 m-half"><span class="tile__ico" style="background:var(--c1);color:#fff"><i class="fa-solid fa-code-branch"></i></span><h3><?= count($site['branches']) ?: 1 ?> branch<?= count($site['branches']) === 1 ? '' : 'es' ?></h3><p class="muted"><?= e(implode(' · ', array_column($site['branches'], 'name')) ?: 'Bardhaman') ?></p></div>
    </div>
  </div>
</section>
<?php break;

case 'purpose':
    $pillars = (array) ($purpose['pillars'] ?? []);
    if (!$pillars) {
        break;
    } ?>
<section class="sec" id="purpose">
  <div class="wrap">
    <div class="sec-head"><div><span class="eyebrow">Our purpose</span><h2><?= e($heading($section, 'Why we’re here')) ?></h2></div><p>What we promise every patient who walks through the door.</p></div>
    <div class="bento" style="grid-auto-rows:auto">
<?php foreach ($pillars as $i => $p): ?>
      <article class="tile <?= ['tile--grad', 'tile--deep', 'tile--c3'][$i % 3] ?> s4" style="min-height:300px">
        <span class="tile__ico"><i class="fa-solid <?= e($p['icon'] ?? 'fa-heart') ?>"></i></span>
        <h3 style="font-size:clamp(1.4rem,2.2vw,1.9rem);font-weight:800;margin-top:auto"><?= e($p['title'] ?? '') ?></h3>
        <p style="opacity:.93"><?= e($p['text'] ?? '') ?></p>
        <i class="fa-solid <?= e($p['icon'] ?? 'fa-heart') ?> tile__bg" aria-hidden="true"></i>
      </article>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php break;

case 'values':
    $items = (array) ($values['values'] ?? []);
    if (!$items) {
        break;
    } ?>
<section class="sec" id="values">
  <div class="wrap">
    <div class="sec-head"><div><span class="eyebrow">How we work</span><h2><?= e($heading($section, 'What we hold ourselves to')) ?></h2></div><p>Audited every month — not framed on a wall.</p></div>
    <div class="bento bento--feat">
<?php foreach ($items as $i => $v): $tone = [0 => 'tile--c1', 4 => 'tile--c4'][$i % 6] ?? ''; ?>
      <article class="tile feat feat--num <?= $tone ?> s4">
        <span class="tile__ico"><i class="fa-solid <?= e($v['icon'] ?? 'fa-check') ?>"></i></span>
        <h3><?= e($v['title'] ?? '') ?></h3>
        <p><?= e($v['text'] ?? '') ?></p>
      </article>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php break;

case 'milestones':
    $rows = (array) ($milestones['milestones'] ?? []);
    if (!$rows) {
        break;
    } ?>
<section class="sec" id="milestones">
  <div class="wrap">
    <div class="sec-head">
      <div><span class="eyebrow">Milestones</span><h2><?= e($heading($section, 'One building at a time')) ?></h2></div>
      <div class="arrows">
        <button type="button" onclick="document.getElementById('tl').scrollBy({left:-400,behavior:'smooth'})" aria-label="Earlier"><i class="fa-solid fa-arrow-left"></i></button>
        <button type="button" onclick="document.getElementById('tl').scrollBy({left:400,behavior:'smooth'})" aria-label="Later"><i class="fa-solid fa-arrow-right"></i></button>
      </div>
    </div>
    <ol class="tl" id="tl">
<?php foreach ($rows as $i => $m): ?>
      <li class="tl__item" style="--tone:var(--<?= bento_tone($i) ?>)"><span class="tl__year"><?= e($m['year'] ?? '') ?></span><span class="tl__dot"></span><p><?= e($m['text'] ?? '') ?></p></li>
<?php endforeach; ?>
    </ol>
  </div>
</section>
<?php break;

case 'in-practice': ?>
<section class="sec" id="testimonials">
  <div class="wrap">
    <div class="sec-head"><div><span class="eyebrow">In practice</span><h2><?= e($heading($section, 'What families tell us')) ?></h2></div><a class="btn btn--line" href="<?= $url('contact') ?>">Share your experience</a></div>
    <div class="bento" style="grid-auto-rows:minmax(150px,auto)">
<?php if (!empty($practice['photoA'])): ?>
      <figure class="tile t-photo s4 r2" style="margin:0"><img src="<?= e(site_url((string) $practice['photoA'])) ?>" alt="A consultation at The Sun Hospital" loading="lazy"></figure>
<?php endif; ?>
<?php $score = $reviews['score'] ?? ($practice['rating'] ?? ''); if ($score !== ''): ?>
      <div class="gsum s4 r2" style="grid-column:span 4">
        <div class="gsum__brand"><i class="fa-brands fa-google" style="color:#4285F4"></i><b>Google rating</b></div>
        <div class="gsum__score"><span><?= e((string) $score) ?></span></div>
        <div data-rating="<?= e((string) ($reviews['rating'] ?? $score)) ?>"></div>
        <p><?= !empty($reviews['count']) ? e($reviews['countLabel']) . ' reviews on Google' : 'Average rating from patients' ?></p>
<?php if (!empty($reviews['url'])): ?>
        <div class="gsum__btns"><a class="btn btn--grad" href="<?= e($reviews['url']) ?>" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square"></i> Read on Google</a></div>
<?php endif; ?>
      </div>
<?php endif; ?>
<?php if (!empty($practice['photoB'])): ?>
      <figure class="tile t-photo s4 r2" style="margin:0"><img src="<?= e(site_url((string) $practice['photoB'])) ?>" alt="The surgical team in a theatre" loading="lazy"></figure>
<?php endif; ?>
    </div>
<?php if ($testimonials): ?>
    <div class="quotes" style="margin-top:var(--gap)">
<?php foreach (array_slice($testimonials, 0, 3) as $i => $t): $tone = [0 => 'tile--deep', 3 => 'tile--c4'][$i] ?? ''; ?>
      <figure class="tile quote <?= $tone ?>" style="margin:0">
        <span class="stars" style="--fill:<?= ((int) ($t['rating'] ?: 5)) * 20 ?>%" role="img" aria-label="<?= (int) ($t['rating'] ?: 5) ?> out of 5 stars"><span>★★★★★</span><span aria-hidden="true">★★★★★</span></span>
        <blockquote>“<?= e($t['text']) ?>”</blockquote>
        <footer><?php if (!empty($t['photo'])): ?><img src="<?= e(site_url((string) $t['photo'])) ?>" alt="" loading="lazy"><?php else: ?><span class="av"><?= e(mb_substr($t['name'], 0, 1)) ?></span><?php endif; ?><span><b><?= e($t['name']) ?></b><small><?= e($t['role'] ?? '') ?></small></span></footer>
      </figure>
<?php endforeach; ?>
    </div>
<?php endif; ?>
  </div>
</section>
<?php break;

case 'careers-cta':
    App::render('site/bento/org-chart');
    $orgShown = true;
    App::render('site/bento/cta', [
        'id' => 'careers',
        'eyebrow' => 'Careers',
        'title' => e($heading($section, 'Work with us')),
        'text' => (string) ($careersCta['body'] ?? 'Consultant, nursing, technician and support roles open through the year.'),
        'tone' => 'deep',
        'icon' => 'fa-briefcase-medical',
        'actions' => array_filter([
            ['href' => base_url('careers'), 'label' => 'See open roles', 'icon' => 'fa-briefcase'],
            $careersEmail !== '' ? ['href' => 'mailto:' . $careersEmail, 'label' => $careersEmail, 'icon' => 'fa-paper-plane'] : null,
        ]),
    ]);
    break;
endswitch;
endforeach;

if (!$orgShown) {
    App::render('site/bento/org-chart');
}

if ($facilities): ?>
<section class="sec" id="inside">
  <div class="wrap">
    <div class="sec-head"><div><span class="eyebrow">Inside the hospital</span><h2>What you’ll find here</h2></div><a class="btn btn--line" href="<?= $url('facilities') ?>">All facilities</a></div>
    <div class="bento" style="grid-auto-rows:auto">
<?php foreach ($facilities as $i => $f): ?>
      <article class="tile fac s4 m-half"><span class="tile__ico"><i class="fa-solid <?= e($f['icon'] ?: 'fa-hospital') ?>"></i></span><h3><?= e($f['title']) ?></h3><p><?= e($f['text']) ?></p></article>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif;
