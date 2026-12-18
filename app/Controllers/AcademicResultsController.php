<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\AcademicResults;
use App\Models\Student;
use App\Core\Authorization;
use App\Core\Database;

final class AcademicResultsController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $this->requirePermission('academic_results.view');
        $model = new AcademicResults();
        $studentId = (int) ($_GET['student_id'] ?? 0);
        $role = (string) Session::get('role');
        if ($role === 'student') {
            $own = (new Student())->findByUserId((int) Session::get('user_id'));
            $studentId = $own === null ? -1 : (int) $own['id'];
        } elseif ($role === 'department_head') {
            $config = require __DIR__ . '/../Config/config.php';
            $db = Database::connection($config['db']);
            $department = $db->prepare('SELECT id FROM departments WHERE head_user_id=:head');
            $department->execute(['head' => (int) Session::get('user_id')]);
            $departmentId = (int) $department->fetchColumn();
            if ($studentId > 0) {
                $student = (new Student())->find($studentId);
                if ($student === null || (int) $student['department_id'] !== $departmentId) {
                    http_response_code(403);
                    require __DIR__ . '/../../views/errors/403.php';
                    exit;
                }
            }
        }
        $calculation = null;
        $results = [];
        if ($studentId > 0) {
            $calculation = $model->calculate($studentId);
            $results = $model->forStudent($studentId);
        }
        $students = $model->students();
        if ($role === 'department_head') {
            $departmentId = $departmentId ?? 0;
            $students = array_values(array_filter($students, static fn(array $student): bool =>
                (int) $student['department_id'] === $departmentId
            ));
        }
        $this->view('academic_results/index', [
            'title' => 'Academic results',
            'students' => $students,
            'studentId' => $studentId,
            'results' => $results,
            'calculation' => $calculation,
        ]);
    }

    public function calculate(): void
    {
        $this->requireAuth();
        $this->csrf();
        if (!Authorization::hasRole(['super_admin','registrar','department_head','admin'])) {
            http_response_code(403);
            require __DIR__ . '/../../views/errors/403.php';
            exit;
        }
        $studentId = (int) ($_POST['student_id'] ?? 0);
        if (Authorization::hasRole(['department_head'])) {
            $student = (new Student())->find($studentId);
            if ($student === null) {
                http_response_code(403);
                require __DIR__ . '/../../views/errors/403.php';
                exit;
            }
            $config = require __DIR__ . '/../Config/config.php';
            $db = Database::connection($config['db']);
            $statement = $db->prepare('SELECT 1 FROM departments WHERE id=:department AND head_user_id=:head');
            $statement->execute(['department' => (int) $student['department_id'], 'head' => (int) Session::get('user_id')]);
            if (!$statement->fetchColumn()) {
                http_response_code(403);
                require __DIR__ . '/../../views/errors/403.php';
                exit;
            }
        }
        (new AcademicResults())->calculate($studentId);
        Session::flash('success', 'Academic results calculated and published.');
        $this->redirect('/academic-results?student_id=' . $studentId);
    }
}
