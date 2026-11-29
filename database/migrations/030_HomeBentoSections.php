<?php

require_once __BASEDIR__ . '/app/models/bento.php';

class HomeBentoSections extends Migration
{
    public function up()
    {
        $page = $this->pdo->query("SELECT id FROM pages WHERE slug = 'home'")->fetchColumn();
        if ($page === false) {
            return;
        }

        $sections = bento_home_sections();
        $now = date('Y-m-d H:i:s');
        $find = $this->pdo->prepare('SELECT id FROM page_sections WHERE page_id = ? AND section_key = ?');
        $update = $this->pdo->prepare('UPDATE page_sections SET label = ?, sort_order = ?, data = ?, enabled = 1, deleted_at = NULL, updated_at = ? WHERE id = ?');
        $insert = $this->pdo->prepare('INSERT INTO page_sections (page_id, section_key, label, enabled, sort_order, data, created_at, updated_at) VALUES (?, ?, ?, 1, ?, ?, ?, ?)');

        $order = 0;
        foreach ($sections as $key => [$label, $data]) {
            $order++;
            $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $find->execute([$page, $key]);
            $id = $find->fetchColumn();
            if ($id !== false) {
                $update->execute([$label, $order, $json, $now, $id]);
            } else {
                $insert->execute([$page, $key, $label, $order, $json, $now, $now]);
            }
        }

        $keys = array_keys($sections);
        $marks = implode(',', array_fill(0, count($keys), '?'));
        $this->pdo->prepare("UPDATE page_sections SET deleted_at = ? WHERE page_id = ? AND deleted_at IS NULL AND section_key NOT IN ($marks)")
            ->execute(array_merge([$now, $page], $keys));
    }

    public function down()
    {
    }
}
