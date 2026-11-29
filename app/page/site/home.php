<?php
/**
 * Home page — bento design. Rendered by HomeController after the shared head.
 */

$tel = static fn (array $p): string => 'tel:' . $p['digits'];
$stat = static fn (string $key, string $fallback): string =>
    isset($stats[$key]) ? $stats[$key]['value'] . $stats[$key]['suffix'] : $fallback;
$num = static fn (string $key, int $fallback): int => (int) ($stats[$key]['value'] ?? $fallback);
$rupee = static fn ($v): string => '₹' . number_format((float) $v);
$url = static fn (string $path = ''): string => e(base_url($path));
$asset = static fn (string $path): string => e(base_url('assets/' . $path));

$reception = $site['reception'];
$emergency = $site['emergency'];
$street = $site['address'][1] ?? ($site['address'][0] ?? '');
$deptCount = count($departments);
$doctorCount = $stat('doctors', '36+');
$mapQuery = $site['lat'] && $site['lng'] ? $site['lat'] . ',' . $site['lng'] : implode(', ', $site['address']);
$nav = [
    '#today' => 'Today', '#specialities' => 'Specialities', '#facilities' => 'Facilities',
    '#doctors' => 'Doctors', '#packages' => 'Health checks', '#insurance' => 'Insurance', '#contact' => 'Contact',
];
$tones = ['tile--c2', '', 'tile--c3', 'tile--c4', ''];

$branchPicker = static function () use ($branches): void {
    if (!$branches) {
        return;
    } ?>
            <fieldset class="branch full">
              <legend>Branch</legend>
<?php foreach ($branches as $i => $b): ?>
              <label>
                <input type="radio" name="branch" value="<?= e($b['name']) ?>" required<?= count($branches) === 1 ? ' checked' : '' ?>>
                <span class="branch__ico"><i class="fa-solid fa-<?= $i === 0 ? 'hospital' : 'house-medical' ?>"></i></span>
                <span class="branch__txt"><b><?= e($b['name']) ?></b><?= e($b['address']) ?></span>
                <i class="fa-solid fa-circle-check branch__tick" aria-hidden="true"></i>
              </label>
<?php endforeach; ?>
            </fieldset>
<?php };

$formHidden = static function () use ($csrf): void { ?>
            <input type="hidden" name="_token" value="<?= e($csrf) ?>">
            <input type="hidden" name="source" value="appointment">
            <div class="hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
<?php };
?>
<div class="strip" translate="no">
  <div class="wrap">
    <a class="strip__sos" href="<?= e($tel($emergency)) ?>"><i class="fa-solid fa-truck-medical"></i> Emergency 24×7: <?= e($emergency['number']) ?></a>
    <div class="strip__info">
      <span><i class="fa-solid fa-location-dot"></i> <?= e(trim($street . ', Bardhaman', ', ')) ?></span>
<?php if ($site['email'] !== ''): ?>
      <a href="mailto:<?= e($site['email']) ?>"><i class="fa-solid fa-envelope"></i> <?= e($site['email']) ?></a>
<?php endif; ?>
    </div>
  </div>
</div>

<header class="header">
  <div class="wrap">
    <a class="brand" href="<?= $url() ?>" translate="no">
      <img src="<?= e($site['logo']) ?>" alt="">
      <span><b><?= e($site['name']) ?></b><small>Multispeciality · Bardhaman</small></span>
    </a>
    <nav class="nav" aria-label="Main">
<?php foreach ($nav as $href => $label): ?>
      <a href="<?= $href ?>"><?= $label ?></a>
<?php endforeach; ?>
    </nav>
    <div class="lang" role="group" aria-label="Language" translate="no">
      <button type="button" data-lang="en">EN</button><button type="button" data-lang="bn">বাং</button>
    </div>
    <button class="btn btn--grad" data-open="dlg-book"><i class="fa-solid fa-calendar-check"></i><span>Book appointment</span></button>
    <button class="burger" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="menu"><i class="fa-solid fa-bars"></i></button>
  </div>
</header>

<nav class="menu" id="menu" aria-label="Mobile">
  <button class="menu__x" type="button" aria-label="Close menu"><i class="fa-solid fa-xmark"></i></button>
<?php foreach ($nav as $href => $label): ?>
  <a href="<?= $href ?>"><?= $label ?></a>
<?php endforeach; ?>
  <div class="lang" role="group" aria-label="Language" translate="no">
    <button type="button" data-lang="en">English</button><button type="button" data-lang="bn">বাংলা</button>
  </div>
</nav>

<main id="top">

<section class="hero" id="hero" aria-label="Welcome">
  <video class="hero__video" muted playsinline loop preload="auto" poster="<?= $asset('video/hero-poster.jpg') ?>"
         data-wide="<?= $asset('video/hero-wide.mp4') ?>" data-tall="<?= $asset('video/hero-tall.mp4') ?>"></video>
  <div class="hero__tint"></div>
  <div class="hero__rays" aria-hidden="true"></div>
  <div class="doors" aria-hidden="true">
    <div class="door door--l"></div><div class="door door--r"></div>
    <div class="doors__logo"><img src="<?= e($site['logo']) ?>" alt=""></div>
  </div>
  <div class="wrap hero__inner">
    <p class="hero__welcome">Welcome to</p>
    <h1 class="hero__name" aria-label="<?= e($site['name']) ?>" translate="no">
      <span class="w" data-split>The</span> <span class="w sun" data-split>Sun</span><br><span class="w" data-split>Hospital</span>
    </h1>
    <p class="hero__place">Bardhaman’s multispeciality hospital — <?= e($stat('beds', '204')) ?> beds, <?= e($doctorCount) ?> consultants and an emergency that never closes.</p>
    <div class="hero__actions">
      <button class="btn btn--grad" data-open="dlg-book"><i class="fa-solid fa-calendar-check"></i> Book an appointment</button>
      <a class="btn btn--ghost" href="#doctors"><i class="fa-solid fa-user-doctor"></i> Find a doctor</a>
    </div>
  </div>
  <div class="hero__ctrl">
    <button type="button" id="replay" aria-label="Replay welcome"><i class="fa-solid fa-rotate-left"></i></button>
    <button type="button" id="pause" aria-label="Pause video"><i class="fa-solid fa-pause"></i></button>
  </div>
</section>

<div class="quick">
  <div class="wrap quick__grid">
    <button class="qt" style="--qt:var(--c1)" data-open="dlg-book">
      <span class="qt__top"><i class="fa-solid fa-calendar-check"></i><span class="qt__go"><i class="fa-solid fa-arrow-right"></i></span></span>
      <span class="qt__txt"><b>Book appointment</b><small>Reception calls you back within 2 hours.</small><em><?= $deptCount ?> specialities · <?= count($branches) ?> branches</em></span>
      <i class="fa-solid fa-calendar-check qt__bg" aria-hidden="true"></i>
    </button>
    <a class="qt" style="--qt:var(--c4)" href="#doctors">
      <span class="qt__top"><i class="fa-solid fa-user-doctor"></i><span class="qt__go"><i class="fa-solid fa-arrow-right"></i></span></span>
      <span class="qt__txt"><b>Find a doctor</b><small>Search <?= e($doctorCount) ?> consultants by speciality.</small><em>Profiles &amp; OPD slots</em></span>
      <i class="fa-solid fa-user-doctor qt__bg" aria-hidden="true"></i>
    </a>
    <a class="qt" style="--qt:var(--c2)" href="<?= e($tel($emergency)) ?>">
      <span class="qt__top"><i class="fa-solid fa-truck-medical"></i><span class="qt__go"><i class="fa-solid fa-arrow-right"></i></span></span>
      <span class="qt__txt"><b>Emergency</b><small>Walk in any hour — treatment before payment.</small><em><span translate="no"><?= e($emergency['number']) ?></span></em></span>
      <i class="fa-solid fa-truck-medical qt__bg" aria-hidden="true"></i>
    </a>
    <a class="qt" style="--qt:var(--c3)" href="#packages">
      <span class="qt__top"><i class="fa-solid fa-flask-vial"></i><span class="qt__go"><i class="fa-solid fa-arrow-right"></i></span></span>
      <span class="qt__txt"><b>Lab tests</b><small>Same-day reports, home sample collection.</small><em>CBC from ₹299</em></span>
      <i class="fa-solid fa-flask-vial qt__bg" aria-hidden="true"></i>
    </a>
  </div>
  <div class="wrap">
    <div class="pstrip">
      <a class="pstrip__label" href="#insurance"><i class="fa-solid fa-shield-heart"></i><span>Cashless with <b>12 partners</b></span></a>
      <div class="pstrip__view" aria-label="Cashless partners"><div class="marquee__track" data-partner-track></div></div>
      <a class="pstrip__all" href="#insurance">See all <i class="fa-solid fa-arrow-down"></i></a>
    </div>
  </div>
</div>

<section class="sec" id="today">
  <div class="wrap">
    <div class="sec-head">
      <h2>Today at The Sun</h2>
      <p>What’s open right now, and what to expect if you come in today.</p>
    </div>
    <div class="bento">
      <article class="tile tile--c2 s5 r3 t-emg">
        <span class="live-dot">Open now</span>
        <h3>Emergency is open — come straight in</h3>
        <p>No appointment needed. A triage nurse and duty physician are on site every hour of the year, and treatment starts before any payment is discussed.</p>
        <div class="chips" style="margin-top:6px"><span><i class="fa-solid fa-truck-medical"></i> <?= e($stat('ambulances', '6')) ?> ambulances</span><span><i class="fa-solid fa-heart-pulse"></i> 2 with advanced life support</span><span><i class="fa-solid fa-bed-pulse"></i> <?= e($stat('icu-beds', '34')) ?> ICU beds</span><span><i class="fa-solid fa-hospital"></i> 1 theatre kept free</span></div>
        <a class="phone tile__foot" href="<?= e($tel($emergency)) ?>" translate="no"><i class="fa-solid fa-phone"></i> <?= e($emergency['number']) ?></a>
      </article>
      <article class="tile tile--sun s3 t-date">
        <span class="tile__label" id="today-day">Today</span>
        <span class="tile__big" id="today-date">—</span>
      </article>
      <article class="tile s4">
        <span class="live-dot" id="opd-status">General OPD</span>
        <h3>General OPD</h3>
        <p id="opd-text" style="color:var(--ink-2)">Monday to Saturday, 9am – 5pm. No appointment needed.</p>
      </article>
      <article class="tile tile--tint3 s4">
        <span class="tile__ico" style="background:var(--c3);color:#fff"><i class="fa-solid fa-flask-vial"></i></span>
        <h3>Lab reports the same day</h3>
        <p style="color:var(--ink-2)">Delivered to your phone. Home sample collection in Bardhaman town — call before 9am.</p>
      </article>
      <article class="tile s3">
        <span class="tile__ico"><i class="fa-solid fa-user-group"></i></span>
        <h3>Visiting hours</h3>
        <div class="t-hours"><span><b>Wards</b> 5 – 7pm</span><span><b>ICU</b> 6 – 6.30pm</span></div>
      </article>
      <article class="tile tile--c4 s3">
        <span class="tile__ico"><i class="fa-solid fa-droplet"></i></span>
        <h3>Dialysis</h3>
        <p>16 stations, three shifts a day.</p>
      </article>
      <article class="tile tile--deep s2 m-half">
        <span class="tile__ico"><i class="fa-solid fa-pills"></i></span>
        <h3>Pharmacy</h3>
        <p>Open 24 hours</p>
      </article>
      <article class="tile tile--tint1 s2 m-half">
        <span class="tile__ico"><i class="fa-solid fa-square-parking"></i></span>
        <h3>Parking</h3>
        <p style="color:var(--ink-2)">Free, 60 cars</p>
      </article>
    </div>
  </div>
</section>

<section class="sec" id="about">
  <div class="wrap bento">
    <figure class="tile t-photo s7 r3" style="margin:0">
      <video muted playsinline loop autoplay preload="none" poster="<?= $asset('image/herobg1.jpg') ?>" data-lazy-src="<?= $asset('video/hero-wide.mp4') ?>" aria-hidden="true"></video>
      <figcaption><i class="fa-solid fa-location-dot"></i> <?= e($site['directions'] ?: $street) ?></figcaption>
    </figure>
    <article class="tile t-story s5 r2">
      <h2>A big hospital that still feels local</h2>
      <p>The Sun Hospital brings specialist care to Bardhaman, so families don’t have to travel to Kolkata for heart surgery, a spine operation or a high-risk delivery.</p>
      <p><?= $site['since'] !== '' ? 'Since ' . e($site['since']) . ' we’ve' : 'We’ve' ?> grown to <?= e($stat('beds', '204')) ?> beds, four operating theatres and a cath lab that runs every hour of the year — while keeping the habits patients tell us they value: doctors who explain in Bangla, and a daily call to the family.</p>
      <a class="btn btn--line tile__foot" href="<?= $url('about') ?>" style="align-self:flex-start">Read our story</a>
    </article>
    <article class="tile tile--grad t-mission s5">
      <h3>Our mission</h3>
      <ul class="ticks">
        <li>To provide hope, care &amp; cure.</li>
        <li>To provide high quality, cost-effective healthcare to all.</li>
        <li>To serve with a “patient first” motto and work towards patient-centred care.</li>
      </ul>
    </article>
    <figure class="tile tile--deep t-vision s6 r2" style="margin:0">
      <figcaption>Our vision</figcaption>
      <blockquote>To bring healthcare of standard to this region, to value as a premier hospital in the city, and to touch the lives of the people we serve through excellence in clinical care, quality &amp; commitment.</blockquote>
      <img src="<?= e($site['logo']) ?>" alt="" class="t-vision__logo">
    </figure>
<?php foreach ([['beds', 204, 'Beds', 'c1'], ['doctors', 36, 'Doctors &amp; consultants', 'c4'], ['icu-beds', 34, 'ICU beds', 'c3'], ['staff', 240, 'Staff', 'c2']] as [$key, $fallback, $label, $tone]): ?>
    <div class="tile tile--<?= $tone ?> s3 m-half"><span class="tile__big" data-count="<?= $num($key, $fallback) ?>" data-suffix="<?= e($stats[$key]['suffix'] ?? '') ?>"><?= e($stat($key, (string) $fallback)) ?></span><span class="tile__label"><?= $label ?></span></div>
<?php endforeach; ?>
  </div>
</section>

<section class="sec" id="specialities">
  <div class="wrap">
    <div class="sec-head">
      <h2><?= $deptCount ?> specialities,<br>one building</h2>
      <p>Pick a speciality to see what it treats and who you’ll see.</p>
    </div>
    <div class="spec">
      <aside class="spec__panel" id="spec-panel" aria-live="polite"></aside>
      <div class="spec__grid" id="spec-grid" role="group" aria-label="Specialities"></div>
    </div>
  </div>
</section>

<section class="sec" id="facilities">
  <div class="wrap">
    <div class="sec-head">
      <h2>What’s inside</h2>
      <p>Keep scrolling — each facility stops and stacks so you can read one at a time.</p>
    </div>
    <div class="stack">
      <article class="scard" style="--n:0">
        <div class="scard__body">
          <div class="scard__head"><span class="scard__ico"><i class="fa-solid fa-truck-medical"></i></span><span class="scard__count">1 / 4</span></div>
          <h3>24×7 Emergency</h3>
          <p>A resuscitation bay, triage nurse and duty physician on site every hour of the year. Come straight in — no appointment, no payment first.</p>
          <ul class="scard__feats"><li><i class="fa-solid fa-heart-pulse"></i><span><b>Resuscitation bay</b>Monitored beds ready for cardiac and trauma cases.</span></li><li><i class="fa-solid fa-user-nurse"></i><span><b>Triage on arrival</b>A nurse sees you first and calls the right doctor.</span></li><li><i class="fa-solid fa-hand-holding-medical"></i><span><b>Treatment before payment</b>Billing comes to you afterwards.</span></li><li><i class="fa-solid fa-road"></i><span><b>Ambulance-only lane</b>Straight from the front gate to the emergency door.</span></li></ul>
          <div class="scard__stats"><div><b>24×7</b><span>doctor on duty</span></div><div><b><?= e($stat('ambulances', '6')) ?></b><span>ambulances</span></div><div><b>2</b><span>with life support</span></div></div>
          <div class="scard__btns"><a class="btn btn--white" href="<?= e($tel($emergency)) ?>" translate="no"><i class="fa-solid fa-phone"></i> <?= e($emergency['number']) ?></a><a class="btn btn--ghost" href="#emergency"><i class="fa-solid fa-diamond-turn-right"></i> How to reach us</a></div>
        </div>
        <div class="scard__img">
          <img src="<?= $asset('video/still-1.jpg') ?>" alt="C-arm imaging unit in the operating theatre" loading="lazy">
          <img class="scard__thumb" src="<?= $asset('image/herobg2.jpg') ?>" alt="" loading="lazy">
          <div class="scard__badge"><b>24×7</b>open every day</div>
        </div>
      </article>
      <article class="scard" style="--n:1">
        <div class="scard__body">
          <div class="scard__head"><span class="scard__ico"><i class="fa-solid fa-bed-pulse"></i></span><span class="scard__count">2 / 4</span></div>
          <h3>Intensive care</h3>
          <p><?= e($stat('icu-beds', '34')) ?> ICU beds across general, cardiac, neuro and neonatal units, with one-to-one nursing and a call to the family every evening.</p>
          <ul class="scard__feats"><li><i class="fa-solid fa-heart"></i><span><b>Cardiac ICU</b>Post-angioplasty and post-bypass care beside the cath lab.</span></li><li><i class="fa-solid fa-brain"></i><span><b>Neuro ICU</b>Stroke and head-injury monitoring around the clock.</span></li><li><i class="fa-solid fa-baby"></i><span><b>NICU</b>Neonatal intensive care next to the maternity block.</span></li><li><i class="fa-solid fa-phone-volume"></i><span><b>Daily family update</b>A doctor calls you every evening, unprompted.</span></li></ul>
          <div class="scard__stats"><div><b><?= e($stat('icu-beds', '34')) ?></b><span>ICU beds</span></div><div><b>1:1</b><span>nursing</span></div><div><b>6pm</b><span>visiting, one attendant</span></div></div>
          <div class="scard__btns"><button class="btn btn--white" data-open="dlg-book" data-pick="medicine"><i class="fa-solid fa-calendar-check"></i> Book a consultation</button><a class="btn btn--ghost" href="<?= e($tel($reception)) ?>" translate="no"><i class="fa-solid fa-phone"></i> Call reception</a></div>
        </div>
        <div class="scard__img">
          <img src="<?= $asset('image/herobg1.jpg') ?>" alt="Cath lab with imaging equipment" loading="lazy">
          <img class="scard__thumb" src="<?= $asset('video/still-4.jpg') ?>" alt="" loading="lazy">
          <div class="scard__badge"><b><?= e($stat('icu-beds', '34')) ?></b>ICU beds</div>
        </div>
      </article>
      <article class="scard" style="--n:2">
        <div class="scard__body">
          <div class="scard__head"><span class="scard__ico"><i class="fa-solid fa-hospital"></i></span><span class="scard__count">3 / 4</span></div>
          <h3>Operating theatres</h3>
          <p>Four laminar-flow modular theatres, one kept free at all times for emergencies, plus a cath lab that runs every hour of the year.</p>
          <ul class="scard__feats"><li><i class="fa-solid fa-heart-circle-bolt"></i><span><b>Heart &amp; vascular</b>Bypass, valve and aneurysm surgery on site.</span></li><li><i class="fa-solid fa-bone"></i><span><b>Joints &amp; spine</b>Knee and hip replacement, spine fixation.</span></li><li><i class="fa-solid fa-user-doctor"></i><span><b>Keyhole surgery</b>Gallbladder, hernia and appendix with small scars.</span></li><li><i class="fa-solid fa-hand-sparkles"></i><span><b>Reconstruction</b>Burns, hand and microvascular plastic surgery.</span></li></ul>
          <div class="scard__stats"><div><b>4</b><span>modular theatres</span></div><div><b>1</b><span>always kept free</span></div><div><b>24×7</b><span>cath lab</span></div></div>
          <div class="scard__btns"><a class="btn btn--white" href="#specialities"><i class="fa-solid fa-stethoscope"></i> Surgical specialities</a><button class="btn btn--ghost" data-open="dlg-book"><i class="fa-solid fa-calendar-check"></i> Book a surgeon</button></div>
        </div>
        <div class="scard__img">
          <img src="<?= $asset('video/still-2.jpg') ?>" alt="Sterile supplies in the theatre store" loading="lazy">
          <img class="scard__thumb" src="<?= $asset('image/herobg3.jpg') ?>" alt="" loading="lazy">
          <div class="scard__badge"><b>4</b>theatres</div>
        </div>
      </article>
      <article class="scard" style="--n:3">
        <div class="scard__body">
          <div class="scard__head"><span class="scard__ico"><i class="fa-solid fa-microscope"></i></span><span class="scard__count">4 / 4</span></div>
          <h3>Lab &amp; imaging</h3>
          <p>Pathology, microbiology and histopathology in one block, with digital X-ray, ultrasound, Doppler and CT read by a consultant radiologist.</p>
          <ul class="scard__feats"><li><i class="fa-solid fa-vial"></i><span><b>Same-day reports</b>Most routine results reach your phone the same day.</span></li><li><i class="fa-solid fa-house-medical"></i><span><b>Home collection</b>Within Bardhaman town — call before 9am.</span></li><li><i class="fa-solid fa-x-ray"></i><span><b>CT, X-ray &amp; Doppler</b>Imaging in the same building as your doctor.</span></li><li><i class="fa-solid fa-user-doctor"></i><span><b>Consultant reporting</b>A radiologist reads your scan, not a technician.</span></li></ul>
          <div class="scard__stats"><div><b>Same day</b><span>routine reports</span></div><div><b>₹299</b><span>CBC from</span></div><div><b>CT</b><span>on site</span></div></div>
          <div class="scard__btns"><a class="btn btn--white" href="#packages"><i class="fa-solid fa-flask-vial"></i> Book a test</a><a class="btn btn--ghost" href="<?= e($tel($reception)) ?>" translate="no"><i class="fa-solid fa-phone"></i> Call the lab</a></div>
        </div>
        <div class="scard__img">
          <img src="<?= $asset('video/still-3.jpg') ?>" alt="Patient monitor in the procedure room" loading="lazy">
          <img class="scard__thumb" src="<?= $asset('video/still-1.jpg') ?>" alt="" loading="lazy">
          <div class="scard__badge"><b>Same day</b>routine reports</div>
        </div>
      </article>
    </div>

    <div class="bento" style="grid-auto-rows:auto">
<?php foreach ([
    ['fa-droplet', 'Blood bank link', 'Licensed storage with a direct line to the district blood bank.'],
    ['fa-pills', '24-hour pharmacy', 'Every drug on the hospital formulary, day and night.'],
    ['fa-person-walking', 'Physiotherapy', 'Ward rounds every morning, outpatient gym every afternoon.'],
    ['fa-utensils', 'Hospital kitchen', 'Renal, cardiac, diabetic and post-surgical diets cooked on site.'],
    ['fa-wheelchair', 'Accessible', 'Ramps, lifts and accessible toilets on every floor.'],
    ['fa-wifi', 'For visitors', 'Free Wi-Fi, cafeteria, prayer room and attendant lounge.'],
    ['fa-baby', 'Maternity block', 'Antenatal care, delivery and NICU on one floor.'],
] as [$icon, $title, $text]): ?>
      <article class="tile fac s3 m-half"><span class="tile__ico"><i class="fa-solid <?= $icon ?>"></i></span><h3><?= $title ?></h3><p><?= $text ?></p></article>
<?php endforeach; ?>
      <a class="tile tile--c1 fac s3 m-half" href="<?= $url('facilities') ?>" style="text-decoration:none"><span class="tile__ico"><i class="fa-solid fa-arrow-right"></i></span><h3>All facilities</h3><p style="color:#fff;opacity:.9">Wards, theatres, ICU and more.</p></a>
    </div>
  </div>
</section>

<section class="sec" id="doctors" data-has-doctors="<?= $data['doctors'] ? '1' : '0' ?>"<?= $data['doctors'] ? '' : ' hidden' ?>>
  <div class="wrap">
    <div class="sec-head">
      <h2>Meet our doctors</h2>
      <div class="arrows">
        <a class="btn btn--line" href="<?= $url('doctors') ?>">All doctors</a>
        <button type="button" data-scroll="-1" aria-label="Previous doctors"><i class="fa-solid fa-arrow-left"></i></button>
        <button type="button" data-scroll="1" aria-label="Next doctors"><i class="fa-solid fa-arrow-right"></i></button>
      </div>
    </div>
    <div class="filters" id="doc-filters" role="group" aria-label="Filter by speciality"></div>
    <div class="docs" id="docs"></div>
  </div>
</section>

<section class="sec" id="visit">
  <div class="wrap">
    <div class="sec-head">
      <h2>Your visit, step by step</h2>
      <p>From the first call to your report — so you know what happens next.</p>
    </div>
    <ol class="steps">
      <li class="step"><i class="fa-solid fa-phone"></i><h3>Book or walk in</h3><p>Book online or call reception. General OPD needs no appointment.</p></li>
      <li class="step"><i class="fa-solid fa-id-card"></i><h3>Register at reception</h3><p>Bring a photo ID, old prescriptions and your Swasthya Sathi, WBHS or insurance card.</p></li>
      <li class="step"><i class="fa-solid fa-user-doctor"></i><h3>See your doctor</h3><p>Your consultant explains the plan in Bangla, Hindi or English.</p></li>
      <li class="step"><i class="fa-solid fa-vial"></i><h3>Tests the same day</h3><p>Lab and imaging are in the building, so most tests happen before you leave.</p></li>
      <li class="step"><i class="fa-brands fa-whatsapp"></i><h3>Report on your phone</h3><p>Routine reports arrive the same day. Follow-up is booked before you go.</p></li>
    </ol>
  </div>
</section>

<section class="sec" id="packages">
  <div class="wrap">
    <div class="sec-head">
      <h2>Health checks &amp; lab tests</h2>
      <p>Book online, give samples at home or here, and get your report the same day.</p>
    </div>
    <div class="bento" style="grid-auto-rows:auto">
<?php foreach ($packages as $i => $pk): $hot = $i === (count($packages) > 1 ? 1 : -1); ?>
      <article class="tile<?= $hot ? ' tile--grad' : '' ?> pk s<?= [1 => 12, 2 => 6][count($packages)] ?? 4 ?>">
<?php if ($hot): ?>
        <span class="pk__tag">Most booked</span>
<?php endif; ?>
        <span class="tile__ico"><i class="fa-solid <?= e($pk['icon'] ?: 'fa-clipboard-check') ?>"></i></span>
        <h3><?= e(preg_replace('/\s+Package$/i', '', $pk['name'])) ?></h3>
        <div class="pk__price"><?= $rupee($pk['discountPrice'] ?: $pk['price']) ?><?php if ($pk['discountPrice']): ?><s><?= $rupee($pk['price']) ?></s><?php endif; ?></div>
        <ul>
<?php foreach ((array) $pk['includes'] as $item): ?>
          <li><?= e(is_array($item) ? ($item['item'] ?? '') : $item) ?></li>
<?php endforeach; ?>
        </ul>
        <button class="btn <?= $hot ? 'btn--white' : 'btn--deep' ?>" data-open="dlg-book" data-pick="health-check" data-note="Package: <?= e($pk['name']) ?>">Book this check</button>
      </article>
<?php endforeach; ?>
      <article class="tile s8">
        <h3>Find a test</h3>
        <label class="tests__search"><i class="fa-solid fa-magnifying-glass" style="color:var(--ink-2)"></i><span class="sr-only">Search tests</span><input id="test-q" type="search" placeholder="Try “thyroid” or “sugar”" autocomplete="off"></label>
        <div class="tests__list" id="tests"></div>
      </article>
      <article class="tile tile--c3 s4">
        <span class="tile__ico"><i class="fa-solid fa-house-medical"></i></span>
        <h3>Home sample collection</h3>
        <p>Within Bardhaman town. Call before 9am and we’ll collect the same day.</p>
        <a class="btn btn--white tile__foot" href="<?= e($tel($reception)) ?>" style="align-self:flex-start" translate="no"><i class="fa-solid fa-phone"></i> <?= e($reception['number']) ?></a>
      </article>
    </div>
  </div>
</section>

<section class="sec" id="insurance">
  <div class="wrap">
    <div class="sec-head">
      <h2>Cashless partners</h2>
      <p>Bring your card and a photo ID to the insurance desk on the ground floor — we handle the paperwork.</p>
    </div>
    <div class="partners">
      <article class="tile tile--grad pt-count">
        <span class="tile__ico"><i class="fa-solid fa-shield-heart"></i></span>
        <span class="pt-count__n">12</span>
        <h3>cashless partners</h3>
        <p>Government schemes, insurers and TPAs — get treated without paying up front.</p>
        <ul class="ticks ticks--sm"><li>Pre-authorisation raised by our desk</li><li>Emergency treatment before payment</li></ul>
        <button class="btn btn--white tile__foot" data-open="dlg-ins" style="align-self:flex-start"><i class="fa-solid fa-magnifying-glass"></i> Check your cover</button>
      </article>
      <div class="pt-schemes" id="pt-schemes"></div>
      <article class="tile pt-ins">
        <div class="pt-ins__head"><h3>Insurers &amp; TPAs</h3></div>
        <div class="pt-grid" id="pt-ins"></div>
      </article>
    </div>
  </div>
</section>

<?php if ($data['reviews']): ?>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="g-logo" viewBox="0 0 48 48"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.6-.4-3.5z"/><path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-7.9l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.6-.4-3.5z"/></symbol>
</svg>
<section class="sec" id="stories" aria-labelledby="reviews-t">
  <div class="wrap">
    <div class="sec-head">
      <h2 id="reviews-t">What patients say</h2>
      <div class="arrows">
        <button type="button" data-gr data-dir="-1" aria-label="Previous review"><i class="fa-solid fa-arrow-left"></i></button>
        <button type="button" data-gr data-dir="1" aria-label="Next review"><i class="fa-solid fa-arrow-right"></i></button>
      </div>
    </div>
    <div class="greviews">
      <aside class="gsum">
        <div class="gsum__brand"><svg viewBox="0 0 48 48" aria-hidden="true"><use href="#g-logo"/></svg><b>Google reviews</b></div>
<?php if ($reviews): ?>
        <div class="gsum__score"><span id="g-score"><?= e($reviews['score']) ?></span></div>
        <div id="g-stars" data-rating="<?= e((string) $reviews['rating']) ?>"></div>
        <p id="g-count"><?= $reviews['count'] ? e($reviews['countLabel']) . ' reviews' : 'Reviews on Google' ?></p>
<?php endif; ?>
<?php if (!empty($reviews['url'])): ?>
        <div class="gsum__btns">
          <a class="btn btn--grad" href="<?= e($reviews['url']) ?>" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square"></i> Read all on Google</a>
        </div>
<?php endif; ?>
      </aside>
      <div class="gcar-wrap">
        <div class="pcar gcar" id="gcar" aria-roledescription="carousel" aria-label="Patient reviews">
          <div class="pcar__track" id="gcar-track"></div>
        </div>
        <div class="pcar__dots" id="gcar-dots" role="group" aria-label="Choose review"></div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="sec" id="emergency">
  <div class="wrap">
    <div class="emg">
      <div>
        <h2>In an emergency</h2>
        <ol class="emg__steps">
          <li><span><b>Call us or come straight in</b><span>Our ambulance can reach most of Bardhaman town quickly.</span></span></li>
          <li><span><b>Go to the front entrance</b><span>The ambulance lane leads straight to the resuscitation bay.</span></span></li>
          <li><span><b>Treatment starts first</b><span>Paperwork and payment come later. Bring ID and old reports if you can.</span></span></li>
        </ol>
        <div class="emg__call">
          <a class="btn btn--white" href="<?= e($tel($emergency)) ?>" translate="no"><i class="fa-solid fa-phone"></i> <?= e($emergency['number']) ?></a>
          <a class="btn btn--ghost" href="https://www.google.com/maps/dir/?api=1&amp;destination=<?= e(rawurlencode($mapQuery)) ?>" target="_blank" rel="noopener"><i class="fa-solid fa-diamond-turn-right"></i> Get directions</a>
        </div>
      </div>
      <div class="emg__map">
        <iframe title="Map to <?= e($site['name']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=<?= e(rawurlencode($mapQuery)) ?>&amp;z=16&amp;output=embed"></iframe>
        <p><i class="fa-solid fa-location-dot"></i><span><?= e(implode(', ', array_slice($site['address'], 1)) ?: implode(', ', $site['address'])) ?><?= $site['directions'] !== '' ? '. ' . e($site['directions']) : '' ?></span></p>
      </div>
    </div>
  </div>
</section>

<?php if ($posts): ?>
<section class="sec" id="articles">
  <div class="wrap">
    <div class="sec-head">
      <h2>Health tips from our doctors</h2>
      <a class="btn btn--line" href="<?= $url('blog') ?>">All articles</a>
    </div>
    <div class="bento" style="grid-auto-rows:auto">
<?php foreach ($posts as $i => $post):
    $big = $i === 0;
    $tone = $tones[$i % count($tones)];
    $muted = $tone === '' ? ' style="color:var(--ink-2)"' : '';
    $date = $post['publishedAt'] ? date('j M Y', strtotime($post['publishedAt'])) : '';
?>
      <a class="tile <?= $tone ?> post<?= $big ? ' post--big s6 r2' : ' s3' ?>" href="<?= $url('blog/' . $post['id']) ?>">
<?php if ($post['categoryName']): ?>
        <span class="post__cat"><?= e($post['categoryName']) ?></span>
<?php endif; ?>
        <h3><?= e($post['title']) ?></h3>
<?php if ($big || $tone === ''): ?>
        <p<?= $muted ?>><?= e($post['excerpt']) ?></p>
<?php endif; ?>
        <span class="post__meta"<?= $muted ?>><?php if ($big && $date): ?><span><?= e($date) ?></span><?php endif; ?><?php if ($post['readMinutes']): ?><span><?= (int) $post['readMinutes'] ?> min read</span><?php endif; ?></span>
<?php if ($big): ?>
        <i class="fa-solid fa-heart-pulse post__art" aria-hidden="true"></i>
<?php endif; ?>
      </a>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($faqs): ?>
<section class="sec" id="faq">
  <div class="wrap faq">
    <div class="faq__side">
      <div class="tile tile--sun" style="min-height:180px">
        <h2 style="font-size:clamp(1.8rem,3vw,2.5rem)">Questions people ask us</h2>
      </div>
      <div class="tile tile--deep">
        <h3>Still not sure?</h3>
        <p style="opacity:.85">Message reception on WhatsApp — someone replies during OPD hours.</p>
        <a class="btn btn--white" href="https://wa.me/<?= e(ltrim($site['whatsapp'], '+')) ?>" target="_blank" rel="noopener" style="align-self:flex-start"><i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp</a>
      </div>
    </div>
    <div class="faq__list">
<?php foreach ($faqs as $i => $faq): ?>
      <details<?= $i === 0 ? ' open' : '' ?>><summary><?= e($faq['question']) ?></summary><?= $faq['answer'] ?></details>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="sec" id="contact">
  <div class="wrap">
    <div class="book">
      <div class="book__l">
        <h2>Book a visit in under a minute</h2>
        <p>Tell us what you need and which branch suits you. Reception will call you back to confirm a time — within two working hours.</p>
        <div class="book__lines" translate="no">
          <a href="<?= e($tel($reception)) ?>"><i class="fa-solid fa-phone"></i> <?= e($reception['number']) ?> · Reception</a>
          <a href="<?= e($tel($emergency)) ?>"><i class="fa-solid fa-truck-medical"></i> <?= e($emergency['number']) ?> · Emergency</a>
<?php if ($site['email'] !== ''): ?>
          <a href="mailto:<?= e($site['email']) ?>"><i class="fa-solid fa-envelope"></i> <?= e($site['email']) ?></a>
<?php endif; ?>
        </div>
<?php if (count($branches) > 1): ?>
        <div class="branch-tiles">
<?php foreach ($branches as $i => $b): ?>
          <div><i class="fa-solid fa-<?= $i === 0 ? 'hospital' : 'house-medical' ?>"></i><span><b><?= e($b['name']) ?></b><?= e($b['address']) ?></span></div>
<?php endforeach; ?>
        </div>
<?php endif; ?>
      </div>
      <div class="book__r">
        <form class="form" data-form method="post" action="<?= e($action) ?>" novalidate>
<?php $formHidden(); ?>
          <label>Your name<input required name="name" autocomplete="name" placeholder="Full name"></label>
          <label>Phone<input required name="phone" type="tel" autocomplete="tel" inputmode="numeric" pattern="[0-9+ ]{10,14}" placeholder="10-digit mobile"></label>
<?php $branchPicker(); ?>
          <label class="full">Speciality<select name="department" data-dept-select></select></label>
          <label class="full">Preferred date<input type="date" name="date"></label>
          <label class="full">Anything we should know? (optional)<textarea name="message" rows="2"></textarea></label>
          <button class="btn btn--grad full" type="submit"><i class="fa-solid fa-paper-plane"></i> Request a call-back</button>
        </form>
      </div>
    </div>
  </div>
</section>

<section class="sec" id="partners" aria-labelledby="partners-t">
  <div class="wrap">
    <div class="sec-head">
      <h2 id="partners-t">Our cashless partners</h2>
      <div class="arrows">
        <button type="button" data-pc data-dir="-1" aria-label="Previous partner"><i class="fa-solid fa-arrow-left"></i></button>
        <button type="button" data-pc data-dir="1" aria-label="Next partner"><i class="fa-solid fa-arrow-right"></i></button>
      </div>
    </div>
    <div class="pcar" id="pcar" aria-roledescription="carousel">
      <div class="pcar__track" id="pcar-track"></div>
    </div>
    <div class="pcar__dots" id="pcar-dots" role="group" aria-label="Choose partner"></div>
  </div>
</section>
</main>

<footer class="foot">
  <div class="wrap">
    <div class="foot__grid">
      <div>
        <div class="foot__brand" translate="no"><img src="<?= e($site['logo']) ?>" alt=""><b><?= e($site['name']) ?></b></div>
        <p>We offer the best health care for you and your family. <?= e(implode(', ', $site['address'])) ?>.</p>
<?php if ($site['social']): ?>
        <div class="foot__social">
<?php foreach ($site['social'] as $s): ?>
          <a href="<?= e($s['url']) ?>" aria-label="<?= e($s['label']) ?>" target="_blank" rel="noopener"><i class="<?= e($s['icon']) ?>"></i></a>
<?php endforeach; ?>
        </div>
<?php endif; ?>
      </div>
      <div><h4>Hospital</h4><ul><li><a href="<?= $url('about') ?>">About us</a></li><li><a href="<?= $url('departments') ?>">Departments</a></li><li><a href="<?= $url('doctors') ?>">Doctors</a></li><li><a href="<?= $url('facilities') ?>">Facilities</a></li><li><a href="<?= $url('gallery') ?>">Gallery</a></li><li><a href="<?= $url('careers') ?>">Careers</a></li></ul></div>
      <div><h4>Patients</h4><ul><li><a href="#contact">Book appointment</a></li><li><a href="#packages">Health checks</a></li><li><a href="#insurance">Insurance</a></li><li><a href="<?= $url('blog') ?>">Health tips</a></li><li><a href="#faq">FAQ</a></li><li><a href="<?= $url('contact') ?>">Contact us</a></li></ul></div>
      <div><h4>Contact</h4><ul translate="no"><li><a href="<?= e($tel($reception)) ?>"><?= e($reception['number']) ?></a></li><li><a href="<?= e($tel($emergency)) ?>">Emergency <?= e($emergency['number']) ?></a></li><?php if ($site['email'] !== ''): ?><li><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></li><?php endif; ?><li>Open 24 hours, every day</li></ul></div>
    </div>
    <div class="foot__base"><span>© <span id="year"><?= date('Y') ?></span> <?= e($site['name']) ?>, Bardhaman</span><span><a href="<?= $url('terms') ?>">Terms</a> · <a href="<?= $url('privacy') ?>">Privacy</a><?= $site['regNo'] !== '' ? ' · Reg. No. ' . e($site['regNo']) : '' ?></span></div>
  </div>
</footer>

<div class="fab">
  <a class="call" href="<?= e($tel($emergency)) ?>" aria-label="Call emergency"><i class="fa-solid fa-phone"></i></a>
  <a class="wa" href="https://wa.me/<?= e(ltrim($site['whatsapp'], '+')) ?>" target="_blank" rel="noopener" aria-label="WhatsApp us"><i class="fa-brands fa-whatsapp"></i></a>
</div>

<?php if ($offer): ?>
<dialog id="dlg-offer" aria-labelledby="offer-t" data-frequency="<?= e($offer['frequency']) ?>">
<?php if ($offer['dismissible']): ?>
  <button class="dlg__x" data-close aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
<?php endif; ?>
  <div class="offer__img"><img src="<?= e($offer['image'] ?: base_url('assets/video/still-3.jpg')) ?>" alt=""><div class="offer__date">Free<small>HEALTH CAMP</small></div></div>
  <div class="dlg__body">
    <h3 id="offer-t"><?= e($offer['title']) ?></h3>
    <p><?= e($offer['body']) ?></p>
    <div class="dlg__row">
      <button class="btn btn--grad" data-close data-open="dlg-book" data-pick="cardiology"><i class="fa-solid fa-calendar-check"></i> <?= e($offer['linkLabel'] ?: 'Book a slot') ?></button>
      <button class="btn btn--line" data-close>Maybe later</button>
    </div>
  </div>
</dialog>
<?php endif; ?>

<dialog id="dlg-book" aria-labelledby="book-t">
  <button class="dlg__x" data-close aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
  <div class="dlg__body">
    <h3 id="book-t">Book an appointment</h3>
    <p id="book-for">Reception will call you back to confirm the time.</p>
    <form class="form" data-form method="post" action="<?= e($action) ?>" novalidate>
<?php $formHidden(); ?>
      <input type="hidden" name="doctor" value="">
      <input type="hidden" name="message" value="">
      <label>Your name<input required name="name" autocomplete="name"></label>
      <label>Phone<input required name="phone" type="tel" autocomplete="tel" inputmode="numeric" pattern="[0-9+ ]{10,14}"></label>
<?php $branchPicker(); ?>
      <label class="full">Speciality<select name="department" data-dept-select></select></label>
      <button class="btn btn--grad full" type="submit">Request a call-back</button>
    </form>
  </div>
</dialog>

<dialog id="dlg-doc" aria-labelledby="doc-t">
  <button class="dlg__x" data-close aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
  <div class="dlg-doc__head"><span class="av-lg" id="doc-av"></span><div><h3 id="doc-t"></h3><span id="doc-spec"></span></div></div>
  <div class="dlg__body">
    <p id="doc-q" style="color:var(--ink-2)"></p>
    <b id="doc-slots-t">Pick an OPD slot</b>
    <div class="slots" id="doc-slots"></div>
    <div class="dlg__row">
      <button class="btn btn--grad" id="doc-book"><i class="fa-solid fa-calendar-check"></i> Request appointment</button>
      <a class="btn btn--line" id="doc-profile" href="<?= $url('doctors') ?>">All doctors</a>
    </div>
  </div>
</dialog>

<dialog id="dlg-ins" aria-labelledby="ins-t">
  <button class="dlg__x" data-close aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
  <div class="dlg__body">
    <h3 id="ins-t">Check your cover</h3>
    <p>Choose how you’re paying and we’ll tell you what to bring.</p>
    <form class="form" id="ins-form">
      <label class="full">I’m covered by<select id="ins-type"></select></label>
      <button class="btn btn--grad full" type="submit">Check</button>
    </form>
    <div class="ins-result" id="ins-result" role="status"><i class="fa-solid fa-circle-check"></i><span></span></div>
  </div>
</dialog>

<div class="toast" role="status" id="toast"><i class="fa-solid fa-circle-check"></i><span></span></div>

<script>window.TSH_DATA = <?= json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
<script src="<?= $asset('bento.js') ?>"></script>
</body>
</html>
