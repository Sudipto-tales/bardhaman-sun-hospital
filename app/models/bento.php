<?php

const BENTO_TONES = ['c1', 'c4', 'c2', 'c3'];
const BENTO_DAYS = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

function bento_tone(int $i): string
{
    return BENTO_TONES[$i % count(BENTO_TONES)];
}

function bento_dept_tones(array $departments): array
{
    $out = [];
    foreach (array_values($departments) as $i => $d) {
        $tone = (string) ($d['tone'] ?? '');
        $out[(string) $d['id']] = in_array($tone, BENTO_TONES, true) ? $tone : bento_tone($i);
    }

    return $out;
}

function bento_list(array $rows, string $key = 'text'): array
{
    return array_values(array_filter(array_map(
        static fn ($r) => trim(strip_tags((string) (is_array($r) ? ($r[$key] ?? '') : $r))),
        $rows
    ), static fn ($v) => $v !== ''));
}

function bento_time(string $t): string
{
    if (!preg_match('/^(\d{1,2}):(\d{2})$/', trim($t), $m)) {
        return trim($t);
    }
    $h = (int) $m[1];
    $suffix = $h >= 12 ? 'pm' : 'am';
    $h = $h % 12 ?: 12;

    return $h . ($m[2] === '00' ? '' : ':' . $m[2]) . $suffix;
}

function bento_short_name(string $name): string
{
    return explode(' & ', $name)[0];
}

function bento_initials(string $name): string
{
    $name = preg_replace('/^(Prof\.?\s*)?Dr\.?\s*/i', '', $name);
    $parts = array_slice(preg_split('/\s+/', trim((string) $name)) ?: [], 0, 2);

    return strtoupper(implode('', array_map(static fn ($p) => mb_substr($p, 0, 1), $parts)));
}

function bento_doctor(array $doctor, array $deptNames, array $tones): array
{
    $dept = '';
    foreach ((array) ($doctor['departments'] ?? []) as $slug) {
        if (isset($deptNames[$slug])) {
            $dept = (string) $slug;
            break;
        }
    }

    $slots = [];
    $days = [];
    foreach ((array) ($doctor['schedule'] ?? []) as $slot) {
        $day = trim((string) ($slot['day'] ?? ''));
        $from = bento_time((string) ($slot['from'] ?? ''));
        $to = bento_time((string) ($slot['to'] ?? ''));
        $where = trim(explode(' · ', (string) ($slot['location'] ?? ''))[0]);
        $label = trim($day . ' ' . $from . ($to !== '' ? '–' . $to : ''));
        if ($label === '') {
            continue;
        }
        $slots[] = $label . ($where !== '' ? ' · ' . $where : '');
        if (in_array($day, BENTO_DAYS, true)) {
            $days[$day] = true;
        }
    }

    $bio = trim(strip_tags((string) ($doctor['bio'] ?? '')));

    return [
        'slug' => (string) $doctor['id'],
        'name' => (string) $doctor['name'],
        'spec' => (string) (($doctor['role'] ?? '') ?: ($doctor['speciality'] ?? '')),
        'qual' => (string) ($doctor['qualification'] ?? ''),
        'dept' => $dept,
        'deptName' => $dept !== '' ? bento_short_name($deptNames[$dept]) : '',
        'tone' => $tones[$dept] ?? 'c1',
        'photo' => site_url((string) ($doctor['photo'] ?? '')),
        'exp' => (int) ($doctor['experienceYears'] ?? 0),
        'langs' => array_values(array_filter((array) ($doctor['languages'] ?? []))),
        'fee' => (int) ($doctor['consultationFee'] ?? 0),
        'bio' => mb_strlen($bio) > 260 ? rtrim(mb_substr($bio, 0, 257)) . '…' : $bio,
        'book' => !empty($doctor['appointmentEnabled']),
        'slots' => $slots,
        'days' => array_keys($days),
    ];
}

function bento_doctors(array $doctors, array $departments): array
{
    $names = array_column($departments, 'name', 'id');
    $tones = bento_dept_tones($departments);

    return array_map(static fn (array $d): array => bento_doctor($d, $names, $tones), $doctors);
}

function bento_partners(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $rows = partners_published();
    if ($rows) {
        $labels = ['scheme' => 'scheme', 'insurer' => 'Insurer', 'tpa' => 'TPA'];
        return $cache = array_map(static fn (array $p, int $i): array => array_filter([
            'id' => (string) $p['id'],
            'name' => (string) $p['name'],
            'type' => $labels[$p['type']] ?? 'Insurer',
            'now' => (string) ($p['nowCalled'] ?? ''),
            'logo' => site_url((string) ($p['logo'] ?? '')),
            'tone' => 'var(--' . (($p['tone'] ?? '') ?: bento_tone($i)) . ')',
            'note' => (string) ($p['note'] ?? ''),
            'bring' => (string) ($p['bring'] ?? ''),
        ], static fn ($v) => $v !== ''), $rows, array_keys($rows));
    }

    $logo = static fn (string $f): string => base_url('assets/partners/' . $f . '.png');

    return [
        ['name' => 'Swasthya Sathi', 'type' => 'scheme', 'logo' => $logo('swasthya-sathi'), 'tone' => 'var(--c1)', 'note' => 'West Bengal government health cover for families.', 'bring' => 'the Swasthya Sathi card and Aadhaar of the patient'],
        ['name' => 'West Bengal Health Scheme', 'type' => 'scheme', 'logo' => $logo('wb-govt-emblem'), 'tone' => 'var(--c3)', 'note' => 'For state government employees, pensioners and their families.', 'bring' => 'your WBHS card and photo ID'],
        ['name' => 'West Bengal Police', 'type' => 'scheme', 'logo' => $logo('wb-govt-emblem'), 'tone' => 'var(--c4)', 'note' => 'For West Bengal Police personnel and their families.', 'bring' => 'your police health card and service ID'],
        ['name' => 'Bajaj Allianz Insurance', 'now' => 'Now Bajaj General Insurance', 'type' => 'Insurer', 'logo' => $logo('bajaj-general')],
        ['name' => 'SBI General Insurance', 'type' => 'Insurer', 'logo' => $logo('sbi-general')],
        ['name' => 'Chola MS General Insurance', 'type' => 'Insurer', 'logo' => $logo('chola-ms')],
        ['name' => 'Care Health TPA', 'type' => 'TPA', 'logo' => $logo('care-health')],
        ['name' => 'Heritage TPA', 'type' => 'TPA', 'logo' => $logo('heritage-health')],
        ['name' => 'Safeway Insurance TPA Ltd.', 'now' => 'Now Health Assist TPA', 'type' => 'TPA', 'logo' => $logo('health-assist')],
        ['name' => 'Genins India TPA', 'type' => 'TPA', 'logo' => $logo('genins-india')],
        ['name' => 'Ericson TPA', 'type' => 'TPA', 'logo' => $logo('ericson-tpa')],
        ['name' => 'HI TPA', 'now' => 'Health India TPA', 'type' => 'TPA', 'logo' => $logo('health-india-tpa')],
    ];
}

function bento_json(array $data): string
{
    return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
}

function bento_home_sections(): array
{
    return [
        'hero' => ['Welcome banner', [
            'welcome' => 'Welcome to',
            'lead' => 'Bardhaman’s multispeciality hospital — {beds} beds, {doctors} consultants and an emergency that never closes.',
            'primaryLabel' => 'Book an appointment',
            'ghostLabel' => 'Find a doctor',
        ]],
        'today' => ['Today at the hospital', [
            'title' => 'Today at Sun Hospital',
            'lead' => 'What’s open right now, and what to expect if you come in today.',
        ]],
        'about' => ['About & mission', [
            'title' => 'A big hospital that still feels local',
            'body' => 'Sun Hospital brings specialist care to Bardhaman, so families don’t have to travel to Kolkata for heart surgery, a spine operation or a high-risk delivery.',
            'mission' => [
                ['text' => 'To provide hope, care & cure.'],
                ['text' => 'To provide high quality, cost-effective healthcare to all.'],
                ['text' => 'To serve with a “patient first” motto and work towards patient-centred care.'],
            ],
            'vision' => 'To bring healthcare of standard to this region, to value as a premier hospital in the city, and to touch the lives of the people we serve through excellence in clinical care, quality & commitment.',
        ]],
        'specialities' => ['Specialities explorer', [
            'title' => '{count} specialities, one building',
            'lead' => 'Pick a speciality to see what it treats and who you’ll see.',
        ]],
        'facilities' => ['Facilities', [
            'title' => 'What’s inside',
            'lead' => 'Keep scrolling — each facility stops and stacks so you can read one at a time.',
        ]],
        'doctors' => ['Doctors strip', ['title' => 'Meet our doctors']],
        'visit' => ['Your visit, step by step', [
            'title' => 'Your visit, step by step',
            'lead' => 'From the first call to your report — so you know what happens next.',
            'steps' => [
                ['title' => 'Book or walk in', 'text' => 'Book online or call reception. General OPD needs no appointment.'],
                ['title' => 'Register at reception', 'text' => 'Bring a photo ID, old prescriptions and your Swasthya Sathi, WBHS or insurance card.'],
                ['title' => 'See your doctor', 'text' => 'Your consultant explains the plan in Bangla, Hindi or English.'],
                ['title' => 'Tests the same day', 'text' => 'Lab and imaging are in the building, so most tests happen before you leave.'],
                ['title' => 'Report on your phone', 'text' => 'Routine reports arrive the same day. Follow-up is booked before you go.'],
            ],
        ]],
        'packages' => ['Health checks & lab tests', [
            'title' => 'Health checks & lab tests',
            'lead' => 'Book online, give samples at home or here, and get your report the same day.',
        ]],
        'insurance' => ['Cashless partners', [
            'title' => 'Cashless partners',
            'lead' => 'Bring your card and a photo ID to the insurance desk on the ground floor — we handle the paperwork.',
        ]],
        'stories' => ['Patient reviews', ['title' => 'What patients say']],
        'emergency' => ['Emergency & map', [
            'title' => 'In an emergency',
            'steps' => [
                ['title' => 'Call us or come straight in', 'text' => 'Our ambulance can reach most of Bardhaman town quickly.'],
                ['title' => 'Go to the front entrance', 'text' => 'The ambulance lane leads straight to the resuscitation bay.'],
                ['title' => 'Treatment starts first', 'text' => 'Paperwork and payment come later. Bring ID and old reports if you can.'],
            ],
        ]],
        'articles' => ['Health tips', ['title' => 'Health tips from our doctors', 'limit' => 5]],
        'faq' => ['FAQ', ['title' => 'Questions people ask us']],
        'contact' => ['Booking form', [
            'title' => 'Book a visit in under a minute',
            'lead' => 'Tell us what you need and which branch suits you. Reception will call you back to confirm a time — within two working hours.',
        ]],
        'partners' => ['Partner logos carousel', ['title' => 'Our cashless partners']],
    ];
}
