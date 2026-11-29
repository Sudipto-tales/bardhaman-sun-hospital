<?php
$url = static fn (string $path = ''): string => e(base_url($path));
$a = is_array($author) ? $author : [];
$title = (string) $post['title'];

App::render('site/bento/banner', [
    'crumb' => [['label' => 'Health tips', 'href' => base_url('blog')], ['label' => $category ?: 'Article']],
    'eyebrow' => $category ?: 'Health tips',
    'title' => e($title),
    'lead' => e((string) ($post['excerpt'] ?? '')),
    'image' => site_url((string) ($post['coverImage'] ?? '')),
    'imageAlt' => $title,
    'chips' => array_filter([$date, ($post['readMinutes'] ?? '') !== '' ? $post['readMinutes'] . ' min read' : '', ...$tags]),
]);
?>
<section class="sec" style="padding-top:clamp(36px,4vw,60px)">
  <div class="wrap article">
    <article class="tile article__body prose">
      <?= $post['body'] ?? '' ?>
<?php if ($tags): ?>
      <div class="tags"><?php foreach ($tags as $t): ?><span>#<?= e($t) ?></span><?php endforeach; ?></div>
<?php endif; ?>
      <div class="dlg__row" style="margin-top:28px">
        <button type="button" class="btn btn--deep" data-share><i class="fa-solid fa-share-nodes"></i> Share</button>
        <a class="btn btn--line" href="<?= $url('blog') ?>"><i class="fa-solid fa-arrow-left"></i> All articles</a>
      </div>
    </article>
    <aside class="article__side">
<?php if (!empty($a['name'])): ?>
      <div class="tile tile--deep">
        <span class="tile__label">Written by</span>
        <div class="author"><?php if (!empty($a['photo'])): ?><img src="<?= e(site_url((string) $a['photo'])) ?>" alt=""><?php else: ?><span class="av"><?= e(bento_initials((string) $a['name'])) ?></span><?php endif; ?><span><b><?= e($a['name']) ?></b><br><small style="opacity:.8"><?= e($a['role'] ?? ($a['speciality'] ?? '')) ?></small></span></div>
        <a class="btn btn--white" href="<?= $url('doctors') ?>#<?= e($a['id'] ?? '') ?>">View profile</a>
      </div>
<?php endif; ?>
      <div class="tile tile--c2">
        <span class="live-dot">Emergency 24×7</span>
        <h3>Symptoms right now?</h3>
        <p>Don’t wait to read more — call or come straight in.</p>
        <a class="btn btn--white" href="tel:<?= e($emergency['digits']) ?>" translate="no"><i class="fa-solid fa-phone"></i> <?= e($emergency['number']) ?></a>
      </div>
<?php if ($recent): ?>
      <div class="tile">
        <h3>Recent articles</h3>
        <div class="mini">
<?php foreach (array_slice($recent, 0, 4) as $r): ?>
          <a href="<?= $url('blog/' . $r['slug']) ?>"><?php if ($r['image'] !== ''): ?><img src="<?= e(site_url($r['image'])) ?>" alt="" loading="lazy"><?php else: ?><span class="ph"><i class="fa-solid fa-newspaper"></i></span><?php endif; ?><span><b><?= e($r['title']) ?></b><small><?= e($r['category']) ?></small></span></a>
<?php endforeach; ?>
        </div>
      </div>
<?php endif; ?>
    </aside>
  </div>
</section>

<?php if ($related): ?>
<section class="sec" id="related">
  <div class="wrap">
    <div class="sec-head"><div><span class="eyebrow">Keep reading</span><h2>Related articles</h2></div><a class="btn btn--line" href="<?= $url('blog') ?>">All articles</a></div>
    <div class="posts">
<?php foreach (array_slice($related, 0, 3) as $p): ?>
      <a class="tile pcard" href="<?= $url('blog/' . $p['slug']) ?>">
        <div class="pcard__img"><?php if ($p['image'] !== ''): ?><img src="<?= e(site_url($p['image'])) ?>" alt="" loading="lazy"><?php endif; ?><?php if ($p['category'] !== ''): ?><span class="post__cat"><?= e($p['category']) ?></span><?php endif; ?></div>
        <div class="pcard__body"><h3><?= e($p['title']) ?></h3><p><?= e($p['excerpt'] ?? '') ?></p></div>
      </a>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif;
