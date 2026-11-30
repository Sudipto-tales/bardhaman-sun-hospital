<?php

class HospitalMailbox extends Migration
{
    private const ADDRESS = 'help@thesunhospital.com';

    private const OLD = ['tmh.bdn@gmail.com', 'headhrtmh@gmail.com', 'hr.tmh002@gmail.com'];

    public function up()
    {
        $this->set('contact', 'emails', [['label' => 'General', 'address' => self::ADDRESS, 'showInHeader' => true]]);
        $this->set('integrations', 'notifyEnquiryTo', [['email' => self::ADDRESS]]);
        $this->set('integrations', 'smtpHost', 'smtp.hostinger.com');
        $this->set('integrations', 'smtpPort', 465);
        $this->set('integrations', 'smtpSecure', 'ssl');
        $this->set('integrations', 'smtpUser', self::ADDRESS);
        $this->set('integrations', 'smtpFromEmail', self::ADDRESS);

        $marks = implode(',', array_fill(0, count(self::OLD), '?'));
        $this->pdo->prepare("UPDATE jobs SET apply_email = ? WHERE apply_email IN ({$marks})")
            ->execute([self::ADDRESS, ...self::OLD]);

        $rows = $this->pdo->query('SELECT id, data FROM page_sections')->fetchAll(PDO::FETCH_ASSOC);
        $update = $this->pdo->prepare('UPDATE page_sections SET data = ? WHERE id = ?');
        foreach ($rows as $row) {
            $data = (string) $row['data'];
            $next = str_replace(self::OLD, self::ADDRESS, $data);
            if ($next !== $data) {
                $update->execute([$next, $row['id']]);
            }
        }
    }

    public function down()
    {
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
