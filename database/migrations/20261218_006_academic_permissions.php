<?php

declare(strict_types=1);

return static function (PDO $db): void {
    $permissions = [
        'faculties.manage',
        'programs.manage',
        'sections.manage',
        'schedules.manage',
        'assessments.manage',
        'announcements.manage',
        'academic_results.view',
    ];
    $permission = $db->prepare(
        'INSERT IGNORE INTO permissions(name, description) VALUES(:name, :description)'
    );
    foreach ($permissions as $name) {
        $permission->execute(['name' => $name, 'description' => 'Permission for ' . $name]);
    }

    $grantAll = $db->prepare(
        'INSERT IGNORE INTO role_permissions(role_id, permission_id)
         SELECT r.id,p.id FROM roles r CROSS JOIN permissions p
         WHERE r.name=:role AND p.name=:permission'
    );
    foreach ($permissions as $name) {
        $grantAll->execute(['role' => 'super_admin', 'permission' => $name]);
    }

    $group = [
        'registrar' => ['faculties.manage','programs.manage','sections.manage','schedules.manage','academic_results.view','announcements.manage'],
        'department_head' => ['programs.manage','sections.manage','schedules.manage','academic_results.view','announcements.manage'],
        'instructor' => ['sections.manage','schedules.manage','assessments.manage','academic_results.view','announcements.manage'],
        'student' => ['academic_results.view'],
    ];
    $grant = $db->prepare(
        'INSERT IGNORE INTO role_permissions(role_id, permission_id)
         SELECT r.id,p.id FROM roles r JOIN permissions p ON p.name=:permission
         WHERE r.name=:role'
    );
    foreach ($group as $role => $names) {
        foreach ($names as $name) {
            $grant->execute(['role' => $role, 'permission' => $name]);
        }
    }
};
