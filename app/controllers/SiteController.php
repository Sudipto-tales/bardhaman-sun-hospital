<?php

abstract class SiteController extends BaseController
{
    /** Which nav link is lit: home | about | departments | facilities | careers | contact. */
    protected string $active = '';

    private ?array $menuDepartments = null;

    private ?array $site = null;
    private ?array $departmentsCache = null;

    protected function page(string $body, array $data = []): void
    {
        $head = $this->head($data['head'] ?? []);
        $head['styles'] = ['assets/bento.css', 'assets/bento-pages.css'];
        $head['bodyClass'] = 'is-bento page-' . $body;
        $head['themeColor'] = '#22226B';

        $site = $this->site();
        $departments = $this->departments();
        $csrf = Csrf::token();
        $action = base_url('api/public/enquiry');

        $data += [
            'site' => $site,
            'phone' => $site['reception'],
            'email' => $site['email'],
            'callAction' => $this->callAction($site['reception']),
            'csrf' => $csrf,
            'action' => $action,
            'branches' => $site['branches'],
        ];

        App::render('site/layout/head', $head);
        App::render('site/bento/header', ['site' => $site, 'nav' => $this->nav(), 'home' => $body === 'home']);
        echo "\n<main id=\"top\">\n";
        render_view('/app/page/site/' . $body . '.php', $data);
        echo "\n</main>\n";
        App::render('site/bento/footer', [
            'site' => $site,
            'columns' => $this->footerColumns(),
            'departments' => array_slice($this->menuDepartments(), 0, 10),
            'hours' => $this->openingHours(),
        ]);
        App::render('site/bento/dialogs', [
            'site' => $site,
            'offer' => $this->offer(),
            'cookie' => $this->popups()['cookie'],
            'csrf' => $csrf,
            'action' => $action,
        ]);
        echo '<script>window.TSH_DATA = ' . bento_json($this->bentoData($departments)) . ";</script>\n";
        echo '<script src="' . e(base_url('assets/bento.js')) . "\"></script>\n</body>\n</html>\n";
    }

    protected function departments(): array
    {
        return $this->departmentsCache ??= departments_published();
    }

    protected function site(): array
    {
        if ($this->site !== null) {
            return $this->site;
        }

        $reception = site_primary_phone();
        $emergency = trim((string) setting('contact', 'emergencyNumber', '')) ?: $reception['number'];

        return $this->site = [
            'name' => (string) setting('general', 'name', 'The Sun Hospital'),
            'logo' => site_url((string) setting('general', 'logo', ''), base_url('assets/logo-tsh.png')),
            'since' => (string) setting('general', 'establishedYear', ''),
            'regNo' => (string) setting('general', 'registrationNo', ''),
            'reception' => $reception,
            'emergency' => ['number' => $emergency, 'digits' => site_digits($emergency)],
            'whatsapp' => site_digits((string) setting('contact', 'whatsapp', '')) ?: $reception['digits'],
            'whatsappMessage' => (string) setting('contact', 'whatsappMessage', ''),
            'email' => site_primary_email(),
            'address' => site_address_lines(),
            'directions' => (string) setting('contact', 'directions', ''),
            'lat' => (float) setting('contact', 'mapLat', 0),
            'lng' => (float) setting('contact', 'mapLng', 0),
            'social' => $this->social(),
            'branches' => site_branches(),
            'phones' => array_values(array_filter((array) setting('contact', 'phones', []), static fn ($p) => is_array($p) && trim((string) ($p['number'] ?? '')) !== '')),
            'emails' => array_values(array_filter((array) setting('contact', 'emails', []), static fn ($m) => is_array($m) && trim((string) ($m['address'] ?? '')) !== '')),
        ];
    }

    protected function mapQuery(): string
    {
        $site = $this->site();
        if ($site['lat'] && $site['lng']) {
            return $site['lat'] . ',' . $site['lng'];
        }
        $lines = array_filter(array_map('trim', $site['address']));

        return $lines ? implode(', ', $lines) : 'Bardhaman, West Bengal 713101';
    }

    protected function nav(): array
    {
        $route = '/' . trim((string) ($_GET['route'] ?? ''), '/');
        $items = nav_for_location('header') ?: [
            ['label' => 'Home', 'href' => '/'], ['label' => 'About', 'href' => '/about'],
            ['label' => 'Departments', 'href' => '/departments'], ['label' => 'Doctors', 'href' => '/doctors'],
            ['label' => 'Facilities', 'href' => '/facilities'], ['label' => 'Blog', 'href' => '/blog'],
            ['label' => 'Contact', 'href' => '/contact'],
        ];

        return array_map(function (array $item) use ($route): array {
            $href = (string) ($item['href'] ?? '');
            $path = '/' . trim((string) parse_url($href, PHP_URL_PATH), '/');
            $active = $path === '/' ? $route === '/' : ($route === $path || str_starts_with($route, $path . '/'));
            if ($path === '/departments' && $this->active === 'departments') {
                $active = true;
            }

            return ['label' => (string) ($item['label'] ?? ''), 'href' => site_url($href), 'active' => $active, 'external' => ($item['target'] ?? '') === '_blank'];
        }, $items);
    }

    protected function footerColumns(): array
    {
        $columns = [];
        foreach (['footer-2' => 'Hospital', 'footer-1' => 'Patients', 'footer-3' => 'Help'] as $location => $title) {
            $links = array_map(static fn ($item) => [
                'label' => (string) ($item['label'] ?? ''),
                'href' => site_url((string) ($item['href'] ?? '')),
            ], nav_for_location($location));
            if ($links) {
                $columns[] = ['title' => $title, 'links' => $links];
            }
        }

        return $columns ?: [
            ['title' => 'Hospital', 'links' => [
                ['label' => 'About us', 'href' => base_url('about')], ['label' => 'Departments', 'href' => base_url('departments')],
                ['label' => 'Doctors', 'href' => base_url('doctors')], ['label' => 'Facilities', 'href' => base_url('facilities')],
                ['label' => 'Careers', 'href' => base_url('careers')],
            ]],
            ['title' => 'Patients', 'links' => [
                ['label' => 'Book appointment', 'href' => base_url('contact') . '#book'], ['label' => 'Health checks', 'href' => base_url('/') . '#packages'],
                ['label' => 'Health tips', 'href' => base_url('blog')], ['label' => 'Gallery', 'href' => base_url('gallery')],
            ]],
        ];
    }

    protected function offer(): ?array
    {
        $ads = $this->popups()['ads'];
        $today = date('Y-m-d');

        if (!$ads['enabled'] || $ads['title'] === ''
            || ($ads['start'] !== '' && $today < $ads['start'])
            || ($ads['end'] !== '' && $today > $ads['end'])) {
            return null;
        }

        return $ads;
    }

    protected function bentoData(array $departments): array
    {
        $tests = array_map(static fn (array $t): array => [
            $t['name'], $t['icon'] ?: 'fa-vial', (int) $t['price'], ((int) $t['discountPrice']) ?: null,
        ], lab_tests_published('test'));

        $reviews = array_map(static fn (array $t): array => [
            'name' => (string) $t['name'],
            'when' => (string) ($t['role'] ?? ''),
            'stars' => (int) ($t['rating'] ?: 5),
            'text' => (string) $t['text'],
        ], testimonials_published());

        return [
            'base' => rtrim(base_url('/'), '/') . '/',
            'departments' => array_map(static fn (array $d): array => [
                'slug' => (string) $d['id'],
                'name' => (string) $d['name'],
                'icon' => (string) ($d['icon'] ?: 'fa-hospital'),
                'lead' => trim(strip_tags((string) ($d['lead'] ?? ''))),
                'conditions' => array_slice(bento_list((array) ($d['conditions'] ?? [])), 0, 6),
            ], $departments),
            'doctors' => bento_doctors(doctors_published(), $departments),
            'tests' => $tests,
            'reviews' => $reviews,
            'partners' => bento_partners(),
            'reception' => $this->site()['reception']['number'],
        ];
    }

    /* ---------------------------------------------------------
       Chrome
       --------------------------------------------------------- */

    /**
     * The document head.
     *
     * SEO defaults come from the settings group so that a page which says
     * nothing still has a description and an OG image. A page that has its own
     * — a department, a post — passes them in and they win.
     */
    protected function head(array $overrides = []): array
    {
        $seo = settings_group('seo');

        $head = array_merge([
            'siteName' => (string) setting('general', 'name', 'The Sun Hospital'),
            'description' => (string) ($seo['defaultDescription'] ?? ''),
            'keywords' => (string) ($seo['defaultKeywords'] ?? ''),
            'ogImage' => (string) ($seo['defaultOgImage'] ?? ''),
            'ogType' => 'website',
            'canonical' => $this->canonical(),
            'robots' => (string) ($seo['robots'] ?? 'index, follow'),
            'noindex' => str_contains(strtolower((string) ($seo['robots'] ?? '')), 'noindex'),
            'verification' => (string) ($seo['googleVerification'] ?? ''),
            'twitterSite' => (string) ($seo['twitterSite'] ?? ''),
            'favicon' => site_url((string) setting('general', 'favicon', ''), base_url('assets/logo-tsh.png')),
            'themeColor' => (string) setting('theme', 'primaryColor', '#0d9488'),
            /* 'system' is a browser decision, and the server cannot make it —
               the pre-paint script in the component reads the OS. What the
               setting can decide is the value before any of that runs. */
            'theme' => ((string) setting('theme', 'defaultTheme', 'system')) === 'dark' ? 'dark' : 'light',
        ], $this->geoMeta(), $overrides);

        /* Every page carries the hospital and the site; a page that has its own
           nodes — a doctor, a department — appends rather than replaces, so the
           graph is never a Physician with no employer in it. */
        $head['schema'] = array_merge(
            [Schema::organisation(), Schema::website()],
            (array) ($overrides['schema'] ?? [])
        );

        return $head;
    }

    /**
     * The three geo metas, from the same contact settings the map reads.
     *
     * Long superseded by the `Hospital` node's `geo` — kept because they cost
     * nothing, some local directories still parse them, and this hospital is
     * exactly the one-town case they were written for.
     */
    protected function geoMeta(): array
    {
        $city = trim((string) setting('contact', 'city', ''));
        $state = trim((string) setting('contact', 'state', ''));
        $lat = (float) setting('contact', 'mapLat', 0);
        $lng = (float) setting('contact', 'mapLng', 0);

        return [
            'geoRegion' => 'IN-WB',
            'geoPlacename' => trim($city . ($state !== '' ? ', ' . $state : '')),
            'geoPosition' => ($lat !== 0.0 && $lng !== 0.0) ? $lat . ';' . $lng : '',
        ];
    }

    /**
     * The breadcrumb node for a page below the home page.
     *
     * @param array $trail label => path, without the home entry
     */
    protected function crumbs(array $trail): array
    {
        $items = ['Home' => Schema::siteUrl()];

        foreach ($trail as $label => $path) {
            $items[$label] = Schema::siteUrl($path);
        }

        return Schema::breadcrumbs($items);
    }

    protected function header(array $overrides = []): array
    {
        $phone = site_primary_phone();

        return array_merge([
            'active' => $this->active,
            'departments' => $this->menuDepartments(),
            'siteName' => (string) setting('general', 'name', 'The Sun Hospital'),
            'logo' => site_url((string) setting('general', 'logo', ''), base_url('assets/logo-tsh.png')),
            'email' => site_primary_email(),
            'phone' => $phone['number'],
            'tel' => $phone['digits'],
            'whatsapp' => site_digits((string) setting('contact', 'whatsapp', '')),
        ], $overrides);
    }

    /**
     * The footer's five columns.
     *
     * Three of them are nav_items — the panel's Navigation screen edits
     * `footer-1`, `footer-2` and `footer-3`. A location with no rows falls
     * through to the component's own defaults rather than rendering an empty
     * column, so the footer never has a hole in it while somebody is still
     * filling the screen in.
     */
    protected function footer(array $overrides = []): array
    {
        $columns = [];

        foreach ([
            'footer-1' => 'Community',
            'footer-2' => 'About',
            'footer-3' => 'Support',
        ] as $location => $title) {
            $items = nav_for_location($location);

            if (!$items) {
                continue;
            }

            $columns[] = [
                'title' => $title,
                'links' => array_map(static fn ($item) => [
                    'label' => $item['label'] ?? '',
                    'href' => site_url((string) ($item['href'] ?? '')),
                ], $items),
            ];
        }

        $footer = [
            'siteName' => (string) setting('general', 'name', 'The Sun Hospital'),
            'logo' => site_url((string) setting('general', 'logo', ''), base_url('assets/logo-tsh.png')),
            'home' => base_url('/'),
            'address' => site_address_lines(),
            'hours' => $this->openingHours(),
            /* the redesigned footer renders a departments column, a recent-news
               column and a contact column alongside the brand block */
            'phone' => (string) (site_primary_phone()['number'] ?? ''),
            'email' => (string) site_primary_email(),
            'departments' => $this->menuDepartments(),
            'posts' => array_slice(posts_published(), 0, 3),
            'social' => $this->social(),
            'tagline' => (string) setting('general', 'taglineBn', 'BEST FOR YOU AND YOUR FAMILY.'),
            'copyright' => '© ' . date('Y') . ' '
                . setting('general', 'name', 'The Sun Hospital') . '. All rights reserved.',
        ];

        if ($columns) {
            $footer['columns'] = $columns;
        }

        return array_merge($footer, $overrides);
    }

    /**
     * Visiting hours, collapsed into the two or three lines the footer prints.
     *
     * The panel stores one row per day because that is how somebody edits it,
     * and printing seven lines in a footer column is not what anybody wants to
     * read. Consecutive days that keep the same hours are joined into a range.
     */
    protected function openingHours(): array
    {
        $rows = [];

        foreach ((array) setting('general', 'openingHours', []) as $day) {
            if (!is_array($day) || trim((string) ($day['day'] ?? '')) === '') {
                continue;
            }

            $from = trim((string) ($day['from'] ?? ''));
            $to = trim((string) ($day['to'] ?? ''));

            /* A round-the-clock day is stored as the widest span the panel can
               express, which is also what schema.org wants. Nobody reads
               "00:00 – 23:59" as "always open", so say it in words. */
            $isAllDay = $from === '00:00' && in_array($to, ['23:59', '24:00'], true);

            $value = !empty($day['closed'])
                ? 'Closed'
                : ($isAllDay ? 'Open 24 hours' : $from . ' – ' . $to);

            $last = count($rows) - 1;

            if ($last >= 0 && $rows[$last]['value'] === $value) {
                $rows[$last]['days'][] = (string) $day['day'];
                continue;
            }

            $rows[] = ['days' => [(string) $day['day']], 'value' => $value];
        }

        return array_map(static function (array $row): array {
            $days = $row['days'];
            $label = count($days) === 1
                ? $days[0]
                /* A literal dash, not `&ndash;` — the footer runs the label
                   through e() and an entity would come out double-escaped. */
                : $days[0] . ' – ' . $days[count($days) - 1];

            return ['label' => $label, 'value' => $row['value']];
        }, $rows);
    }

    /** The footer's social row, from the settings repeater. */
    protected function social(): array
    {
        $icons = [
            'facebook' => 'fa-brands fa-facebook-f',
            'x' => 'fa-brands fa-x-twitter',
            'twitter' => 'fa-brands fa-x-twitter',
            'youtube' => 'fa-brands fa-youtube',
            'linkedin' => 'fa-brands fa-linkedin-in',
            'instagram' => 'fa-brands fa-instagram',
            'whatsapp' => 'fa-brands fa-whatsapp',
        ];

        $out = [];

        foreach ((array) setting('social', 'social', []) as $row) {
            $url = trim((string) ($row['url'] ?? ''));
            $platform = trim((string) ($row['platform'] ?? ''));

            if ($url === '' || $platform === '') {
                continue;
            }

            $out[] = [
                'icon' => $icons[strtolower($platform)] ?? 'fa-solid fa-link',
                'url' => $url,
                'label' => $platform,
            ];
        }

        return $out;
    }

    /**
     * Both popup records, in the shape their widgets take.
     *
     * Returned together rather than rendered here because the caller needs to
     * know whether either is on: with both off, assets/popups.js is a request
     * for nothing.
     */
    protected function popups(): array
    {
        $p = settings_group('popups');

        return [
            'cookie' => [
                'enabled' => !empty($p['cookieEnabled']),
                'message' => (string) ($p['cookieMessage'] ?? ''),
                'acceptLabel' => (string) ($p['cookieAcceptLabel'] ?? 'Got it'),
                'declineLabel' => (string) ($p['cookieDeclineLabel'] ?? ''),
                'policyUrl' => site_url((string) ($p['cookiePolicyUrl'] ?? '')),
                'remember' => (int) ($p['cookieRemember'] ?? 180),
            ],
            'ads' => [
                'enabled' => !empty($p['adsEnabled']),
                'title' => (string) ($p['adsTitle'] ?? ''),
                'body' => (string) ($p['adsBody'] ?? ''),
                'image' => site_url((string) ($p['adsImage'] ?? '')),
                'link' => site_url((string) ($p['adsLink'] ?? '')),
                'linkLabel' => (string) ($p['adsLinkLabel'] ?? 'Learn more'),
                'start' => (string) ($p['adsStart'] ?? ''),
                'end' => (string) ($p['adsEnd'] ?? ''),
                'frequency' => (string) ($p['adsFrequency'] ?? 'session'),
                'dismissible' => !isset($p['adsDismissible']) || (bool) $p['adsDismissible'],
            ],
        ];
    }

    /* ---------------------------------------------------------
       Shared reads
       --------------------------------------------------------- */

    protected function menuDepartments(): array
    {
        return $this->menuDepartments ??= departments_for_menu();
    }

    /**
     * A phone number as the `{href, label, icon}` a button takes.
     *
     * Empty when there is no number, rather than a `tel:` to nothing — the
     * blocks that take this all skip a button whose `href` is missing, so a
     * hospital that has not filled its contact settings in gets one button
     * instead of a dead second one.
     *
     * @param array $phone ['number', 'digits'], as site_primary_phone() returns
     */
    protected function callAction(array $phone): array
    {
        return ($phone['number'] ?? '') === ''
            ? []
            : ['href' => 'tel:' . $phone['digits'], 'label' => $phone['number'], 'icon' => 'fa-phone'];
    }

    /**
     * The canonical URL for this request.
     *
     * Built from the route rather than from REQUEST_URI, so a page reached
     * with a tracking parameter on the end does not declare itself canonical
     * at that address. `canonicalDomain` wins over APP_URL when it is set —
     * the panel has a field for it and a site behind a proxy may not know its
     * own public name.
     */
    protected function canonical(): string
    {
        $route = trim((string) ($_GET['route'] ?? ''), '/');
        $domain = rtrim(trim((string) setting('seo', 'canonicalDomain', '')), '/');

        if ($domain === '') {
            return $route === '' ? base_url('/') : base_url($route);
        }

        return $route === '' ? $domain . '/' : $domain . '/' . $route;
    }

    /**
     * The photo a page falls back to when its own is missing.
     *
     * One setting, edited on the panel's SEO screen, and already what the
     * document head uses for `og:image` — so a banner with no picture of its
     * own shows the same thing a shared link does, rather than a gap.
     */
    protected function defaultImage(): string
    {
        return (string) setting('seo', 'defaultOgImage', '');
    }

    /**
     * The SEO record a resource carries, folded into head() props.
     *
     * seo_meta is polymorphic and optional: a doctor with no row is not a
     * doctor with an empty title, it is a doctor whose title is the page's own.
     */
    protected function seoHead(string $entityType, string $entityId, array $defaults): array
    {
        $row = seo_for($entityType, $entityId) ?? [];
        $metaTitle = trim((string) ($row['metaTitle'] ?? ''));

        /* A meta title written in the panel is the whole <title>, suffix and
           all — the field shows a search-result preview beside it, so what is
           typed is what was wanted. That is `titleFull`. `title` is the page's
           own name, which the component then appends the site name to. */
        $head = $metaTitle === ''
            ? ['title' => (string) ($defaults['title'] ?? '')]
            : ['titleFull' => $metaTitle];

        $head['description'] = trim((string) ($row['metaDescription'] ?? ''))
            ?: (string) ($defaults['description'] ?? '');
        $head['ogImage'] = trim((string) ($row['ogImage'] ?? ''))
            ?: (string) ($defaults['ogImage'] ?? '');
        $head['keywords'] = trim((string) ($row['keywords'] ?? ''))
            ?: (string) ($defaults['keywords'] ?? '');

        /* Not filtered below, and deliberately: 'website' is a real value the
           caller may have chosen, and an array of nodes is neither '' nor null. */
        foreach (['ogType', 'schema'] as $passthrough) {
            if (isset($defaults[$passthrough])) {
                $head[$passthrough] = $defaults[$passthrough];
            }
        }

        if (trim((string) ($row['canonical'] ?? '')) !== '') {
            $head['canonical'] = (string) $row['canonical'];
        }

        if (!empty($row['noindex'])) {
            $head['noindex'] = true;
        }

        return array_filter($head, static fn ($value) => $value !== '' && $value !== null);
    }

    /**
     * The first sentence or so of a body of markup, for a meta description.
     *
     * Descriptions are stripped rather than escaped: this ends up in a
     * content= attribute, and a <strong> that survived into it would close it.
     */
    protected function summarise(?string $markup, int $limit = 160): string
    {
        $text = trim(preg_replace('/\s+/', ' ', strip_tags((string) $markup)) ?? '');

        if (mb_strlen($text) <= $limit) {
            return $text;
        }

        $cut = mb_substr($text, 0, $limit);
        $space = mb_strrpos($cut, ' ');

        return rtrim($space === false ? $cut : mb_substr($cut, 0, $space), " ,.;:") . '…';
    }
}
