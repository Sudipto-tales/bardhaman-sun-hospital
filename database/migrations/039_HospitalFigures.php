<?php

/**
 * Beds 151 (Unit I 101, Unit II 50), 46,000 patients and 5,700+ emergencies
 * a year, six operating theatres. The doctor count is left as it is.
 */
class HospitalFigures extends Migration
{
    private const COUNTERS = [
        'beds' => ['151', null, 'Unit I: 101 · Unit II: 50'],
        'patients-year' => ['46000', '+', 'Outpatient and inpatient'],
        'emergency-year' => ['5700', '+', 'Triaged on arrival'],
        'theatres' => ['6', null, 'One always kept free'],
    ];

    private const TEXT = [
        '204 beds across 20 units' => '151 beds across two units',
        'A 204-bed multispeciality hospital' => 'A 151-bed multispeciality hospital',
        'since 2015 — 20 units, consultant-led' => 'since 2015 — two units, consultant-led',
        '204 bed hospital West Bengal' => '151 bed hospital West Bengal',
    ];

    public function up()
    {
        $update = $this->pdo->prepare('UPDATE counters SET value = ?, suffix = ?, note = ? WHERE counter_key = ?');
        foreach (self::COUNTERS as $key => [$value, $suffix, $note]) {
            $update->execute([$value, $suffix, $note, $key]);
        }

        $this->rewrite('page_sections', ['data']);
        $this->rewrite('seo_meta', ['meta_description', 'keywords']);
    }

    public function down()
    {
    }

    private function rewrite(string $table, array $columns): void
    {
        $rows = $this->pdo->query('SELECT id, ' . implode(', ', $columns) . " FROM {$table}")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $row) {
            foreach ($columns as $col) {
                if (is_string($row[$col]) && ($next = strtr($row[$col], self::TEXT)) !== $row[$col]) {
                    $this->pdo->prepare("UPDATE {$table} SET {$col} = ? WHERE id = ?")->execute([$next, $row['id']]);
                }
            }
        }
    }
}
