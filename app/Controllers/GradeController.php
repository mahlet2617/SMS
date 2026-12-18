<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Audit;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Grade;

final class GradeController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $this->requirePermission(['grades.view','grades.create','grades.update']);
        $courseId = (int) ($_GET['course_id'] ?? 0);
        if ($courseId === 0) {
            $role = (string) Session::get('role');
            $courses = $role === 'instructor'
                ? (new Course())->allForInstructor((int) Session::get('user_id'))
                : (new Course())->all();
            $this->view('grades/select', ['title' => 'Grade entry', 'courses' => $courses]);
            return;
        }
        $course = (new Course())->find($courseId);
        if ($course === null) {
            Session::flash('error', 'Course not found.');
            $this->redirect('/courses');
        }
        if ((string) Session::get('role') === 'instructor' && !(new Course())->isInstructorForCourse($courseId, (int) Session::get('user_id'))) {
            $this->requirePermission('grades.view');
        }
        $this->view('grades/index', [
            'title' => 'Grade entry',
            'course' => $course,
            'grades' => (new Grade())->forCourse($courseId),
        ]);
    }

    public function save(): void
    {
        $this->requireAuth();
        $this->requirePermission(['grades.create','grades.update']);
        $this->csrf();
        $courseId = (int) ($_POST['course_id'] ?? 0);
        $enrollmentId = (int) ($_POST['enrollment_id'] ?? 0);
        $score = (float) ($_POST['score'] ?? -1);
        if ((string) Session::get('role') === 'instructor' && !(new Course())->isInstructorForCourse($courseId, (int) Session::get('user_id'))) {
            http_response_code(403);
            require __DIR__ . '/../../views/errors/403.php';
            exit;
        }
        if (!(new Enrollment())->belongsToCourse($enrollmentId, $courseId)) {
            Session::flash('error', 'Enrollment does not belong to this course.');
            $this->redirect('/grades?course_id=' . $courseId);
        }
        try {
            (new Grade())->save($enrollmentId, $score, (int) Session::get('user_id'));
            (new Audit())->log((int) Session::get('user_id'), 'grade_updated', 'Updated grade for enrollment #' . $enrollmentId);
            Session::flash('success', 'Grade saved.');
        } catch (\Throwable $exception) {
            Session::flash('error', $exception->getMessage());
        }
        $this->redirect('/grades?course_id=' . $courseId);
    }
}
