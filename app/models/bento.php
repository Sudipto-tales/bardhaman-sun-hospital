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
        $out[(string) $d['id']] = bento_tone($i);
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
