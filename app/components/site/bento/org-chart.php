<?php
$medical = [
    ['RMO in charge', ['Resident M.O.', 'Deputy M.O.']],
    ['Nursing in charge', ['HIC Nurse', 'OT & CSSD in charge', 'Floor in charge', 'ICU in charge', 'Casualty in charge', 'Dialysis technician', 'Staff nurse']],
    ['Diagnostic in charge', ['Laboratory technician', 'Radiology technician', 'Diagnostic technician', 'Diagnostics assistant'], 'Lab & Imaging'],
];
$admin = [
    ['Front office in charge', ['OPD & Day Care F.O.E.', 'In-patient F.O.E.', 'TPA coordinator', 'Billing executive'], 'OPD, Day Care & IPD'],
    ['Maintenance manager & safety officer', ['Electrician', 'IT technician', 'Plumber', 'Ambulance driver']],
    ['Hospital supervisor', ['Security guard', 'Attendant', 'Housekeeping staff']],
    ['MRD officer', ['MRD executive']],
    ['Assistant accountant', ['Cashier'], null, ['Security in-charge', 'Laundry in-charge']],
    ['Purchase & store in-charge', [], null, ['Pharmacy in-charge', 'Laboratory in-charge', 'Diagnostics in-charge', 'Canteen in-charge']],
    ['PRO', []],
];
$unit = static function (array $u, int $tone): void { ?>
        <div class="org__unit" style="--tone:var(--c<?= $tone ?>)">
          <div class="org__node org__node--unit" data-org><b><?= e($u[0]) ?></b><?php if (!empty($u[2])): ?><small><?= e($u[2]) ?></small><?php endif; ?></div>
<?php if ($u[1] || !empty($u[3])): ?>
          <ul class="org__list">
<?php foreach ($u[1] as $i => $c): ?>
            <li class="org__leaf" data-org style="--i:<?= $i ?>"><?= e($c) ?></li>
<?php endforeach; ?>
<?php foreach ($u[3] ?? [] as $j => $c): ?>
            <li class="org__leaf org__leaf--dash" data-org style="--i:<?= count($u[1]) + $j ?>"><?= e($c) ?></li>
<?php endforeach; ?>
          </ul>
<?php endif; ?>
        </div>
<?php }; ?>
<section class="sec" id="organisation">
  <div class="wrap">
    <div class="sec-head"><div><span class="eyebrow">Organisation</span><h2>Who answers to whom</h2></div><p>The management structure behind every ward, desk and department.</p></div>
    <div class="org" id="org-chart">
      <div class="org__top">
        <div class="org__node org__node--board" data-org><i class="fa-solid fa-landmark"></i><b>Board of Directors</b></div>
        <span class="org__v" data-org></span>
        <div class="org__node org__node--md" data-org><i class="fa-solid fa-user-tie"></i><b>Managing Director</b></div>
        <span class="org__v" data-org></span>
      </div>
      <div class="org__branches">
        <div class="org__branch org__branch--med">
          <span class="org__drop" data-org></span>
          <div class="org__node org__node--head" data-org style="--tone:var(--c3)"><i class="fa-solid fa-user-doctor"></i><b>Medical Superintendent</b></div>
          <span class="org__drop org__drop--in" data-org></span>
          <div class="org__units org__units--2">
<?php foreach ($medical as $i => $u) { $unit($u, [3, 2, 4][$i]); } ?>
          </div>
        </div>
        <div class="org__branch">
          <span class="org__drop" data-org></span>
          <div class="org__node org__node--head" data-org style="--tone:var(--c4)"><i class="fa-solid fa-award"></i><b>Quality Officer</b></div>
        </div>
        <div class="org__branch">
          <span class="org__drop" data-org></span>
          <div class="org__node org__node--head" data-org style="--tone:var(--c2)"><i class="fa-solid fa-people-group"></i><b>HR Manager</b><small>Works with the Medical Superintendent &amp; Administrator</small></div>
        </div>
        <div class="org__branch org__branch--adm">
          <span class="org__drop" data-org></span>
          <div class="org__node org__node--head" data-org style="--tone:var(--c1)"><i class="fa-solid fa-building-user"></i><b>Administrator &amp; Chief Accountant</b></div>
          <span class="org__drop org__drop--in" data-org></span>
          <div class="org__units org__units--3">
<?php foreach ($admin as $i => $u) { $unit($u, [1, 4, 2, 3][$i % 4]); } ?>
          </div>
        </div>
        <div class="org__branch">
          <span class="org__drop" data-org></span>
          <div class="org__node org__node--head" data-org style="--tone:var(--c1)"><i class="fa-solid fa-stethoscope"></i><b>Consultants</b></div>
        </div>
      </div>
    </div>
  </div>
</section>
