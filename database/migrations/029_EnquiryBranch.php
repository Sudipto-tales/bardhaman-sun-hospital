<?php

/** Which branch an appointment request is for. */
class EnquiryBranch extends Migration
{
    public function up()
    {
        foreach (['enquiries', 'appointments'] as $table) {
            $columns = $this->isSqlite()
                ? $this->pdo->query("PRAGMA table_info($table)")->fetchAll(PDO::FETCH_ASSOC)
                : $this->pdo->query("SHOW COLUMNS FROM $table")->fetchAll(PDO::FETCH_ASSOC);
            $names = array_map(static fn ($r) => $r['name'] ?? $r['Field'], $columns);

            if (!in_array('branch', $names, true)) {
                $this->pdo->exec("ALTER TABLE $table ADD COLUMN branch VARCHAR(120)");
            }
        }
    }

    public function down()
    {
    }
}
