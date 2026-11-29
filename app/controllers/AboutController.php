<?php

class AboutController extends SiteController
{
    protected string $active = 'about';

    public function index(): void
    {
        $page = page_by_slug('about');
        $story = page_section_data($page, 'story');
        $category = trim((string) (page_section_data($page, 'leadership')['category'] ?? 'all'));

        $this->page('about', [
            'head' => $this->seoHead('page', 'about', [
                'title' => 'About Us',
                'description' => 'The Sun Hospital — beds, specialities and decades of care '
                    . 'for Bardhaman (Burdwan) and the districts around it.',
                'schema' => [$this->crumbs(['About Us' => 'about'])],
            ]),
            'sections' => $page['sections'] ?? [],
            'story' => $story,
            'storyBody' => $this->paragraphs((string) ($story['body'] ?? '')),
            'purpose' => page_section_data($page, 'purpose'),
            'values' => page_section_data($page, 'values'),
            'milestones' => page_section_data($page, 'milestones'),
            'practice' => page_section_data($page, 'in-practice'),
            'careersCta' => page_section_data($page, 'careers-cta'),
            'leadership' => leadership_published($category),
            'testimonials' => testimonials_published(),
            'facilities' => array_slice(facilities_published(), 0, 6),
            'counters' => counters_for_scope('global', 4) ?: counters_for_scope('home', 4),
            'storyImage' => site_url((string) ($story['image'] ?? ''), $this->defaultImage()),
            'bannerImage' => media_url('corridor.jpg', base_url('assets/video/still-1.jpg')),
            'careersEmail' => site_email_for('Careers'),
            'reviews' => GoogleReviews::summary(),
            'deptCount' => count($this->departments()),
        ]);
    }

    private function paragraphs(string $html): array
    {
        $out = [];
        foreach (preg_split('~</p\s*>~i', $html) ?: [] as $part) {
            $text = trim(html_entity_decode(strip_tags($part), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($text !== '') {
                $out[] = $text;
            }
        }

        return $out;
    }
}
