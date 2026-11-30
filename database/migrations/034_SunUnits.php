<?php

class SunUnits extends Migration
{
    public const UNIT_TWO = 'The Sun Hospital (Unit II)';

    public const BRANCHES = [
        ['name' => self::UNIT_TWO, 'address' => '43/1 Ramkrishna Road, Khoshbagan, Bardhaman 713101', 'map' => ''],
        ['name' => 'The Sun Hospital (Unit I)', 'address' => 'Badshai Road Crossing, 874 G.T. Road, Rupnarayanpur, Bardhaman 713104', 'map' => 'https://maps.app.goo.gl/9Kzx7G35LEHcKH2x5'],
        ['name' => 'Seba Polyclinic', 'address' => '43 Ramkrishna Road, Khoshbagan, Bardhaman 713101', 'map' => ''],
    ];

    public const UNIT_ONE_PHONE = '+91 83730 95422';

    public const DIRECTIONS = 'Unit II is on Ramkrishna Road, Khoshbagan, near Bhutikhana More, with Seba Polyclinic next door at No. 43. Unit I is at Badshai Road Crossing on G.T. Road, Rupnarayanpur.';

    public const SEO = [
        'home' => 'The Sun Hospital Unit I (G.T. Road), Unit II and Seba Polyclinic (Khoshbagan), Bardhaman — 24-hour care, 48 specialists, USG-4D, Doppler and pathology.',
        'contact' => 'Phone numbers, addresses and directions to The Sun Hospital Unit II, Seba Polyclinic (Khoshbagan) and Unit I (G.T. Road), Bardhaman. Emergency 24/7: 94341 88262.',
    ];

    private const TEXT_TABLES = ['doctors', 'departments', 'facilities', 'seo_meta', 'page_sections', 'pages', 'faqs', 'posts'];

    public function up()
    {
        $this->set('contact', 'branches', self::BRANCHES);
        $this->set('contact', 'addressLines', [['line' => self::UNIT_TWO], ['line' => '43/1 Ramkrishna Road, Khoshbagan']]);
        $this->set('contact', 'directions', self::DIRECTIONS);

        $phones = self::withUnitOne((array) $this->get('contact', 'phones'), 'label', ['isPrimary' => false, 'showInHeader' => false, 'showInDock' => false]);
        $this->set('contact', 'phones', $phones);

        $lines = self::withUnitOne((array) $this->get('contact', 'departmentLines'), 'department', []);
        $this->set('contact', 'departmentLines', $lines);

        foreach (self::TEXT_TABLES as $table) {
            $this->replaceText($table, 'Unit-1', 'Unit II');
        }

        $seo = $this->pdo->prepare("UPDATE seo_meta SET meta_description = ? WHERE entity_type = 'page' AND entity_id = ?");
        foreach (self::SEO as $page => $text) {
            $seo->execute([$text, $page]);
        }
    }

    public function down()
    {
    }

    /** Relabels the old "Unit-1" row as Unit II and adds Unit I's line after it. */
    public static function withUnitOne(array $rows, string $labelKey, array $extra): array
    {
        $out = [];
        $hasUnitOne = false;
        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }
            $row[$labelKey] = str_replace('Unit-1', 'Unit II', (string) ($row[$labelKey] ?? ''));
            $hasUnitOne = $hasUnitOne || str_contains($row[$labelKey], 'Unit I)');
            $out[] = $row;
        }
        if ($hasUnitOne) {
            return $out;
        }

        $label = $labelKey === 'label' ? 'Reception (Unit I)' : 'Hospital (Unit I)';
        $new = [$labelKey => $label, 'number' => self::UNIT_ONE_PHONE] + $extra;
        $at = 0;
        foreach ($out as $i => $row) {
            if (str_contains($row[$labelKey], 'Unit II')) {
                $at = $i + 1;
                break;
            }
        }
        array_splice($out, $at, 0, [$new]);

        return $out;
    }

    private function replaceText(string $table, string $from, string $to): void
    {
        try {
            $rows = $this->pdo->query("SELECT * FROM {$table}")->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException) {
            return;
        }
        foreach ($rows as $row) {
            $changes = [];
            foreach ($row as $col => $value) {
                if ($col !== 'id' && is_string($value) && str_contains($value, $from)) {
                    $changes[$col] = str_replace($from, $to, $value);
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
