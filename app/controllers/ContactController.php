<?php

class ContactController extends SiteController
{
    protected string $active = 'contact';

    public function index(): void
    {
        $page = page_by_slug('contact');
        $doctors = doctors_published();
        [$selectedDoctor, $selectedDepartment] = $this->preselection($doctors);

        $this->page('contact', [
            'head' => $this->seoHead('page', 'contact', [
                'title' => 'Contact & Appointments, Bardhaman',
                'description' => 'Book an appointment, ask a question, or come straight in to The Sun '
                    . 'Hospital, Bardhaman (Burdwan). Emergency and ambulance lines staffed 24/7.',
                'schema' => [$this->crumbs(['Contact' => 'contact'])],
            ]),
            'sections' => $page['sections'] ?? [],
            'reachUs' => page_section_data($page, 'reach-us'),
            'appointment' => page_section_data($page, 'appointment'),
            'location' => page_section_data($page, 'location'),
            'cta' => page_section_data($page, 'cta'),
            'selectedDoctor' => $selectedDoctor,
            'selectedDepartment' => $selectedDepartment ?: trim((string) ($_GET['department'] ?? '')),
            'hours' => $this->openingHours(),
            'rawHours' => (array) setting('general', 'openingHours', []),
            'mapQuery' => $this->mapQuery(),
        ]);
    }

    private function preselection(array $doctors): array
    {
        $wanted = trim((string) ($_GET['doctor'] ?? ''));

        foreach ($doctors as $doctor) {
            if ($wanted !== '' && (string) $doctor['id'] === $wanted) {
                return [$wanted, (string) (($doctor['departments'] ?? [''])[0] ?? '')];
            }
        }

        return ['', ''];
    }
}
