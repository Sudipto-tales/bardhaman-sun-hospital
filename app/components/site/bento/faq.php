<?php if (!$faqs) {
    return;
} ?>
<section class="sec" id="faq">
  <div class="wrap faq">
    <div class="faq__side">
      <div class="tile tile--sun" style="min-height:180px">
        <h2 style="font-size:clamp(1.8rem,3vw,2.5rem)"><?= e($title ?? 'Questions people ask us') ?></h2>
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
