<?php

class HomeController extends SiteController
{
    protected string $active = 'home';

    public function index(): void
    {
        $departments = $this->departments();
        $faqs = faqs_for_group('home');
        $page = page_by_slug('home');

        $this->page('home', [
            'head' => $this->seoHead('page', 'home', [
                'titleFull' => e((string) setting('general', 'name', 'The Sun Hospital'))
                    . ' &mdash; Multispeciality Hospital in Bardhaman',
                'description' => 'The Sun Hospital, Bardhaman — 24×7 emergency, intensive care, '
                    . count($departments) . ' specialities and same-day lab reports.',
                'schema' => [Schema::faqPage($faqs, Schema::siteUrl())],
            ]),
            'sections' => $page['sections'] ?? [],
            'stats' => $this->stats(),
            'departments' => $departments,
            'doctorTotal' => count(doctors_published()),
            'packages' => array_slice(lab_tests_published('package'), 0, 3),
            'facilities' => facilities_published(),
            'faqs' => $faqs,
            'posts' => posts_published(['limit' => 12]),
            'reviews' => GoogleReviews::summary(),
            'testimonials' => testimonials_published(),
            'partners' => bento_partners(),
            'mapQuery' => $this->mapQuery(),
        ]);
    }

    private function stats(): array
    {
        $out = [];

        foreach (counters_for_scope(['global', 'about', 'home']) as $row) {
            $out[(string) $row['key']] ??= ['value' => (string) $row['value'], 'suffix' => (string) ($row['suffix'] ?? '')];
        }

        return $out;
    }
}
