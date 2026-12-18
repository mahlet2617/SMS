<?php

declare(strict_types=1);

return static function (PDO $db): void {
    $approvedRoles = [
        'super_admin' => 'Super administrator',
        'registrar' => 'Registrar',
        'department_head' => 'Department head',
        'instructor' => 'Course instructor',
        'student' => 'University student',
    ];
    $roleStatement = $db->prepare(
        'INSERT IGNORE INTO roles(name, description) VALUES(:name, :description)'
    );
    foreach ($approvedRoles as $name => $description) {
        $roleStatement->execute(['name' => $name, 'description' => $description]);
    }

    $permissions = [
        'students.view', 'students.create', 'students.update', 'students.deactivate',
        'departments.view', 'departments.create', 'departments.update', 'departments.manage',
        'instructors.view', 'instructors.create', 'instructors.update',
        'courses.view', 'courses.create', 'courses.update', 'courses.assign_instructor',
        'enrollments.view', 'enrollments.create', 'enrollments.approve',
        'enrollments.reject', 'enrollments.cancel',
        'grades.view', 'grades.create', 'grades.update', 'grades.approve',
        'attendance.view', 'attendance.create', 'attendance.update',
        'reports.view', 'reports.export',
        'users.manage', 'roles.manage', 'permissions.manage',
        'settings.manage', 'audit.view',
    ];
    $permissionStatement = $db->prepare(
        'INSERT IGNORE INTO permissions(name, description) VALUES(:name, :description)'
    );
    foreach ($permissions as $permission) {
        $permissionStatement->execute([
            'name' => $permission,
            'description' => 'Permission for ' . $permission,
        ]);
    }

    $grantAll = $db->prepare(
        'INSERT IGNORE INTO role_permissions(role_id, permission_id)
         SELECT r.id, p.id FROM roles r CROSS JOIN permissions p
         WHERE r.name=:role'
    );
    $grantAll->execute(['role' => 'super_admin']);

    $roleGroups = [
        'registrar' => [
            'students.view', 'students.create', 'students.update', 'students.deactivate',
            'courses.view', 'enrollments.view', 'enrollments.create', 'enrollments.approve',
            'enrollments.reject', 'enrollments.cancel', 'reports.view', 'reports.export',
        ],
        'department_head' => [
            'students.view', 'departments.view', 'instructors.view',
            'courses.view', 'courses.assign_instructor', 'reports.view',
        ],
        'instructor' => [
            'courses.view', 'enrollments.view', 'grades.view', 'grades.create',
            'grades.update', 'attendance.view', 'attendance.create',
            'attendance.update', 'reports.view',
        ],
        'student' => [
            'courses.view', 'enrollments.view', 'grades.view',
            'attendance.view', 'reports.view',
        ],
    ];
    $grant = $db->prepare(
        'INSERT IGNORE INTO role_permissions(role_id, permission_id)
         SELECT r.id,p.id FROM roles r JOIN permissions p ON p.name=:permission
         WHERE r.name=:role'
    );
    foreach ($roleGroups as $role => $rolePermissions) {
        foreach ($rolePermissions as $permission) {
            $grant->execute(['role' => $role, 'permission' => $permission]);
        }
    }

    // Map the sole known legacy administrator to Super Admin without changing passwords.
    $adminLegacy = $db->query("SELECT id FROM roles WHERE name='admin'")->fetchColumn();
    $superAdmin = $db->query("SELECT id FROM roles WHERE name='super_admin'")->fetchColumn();
    if ($adminLegacy !== false && $superAdmin !== false) {
        $db->prepare(
            'UPDATE users SET role_id=:super_admin WHERE role_id=:legacy_admin'
        )->execute([
            'super_admin' => (int) $superAdmin,
            'legacy_admin' => (int) $adminLegacy,
        ]);
    }
};
