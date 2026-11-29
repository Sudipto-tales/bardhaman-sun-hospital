<?php

class PartnersAndDepartmentTiles extends Migration
{
    private const PARTNERS = [
        ['swasthya-sathi', 'Swasthya Sathi', 'scheme', '', '/assets/partners/swasthya-sathi.png', 'c1', 'West Bengal government health cover for families.', 'the Swasthya Sathi card and Aadhaar of the patient'],
        ['west-bengal-health-scheme', 'West Bengal Health Scheme', 'scheme', '', '/assets/partners/wb-govt-emblem.png', 'c3', 'For state government employees, pensioners and their families.', 'your WBHS card and photo ID'],
        ['west-bengal-police', 'West Bengal Police', 'scheme', '', '/assets/partners/wb-govt-emblem.png', 'c4', 'For West Bengal Police personnel and their families.', 'your police health card and service ID'],
        ['bajaj-allianz-insurance', 'Bajaj Allianz Insurance', 'insurer', 'Now Bajaj General Insurance', '/assets/partners/bajaj-general.png', '', '', ''],
        ['sbi-general-insurance', 'SBI General Insurance', 'insurer', '', '/assets/partners/sbi-general.png', '', '', ''],
        ['chola-ms-general-insurance', 'Chola MS General Insurance', 'insurer', '', '/assets/partners/chola-ms.png', '', '', ''],
        ['care-health-tpa', 'Care Health TPA', 'tpa', '', '/assets/partners/care-health.png', '', '', ''],
        ['heritage-tpa', 'Heritage TPA', 'tpa', '', '/assets/partners/heritage-health.png', '', '', ''],
        ['safeway-insurance-tpa', 'Safeway Insurance TPA Ltd.', 'tpa', 'Now Health Assist TPA', '/assets/partners/health-assist.png', '', '', ''],
        ['genins-india-tpa', 'Genins India TPA', 'tpa', '', '/assets/partners/genins-india.png', '', '', ''],
        ['ericson-tpa', 'Ericson TPA', 'tpa', '', '/assets/partners/ericson-tpa.png', '', '', ''],
        ['hi-tpa', 'HI TPA', 'tpa', 'Health India TPA', '/assets/partners/health-india-tpa.png', '', '', ''],
    ];

    public function up()
    {
        $this->create('partners', [
            $this->id(),
            'slug VARCHAR(191) NOT NULL',
            'name VARCHAR(191) NOT NULL',
            "type VARCHAR(20) NOT NULL DEFAULT 'insurer'",
            'now_called VARCHAR(191)',
            'logo VARCHAR(500)',
            'tone VARCHAR(10)',
            'note TEXT',
            'bring TEXT',
            'sort_order INT NOT NULL DEFAULT 0',
            "status VARCHAR(20) NOT NULL DEFAULT 'published'",
            'updated_by INT',
            $this->timestamps(),
        ]);
        $this->index('partners', 'slug', true);

        $now = date('Y-m-d H:i:s');
        $insert = $this->pdo->prepare(
            "INSERT INTO partners (slug, name, type, now_called, logo, tone, note, bring, sort_order, status, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'published', ?, ?)"
        );
        foreach (self::PARTNERS as $i => [$slug, $name, $type, $now_called, $logo, $tone, $note, $bring]) {
            $insert->execute([$slug, $name, $type, $now_called ?: null, $logo, $tone ?: null, $note ?: null, $bring ?: null, $i + 1, $now, $now]);
        }

        $this->pdo->exec('ALTER TABLE departments ADD COLUMN featured TINYINT NOT NULL DEFAULT 0');
        $this->pdo->exec('ALTER TABLE departments ADD COLUMN tone VARCHAR(10)');
        $this->pdo->exec("UPDATE departments SET featured = 1 WHERE slug IN ('cardiology', 'medicine')");
    }

    public function down()
    {
        $this->drop('partners');
    }
}
