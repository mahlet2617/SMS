<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\User;

final class Authorization
{
    private const ROLE_ALIASES = [
        'admin' => 'super_admin',
        'superadmin' => 'super_admin',
        'department_head' => 'department_head',
        'registrar' => 'registrar',
        'instructor' => 'instructor',
        'student' => 'student',
    ];

    public static function canonicalRole(?string $role): ?string
    {
        if ($role === null) {
            return null;
        }
        return self::ROLE_ALIASES[$role] ?? $role;
    }

    public static function hasRole(array $roles): bool
    {
        $current = self::canonicalRole(Session::get('role'));
        foreach ($roles as $role) {
            if ($current === self::canonicalRole((string) $role)) {
                return true;
            }
        }
        return false;
    }

    public static function hasPermission(string $permission): bool
    {
        $userId = (int) Session::get('user_id');
        if ($userId < 1) {
            return false;
        }
        $user = (new User())->find($userId);
        if ($user === null || (int) $user['status'] !== 1) {
            return false;
        }
        $config = require __DIR__ . '/../Config/config.php';
        $db = Database::connection($config['db']);
        $statement = $db->prepare(
            'SELECT EXISTS (
                SELECT 1
                FROM users u
                JOIN roles r ON r.id=u.role_id
                JOIN role_permissions rp ON rp.role_id=r.id
                JOIN permissions p ON p.id=rp.permission_id
                WHERE u.id=:user_id AND u.status=1 AND p.name=:permission
            )'
        );
        $statement->execute(['user_id' => $userId, 'permission' => $permission]);
        return (bool) $statement->fetchColumn();
    }

}
