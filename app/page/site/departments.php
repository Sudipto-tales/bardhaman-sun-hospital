<?php
$url = static fn (string $path = ''): string => e(base_url($path));
$total = array_sum($counts);
$featured = array_values(array_filter($departments, static fn ($d) => !empty($d['featured'])));
$featuredIds = array_column($featured ?: array_slice($departments, 0, 2), 'id');

App::render('site/bento/banner', [
    'crumb' => [['label' => 'Departments']],
    'eyebrow' => count($departments) . ' specialities',
    'title' => 'Every speciality, <strong>one building</strong>',
    'lead' => 'From the cath lab to the maternity block — find the department you need, what it treats, and the consultants who run it.',
    'icon' => 'fa-stethoscope',
    'actions' => [
        ['open' => 'dlg-book', 'label' => 'Book an appointment', 'icon' => 'fa-calendar-check'],
        ['href' => base_url('doctors'), 'label' => 'Find a doctor', 'icon' => 'fa-user-doctor'],
    ],
    'stats' => $counters,
]);
?>
<section class="sec" id="list" style="padding-top:clamp(40px,5vw,72px)">
  <div class="wrap">
    <div class="sec-head"><div><span class="eyebrow">Find your department</span><h2>What are you looking for?</h2></div><p>Search by department or by a condition — “knee”, “kidney stone”, “pregnancy”.</p></div>
    <div class="dsearch">
      <label class="tests__search"><i class="fa-solid fa-magnifying-glass" style="color:var(--ink-2)"></i><span class="sr-only">Search departments</span><input type="search" placeholder="Search departments or conditions" data-search="#dgrid" autocomplete="off"></label>
    </div>
    <div class="dgrid" id="dgrid">
<?php foreach ($departments as $i => $d):
    $big = in_array($d['id'], $featuredIds, true);
    $tone = bento_tone($i);
    $conditions = bento_list((array) ($d['conditions'] ?? []));
    $n = (int) ($counts[$d['id']] ?? 0);
    $text = mb_strtolower($d['name'] . ' ' . strip_tags((string) $d['lead']) . ' ' . implode(' ', $conditions));
?>
      <a class="tile tile--link dcard<?= $big ? ' dcard--big tile--' . $tone : '' ?>" href="<?= $url($d['id']) ?>" data-text="<?= e($text) ?>"<?= $big ? '' : ' style="--tone:var(--' . $tone . ')"' ?>>
        <span class="tile__ico"<?= $big ? '' : ' style="background:color-mix(in srgb,var(--' . $tone . ') 14%,white);color:var(--' . $tone . ')"' ?>><i class="fa-solid <?= e($d['icon'] ?: 'fa-hospital') ?>"></i></span>
        <span class="tile__go"><i class="fa-solid fa-arrow-right"></i></span>
        <h3><?= e($d['name']) ?></h3>
        <p><?= e(strip_tags((string) $d['lead'])) ?></p>
<?php if ($conditions): ?>
        <div class="chips"><?php foreach (array_slice($conditions, 0, $big ? 6 : 3) as $c): ?><span><?= e($c) ?></span><?php endforeach; ?></div>
<?php endif; ?>
        <div class="dcard__meta"><?php if ($n): ?><span><i class="fa-solid fa-user-doctor"></i> <?= $n ?> doctor<?= $n > 1 ? 's' : '' ?></span><?php endif; ?><?php if (!empty($d['menuNote']) && !$n): ?><span><?= e($d['menuNote']) ?></span><?php endif; ?></div>
<?php if ($big): ?>
        <i class="fa-solid <?= e($d['icon'] ?: 'fa-hospital') ?> tile__bg" aria-hidden="true"></i>
<?php endif; ?>
      </a>
<?php endforeach; ?>
<?php $rest = (count($departments) - count(array_intersect(array_column($departments, 'id'), $featuredIds))) % 3; if ($rest): ?>
      <a class="tile tile--sun tile--link dcard dcard-fill dcard-fill--<?= (3 - $rest) * 4 ?>" href="<?= $url('contact') ?>#book" data-text="">
        <span class="tile__go"><i class="fa-solid fa-arrow-right"></i></span>
        <span class="tile__ico" style="background:var(--deep);color:#fff"><i class="fa-solid fa-circle-question"></i></span>
        <h3>Can’t see what you need?</h3>
        <p>Our physicians see every new patient and refer within the hospital the same day. Request a call-back and we’ll route you.</p>
      </a>
<?php endif; ?>
    </div>
    <div class="tile dir__empty" data-chips-empty hidden><i class="fa-solid fa-magnifying-glass"></i><h3>Nothing matches that search</h3><p class="muted">Call reception on <?= e($site['reception']['number']) ?> and we’ll point you to the right doctor.</p></div>
  </div>
</section>

<section class="sec" id="how">
  <div class="wrap">
    <div class="bento" style="grid-auto-rows:auto">
      <article class="tile tile--deep s5 r2" style="justify-content:flex-end;min-height:300px">
        <span class="tile__ico"><i class="fa-solid fa-route"></i></span>
        <h2 style="color:#fff;font-size:clamp(1.8rem,3vw,2.5rem)">Not sure which department?</h2>
        <p style="opacity:.9">Tell reception your symptoms. We’ll book you with the right consultant — or start with a physician who refers you on the same day.</p>
        <div class="dlg__row"><button class="btn btn--grad" data-open="dlg-book"><i class="fa-solid fa-phone-volume"></i> Request a call-back</button><a class="btn btn--ghost" href="tel:<?= e($site['reception']['digits']) ?>" translate="no"><?= e($site['reception']['number']) ?></a></div>
      </article>
      <article class="tile tile--c1 s4"><span class="tile__ico"><i class="fa-solid fa-user-doctor"></i></span><span class="tile__big" data-count="<?= $total ?>"><?= $total ?></span><span class="tile__label">consultant clinics across <?= count($departments) ?> departments</span></article>
      <article class="tile s3"><span class="tile__ico"><i class="fa-solid fa-truck-medical"></i></span><h3>Emergency first</h3><p class="muted">Chest pain, stroke or injury? Skip the department — come to emergency.</p></article>
      <a class="tile tile--c3 tile--link s4" href="<?= $url('/') ?>#packages"><span class="tile__go"><i class="fa-solid fa-arrow-right"></i></span><span class="tile__ico"><i class="fa-solid fa-flask-vial"></i></span><h3>Health check-ups</h3><p>Full-body packages with same-day reports.</p></a>
      <a class="tile tile--c4 tile--link s3" href="<?= $url('doctors') ?>"><span class="tile__go"><i class="fa-solid fa-arrow-right"></i></span><span class="tile__ico"><i class="fa-solid fa-calendar-days"></i></span><h3>OPD timetable</h3><p>Who’s in clinic, and when.</p></a>
    </div>
  </div>
</section>

<?php App::render('site/bento/faq', ['faqs' => $faqs, 'site' => $site]);
