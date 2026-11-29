<?php
$branches = $site['branches'];
?>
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
      <button class="btn btn--grad" data-close data-open="dlg-book" data-note="<?= e($offer['title']) ?>"><i class="fa-solid fa-calendar-check"></i> <?= e($offer['linkLabel'] ?: 'Book a slot') ?></button>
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
      <input type="hidden" name="_token" value="<?= e($csrf) ?>">
      <input type="hidden" name="source" value="appointment">
      <input type="hidden" name="doctor" value="">
      <input type="hidden" name="slot" value="">
      <input type="hidden" name="message" value="">
      <div class="hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <label>Your name<input required name="name" autocomplete="name"></label>
      <label>Phone<input required name="phone" type="tel" autocomplete="tel" inputmode="numeric" pattern="[0-9+ ]{10,14}"></label>
<?php App::render('site/bento/branch-picker', ['branches' => $branches]); ?>
      <label>Speciality<select name="department" data-dept-select></select></label>
      <label>Preferred date<input type="date" name="date" data-min-today></label>
      <button class="btn btn--grad full" type="submit"><i class="fa-solid fa-paper-plane"></i> Request a call-back</button>
    </form>
  </div>
</dialog>

<dialog id="dlg-doc" aria-labelledby="doc-t">
  <button class="dlg__x" data-close aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
  <div class="dlg-doc__head"><span class="av-lg" id="doc-av"></span><div><h3 id="doc-t"></h3><span id="doc-spec"></span></div></div>
  <div class="dlg__body">
    <p id="doc-q" style="color:var(--ink-2)"></p>
    <div class="doc-facts" id="doc-facts"></div>
    <p id="doc-bio" class="doc-bio"></p>
    <b id="doc-slots-t">Pick an OPD slot</b>
    <div class="slots" id="doc-slots"></div>
    <div class="dlg__row">
      <button class="btn btn--grad" id="doc-book"><i class="fa-solid fa-calendar-check"></i> Request appointment</button>
      <a class="btn btn--line" id="doc-profile" href="<?= e(base_url('doctors')) ?>">All doctors</a>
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

<?php if ($cookie['enabled'] && $cookie['message'] !== ''): ?>
<div class="cookie" id="cookie" role="region" aria-label="Cookies" data-days="<?= (int) $cookie['remember'] ?>" hidden>
  <i class="fa-solid fa-cookie-bite"></i>
  <p><?= e($cookie['message']) ?><?php if ($cookie['policyUrl'] !== ''): ?> <a href="<?= e($cookie['policyUrl'] === base_url('contact') ? base_url('privacy') : $cookie['policyUrl']) ?>">Privacy policy</a><?php endif; ?></p>
  <div class="cookie__btns">
<?php if ($cookie['declineLabel'] !== ''): ?>
    <button type="button" class="btn btn--line" data-cookie="no"><?= e($cookie['declineLabel']) ?></button>
<?php endif; ?>
    <button type="button" class="btn btn--deep" data-cookie="yes"><?= e($cookie['acceptLabel']) ?></button>
  </div>
</div>
<?php endif; ?>

<div class="toast" role="status" id="toast"><i class="fa-solid fa-circle-check"></i><span></span></div>
