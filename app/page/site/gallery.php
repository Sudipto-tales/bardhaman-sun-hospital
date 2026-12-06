<?php
$slug = static fn (string $s): string => trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($s)), '-');
$videos = count(array_filter($items, static fn ($i) => $i['type'] === 'video'));
$cover = '';
foreach ($items as $it) {
    if (!empty($it['image'])) {
        $cover = site_url((string) $it['image']);
        break;
    }
}

App::render('site/bento/banner', [
    'crumb' => [['label' => 'Gallery']],
    'eyebrow' => 'Photos & video',
    'title' => 'Inside <strong>Sun Hospital</strong>',
    'lead' => 'The wards, theatres and laboratory as they really look — photographed and filmed on site, not from a stock library.',
    'image' => $cover ?: $bannerImage,
    'imageAlt' => 'Inside Sun Hospital',
    'actions' => array_filter([
        ['href' => '#gallery', 'label' => 'Browse the gallery', 'icon' => 'fa-images'],
        $channel !== '' ? ['href' => $channel, 'label' => 'YouTube channel', 'icon' => 'fa-play'] : null,
    ]),
    'stats' => [
        ['value' => (string) (count($items) - $videos), 'label' => 'Photos', 'icon' => 'fa-image'],
        ['value' => (string) $videos, 'label' => 'Videos', 'icon' => 'fa-video'],
        ['value' => (string) count($albums), 'label' => 'Albums', 'icon' => 'fa-folder-open'],
        ['value' => '24×7', 'label' => 'Care, on camera', 'icon' => 'fa-hospital'],
    ],
]);
?>
<section class="sec" id="gallery" style="padding-top:clamp(40px,5vw,72px)">
  <div class="wrap">
<?php if (!$items): ?>
    <div class="tile dir__empty"><i class="fa-solid fa-images"></i><h3>Photos are on their way</h3><p class="muted">We’re photographing the wards and theatres — check back soon.</p></div>
<?php else: ?>
<?php if (count($albums) > 1): ?>
    <div class="filters" data-chips="#gal" role="group" aria-label="Filter by album">
      <button type="button" data-v="all" aria-pressed="true">All <small style="opacity:.6"><?= count($items) ?></small></button>
<?php foreach ($albums as $a): ?>
      <button type="button" data-v="<?= e($slug($a)) ?>" aria-pressed="false"><?= e($a) ?></button>
<?php endforeach; ?>
      <button type="button" data-v="video" aria-pressed="false"><i class="fa-solid fa-play"></i> Videos</button>
    </div>
<?php endif; ?>
    <div class="gal" id="gal">
<?php foreach ($items as $it):
    $isVideo = $it['type'] === 'video';
    $thumb = site_url((string) ($it['image'] ?? ''));
    if ($thumb === '' && !empty($it['youtubeId'])) {
        $thumb = 'https://i.ytimg.com/vi/' . rawurlencode((string) $it['youtubeId']) . '/hqdefault.jpg';
    }
    $href = $isVideo
        ? (!empty($it['youtubeId']) ? 'https://www.youtube.com/watch?v=' . rawurlencode((string) $it['youtubeId']) : site_url((string) $it['videoPath']))
        : $thumb;
    $caption = trim(($it['title'] ?? '') . (($it['caption'] ?? '') !== '' ? ' — ' . $it['caption'] : ''));
?>
      <a class="gal__item" href="<?= e($href) ?>" data-lightbox data-caption="<?= e($caption) ?>"<?= $isVideo && !empty($it['youtubeId']) ? ' data-video="https://www.youtube-nocookie.com/embed/' . e(rawurlencode((string) $it['youtubeId'])) . '?autoplay=1"' : '' ?><?= $isVideo && empty($it['youtubeId']) ? ' data-mp4="' . e(site_url((string) $it['videoPath'])) . '"' : '' ?> data-cat="<?= e($slug((string) $it['album'])) ?><?= $isVideo ? ' video' : '' ?>">
<?php if ($thumb !== ''): ?>
        <img src="<?= e($thumb) ?>" alt="<?= e($it['title'] ?? '') ?>" loading="lazy">
<?php else: ?>
        <span style="display:grid;place-items:center;aspect-ratio:4/3;color:var(--c1);font-size:2rem"><i class="fa-solid fa-video"></i></span>
<?php endif; ?>
<?php if ($isVideo): ?>
        <span class="gal__play"><i class="fa-solid fa-play"></i></span>
<?php endif; ?>
        <figcaption><?= e($it['title'] ?? '') ?><?php if (!empty($it['duration'])): ?> · <?= (int) $it['duration'] ?>s<?php endif; ?></figcaption>
      </a>
<?php endforeach; ?>
    </div>
<?php endif; ?>
  </div>
</section>

<dialog id="lightbox" aria-label="Gallery viewer">
  <button class="dlg__x" data-close aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
  <button class="lb__nav lb__nav--prev" type="button" data-lb="-1" aria-label="Previous"><i class="fa-solid fa-arrow-left"></i></button>
  <button class="lb__nav lb__nav--next" type="button" data-lb="1" aria-label="Next"><i class="fa-solid fa-arrow-right"></i></button>
  <figure><img alt=""><video controls playsinline hidden></video><iframe title="Video" allow="autoplay; encrypted-media" allowfullscreen hidden></iframe><figcaption></figcaption></figure>
</dialog>

<?php App::render('site/bento/cta', [
    'eyebrow' => 'Visit us',
    'title' => 'See it for yourself',
    'text' => 'Walk-ins are welcome at the front desk. For a ward or theatre tour before a planned admission, call ahead.',
    'icon' => 'fa-camera',
    'tone' => 'deep',
    'actions' => [
        ['href' => base_url('contact') . '#map', 'label' => 'Get directions', 'icon' => 'fa-diamond-turn-right'],
        ['open' => 'dlg-book', 'label' => 'Book a visit', 'icon' => 'fa-calendar-check'],
    ],
]);
