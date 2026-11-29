<?php
$j = $job;
$date = static fn ($d): string => $d ? date('j M Y', strtotime((string) $d)) : '';
$lists = [
    ['What you’ll do', bento_list((array) ($j['responsibilities'] ?? [])), 'fa-list-check', ''],
    ['What we need', bento_list((array) ($j['requirements'] ?? [])), 'fa-clipboard-check', 'tile--tint4'],
    ['Good to have', bento_list((array) ($j['niceToHave'] ?? [])), 'fa-star', 'tile--tint1'],
    ['What you get', bento_list((array) ($j['benefits'] ?? [])), 'fa-gift', 'tile--tint3'],
];
$notice = ['Immediate', '15 days', '1 month', '2 months', '3 months or more'];
$sources = ['This website', 'A colleague at the hospital', 'Job portal', 'Nursing college or institute', 'Newspaper or notice board', 'Other'];

App::render('site/bento/banner', [
    'crumb' => [['label' => 'Careers', 'href' => base_url('careers')], ['label' => $j['title']]],
    'eyebrow' => ($j['dept'] ?? '') ?: 'Careers',
    'title' => e($j['title']),
    'lead' => e((string) ($j['summary'] ?? '')),
    'icon' => 'fa-briefcase-medical',
    'actions' => [
        ['href' => '#apply', 'label' => 'Apply now', 'icon' => 'fa-paper-plane'],
        ['href' => base_url('careers') . '#openings', 'label' => 'All roles', 'icon' => 'fa-arrow-left'],
    ],
    'chips' => array_filter([$j['type'] ?? '', $j['location'] ?? '', $j['experience'] ?? '', !empty($j['closesAt']) ? 'Closes ' . $date($j['closesAt']) : '']),
]);
?>
<section class="sec" style="padding-top:clamp(36px,4vw,60px)">
  <div class="wrap">
    <div class="bento" style="grid-auto-rows:auto">
<?php foreach ($lists as [$title, $items, $icon, $tone]): if (!$items) {
    continue;
} ?>
      <article class="tile s6 <?= $tone ?>">
        <span class="tile__ico"><i class="fa-solid <?= $icon ?>"></i></span>
        <h3><?= $title ?></h3>
        <ul class="ticks" style="color:var(--ink)"><?php foreach ($items as $it): ?><li style="font-weight:500"><?= e($it) ?></li><?php endforeach; ?></ul>
      </article>
<?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec" id="apply">
  <div class="wrap">
    <div class="book">
      <div class="book__l">
        <span class="eyebrow" style="color:#fff">Apply</span>
        <h2>Apply for this role</h2>
        <p>Takes about five minutes. HR reads every application and replies within a week.</p>
        <div class="book__lines">
<?php if ($careersEmail !== ''): ?>
          <a href="mailto:<?= e($careersEmail) ?>"><i class="fa-solid fa-envelope"></i> <?= e($careersEmail) ?></a>
<?php endif; ?>
<?php if (!empty($j['postedAt'])): ?>
          <span style="display:flex;gap:12px;align-items:center;font-weight:700"><i class="fa-solid fa-calendar" style="width:42px;height:42px;border-radius:50%;display:grid;place-items:center;background:rgba(255,255,255,.2)"></i> Posted <?= e($date($j['postedAt'])) ?></span>
<?php endif; ?>
        </div>
      </div>
      <div class="book__r">
        <div class="form-ok" data-form-ok hidden><i class="fa-solid fa-circle-check"></i><h3>Application received</h3><p class="muted">Thank you. HR will read it and reply within a week.</p><a class="btn btn--line" href="<?= e(base_url('careers')) ?>">Back to careers</a></div>
        <form class="form" data-form method="post" action="<?= e($action) ?>" enctype="multipart/form-data" novalidate data-done="Application sent. HR will reply within a week.">
          <input type="hidden" name="_token" value="<?= e($csrf) ?>">
          <input type="hidden" name="job" value="<?= e($j['id']) ?>">
          <div class="hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
          <label>Full name<input required name="name" autocomplete="name"></label>
          <label>Phone<input required name="phone" type="tel" autocomplete="tel" inputmode="numeric" pattern="[0-9+ ]{10,14}"></label>
          <label>Email<input required name="email" type="email" autocomplete="email"></label>
          <label>Position<input name="position" value="<?= e($j['title']) ?>" readonly></label>
          <label>Total experience<input required name="experience" placeholder="e.g. 3 years 6 months"></label>
          <label>Current location<input required name="location" placeholder="City or district"></label>
          <label>Current employer<input name="employer" placeholder="Optional"></label>
          <label>Highest qualification<input name="qualification" placeholder="e.g. B.Sc Nursing"></label>
          <label>Council / registration no.<input name="registration"></label>
          <label>Notice period<select name="notice"><option value="">Select</option><?php foreach ($notice as $o): ?><option><?= $o ?></option><?php endforeach; ?></select></label>
          <label>Current CTC<input name="ctc" placeholder="₹ per annum"></label>
          <label>Expected CTC<input name="expectedCtc" placeholder="₹ per annum"></label>
          <label>Available from<input type="date" name="availableFrom" data-min-today></label>
          <label>How did you hear about us?<select name="source"><option value="">Select</option><?php foreach ($sources as $o): ?><option><?= $o ?></option><?php endforeach; ?></select></label>
          <label class="full">LinkedIn or portfolio <span class="hint">(optional)</span><input type="url" name="link" placeholder="https://"></label>
          <label class="full">CV <span class="hint">(PDF or Word, required)</span><span class="file"><i class="fa-solid fa-file-arrow-up"></i><input type="file" name="resume" required accept=".pdf,.doc,.docx"></span></label>
          <label class="full">Cover note <span class="hint">(optional)</span><textarea name="coverLetter" rows="3" placeholder="Why this role, and anything we should know"></textarea></label>
          <label class="full">Cover letter file <span class="hint">(optional)</span><span class="file"><i class="fa-solid fa-paperclip"></i><input type="file" name="coverLetterFile" accept=".pdf,.doc,.docx"></span></label>
          <label class="full" style="display:flex;gap:10px;align-items:flex-start;font-weight:600"><input type="checkbox" name="consent" value="1" required style="width:auto;margin-top:3px"> I agree that the hospital may keep my application on file for six months. <a href="<?= e(base_url('privacy')) ?>">Privacy policy</a></label>
          <button class="btn btn--grad full" type="submit"><i class="fa-solid fa-paper-plane"></i> Send application</button>
        </form>
      </div>
    </div>
  </div>
</section>
