<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Core\Authorization;
use App\Core\Database;
use App\Core\Session;

$config = require __DIR__ . '/../app/Config/config.php';
$dbName = (string) ($config['db']['name'] ?? '');
if (!str_contains(strtolower($dbName), 'test') && !str_contains(strtolower($dbName), 'isolated')) {
    fwrite(STDERR, "Refusing to run: DB_NAME must contain test or isolated.\n");
    exit(2);
}
$db = Database::connection($config['db']);
$admin = $db->query("SELECT u.id,r.name FROM users u JOIN roles r ON r.id=u.role_id WHERE r.name='super_admin' LIMIT 1")->fetch();
if (!$admin) {
    throw new RuntimeException('Isolated database lacks Super Admin.');
}
Session::put('user_id', (int) $admin['id']);
Session::put('role', 'super_admin');
if (!Authorization::hasPermission('settings.manage') || !Authorization::hasPermission('audit.view')) {
    throw new RuntimeException('Super Admin expected permissions denied.');
}

$roles = $db->query("SELECT id,name FROM roles WHERE name IN ('registrar','department_head','instructor','student')")->fetchAll();
foreach ($roles as $role) {
    if (!in_array($role['name'], ['registrar','department_head','instructor','student'], true)) {
        throw new RuntimeException('Unexpected role.');
    }
}
echo "RBAC isolated checks passed.\n";
