<?php
$tel = static fn (string $n): string => 'tel:' . site_digits($n);
$heading = static fn (array $section, string $fallback): string => trim((string) ($section['data']['title'] ?? '')) ?: $fallback;
$wa = ltrim($site['whatsapp'], '+');
$waText = $site['whatsappMessage'] !== '' ? '?text=' . rawurlencode($site['whatsappMessage']) : '';
$appt = $appointment + ['askDepartment' => true, 'askDoctor' => true, 'askDate' => true, 'askReason' => true];

$groups = [];
foreach ($rawHours as $row) {
    if (!is_array($row) || trim((string) ($row['day'] ?? '')) === '') {
        continue;
    }
    $from = (string) ($row['from'] ?? '');
    $to = (string) ($row['to'] ?? '');
    $value = !empty($row['closed']) ? 'Closed' : (($from === '00:00' && in_array($to, ['23:59', '24:00'], true)) ? 'Open 24 hours' : bento_time($from) . ' – ' . bento_time($to));
    $last = count($groups) - 1;
    if ($last >= 0 && $groups[$last]['value'] === $value) {
        $groups[$last]['days'][] = (string) $row['day'];
        continue;
    }
    $groups[] = ['days' => [(string) $row['day']], 'value' => $value];
}

App::render('site/bento/banner', [
    'crumb' => [['label' => 'Contact']],
    'eyebrow' => 'Contact & appointments',
    'title' => 'We’re here, <strong>day and night</strong>',
    'lead' => 'Call, message or request a call-back. Reception confirms appointments within two working hours — and emergency never needs one.',
    'icon' => 'fa-headset',
    'actions' => [
        ['href' => '#book', 'label' => 'Book an appointment', 'icon' => 'fa-calendar-check'],
        ['href' => 'tel:' . $site['emergency']['digits'], 'label' => 'Emergency ' . $site['emergency']['number'], 'icon' => 'fa-truck-medical'],
    ],
    'chips' => array_column($site['branches'], 'name'),
]);

foreach ($sections as $key => $section):
switch ($key):
case 'reach-us': ?>
<section class="sec" id="reach">
  <div class="wrap">
    <div class="sec-head"><div><span class="eyebrow">Reach us</span><h2><?= e($heading($section, 'How to reach us')) ?></h2></div><p>Every number below is answered by a person, not a menu.</p></div>
    <div class="ct">
      <a class="tile tile--c2 ct-tile ct-tile--big tile--link" href="tel:<?= e($site['emergency']['digits']) ?>" id="emergency">
        <span class="live-dot">Open now · 24×7</span>
        <span class="tile__go"><i class="fa-solid fa-phone"></i></span>
        <span style="margin-top:auto;opacity:.9;font-weight:600">Emergency &amp; ambulance</span>
        <b translate="no"><?= e($site['emergency']['number']) ?></b>
        <p style="opacity:.9">Walk in any hour — treatment starts before payment.</p>
        <i class="fa-solid fa-truck-medical tile__bg" aria-hidden="true"></i>
      </a>
<?php if ($site['reception']['number'] !== ''): ?>
      <a class="tile tile--c1 ct-tile tile--link" href="tel:<?= e($site['reception']['digits']) ?>"><span class="tile__go"><i class="fa-solid fa-arrow-right"></i></span><span class="tile__ico"><i class="fa-solid fa-phone"></i></span><span style="margin-top:auto;font-weight:600;opacity:.9">Reception</span><b translate="no"><?= e($site['reception']['number']) ?></b></a>
<?php endif; ?>
      <a class="tile tile--c3 ct-tile tile--link" href="https://wa.me/<?= e($wa . $waText) ?>" target="_blank" rel="noopener"><span class="tile__go"><i class="fa-solid fa-arrow-right"></i></span><span class="tile__ico"><i class="fa-brands fa-whatsapp"></i></span><span style="margin-top:auto;font-weight:600;opacity:.9">WhatsApp</span><b>Message reception</b></a>
<?php if ($site['email'] !== ''): ?>
      <a class="tile tile--c4 ct-tile tile--link" href="mailto:<?= e($site['email']) ?>"><span class="tile__go"><i class="fa-solid fa-arrow-right"></i></span><span class="tile__ico"><i class="fa-solid fa-envelope"></i></span><span style="margin-top:auto;font-weight:600;opacity:.9">Email</span><b translate="no"><?= e($site['email']) ?></b></a>
<?php endif; ?>
      <article class="tile tile--deep ct-tile">
        <span class="tile__ico"><i class="fa-solid fa-clock"></i></span>
        <h3>Opening hours</h3>
        <div class="hours">
<?php foreach ($groups as $g): $first = $g['days'][0]; $last = end($g['days']); ?>
          <div data-day-row="<?= e(implode(',', array_map(static fn ($x) => substr($x, 0, 3), $g['days']))) ?>"><span><?= e($first === $last ? $first : $first . ' – ' . $last) ?></span><b><?= e($g['value']) ?></b></div>
<?php endforeach; ?>
          <div><span>General OPD</span><b>Mon – Sat, 9am – 5pm</b></div>
        </div>
      </article>
    </div>
    <div class="bento" style="grid-auto-rows:auto;margin-top:var(--gap)">
<?php if (count($site['phones']) > 1): ?>
      <article class="tile s6">
        <h3><i class="fa-solid fa-address-book" style="color:var(--c1)"></i> All phone lines</h3>
        <div class="ct-list" translate="no">
<?php foreach ($site['phones'] as $p): ?>
          <a href="<?= e($tel((string) $p['number'])) ?>"><span><?= e($p['label'] ?: 'Phone') ?></span><b><?= e($p['number']) ?></b></a>
<?php endforeach; ?>
        </div>
      </article>
<?php endif; ?>
<?php if ($site['emails']): ?>
      <article class="tile s6">
        <h3><i class="fa-solid fa-envelope-open-text" style="color:var(--c4)"></i> Email the right desk</h3>
        <div class="ct-list" translate="no">
<?php foreach ($site['emails'] as $m): ?>
          <a href="mailto:<?= e($m['address']) ?>"><span><?= e($m['label'] ?: 'Email') ?></span><b><?= e($m['address']) ?></b></a>
<?php endforeach; ?>
        </div>
      </article>
<?php endif; ?>
    </div>
  </div>
</section>
<?php break;

case 'appointment': ?>
<section class="sec" id="book">
  <div class="wrap">
    <div class="book">
      <div class="book__l">
        <span class="eyebrow" style="color:#fff">Appointments</span>
        <h2><?= e($heading($section, 'Book an appointment')) ?></h2>
        <p><?= e(($appt['lead'] ?? '') ?: 'Tell us what you need and which branch suits you. Reception will call you back to confirm a time.') ?></p>
        <ol class="emg__steps" style="margin-top:4px">
          <li><span><b>Send the form</b><span>Takes under a minute — no login.</span></span></li>
          <li><span><b>We call you back</b><span>Within two working hours, to fix the slot.</span></span></li>
          <li><span><b>Come in</b><span>Bring photo ID, old reports and your insurance card.</span></span></li>
        </ol>
<?php if (count($site['branches']) > 1): ?>
        <div class="branch-tiles">
<?php foreach ($site['branches'] as $i => $b): ?>
          <div><i class="fa-solid fa-<?= $i === 0 ? 'hospital' : 'house-medical' ?>"></i><span><b><?= e($b['name']) ?></b><?= e($b['address']) ?></span></div>
<?php endforeach; ?>
        </div>
<?php endif; ?>
      </div>
      <div class="book__r">
        <div class="form-ok" data-form-ok hidden><i class="fa-solid fa-circle-check"></i><h3>Request received</h3><p class="muted"><?= e(($appt['confirmation'] ?? '') ?: 'Reception will call you back within two working hours.') ?></p><button type="button" class="btn btn--line" onclick="this.parentElement.hidden=true;this.parentElement.nextElementSibling.hidden=false">Send another request</button></div>
        <form class="form" data-form method="post" action="<?= e($action) ?>" novalidate data-done="<?= e(($appt['confirmation'] ?? '') ?: '') ?>">
          <input type="hidden" name="_token" value="<?= e($csrf) ?>">
          <input type="hidden" name="source" value="appointment">
          <div class="hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
          <label>Your name<input required name="name" autocomplete="name" placeholder="Full name"></label>
          <label>Phone<input required name="phone" type="tel" autocomplete="tel" inputmode="numeric" pattern="[0-9+ ]{10,14}" placeholder="10-digit mobile"></label>
          <label class="full">Email <span class="hint">(optional — for a written confirmation)</span><input name="email" type="email" autocomplete="email" placeholder="you@example.com"></label>
<?php App::render('site/bento/branch-picker', ['branches' => $site['branches']]); ?>
<?php if ($appt['askDepartment']): ?>
          <label>Speciality<select name="department" data-dept-select data-value="<?= e($selectedDepartment) ?>"></select></label>
<?php endif; ?>
<?php if ($appt['askDoctor']): ?>
          <label>Doctor<select name="doctor" data-doctor-select data-value="<?= e($selectedDoctor) ?>"></select></label>
<?php endif; ?>
<?php if ($appt['askDate']): ?>
          <label>Preferred date<input type="date" name="date" data-min-today></label>
          <label>Preferred time<select name="slot"><option value="">Any time</option><option>Morning</option><option>Afternoon</option><option>Evening</option></select></label>
<?php endif; ?>
<?php if ($appt['askReason']): ?>
          <label class="full">Reason for visit <span class="hint">(optional)</span><textarea name="message" rows="3" placeholder="Symptoms, a follow-up, a report to review…"></textarea></label>
<?php endif; ?>
          <button class="btn btn--grad full" type="submit"><i class="fa-solid fa-paper-plane"></i> Request a call-back</button>
          <p class="hint full"><i class="fa-solid fa-lock"></i> We use these details only to arrange your visit. <a href="<?= e(base_url('privacy')) ?>">Privacy policy</a></p>
        </form>
      </div>
    </div>
  </div>
</section>
<?php break;

case 'location': ?>
<section class="sec" id="map">
  <div class="wrap">
    <div class="sec-head"><div><span class="eyebrow">Location</span><h2><?= e($heading($section, 'Find us')) ?></h2></div><a class="btn btn--grad" href="https://www.google.com/maps/dir/?api=1&amp;destination=<?= e(rawurlencode($mapQuery)) ?>" target="_blank" rel="noopener"><i class="fa-solid fa-diamond-turn-right"></i> Get directions</a></div>
    <div class="bento" style="grid-auto-rows:auto">
      <div class="tile map-tile s8">
        <iframe title="Map to <?= e($site['name']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=<?= e(rawurlencode($mapQuery)) ?>&amp;z=16&amp;output=embed"></iframe>
        <div class="map-tile__card"><b><i class="fa-solid fa-location-dot" style="color:var(--c2)"></i> <?= e($site['address'][0] ?? $site['name']) ?></b><p><?= e(implode(', ', array_slice($site['address'], 1))) ?></p></div>
      </div>
      <div class="s4" style="display:grid;gap:var(--gap)">
<?php foreach ($site['branches'] ?: [['name' => $site['name'], 'address' => implode(', ', $site['address'])]] as $i => $b): ?>
        <article class="tile <?= $i === 0 ? 'tile--deep' : 'tile--tint1' ?>">
          <span class="tile__ico"<?= $i === 0 ? '' : ' style="background:var(--c1);color:#fff"' ?>><i class="fa-solid fa-<?= $i === 0 ? 'hospital' : 'house-medical' ?>"></i></span>
          <h3><?= e($b['name']) ?></h3>
          <p<?= $i === 0 ? ' style="opacity:.85"' : ' class="muted"' ?>><?= e($b['address']) ?></p>
          <a class="btn <?= $i === 0 ? 'btn--white' : 'btn--deep' ?>" href="<?= e(($b['map'] ?? '') ?: 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($b['name'] . ', ' . $b['address'])) ?>" target="_blank" rel="noopener"><i class="fa-solid fa-diamond-turn-right"></i> Directions</a>
        </article>
<?php endforeach; ?>
<?php if ($site['directions'] !== ''): ?>
        <article class="tile tile--sun"><span class="tile__ico" style="background:var(--deep);color:#fff"><i class="fa-solid fa-signs-post"></i></span><h3>Landmarks</h3><p><?= e($site['directions']) ?></p></article>
<?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php break;

case 'cta':
    App::render('site/bento/cta', [
        'id' => 'urgent',
        'eyebrow' => 'Emergency',
        'title' => e($heading($section, 'In an emergency, do not wait')),
        'text' => (string) ($cta['body'] ?? 'Come straight to the emergency entrance, or call the emergency line.'),
        'tone' => 'c2',
        'icon' => 'fa-truck-medical',
        'actions' => [
            ['href' => 'tel:' . $site['emergency']['digits'], 'label' => $site['emergency']['number'], 'icon' => 'fa-phone'],
            ['href' => 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($mapQuery), 'label' => 'Get directions', 'icon' => 'fa-diamond-turn-right'],
        ],
    ]);
    break;
endswitch;
endforeach;
