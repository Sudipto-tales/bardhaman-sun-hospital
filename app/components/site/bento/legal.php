<?php
$sections = $sections ?? [];
$intro = $intro ?? [];
?>
<section class="sec" style="padding-top:clamp(36px,4vw,60px)">
  <div class="wrap doc-layout">
    <aside class="doc-layout__nav">
      <div class="tile">
        <h3 style="font-size:1rem">On this page</h3>
        <ol>
<?php foreach ($sections as $section): ?>
          <li><a href="#<?= e($section['id']) ?>"><?= e($section['title']) ?></a></li>
<?php endforeach; ?>
        </ol>
      </div>
    </aside>
    <article class="tile doc-layout__body prose">
<?php if (!empty($updated)): ?>
      <p class="muted" style="font-size:.9rem"><i class="fa-regular fa-calendar"></i> Last updated <?= e($updated) ?></p>
<?php endif; ?>
<?php foreach ($intro as $p): ?>
      <p style="font-size:1.12rem"><?= $p ?></p>
<?php endforeach; ?>
<?php foreach ($sections as $i => $section): ?>
      <h2 id="<?= e($section['id']) ?>" style="scroll-margin-top:110px"><span style="color:var(--c1)"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?>.</span> <?= e($section['title']) ?></h2>
<?php foreach ($section['body'] ?? [] as $p): ?>
      <p><?= $p ?></p>
<?php endforeach; ?>
<?php if (!empty($section['list'])): ?>
      <ul>
<?php foreach ($section['list'] as $item): ?>
        <li><?= $item ?></li>
<?php endforeach; ?>
      </ul>
<?php endif; ?>
<?php endforeach; ?>
      <div class="cta cta--deep" style="margin-top:2.4em;padding:28px">
        <div><h2 style="font-size:1.6rem;margin:0">Something here unclear?</h2><p>The front desk would rather answer a question now than sort out a misunderstanding later.</p></div>
        <div class="cta__btns">
<?php if (!empty($call['href'])): ?>
          <a class="btn btn--white" href="<?= e($call['href']) ?>" translate="no"><i class="fa-solid fa-phone"></i> <?= e($call['label'] ?? '') ?></a>
<?php endif; ?>
          <a class="btn btn--ghost" href="<?= e(base_url('contact')) ?>"><i class="fa-solid fa-envelope"></i> Write to us</a>
        </div>
      </div>
    </article>
  </div>
</section>
