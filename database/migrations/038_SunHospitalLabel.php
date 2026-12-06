<?php

/**
 * Only the navbar and footer brand say "The Sun Hospital"; everywhere else
 * the site's text says "Sun Hospital".
 */
class SunHospitalLabel extends Migration
{
    private const TABLES = ['doctors', 'departments', 'facilities', 'seo_meta', 'page_sections', 'pages', 'faqs', 'posts', 'media', 'gallery', 'jobs', 'testimonials', 'leadership', 'partners', 'lab_tests'];

    private const KEEP = ['general.name', 'general.shortName', 'integrations.smtpFromName'];

    public function up()
    {
        foreach (self::TABLES as $table) {
            $this->rewriteTable($table);
        }

        $rows = $this->pdo->query('SELECT group_name, setting_key, value FROM settings')->fetchAll(PDO::FETCH_ASSOC);
        $update = $this->pdo->prepare('UPDATE settings SET value = ? WHERE group_name = ? AND setting_key = ?');
        foreach ($rows as $row) {
            if (in_array($row['group_name'] . '.' . $row['setting_key'], self::KEEP, true) || !is_string($row['value'])) {
                continue;
            }
            if (($next = self::text($row['value'])) !== $row['value']) {
                $update->execute([$next, $row['group_name'], $row['setting_key']]);
            }
        }
    }

    public function down()
    {
    }

    public static function text(string $s): string
    {
        return preg_replace('/\b[Tt]he Sun( Hospital)?\b/', 'Sun Hospital', $s);
    }

    private function rewriteTable(string $table): void
    {
        try {
            $rows = $this->pdo->query("SELECT * FROM {$table}")->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException) {
            return;
        }
        foreach ($rows as $row) {
            if (!isset($row['id'])) {
                return;
            }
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
}
