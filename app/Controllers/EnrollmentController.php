<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Audit;
use App\Models\Enrollment;
use App\Models\Notification;
use App\Models\Student;

final class EnrollmentController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $this->requirePermission('enrollments.view');
        $this->view('enrollments/index', [
            'title' => 'Enrollments',
            'enrollments' => (new Enrollment())->all(),
        ]);
    }

    public function enroll(): void
    {
        $this->requireAuth();
        $this->csrf();
        $role = (string) Session::get('role');
        $student = null;
        if ($role === 'student') {
            $this->requirePermission('enrollments.create');
            $student = (new Student())->findByUserId((int) Session::get('user_id'));
            $studentId = $student === null ? 0 : (int) $student['id'];
        } else {
            $this->requirePermission('enrollments.create');
            $studentId = (int) ($_POST['student_id'] ?? 0);
        }
        $courseId = (int) ($_POST['course_id'] ?? 0);
        try {
            $id = (new Enrollment())->enroll($studentId, $courseId);
            (new Audit())->log((int) Session::get('user_id'), 'enrollment_created', 'Enrollment #' . $id);
            if ($student !== null) {
                (new Notification())->create((int) Session::get('user_id'), 'Enrollment confirmed', 'Your course enrollment was approved.', 'success');
            }
            Session::flash('success', 'Enrollment completed.');
        } catch (\Throwable $exception) {
            Session::flash('error', $exception->getMessage());
        }
        $this->redirect('/courses');
    }

    public function cancel(): void
    {
        $this->requireAuth();
        $this->requirePermission('enrollments.cancel');
        $this->csrf();
        $id = (int) ($_POST['id'] ?? 0);
        (new Enrollment())->cancel($id);
        (new Audit())->log((int) Session::get('user_id'), 'enrollment_cancelled', 'Cancelled enrollment #' . $id);
        Session::flash('success', 'Enrollment cancelled.');
        $this->redirect('/courses');
    }
}
