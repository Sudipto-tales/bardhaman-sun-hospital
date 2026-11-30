<?php

class ContentSync extends Migration
{
    private array $columns = [];

    public function up()
    {
        $this->syncSettings();
        $this->upsertSeed('departments', ['slug'], true);
        $this->upsertSeed('doctors', ['slug'], true);
        $this->syncTeams();
        $this->upsertSeed('facilities', ['slug'], true);
        $this->upsertSeed('counters', ['public_id'], false, true);
        $this->upsertSeed('nav_items', ['public_id']);
        $this->upsertSeed('redirects', ['public_id']);
        $this->upsertSeed('seo_meta', ['entity_type', 'entity_id']);
        $this->syncAbout();
    }

    public function down()
    {
    }

    private function seedFile(string $table): array
    {
        $file = __BASEDIR__ . '/database/seeds/' . $table . '.json';

        return is_file($file) ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
    }

    private function hasCol(string $table, string $column): bool
    {
        if (!isset($this->columns[$table])) {
            $rows = $this->isSqlite()
                ? $this->pdo->query("PRAGMA table_info({$table})")->fetchAll(PDO::FETCH_ASSOC)
                : $this->pdo->query("SHOW COLUMNS FROM {$table}")->fetchAll(PDO::FETCH_ASSOC);
            $this->columns[$table] = array_map(static fn ($r) => $r['name'] ?? $r['Field'] ?? '', $rows);
        }

        return in_array($column, $this->columns[$table], true);
    }

    private function resolveRef(array $target, array $row, $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_array($target[0])) {
            [$byType, $discriminator] = $target;
            $target = $byType[$row[$discriminator] ?? ''] ?? null;
            if ($target === null) {
                return null;
            }
        }
        [$table, $key] = $target;
        $stmt = $this->pdo->prepare("SELECT id FROM {$table} WHERE {$key} = ?");
        $stmt->execute([$value]);
        $id = $stmt->fetchColumn();

        return $id === false ? null : (int) $id;
    }

    private function prepareRow(array $seed, array $row): array
    {
        foreach ($seed['refs'] ?? [] as $column => $target) {
            if (array_key_exists($column, $row)) {
                $row[$column] = $this->resolveRef($target, $row, $row[$column]);
            }
        }
        foreach ($seed['json'] ?? [] as $column) {
            if (array_key_exists($column, $row) && $row[$column] !== null) {
                $row[$column] = json_encode($row[$column], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }
        }
        foreach ($row as $column => $value) {
            if (is_bool($value)) {
                $row[$column] = $value ? 1 : 0;
            }
        }

        return array_filter($row, fn ($c) => $this->hasCol($seed['table'], $c), ARRAY_FILTER_USE_KEY);
    }

    private function upsertSeed(string $table, array $keys, bool $hideOthers = false, bool $deleteOthers = false): void
    {
        $seed = $this->seedFile($table);
        if (!$seed || !($seed['rows'] ?? [])) {
            return;
        }
        $now = date('Y-m-d H:i:s');
        $where = implode(' AND ', array_map(static fn ($k) => "{$k} = ?", $keys));
        $seen = [];

        foreach ($seed['rows'] as $raw) {
            $row = $this->prepareRow($seed, $raw);
            $keyValues = array_map(static fn ($k) => $row[$k] ?? null, $keys);
            if (in_array(null, $keyValues, true)) {
                continue;
            }
            $seen[] = $keyValues;

            $find = $this->pdo->prepare("SELECT id FROM {$table} WHERE {$where}");
            $find->execute($keyValues);
            $id = $find->fetchColumn();

            if ($this->hasCol($table, 'deleted_at')) {
                $row['deleted_at'] = null;
            }
            if ($this->hasCol($table, 'updated_at')) {
                $row['updated_at'] = $now;
            }
            unset($row['hits']);

            if ($id !== false) {
                $sets = implode(', ', array_map(static fn ($c) => "{$c} = ?", array_keys($row)));
                $this->pdo->prepare("UPDATE {$table} SET {$sets} WHERE id = ?")->execute([...array_values($row), $id]);
                continue;
            }

            if ($this->hasCol($table, 'created_at')) {
                $row['created_at'] = $now;
            }
            $cols = array_keys($row);
            $this->pdo->prepare("INSERT INTO {$table} (" . implode(', ', $cols) . ') VALUES (' . implode(', ', array_fill(0, count($cols), '?')) . ')')
                ->execute(array_values($row));
        }

        if (!$hideOthers && !$deleteOthers) {
            return;
        }
        $key = $keys[0];
        $kept = array_column(array_map(static fn ($v) => [$v[0]], $seen), 0);
        $marks = implode(',', array_fill(0, count($kept), '?'));
        $sql = $hideOthers
            ? "UPDATE {$table} SET status = 'hidden' WHERE {$key} NOT IN ({$marks}) AND deleted_at IS NULL"
            : "UPDATE {$table} SET deleted_at = ? WHERE {$key} NOT IN ({$marks}) AND deleted_at IS NULL";
        $this->pdo->prepare($sql)->execute($hideOthers ? $kept : [$now, ...$kept]);
    }

    private function syncTeams(): void
    {
        $seed = $this->seedFile('department_doctors');
        if (!$seed) {
            return;
        }
        $rows = array_map(fn ($r) => $this->prepareRow($seed, $r), $seed['rows']);
        $doctorIds = array_values(array_unique(array_filter(array_column($rows, 'doctor_id'))));
        if ($doctorIds) {
            $marks = implode(',', array_fill(0, count($doctorIds), '?'));
            $this->pdo->prepare("DELETE FROM department_doctors WHERE doctor_id IN ({$marks})")->execute($doctorIds);
        }
        $insert = $this->pdo->prepare('INSERT INTO department_doctors (department_id, doctor_id, sort_order) VALUES (?, ?, ?)');
        foreach ($rows as $r) {
            if (!empty($r['department_id']) && !empty($r['doctor_id'])) {
                $insert->execute([$r['department_id'], $r['doctor_id'], (int) ($r['sort_order'] ?? 0)]);
            }
        }
    }

    private function syncSettings(): void
    {
        $seed = $this->seedFile('settings');
        $find = $this->pdo->prepare('SELECT COUNT(*) FROM settings WHERE group_name = ? AND setting_key = ?');
        $update = $this->pdo->prepare('UPDATE settings SET value = ? WHERE group_name = ? AND setting_key = ?');
        $insert = $this->pdo->prepare('INSERT INTO settings (group_name, setting_key, value) VALUES (?, ?, ?)');

        foreach ($seed['rows'] ?? [] as $r) {
            $group = $r['group_name'];
            $key = $r['setting_key'];
            if ($group !== 'contact' && !($group === 'general' && $key === 'establishedYear')) {
                continue;
            }
            $find->execute([$group, $key]);
            ((int) $find->fetchColumn() > 0)
                ? $update->execute([$r['value'], $group, $key])
                : $insert->execute([$group, $key, $r['value']]);
        }
    }

    private function syncAbout(): void
    {
        $wanted = ['about' => ['story', 'milestones'], 'contact' => ['cta']];
        $update = $this->pdo->prepare(
            'UPDATE page_sections SET data = ? WHERE section_key = ? AND page_id = (SELECT id FROM pages WHERE slug = ?)'
        );
        foreach ($this->seedFile('page_sections')['rows'] ?? [] as $r) {
            if (in_array($r['section_key'], $wanted[$r['page_id']] ?? [], true)) {
                $update->execute([json_encode($r['data'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $r['section_key'], $r['page_id']]);
            }
        }
    }
}
