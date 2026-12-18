<?php

declare(strict_types=1);

return static function (PDO $db): void {
    $permissions = [
        'student' => ['enrollments.create', 'enrollments.cancel'],
        'department_head' => ['departments.view', 'departments.manage', 'students.view', 'instructors.view', 'courses.view', 'courses.assign_instructor', 'reports.view'],
    ];
    $statement = $db->prepare(
        'INSERT IGNORE INTO role_permissions(role_id, permission_id)
         SELECT r.id,p.id FROM roles r JOIN permissions p ON p.name=:permission
         WHERE r.name=:role'
    );
    foreach ($permissions as $role => $rolePermissions) {
        foreach ($rolePermissions as $permission) {
            $statement->execute(['role' => $role, 'permission' => $permission]);
        }
    }
};
