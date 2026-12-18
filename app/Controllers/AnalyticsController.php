<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Models\Department;

final class AnalyticsController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $this->requirePermission('reports.view');
        $config = require __DIR__ . '/../Config/config.php';
        $db = Database::connection($config['db']);
        $role = (string) Session::get('role');
        $departmentFilter = '';
        $params = [];
        if ($role === 'department_head') {
            $department = $db->prepare('SELECT id FROM departments WHERE head_user_id=:head');
            $department->execute(['head' => (int) Session::get('user_id')]);
            $departmentId = (int) $department->fetchColumn();
            $departmentFilter = ' WHERE d.id=:department';
            $params['department'] = $departmentId;
        }
        $statement = $db->prepare(
            'SELECT d.name,COUNT(DISTINCT s.id) students,COUNT(DISTINCT e.id) enrollments
             FROM departments d
             LEFT JOIN students s ON s.department_id=d.id
             LEFT JOIN enrollments e ON e.student_id=s.id' . $departmentFilter . '
             GROUP BY d.id,d.name ORDER BY d.name'
        );
        $statement->execute($params);
        $departments = $statement->fetchAll();
        $attendance = $db->query(
            "SELECT SUM(status='present') present,SUM(status='absent') absent,
                    SUM(status='late') late,SUM(status='excused') excused
             FROM attendance"
        )->fetch();
        $this->view('analytics/index', [
            'title' => 'Advanced analytics',
            'departments' => $departments,
            'attendance' => $attendance,
        ]);
    }
}
