<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Core\Database;

$config = require __DIR__ . '/../app/Config/config.php';
$dbName = (string) ($config['db']['name'] ?? '');
$allowed = str_contains(strtolower($dbName), 'test') || str_contains(strtolower($dbName), 'isolated');
if (!$allowed || getenv('SMS_DEMO_PROVISION') !== '1') {
    fwrite(STDERR, "Demo provisioning is disabled. Use an isolated test database and SMS_DEMO_PROVISION=1.\n");
    exit(2);
}

$password = getenv('SMS_DEMO_PASSWORD');
if (!is_string($password) || strlen($password) < 12) {
    fwrite(STDERR, "Set SMS_DEMO_PASSWORD to a 12+ character controlled test password.\n");
    exit(2);
}

$db = Database::connection($config['db']);
$roles = [
    'super_admin' => 'Demo Super Admin',
    'registrar' => 'Demo Registrar',
    'department_head' => 'Demo Department Head',
    'instructor' => 'Demo Instructor',
    'student' => 'Demo Student',
];
$hash = password_hash($password, PASSWORD_DEFAULT);
$db->beginTransaction();
try {
    foreach ($roles as $roleName => $name) {
        $role = $db->prepare('SELECT id FROM roles WHERE name=:name');
        $role->execute(['name' => $roleName]);
        $roleId = $role->fetchColumn();
        if (!$roleId) {
            throw new RuntimeException('Required role is missing: ' . $roleName);
        }
        $email = 'demo-' . str_replace('_', '-', $roleName) . '@isolated.local';
        $statement = $db->prepare(
            'INSERT INTO users(role_id,name,email,password_hash,status)
             VALUES(:role,:name,:email,:hash,1)
             ON DUPLICATE KEY UPDATE role_id=VALUES(role_id),name=VALUES(name),password_hash=VALUES(password_hash),status=1'
        );
        $statement->execute([
            'role' => (int) $roleId,
            'name' => $name,
            'email' => $email,
            'hash' => $hash,
        ]);
    }
    $db->commit();
    echo "Controlled demo accounts provisioned in isolated database. Emails only:\n";
    foreach (array_keys($roles) as $roleName) {
        echo 'demo-' . str_replace('_', '-', $roleName) . "@isolated.local\n";
    }
} catch (Throwable $exception) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    fwrite(STDERR, 'Demo provisioning failed: ' . $exception->getMessage() . "\n");
    exit(1);
}
