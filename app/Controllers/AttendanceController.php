<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Attendance;
use App\Models\Audit;
use App\Models\Course;
use App\Models\Enrollment;

final class AttendanceController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $this->requirePermission(['attendance.view','attendance.create','attendance.update']);
        $courseId = (int) ($_GET['course_id'] ?? 0);
        if ($courseId === 0) {
            $role = (string) Session::get('role');
            $courses = $role === 'instructor'
                ? (new Course())->allForInstructor((int) Session::get('user_id'))
                : (new Course())->all();
            $this->view('attendance/select', ['title' => 'Attendance', 'courses' => $courses]);
            return;
        }
        $course = (new Course())->find($courseId);
        if ($course === null) {
            Session::flash('error', 'Course not found.');
            $this->redirect('/courses');
        }
        if ((string) Session::get('role') === 'instructor' && !(new Course())->isInstructorForCourse($courseId, (int) Session::get('user_id'))) {
            $this->requirePermission('attendance.view');
        }
        $this->view('attendance/index', [
            'title' => 'Attendance',
            'course' => $course,
            'students' => (new Enrollment())->forCourse($courseId),
        ]);
    }

    public function save(): void
    {
        $this->requireAuth();
        $this->requirePermission(['attendance.create','attendance.update']);
        $this->csrf();
        $courseId = (int) ($_POST['course_id'] ?? 0);
        $studentId = (int) ($_POST['student_id'] ?? 0);
        $date = (string) ($_POST['session_date'] ?? '');
        $status = (string) ($_POST['status'] ?? '');
        if ((string) Session::get('role') === 'instructor' && !(new Course())->isInstructorForCourse($courseId, (int) Session::get('user_id'))) {
            http_response_code(403);
            require __DIR__ . '/../../views/errors/403.php';
            exit;
        }
        try {
            (new Attendance())->record($courseId, $date, $studentId, $status, (int) Session::get('user_id'));
            (new Audit())->log((int) Session::get('user_id'), 'attendance_updated', 'Attendance updated for student #' . $studentId);
            Session::flash('success', 'Attendance recorded.');
        } catch (\Throwable $exception) {
            Session::flash('error', $exception->getMessage());
        }
        $this->redirect('/attendance?course_id=' . $courseId);
    }
}
