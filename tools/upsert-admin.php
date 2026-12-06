<?php
// Creates or resets a Super Admin. Password is read from stdin so it never appears in argv or the repo.
// Usage: printf '%s' "$PASSWORD" | php tools/upsert-admin.php admin@example.com "Display Name"
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

$email = strtolower(trim($argv[1] ?? ''));
$name = trim($argv[2] ?? '') ?: 'Administrator';
$password = rtrim((string) stream_get_contents(STDIN), "\r\n");

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { fwrite(STDERR, "A valid email is required\n"); exit(1); }
if (strlen($password) < 8) { fwrite(STDERR, "Password must be at least 8 characters\n"); exit(1); }

$root = dirname(__DIR__);
$db = '';
if (is_file("$root/.env") && preg_match('/^DB_DATABASE=(.*)$/m', file_get_contents("$root/.env"), $m)) {
    $db = trim($m[1], " \t\"'");
}
$db = $db === '' ? "$root/database/database.sqlite" : ($db[0] === '/' ? $db : "$root/$db");
if (!is_file($db)) { fwrite(STDERR, "No database at $db\n"); exit(1); }

$pdo = new PDO("sqlite:$db", null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$now = date('Y-m-d H:i:s');

foreach ($pdo->query('SELECT id, public_id, name, deleted_at FROM roles ORDER BY id') as $r) {
    echo "role #{$r['id']} {$r['public_id']} \"{$r['name']}\"" . ($r['deleted_at'] ? ' (deleted)' : '') . "\n";
}

$role = $pdo->query("SELECT id FROM roles WHERE public_id = 'role-super'")->fetchColumn();
if ($role) {
    $pdo->prepare('UPDATE roles SET deleted_at = NULL WHERE id = ?')->execute([$role]);
} else {
    $all = json_encode(array_fill_keys(['content', 'pages', 'careers', 'growth', 'system'], ['view', 'create', 'edit', 'delete', 'publish']));
    $pdo->prepare("INSERT INTO roles (public_id, name, description, permissions, sort_order, created_at, updated_at)
        VALUES ('role-super', 'Super Admin', 'Everything, including users and settings.', ?, 0, ?, ?)")
        ->execute([$all, $now, $now]);
    $role = $pdo->lastInsertId();
    echo "Created the Super Admin role\n";
}

$hash = password_hash($password, PASSWORD_BCRYPT);
$id = $pdo->prepare('SELECT id FROM users WHERE lower(email) = ?');
$id->execute([$email]);
$id = $id->fetchColumn();

if ($id) {
    $pdo->prepare("UPDATE users SET password = ?, role_id = ?, status = 'active', deleted_at = NULL, custom_permissions = 0,
        permissions = NULL, remember_token = NULL, password_updated_at = ?, updated_at = ? WHERE id = ?")
        ->execute([$hash, $role, $now, $now, $id]);
    echo "Updated $email as Super Admin\n";
    exit;
}

$highest = 0;
foreach ($pdo->query("SELECT public_id FROM users WHERE public_id LIKE 'usr-%'") as $row) {
    $highest = max($highest, (int) substr($row['public_id'], 4));
}
$pdo->prepare("INSERT INTO users (public_id, name, email, password, role_id, status, password_updated_at, sort_order, created_at, updated_at)
    VALUES (?, ?, ?, ?, ?, 'active', ?, 0, ?, ?)")
    ->execute([sprintf('usr-%03d', $highest + 1), $name, $email, $hash, $role, $now, $now, $now]);
echo "Created $email as Super Admin\n";
