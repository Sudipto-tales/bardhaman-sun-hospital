<?php

require_once __DIR__ . '/rows.php';

function partners_published(): array
{
    try {
        $raws = db_fetch_all("SELECT * FROM partners WHERE deleted_at IS NULL AND status = 'published' ORDER BY sort_order, id");
    } catch (Throwable) {
        return [];
    }

    return model_rows($raws, 'partners');
}
