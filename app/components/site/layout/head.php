<?php

/**
 * The document shell — <!DOCTYPE> through the opening <body>.
 *
 * Props
 *   title        string  Page title; the site name is appended.
 *   titleFull    string  Overrides the above outright (the home page has no
 *                        "— The Sun Hospital" suffix, it *is* the name).
 *   description  string
 *   keywords     string
 *   siteName     string
 *   styles       array   Paths under the site root, resolved by base_url().
 *   canonical    string  Absolute URL.
 *   ogImage      string  Absolute URL.
 *   ogType       string  'website' | 'article' | 'profile'.
 *   noindex      bool    Wins over `robots` outright.
 *   robots       string  The policy when there is nothing to hide.
 *   verification string  Google Search Console token.
 *   schema       array   schema.org nodes; encoded as one @graph.
 *   favicon      string
 *   themeColor   string
 *   theme        string  Server default when the visitor has no stored choice.
 */

$siteName = $siteName ?? 'The Sun Hospital';
/* website-layers.css imports website.css (legacy layer) then website-design.css
   (tshdesign layer) so the design sheet wins every shared-class conflict while
   the PHP-only components keep their legacy styles. pages.css stays unlayered
   and so still wins for the inner-page `pg-*` blocks. */
$styles = $styles ?? ['assets/bento.css', 'assets/bento-pages.css'];

/* The escaped <title> and the raw string og:title needs are the same text; the
   dash is an entity in one and a character in the other. `titleFull` is printed
   into <title> as markup and may carry `&mdash;`, so it is decoded before being
   escaped again — otherwise a shared link reads "&amp;mdash;". */
$shareTitle = html_entity_decode(
    $titleFull ?? (($title ?? '') === '' ? $siteName : $title . ' — ' . $siteName),
    ENT_QUOTES | ENT_HTML5,
    'UTF-8'
);
$documentTitle = $titleFull ?? (($title ?? '') === ''
    ? $siteName
    : e($title) . ' &mdash; ' . e($siteName));

$description = trim((string) ($description ?? ''));
$ogImage = trim((string) ($ogImage ?? ''));
$canonical = trim((string) ($canonical ?? ''));
$jsonLd = Schema::graph((array) ($schema ?? []));
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= e($theme ?? 'light') ?>">

<head>
    <meta charset="UTF-8">

    <!-- Theme resolved before the stylesheet so the first paint is already
         correct — a deferred script would flash the light page first.
         Stored choice wins; with none, follow the OS. -->
    <script>
        (function () {
            try {
                var stored = localStorage.getItem('tmh-theme');
                document.documentElement.dataset.theme = stored
                    || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            } catch (e) { /* private mode — stay on the light default */ }

            var m = /(?:^|;\s*)tsh_lang=(en|bn|as)/.exec(document.cookie);
            var lang = m ? m[1] : 'bn';
            if (lang !== 'en' && !new RegExp('(^|;\\s*)googtrans=/en/' + lang + '(;|$)').test(document.cookie)) {
                document.cookie = 'googtrans=/en/' + lang + ';path=/';
            }
            window.tshLangLabel = {
                bn: 'বাংলা লোড হচ্ছে…\nLoading Bengali',
                as: 'অসমীয়া ল’ড হৈ আছে…\nLoading Assamese',
                en: 'Switching to English…'
            };
            var el = document.documentElement;
            var loading = null;
            window.tshLoadTranslate = function () {
                if (loading) return loading;
                if (!document.querySelector('link[href*="Noto+Sans+Bengali"]')) {
                    var link = document.createElement('link');
                    link.rel = 'stylesheet';
                    link.href = 'https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap';
                    document.head.appendChild(link);
                }
                loading = new Promise(function (resolve, reject) {
                    window.tshTranslateInit = function () {
                        var go = function () {
                            var mount = document.getElementById('google_translate_element');
                            if (!mount) {
                                mount = document.createElement('div');
                                mount.id = 'google_translate_element';
                                document.body.appendChild(mount);
                            }
                            new google.translate.TranslateElement({ pageLanguage: 'en', includedLanguages: 'bn,as', autoDisplay: false }, 'google_translate_element');
                            var tries = 0;
                            (function wait() {
                                var combo = document.querySelector('.goog-te-combo');
                                if (combo) resolve(combo);
                                else if (++tries > 100) reject(new Error('no combo'));
                                else setTimeout(wait, 50);
                            })();
                        };
                        document.body ? go() : document.addEventListener('DOMContentLoaded', go);
                    };
                    var gt = document.createElement('script');
                    gt.async = true;
                    gt.src = 'https://translate.google.com/translate_a/element.js?cb=tshTranslateInit';
                    gt.onerror = function () { window.tshTranslateFailed = true; reject(new Error('blocked')); };
                    document.head.appendChild(gt);
                });
                return loading;
            };
            if (lang !== 'en') {
                el.dataset.trLabel = window.tshLangLabel[lang];
                el.lang = lang;
                el.dataset.lang = lang;
                el.classList.add('tr-wait');
                var show = function () { el.classList.remove('tr-wait'); };
                setTimeout(show, 4000);
                window.tshLoadTranslate().catch(show);
            }
        })();
    </script>
    <style>
        body { transition: opacity .35s ease; }
        html.tr-wait, html.tr-leave { background: #F3F2F9; }
        html.tr-wait body, html.tr-leave body { opacity: 0; transition-duration: .2s; }
        html.tr-wait::before, html.tr-leave::before { content: attr(data-tr-label); position: fixed; left: 16px; right: 16px; top: calc(50% + 34px); text-align: center; white-space: pre-line; font: 600 15px/1.6 "Noto Sans Bengali", system-ui, sans-serif; color: #22226B; z-index: 9999; animation: tr-fade .4s ease both; }
        html.tr-wait::after, html.tr-leave::after { content: ""; position: fixed; left: 50%; top: 50%; width: 40px; height: 40px; margin: -20px 0 0 -20px; border-radius: 50%; border: 3px solid rgba(34, 34, 107, .15); border-top-color: #22226B; animation: tr-spin .7s linear infinite; z-index: 9999; }
        @keyframes tr-spin { to { transform: rotate(360deg); } }
        @keyframes tr-fade { from { opacity: 0; transform: translateY(6px); } }
        @media (prefers-reduced-motion: reduce) { body { transition: none; } html.tr-wait::after, html.tr-leave::after { animation-duration: 2s; } }
    </style>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- The site may be installed in a subdirectory, and /blog/{slug},
         /careers/{slug} and /departments/{slug} are two segments deep, so a
         relative href built in JavaScript resolves against the wrong folder.
         assets/pages.js reads this the way assets/admin/js/core/api.js does. -->
    <meta name="app-base" content="<?= e(rtrim(base_url('/'), '/')) ?>/">

    <title><?= $documentTitle ?></title>
    <meta name="description" content="<?= e($description) ?>">
<?php if (trim((string) ($keywords ?? '')) !== ''): ?>
    <meta name="keywords" content="<?= e($keywords) ?>">
<?php endif; ?>
    <meta name="robots" content="<?= e(!empty($noindex) ? 'noindex,nofollow' : ($robots ?? 'index, follow')) ?>">
<?php if (trim((string) ($verification ?? '')) !== ''): ?>
    <meta name="google-site-verification" content="<?= e($verification) ?>">
<?php endif; ?>
<?php if ($canonical !== ''): ?>
    <link rel="canonical" href="<?= e($canonical) ?>">
<?php endif; ?>

    <!-- The link preview. og:image alone gets a picture with a bare URL under
         it, which is what this site had. -->
    <meta property="og:type" content="<?= e($ogType ?? 'website') ?>">
    <meta property="og:title" content="<?= e($shareTitle) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:site_name" content="<?= e($siteName) ?>">
    <meta property="og:locale" content="en_IN">
<?php if ($canonical !== ''): ?>
    <meta property="og:url" content="<?= e($canonical) ?>">
<?php endif; ?>
<?php if ($ogImage !== ''): ?>
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta property="og:image:alt" content="<?= e($shareTitle) ?>">
<?php endif; ?>

    <meta name="twitter:card" content="<?= e($ogImage !== '' ? 'summary_large_image' : 'summary') ?>">
    <meta name="twitter:title" content="<?= e($shareTitle) ?>">
    <meta name="twitter:description" content="<?= e($description) ?>">
<?php if ($ogImage !== ''): ?>
    <meta name="twitter:image" content="<?= e($ogImage) ?>">
<?php endif; ?>
<?php if (trim((string) ($twitterSite ?? '')) !== ''): ?>
    <meta name="twitter:site" content="<?= e($twitterSite) ?>">
<?php endif; ?>

    <!-- Legacy, and cheap: a single-town hospital is exactly the case they
         were meant for, and they cost four lines. -->
<?php if (trim((string) ($geoPlacename ?? '')) !== ''): ?>
    <meta name="geo.region" content="<?= e($geoRegion ?? 'IN-WB') ?>">
    <meta name="geo.placename" content="<?= e($geoPlacename) ?>">
<?php endif; ?>
<?php if (trim((string) ($geoPosition ?? '')) !== ''): ?>
    <meta name="geo.position" content="<?= e($geoPosition) ?>">
    <meta name="ICBM" content="<?= e(str_replace(';', ', ', (string) $geoPosition)) ?>">
<?php endif; ?>

    <meta name="theme-color" content="<?= e($themeColor ?? '#0d9488') ?>">
<?php if (trim((string) ($favicon ?? '')) !== ''): ?>
    <link rel="icon" href="<?= e($favicon) ?>">
    <link rel="apple-touch-icon" href="<?= e($favicon) ?>">
<?php endif; ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<?php foreach ($styles as $style): ?>
    <link rel="stylesheet" href="<?= e(asset_url($style)) ?>">
<?php endforeach; ?>
<?php if ($jsonLd !== ''): ?>

    <!-- One graph, not one block per node: the nodes reference each other by
         @id, and a crawler reading them separately would see the hospital
         repeated on every page instead of pointed at. -->
    <script type="application/ld+json"><?= $jsonLd ?></script>
<?php endif; ?>
</head>

<body class="<?= e($bodyClass ?? '') ?>">
