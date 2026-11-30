<?php

/**
 * Seba Polyclinic is the same building as The Sun Hospital (Unit II), so its
 * name goes everywhere and Unit II takes its place. Branches gain map pins.
 */
class MergeSebaIntoUnitTwo extends Migration
{
    public const UNIT_TWO_LAT = 23.2448677;

    public const UNIT_TWO_LNG = 87.8616173;

    public const BRANCHES = [
        ['name' => 'The Sun Hospital (Unit II)', 'address' => '43/1 Ramkrishna Road, Khoshbagan, Bardhaman 713101', 'map' => '', 'lat' => self::UNIT_TWO_LAT, 'lng' => self::UNIT_TWO_LNG],
        ['name' => 'The Sun Hospital (Unit I)', 'address' => 'Badshai Road Crossing, 874 G.T. Road, Bardhaman 713104', 'map' => 'https://maps.app.goo.gl/9Kzx7G35LEHcKH2x5', 'lat' => '', 'lng' => ''],
    ];

    public const DIRECTIONS = 'Unit II is on Ramkrishna Road, Khoshbagan, near Bhutikhana More. Unit I is at Badshai Road Crossing on G.T. Road.';

    public const SEO = [
        'home' => 'The Sun Hospital, Bardhaman — Unit I on G.T. Road and Unit II at Khoshbagan. 24-hour care, 48 specialists, USG-4D, Doppler and pathology.',
        'contact' => 'Phone numbers, addresses and directions to The Sun Hospital Unit I (G.T. Road) and Unit II (Ramkrishna Road, Khoshbagan), Bardhaman. Emergency 24/7: 94341 88262.',
    ];

    public const PHONE_LABELS = [
        'Seba Polyclinic (appointments)' => 'Doctor appointments (Unit II)',
        'Seba Polyclinic' => 'Diagnostics & Pathology (Unit II)',
    ];

    private const TEXT_TABLES = ['doctors', 'departments', 'facilities', 'seo_meta', 'page_sections', 'pages', 'faqs', 'posts'];

    public function up()
    {
        $this->set('contact', 'branches', self::BRANCHES);
        $this->set('contact', 'directions', self::DIRECTIONS);
        $this->set('contact', 'mapLat', self::UNIT_TWO_LAT);
        $this->set('contact', 'mapLng', self::UNIT_TWO_LNG);

        $phones = array_map(static function ($p) {
            if (is_array($p)) {
                $p['label'] = self::PHONE_LABELS[$p['label'] ?? ''] ?? self::text((string) ($p['label'] ?? ''));
            }

            return $p;
        }, (array) $this->get('contact', 'phones'));
        $this->set('contact', 'phones', $phones);

        foreach (self::TEXT_TABLES as $table) {
            $this->rewriteTable($table);
        }

        $seo = $this->pdo->prepare("UPDATE seo_meta SET meta_description = ? WHERE entity_type = 'page' AND entity_id = ?");
        foreach (self::SEO as $page => $text) {
            $seo->execute([$text, $page]);
        }
    }

    public function down()
    {
    }

    /** Rewrites any text (plain or JSON-encoded) that names Seba Polyclinic. */
    public static function text(string $s): string
    {
        if (stripos($s, 'seba') === false) {
            return $s;
        }
        $s = preg_replace('/Seba Polyclinic · \d+(?:\/\d+)? Ramkrishna Road/', 'The Sun Hospital Unit II · 43/1 Ramkrishna Road', $s);

        return str_replace([
            'The Sun Hospital Unit II and Seba Polyclinic, ',
            'Consults at Seba Polyclinic, ',
            'Seba Polyclinic: ',
            "Seba Polyclinic's",
            'at Seba Polyclinic',
            'at Seba —',
            'Seba Polyclinic',
        ], [
            'The Sun Hospital Unit II, ',
            'Consults at The Sun Hospital Unit II, ',
            'Unit II: ',
            "Unit II's",
            'at Unit II',
            'at Unit II —',
            'The Sun Hospital Unit II',
        ], $s);
    }

    private function rewriteTable(string $table): void
    {
        try {
            $rows = $this->pdo->query("SELECT * FROM {$table}")->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException) {
            return;
        }
        foreach ($rows as $row) {
            $changes = [];
            foreach ($row as $col => $value) {
                if ($col !== 'id' && is_string($value) && ($next = self::text($value)) !== $value) {
                    $changes[$col] = $next;
                }
            }
            if ($changes) {
                $sets = implode(', ', array_map(static fn ($c) => "{$c} = ?", array_keys($changes)));
                $this->pdo->prepare("UPDATE {$table} SET {$sets} WHERE id = ?")->execute([...array_values($changes), $row['id']]);
            }
        }
    }

    private function get(string $group, string $key): mixed
    {
        $find = $this->pdo->prepare('SELECT value FROM settings WHERE group_name = ? AND setting_key = ?');
        $find->execute([$group, $key]);
        $value = $find->fetchColumn();

        return $value === false ? null : json_decode((string) $value, true);
    }

    private function set(string $group, string $key, mixed $value): void
    {
        $json = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $find = $this->pdo->prepare('SELECT COUNT(*) FROM settings WHERE group_name = ? AND setting_key = ?');
        $find->execute([$group, $key]);
        ((int) $find->fetchColumn() > 0)
            ? $this->pdo->prepare('UPDATE settings SET value = ? WHERE group_name = ? AND setting_key = ?')->execute([$json, $group, $key])
            : $this->pdo->prepare('INSERT INTO settings (group_name, setting_key, value) VALUES (?, ?, ?)')->execute([$group, $key, $json]);
    }
}
