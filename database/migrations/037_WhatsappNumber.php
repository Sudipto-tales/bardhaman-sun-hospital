<?php

class WhatsappNumber extends Migration
{
    public function up()
    {
        $json = json_encode('+91 85850 89121', JSON_UNESCAPED_UNICODE);
        $find = $this->pdo->prepare('SELECT COUNT(*) FROM settings WHERE group_name = ? AND setting_key = ?');
        $find->execute(['contact', 'whatsapp']);
        ((int) $find->fetchColumn() > 0)
            ? $this->pdo->prepare('UPDATE settings SET value = ? WHERE group_name = ? AND setting_key = ?')->execute([$json, 'contact', 'whatsapp'])
            : $this->pdo->prepare('INSERT INTO settings (group_name, setting_key, value) VALUES (?, ?, ?)')->execute(['contact', 'whatsapp', $json]);
    }

    public function down()
    {
    }
}
