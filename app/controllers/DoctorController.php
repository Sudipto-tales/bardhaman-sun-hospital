<?php

class DoctorController extends SiteController
{
    protected string $active = 'doctors';

    public function index(): void
    {
        $departments = $this->departments();
        $doctors = bento_doctors(doctors_published(), $departments);
        $used = array_flip(array_column($doctors, 'dept'));

        $this->page('doctors', [
            'head' => $this->seoHead('page', 'doctors', [
                'title' => 'Our Doctors — Consultants in Bardhaman',
                'description' => 'Find a consultant at The Sun Hospital, Bardhaman (Burdwan) — search by speciality '
                    . 'or OPD day and request an appointment online.',
                'schema' => [$this->crumbs(['Doctors' => 'doctors'])],
            ]),
            'doctors' => $doctors,
            'filters' => array_values(array_filter($departments, static fn ($d) => isset($used[$d['id']]))),
            'counters' => counters_for_scope('home', 4) ?: counters_for_scope('global', 4),
        ]);
    }
}
