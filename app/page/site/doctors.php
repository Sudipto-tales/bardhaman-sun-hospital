<?php
$days = ['Mon' => 'Monday', 'Tue' => 'Tuesday', 'Wed' => 'Wednesday', 'Thu' => 'Thursday', 'Fri' => 'Friday', 'Sat' => 'Saturday', 'Sun' => 'Sunday'];
$byDay = array_fill_keys(array_keys($days), 0);
foreach ($doctors as $d) {
    foreach ($d['days'] as $day) {
        $byDay[$day]++;
    }
}

App::render('site/bento/banner', [
    'crumb' => [['label' => 'Doctors']],
    'eyebrow' => count($doctors) . ' consultants',
    'title' => 'Find the right <strong>doctor</strong>',
    'lead' => 'Search by name or speciality, see which days each consultant holds OPD, and request an appointment — reception calls you back to confirm.',
    'icon' => 'fa-user-doctor',
    'tone' => 'c4',
    'actions' => [
        ['href' => '#dir', 'label' => 'Browse doctors', 'icon' => 'fa-magnifying-glass', 'style' => 'btn--white'],
        ['open' => 'dlg-book', 'label' => 'Request a call-back', 'icon' => 'fa-phone-volume'],
    ],
    'stats' => $counters,
]);
?>
<section class="sec" id="dir" style="padding-top:clamp(40px,5vw,72px)">
  <div class="wrap">
<?php if (!$doctors): ?>
    <div class="tile dir__empty"><i class="fa-solid fa-user-doctor"></i><h3>Our doctor list is being updated</h3><p class="muted">Call reception on <?= e($site['reception']['number']) ?> for clinic times.</p></div>
<?php else: ?>
    <div class="dir__bar">
      <div class="dir__row">
        <label class="tests__search"><i class="fa-solid fa-magnifying-glass" style="color:var(--ink-2)"></i><span class="sr-only">Search doctors</span><input id="dir-q" type="search" placeholder="Search by name, speciality or qualification" autocomplete="off"></label>
        <span class="dir__count" id="dir-count" aria-live="polite"></span>
        <button type="button" class="btn btn--line" id="dir-reset" style="padding:10px 16px"><i class="fa-solid fa-rotate-left"></i> Reset</button>
      </div>
      <div class="dir__row">
        <span class="dir__label">Speciality</span>
        <div class="filters" data-dir="dept" role="group" aria-label="Filter by speciality">
          <button type="button" data-v="all">All</button>
<?php foreach ($filters as $f): ?>
          <button type="button" data-v="<?= e($f['id']) ?>"><?= e(bento_short_name($f['name'])) ?></button>
<?php endforeach; ?>
        </div>
      </div>
      <div class="dir__row">
        <span class="dir__label">OPD day</span>
        <div class="filters dir__days" data-dir="day" role="group" aria-label="Filter by OPD day">
          <button type="button" data-v="any">Any day</button>
          <button type="button" data-v="today">Today</button>
<?php foreach ($days as $k => $label): ?>
          <button type="button" data-v="<?= $k ?>" title="<?= $label ?>"><?= $k ?> <small style="opacity:.6"><?= $byDay[$k] ?></small></button>
<?php endforeach; ?>
        </div>
      </div>
    </div>
    <div class="docs docs--grid">
<?php foreach ($doctors as $d) {
    App::render('site/bento/doctor-card', ['d' => $d]);
} ?>
    </div>
    <div class="tile dir__empty" id="dir-empty" hidden><i class="fa-solid fa-user-doctor"></i><h3>No doctor matches those filters</h3><p class="muted">Try another day, or call reception on <?= e($site['reception']['number']) ?> — we’ll find you the right consultant.</p></div>
<?php endif; ?>
  </div>
</section>

<section class="sec" id="timetable">
  <div class="wrap">
    <div class="bento" style="grid-auto-rows:auto">
      <article class="tile tile--sun s4" style="justify-content:space-between">
        <span class="tile__label" data-today>Today</span>
        <h2 style="font-size:clamp(1.8rem,3vw,2.4rem)">Who’s in clinic this week</h2>
        <p>Each square shows how many consultants hold OPD that day.</p>
      </article>
      <div class="tile s8">
        <div class="hours" style="grid-template-columns:repeat(auto-fit,minmax(110px,1fr))">
<?php foreach ($days as $k => $label): ?>
          <div data-day-row="<?= $k ?>" style="flex-direction:column;align-items:flex-start"><span><?= $label ?></span><b style="font:800 1.8rem var(--display);color:var(--deep)"><?= $byDay[$k] ?></b><small class="muted">doctor<?= $byDay[$k] === 1 ? '' : 's' ?></small></div>
<?php endforeach; ?>
        </div>
      </div>
      <article class="tile tile--deep s6"><span class="tile__ico"><i class="fa-solid fa-id-card"></i></span><h3>What to bring</h3><ul class="ticks ticks--sm"><li>Photo ID and old prescriptions</li><li>Recent reports and scans</li><li>Swasthya Sathi, WBHS or insurance card</li></ul></article>
      <article class="tile tile--c2 s6"><span class="live-dot" data-opd>OPD</span><h3>Need a doctor right now?</h3><p>Emergency is open every hour of the year — no appointment needed.</p><a class="btn btn--white" href="tel:<?= e($site['emergency']['digits']) ?>" translate="no"><i class="fa-solid fa-phone"></i> <?= e($site['emergency']['number']) ?></a></article>
    </div>
  </div>
</section>
