<?php
$pins = array_values(array_filter($branches ?? [], static fn ($b) => !empty($b['lat']) && !empty($b['lng'])));
$single = 'https://www.google.com/maps?q=' . rawurlencode($mapQuery) . '&z=16&output=embed';

if (count($pins) < 2): ?>
        <iframe title="<?= e($title) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="<?= e($single) ?>"></iframe>
<?php return; endif;

$data = array_map(static fn ($b) => [
    'name' => $b['name'],
    'address' => $b['address'],
    'lat' => $b['lat'],
    'lng' => $b['lng'],
    'href' => $b['map'] ?: 'https://www.google.com/maps/dir/?api=1&destination=' . $b['lat'] . ',' . $b['lng'],
], $pins); ?>
        <div class="bmap" role="region" aria-label="<?= e($title) ?>" data-branch-map="<?= e(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>">
          <noscript><iframe title="<?= e($title) ?>" loading="lazy" src="<?= e($single) ?>"></iframe></noscript>
        </div>
