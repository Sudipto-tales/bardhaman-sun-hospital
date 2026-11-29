<?php

/**
 * The front page — the bento design (html/html/website.html) with its own
 * header and footer. The document head is the shared one, so SEO and schema
 * stay identical to every other page.
 */
class HomeController extends SiteController
{
    protected string $active = 'home';

    public function index(): void
    {
        $departments = departments_published();
        $faqs = faqs_for_group('home');

        $head = $this->head($this->seoHead('page', 'home', [
            'titleFull' => e((string) setting('general', 'name', 'The Sun Hospital'))
                . ' &mdash; Multispeciality Hospital in Bardhaman',
            'description' => 'The Sun Hospital, Bardhaman — 24×7 emergency, intensive care, '
                . count($departments) . ' specialities and same-day lab reports.',
            'schema' => [Schema::faqPage($faqs, Schema::siteUrl())],
        ]));
        $head['styles'] = ['assets/bento.css'];
        $head['bodyClass'] = 'is-bento';

        $reception = site_primary_phone();
        $emergency = trim((string) setting('contact', 'emergencyNumber', '')) ?: $reception['number'];

        $csrf = Csrf::token();

        App::render('site/layout/head', $head);
        render_view('/app/page/site/home.php', [
            'site' => [
                'name' => (string) setting('general', 'name', 'The Sun Hospital'),
                'logo' => site_url((string) setting('general', 'logo', ''), base_url('assets/logo-tsh.png')),
                'since' => (string) setting('general', 'establishedYear', ''),
                'regNo' => (string) setting('general', 'registrationNo', ''),
                'reception' => $reception,
                'emergency' => ['number' => $emergency, 'digits' => site_digits($emergency)],
                'whatsapp' => site_digits((string) setting('contact', 'whatsapp', '')) ?: $reception['digits'],
                'email' => site_primary_email(),
                'address' => site_address_lines(),
                'directions' => (string) setting('contact', 'directions', ''),
                'lat' => (float) setting('contact', 'mapLat', 0),
                'lng' => (float) setting('contact', 'mapLng', 0),
                'social' => $this->social(),
            ],
            'stats' => $this->stats(),
            'departments' => $departments,
            'packages' => array_slice(lab_tests_published('package'), 0, 3),
            'faqs' => $faqs,
            'posts' => posts_published(['limit' => 5]),
            'reviews' => GoogleReviews::summary(),
            'offer' => $this->offer(),
            'branches' => site_branches(),
            'csrf' => $csrf,
            'action' => base_url('api/public/enquiry'),
            'data' => $this->scriptData($departments),
        ]);
    }

    /** Counter values by key, from the global and about scopes. */
    private function stats(): array
    {
        $out = [];

        foreach (counters_for_scope(['global', 'about', 'home']) as $row) {
            $out[(string) $row['key']] = ['value' => (string) $row['value'], 'suffix' => (string) ($row['suffix'] ?? '')];
        }

        return $out;
    }

    /** The panel's promo popup, only while it is switched on and in date. */
    private function offer(): ?array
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

    /** Everything bento.js renders client-side. */
    private function scriptData(array $departments): array
    {
        $deptSlugs = array_flip(array_column($departments, 'id'));

        $doctors = [];
        foreach (doctors_published() as $doctor) {
            $dept = (string) (array_values(array_filter(
                (array) ($doctor['departments'] ?? []),
                static fn ($slug) => isset($deptSlugs[$slug])
            ))[0] ?? '');

            $slots = [];
            foreach ((array) ($doctor['schedule'] ?? []) as $slot) {
                $label = trim(($slot['day'] ?? '') . ' ' . ($slot['from'] ?? ''));
                if ($label !== '') {
                    $slots[] = trim($label . (($slot['location'] ?? '') !== '' ? ' · ' . explode(' · ', $slot['location'])[0] : ''));
                }
            }

            $doctors[] = [
                'slug' => (string) $doctor['id'],
                'name' => (string) $doctor['name'],
                'spec' => (string) ($doctor['role'] ?: $doctor['speciality']),
                'qual' => (string) ($doctor['qualification'] ?? ''),
                'dept' => $dept,
                'photo' => site_url((string) ($doctor['photo'] ?? '')),
                'book' => !empty($doctor['appointmentEnabled']),
                'slots' => $slots,
            ];
        }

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
                'conditions' => array_slice(array_values(array_filter(array_map(
                    static fn ($c) => trim((string) (is_array($c) ? ($c['text'] ?? '') : $c)),
                    (array) ($d['conditions'] ?? [])
                ))), 0, 6),
            ], $departments),
            'doctors' => $doctors,
            'tests' => $tests,
            'reviews' => $reviews,
            'reception' => site_primary_phone()['number'],
        ];
    }
}
