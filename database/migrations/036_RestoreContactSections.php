<?php

require_once __DIR__ . '/035_MergeSebaIntoUnitTwo.php';

/**
 * A database seeded before the contact page had sections renders only its
 * banner. Puts the page and its four sections back from the seed, keeping
 * any section an editor has already written.
 */
class RestoreContactSections extends Migration
{
    private const OLD_EMAILS = ['tmh.bdn@gmail.com', 'headhrtmh@gmail.com', 'hr.tmh002@gmail.com'];

    public function up()
    {
        $now = date('Y-m-d H:i:s');
        $page = $this->pageId($now);

        $file = __BASEDIR__ . '/database/seeds/page_sections.json';
        $rows = is_file($file) ? (json_decode((string) file_get_contents($file), true)['rows'] ?? []) : [];

        $find = $this->pdo->prepare('SELECT id FROM page_sections WHERE page_id = ? AND section_key = ?');
        $revive = $this->pdo->prepare('UPDATE page_sections SET enabled = 1, deleted_at = NULL, updated_at = ? WHERE id = ?');
        $insert = $this->pdo->prepare('INSERT INTO page_sections (page_id, section_key, label, enabled, sort_order, data, created_at, updated_at) VALUES (?, ?, ?, 1, ?, ?, ?, ?)');

        foreach ($rows as $r) {
            if (($r['page_id'] ?? '') !== 'contact') {
                continue;
            }
            $find->execute([$page, $r['section_key']]);
            $id = $find->fetchColumn();
            if ($id !== false) {
                $revive->execute([$now, $id]);
                continue;
            }
            $json = json_encode($r['data'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $json = str_replace(self::OLD_EMAILS, 'help@thesunhospital.com', MergeSebaIntoUnitTwo::text($json));
            $insert->execute([$page, $r['section_key'], $r['label'] ?? null, (int) ($r['sort_order'] ?? 0), $json, $now, $now]);
        }
    }

    public function down()
    {
    }

    private function pageId(string $now): int
    {
        $id = $this->pdo->query("SELECT id FROM pages WHERE slug = 'contact'")->fetchColumn();
        if ($id === false) {
            $this->pdo->prepare("INSERT INTO pages (slug, title, path, status, created_at, updated_at) VALUES ('contact', 'Contact', '/contact', 'published', ?, ?)")
                ->execute([$now, $now]);

            return (int) $this->pdo->lastInsertId();
        }
        $this->pdo->prepare("UPDATE pages SET status = 'published', deleted_at = NULL, updated_at = ? WHERE id = ?")->execute([$now, $id]);

        return (int) $id;
    }
}
