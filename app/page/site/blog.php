<?php
$url = static fn (string $path = ''): string => e(base_url($path));
$date = static fn ($d): string => $d ? date('j M Y', strtotime((string) $d)) : '';
$used = array_flip(array_filter(array_column($posts, 'categoryId')));
$cats = array_values(array_filter($categories, static fn ($c) => isset($used[$c['id']])));
$featured = null;
foreach ($posts as $p) {
    if (!empty($p['featured'])) {
        $featured = $p;
        break;
    }
}
$featured ??= $posts[0] ?? null;

App::render('site/bento/banner', [
    'crumb' => [['label' => 'Health tips']],
    'eyebrow' => 'From our doctors',
    'title' => 'Health tips, <strong>written in the clinic</strong>',
    'lead' => 'Plain-language articles written or reviewed by the consultants who treat these conditions every day.',
    'icon' => 'fa-newspaper',
    'tone' => 'c3',
    'actions' => [
        ['href' => '#posts', 'label' => 'Read the articles', 'icon' => 'fa-book-open', 'style' => 'btn--white'],
        ['open' => 'dlg-book', 'label' => 'Ask a doctor', 'icon' => 'fa-user-doctor'],
    ],
    'stats' => $counters,
]);
?>
<section class="sec" id="posts" style="padding-top:clamp(40px,5vw,72px)">
  <div class="wrap">
<?php if (!$posts): ?>
    <div class="tile dir__empty"><i class="fa-solid fa-newspaper"></i><h3>The first articles are being written</h3><p class="muted">Check back soon.</p></div>
<?php else: ?>
    <div class="dsearch">
      <label class="tests__search"><i class="fa-solid fa-magnifying-glass" style="color:var(--ink-2)"></i><span class="sr-only">Search articles</span><input type="search" placeholder="Search articles" data-search="#plist" autocomplete="off"></label>
    </div>
<?php if (count($cats) > 1): ?>
    <div class="filters" data-chips="#plist" role="group" aria-label="Filter by topic">
      <button type="button" data-v="all" aria-pressed="true">All topics</button>
<?php foreach ($cats as $c): ?>
      <button type="button" data-v="<?= e($c['id']) ?>" aria-pressed="false"><?= e($c['name']) ?></button>
<?php endforeach; ?>
    </div>
<?php endif; ?>
    <div class="posts" id="plist">
<?php foreach ($posts as $i => $p):
    $big = $featured && $p['id'] === $featured['id'];
    $text = mb_strtolower($p['title'] . ' ' . $p['excerpt'] . ' ' . $p['category']);
?>
      <a class="tile pcard<?= $big ? ' pcard--big' : '' ?>" href="<?= $url('blog/' . $p['slug']) ?>" data-cat="<?= e((string) $p['categoryId']) ?>" data-text="<?= e($text) ?>">
        <div class="pcard__img"><?php if ($p['image'] !== ''): ?><img src="<?= e(site_url($p['image'])) ?>" alt="" loading="lazy"><?php endif; ?><?php if ($p['category'] !== ''): ?><span class="post__cat"><?= e($p['category']) ?></span><?php endif; ?></div>
        <div class="pcard__body">
          <h3><?= e($p['title']) ?></h3>
          <p><?= e($p['excerpt']) ?></p>
          <span class="post__meta"><?php if ($p['publishedAt']): ?><span><i class="fa-regular fa-calendar"></i> <?= e($date($p['publishedAt'])) ?></span><?php endif; ?><?php if ($p['readMinutes']): ?><span><i class="fa-regular fa-clock"></i> <?= (int) $p['readMinutes'] ?> min read</span><?php endif; ?></span>
        </div>
      </a>
<?php endforeach; ?>
    </div>
    <div class="tile dir__empty" data-chips-empty hidden><i class="fa-solid fa-magnifying-glass"></i><h3>No article matches that</h3><p class="muted">Try another word or topic.</p></div>
<?php endif; ?>
  </div>
</section>

<?php App::render('site/bento/cta', [
    'eyebrow' => 'Have a question?',
    'title' => 'An article is not a consultation',
    'text' => 'If something here sounds like you, book the clinic — or come to emergency if it can’t wait.',
    'icon' => 'fa-stethoscope',
    'actions' => [
        ['open' => 'dlg-book', 'label' => 'Book an appointment', 'icon' => 'fa-calendar-check'],
        ['href' => 'tel:' . $site['emergency']['digits'], 'label' => 'Emergency ' . $site['emergency']['number'], 'icon' => 'fa-truck-medical'],
    ],
]);
