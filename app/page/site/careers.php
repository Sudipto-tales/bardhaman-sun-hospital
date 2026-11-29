<?php
$heading = static fn (array $section, string $fallback): string => trim((string) ($section['data']['title'] ?? '')) ?: $fallback;
$url = static fn (string $path = ''): string => e(base_url($path));
$date = static fn ($d): string => $d ? date('j M', strtotime((string) $d)) : '';
$depts = array_values(array_unique(array_filter(array_column($jobs, 'dept'))));
$slug = static fn (string $s): string => trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($s)), '-');

App::render('site/bento/banner', [
    'crumb' => [['label' => 'Careers']],
    'eyebrow' => count($jobs) . ' open role' . (count($jobs) === 1 ? '' : 's'),
    'title' => 'Build your career <strong>close to home</strong>',
    'lead' => 'Consultant, nursing, technician and support roles — with funded training, rosters published a month ahead and promotion from inside first.',
    'image' => $bannerImage,
    'imageAlt' => 'The team at The Sun Hospital',
    'actions' => array_filter([
        ['href' => '#openings', 'label' => 'See open roles', 'icon' => 'fa-briefcase'],
        $careersEmail !== '' ? ['href' => 'mailto:' . $careersEmail, 'label' => 'Email HR', 'icon' => 'fa-envelope'] : null,
    ]),
]);

foreach ($sections as $key => $section):
switch ($key):
case 'why-us':
    $checks = bento_list((array) ($whyUs['checks'] ?? [])); ?>
<section class="sec" id="why">
  <div class="wrap">
    <div class="intro">
      <article class="tile intro__txt">
        <span class="eyebrow">Working here</span>
        <h2><?= e($heading($section, 'Why people stay')) ?></h2>
        <p>A district hospital where the medical director knows your name and takes your call.</p>
<?php if ($checks): ?>
        <ul class="checks"><?php foreach ($checks as $c): ?><li><?= e($c) ?></li><?php endforeach; ?></ul>
<?php endif; ?>
      </article>
      <div class="intro__side">
        <figure class="tile t-photo" style="margin:0;min-height:260px"><img src="<?= e($introImage) ?>" alt="A consultation at The Sun Hospital" loading="lazy"></figure>
        <article class="tile tile--c3"><span class="tile__big" data-count="<?= count($jobs) ?>"><?= count($jobs) ?></span><span class="tile__label">roles open right now</span></article>
      </div>
    </div>
  </div>
</section>
<?php break;

case 'what-we-offer':
    $benefits = (array) ($offer['benefits'] ?? []);
    if (!$benefits) {
        break;
    } ?>
<section class="sec" id="offer">
  <div class="wrap">
    <div class="sec-head"><div><span class="eyebrow">Benefits</span><h2><?= e($heading($section, 'What we offer')) ?></h2></div></div>
    <div class="bento bento--feat">
<?php foreach ($benefits as $i => $b): $tone = [0 => 'tile--grad', 3 => 'tile--deep'][$i % 6] ?? ''; ?>
      <article class="tile feat feat--num <?= $tone ?> s<?= count($benefits) % 3 === 0 ? 4 : 6 ?>"><span class="tile__ico"><i class="fa-solid <?= e($b['icon'] ?? 'fa-star') ?>"></i></span><h3><?= e($b['title'] ?? '') ?></h3><p><?= e($b['text'] ?? '') ?></p></article>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php break;

case 'openings': ?>
<section class="sec" id="openings">
  <div class="wrap">
    <div class="sec-head"><div><span class="eyebrow">Openings</span><h2><?= e($heading($section, 'Open roles')) ?></h2></div><p>Choose a role to read the full description and apply online.</p></div>
<?php if (!$jobs): ?>
    <div class="tile dir__empty"><i class="fa-solid fa-briefcase"></i><h3><?= e(($openings['emptyMessage'] ?? '') ?: 'Nothing open right now.') ?></h3><?php if ($careersEmail !== ''): ?><a class="btn btn--deep" href="mailto:<?= e($careersEmail) ?>" style="align-self:center">Send your CV</a><?php endif; ?></div>
<?php else: ?>
<?php if (count($depts) > 1): ?>
    <div class="filters" data-chips="#jobs" role="group" aria-label="Filter by department">
      <button type="button" data-v="all" aria-pressed="true">All roles</button>
<?php foreach ($depts as $d): ?>
      <button type="button" data-v="<?= e($slug($d)) ?>" aria-pressed="false"><?= e($d) ?></button>
<?php endforeach; ?>
    </div>
<?php endif; ?>
    <div class="jobs" id="jobs">
<?php foreach ($jobs as $i => $j): ?>
      <a class="job" href="<?= $url('careers/' . $j['id']) ?>" data-cat="<?= e($slug((string) $j['dept'])) ?>" style="--tone:var(--<?= bento_tone($i) ?>)">
        <span class="job__ico"><i class="fa-solid fa-briefcase-medical"></i></span>
        <div><h3><?= e($j['title']) ?></h3><div class="job__meta"><?php foreach ([['fa-hospital', $j['dept']], ['fa-clock', $j['type']], ['fa-location-dot', $j['location']], ['fa-award', $j['experience']], ['fa-calendar-xmark', $j['closesAt'] ? 'Closes ' . $date($j['closesAt']) : '']] as [$ic, $v]): if ($v): ?><span><i class="fa-solid <?= $ic ?>"></i><?= e($v) ?></span><?php endif; endforeach; ?></div></div>
        <span class="job__go"><i class="fa-solid fa-arrow-right"></i></span>
      </a>
<?php endforeach; ?>
    </div>
<?php endif; ?>
  </div>
</section>
<?php break;

case 'contact-hr':
    App::render('site/bento/cta', [
        'id' => 'hr',
        'eyebrow' => 'Human resources',
        'title' => e($heading($section, 'Talk to HR')),
        'text' => 'Don’t see your role? Send a CV anyway — we keep them on file for six months and call when something opens.',
        'tone' => 'deep',
        'icon' => 'fa-people-group',
        'actions' => array_filter([
            $careersEmail !== '' ? ['href' => 'mailto:' . $careersEmail, 'label' => $careersEmail, 'icon' => 'fa-envelope'] : null,
            ['href' => 'tel:' . $site['reception']['digits'], 'label' => $site['reception']['number'], 'icon' => 'fa-phone'],
        ]),
    ]);
    break;
endswitch;
endforeach;
