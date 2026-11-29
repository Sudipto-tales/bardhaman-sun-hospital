<?php

class DepartmentController extends SiteController
{
    protected string $active = 'departments';

    public function index(): void
    {
        $departments = $this->departments();
        $counts = [];
        foreach (doctors_published() as $doctor) {
            foreach ((array) ($doctor['departments'] ?? []) as $slug) {
                $counts[$slug] = ($counts[$slug] ?? 0) + 1;
            }
        }

        $this->page('departments', [
            'head' => $this->seoHead('page', 'departments', [
                'title' => 'Departments — Multispeciality Care in Bardhaman',
                'description' => 'Every speciality at The Sun Hospital, Bardhaman (Burdwan) — '
                    . 'and the consultants behind each one.',
                'schema' => [$this->crumbs(['Departments' => 'departments'])],
            ]),
            'departments' => $departments,
            'counts' => $counts,
            'counters' => counters_for_scope('home', 4) ?: counters_for_scope('global', 4),
            'faqs' => faqs_for_group('home'),
        ]);
    }

    public function legacy(): void
    {
        $slug = (string) $this->param('slug', '');

        if ($slug !== '' && department_by_slug($slug) !== null) {
            $this->redirect(base_url($slug), 301);
        }

        $this->show();
    }

    public function show(): void
    {
        $slug = (string) $this->param('slug', '');
        $department = $slug === '' ? null : department_by_slug($slug);

        if ($department === null) {
            (new ErrorController())->redirectOr404();
            return;
        }

        $faqs = faqs_for_department($slug);
        $url = Schema::siteUrl($slug);
        $departments = $this->departments();
        $tones = bento_dept_tones($departments);
        $index = array_search($slug, array_column($departments, 'id'), true);
        $related = [];
        if ($index !== false) {
            $count = count($departments);
            for ($i = 1; $i <= min(4, $count - 1); $i++) {
                $related[] = $departments[($index + $i) % $count];
            }
        }

        $this->page('department', [
            'head' => $this->seoHead('department', $slug, [
                'title' => $department['name'] ?? '',
                'description' => $this->summarise($department['lead'] ?? ''),
                'ogImage' => $department['banner'] ?? '',
                'schema' => [
                    Schema::medicalClinic($department, $url),
                    $this->crumbs([
                        'Departments' => 'departments',
                        (string) ($department['name'] ?? '') => $slug,
                    ]),
                    Schema::faqPage($faqs, $url),
                ],
            ]),
            'department' => $department,
            'tone' => $tones[$slug] ?? 'c1',
            'tones' => $tones,
            'counters' => counters_for_department($slug, 4),
            'doctors' => bento_doctors(doctors_for_department($slug), $departments),
            'faqs' => $faqs,
            'related' => $related,
            'testimonials' => array_values(array_filter(
                testimonials_published(),
                static fn (array $t): bool => ($t['departmentId'] ?? '') === $slug
            )),
        ]);
    }
}
