<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Grade;
use App\Models\Student;

final class ReportController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $this->requireRole(['admin','instructor','student']);
        $this->view('reports/index', [
            'title' => 'Reports',
            'departmentStats' => (new Department())->stats(),
        ]);
    }

    public function transcript(): void
    {
        $this->requireAuth();
        $role = (string) Session::get('role');
        $student = null;
        if ($role === 'student') {
            $student = (new Student())->findByUserId((int) Session::get('user_id'));
        } elseif ($role === 'admin') {
            $studentId = trim((string) ($_GET['student_id'] ?? ''));
            $student = $studentId !== '' ? (new Student())->findByStudentId($studentId) : null;
        }
        if ($role !== 'student' && $role !== 'admin') {
            $this->requireRole(['admin']);
        }
        if ($student === null) {
            Session::flash('error', 'Student not found.');
            $this->redirect('/dashboard');
        }
        $this->view('reports/transcript', [
            'title' => 'Student transcript',
            'student' => $student,
            'grades' => (new Grade())->transcript((int) $student['id']),
            'attendance' => (new Attendance())->percentage((int) $student['id']),
        ]);
    }

    public function export(): void
    {
        $this->requireAuth();
        $this->requireRole(['admin']);
        $rows = (new Department())->stats();
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="department-report.csv"');
        $output = fopen('php://output', 'wb');
        fputcsv($output, ['Department','Students','Instructors','Courses']);
        foreach ($rows as $row) {
            fputcsv($output, [$row['name'],$row['students'],$row['instructors'],$row['courses']]);
        }
        fclose($output);
        exit;
    }
}
