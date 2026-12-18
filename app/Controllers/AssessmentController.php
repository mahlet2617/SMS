<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Assessment;
use App\Models\Course;

final class AssessmentController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $this->requirePermission('assessments.manage');
        $courseId = (int) ($_GET['course_id'] ?? 0);
        if ((string) Session::get('role') === 'instructor' && $courseId > 0
            && !(new Course())->isInstructorForCourse($courseId, (int) Session::get('user_id'))) {
            http_response_code(403);
            require __DIR__ . '/../../views/errors/403.php';
            exit;
        }
        $courses = (string) Session::get('role') === 'instructor'
            ? (new Course())->allForInstructor((int) Session::get('user_id'))
            : (new Course())->all();
        $model = new Assessment();
        $this->view('assessments/index', [
            'title' => 'Assessments',
            'courses' => $courses,
            'courseId' => $courseId,
            'assessments' => $courseId ? $model->forCourse($courseId) : [],
            'students' => $courseId ? $model->enrolledStudents($courseId) : [],
        ]);
    }

    public function store(): void
    {
        $this->requireAuth();
        $this->requirePermission('assessments.manage');
        $this->csrf();
        $courseId = (int) ($_POST['course_id'] ?? 0);
        if ((string) Session::get('role') === 'instructor'
            && !(new Course())->isInstructorForCourse($courseId, (int) Session::get('user_id'))) {
            http_response_code(403);
            require __DIR__ . '/../../views/errors/403.php';
            exit;
        }
        try {
            (new Assessment())->create([
                'course_id' => $courseId,
                'name' => trim((string) ($_POST['name'] ?? '')),
                'assessment_type' => trim((string) ($_POST['assessment_type'] ?? 'assignment')),
                'weight' => (float) ($_POST['weight'] ?? 0),
                'max_score' => (float) ($_POST['max_score'] ?? 100),
            ]);
            Session::flash('success', 'Assessment created.');
        } catch (\Throwable $exception) {
            Session::flash('error', $exception->getMessage());
        }
        $this->redirect('/assessments?course_id=' . $courseId);
    }

    public function score(): void
    {
        $this->requireAuth();
        $this->requirePermission('assessments.manage');
        $this->csrf();
        $courseId = (int) ($_POST['course_id'] ?? 0);
        if ((string) Session::get('role') === 'instructor'
            && !(new Course())->isInstructorForCourse($courseId, (int) Session::get('user_id'))) {
            http_response_code(403);
            require __DIR__ . '/../../views/errors/403.php';
            exit;
        }
        try {
            (new Assessment())->saveScore(
                (int) ($_POST['assessment_id'] ?? 0),
                (int) ($_POST['enrollment_id'] ?? 0),
                (float) ($_POST['score'] ?? -1),
                (int) Session::get('user_id')
            );
            Session::flash('success', 'Assessment score saved.');
        } catch (\Throwable $exception) {
            Session::flash('error', $exception->getMessage());
        }
        $this->redirect('/assessments?course_id=' . $courseId);
    }

    public function publish(): void
    {
        $this->requireAuth();
        $this->requirePermission('assessments.manage');
        $this->csrf();
        $courseId = (int) ($_POST['course_id'] ?? 0);
        if ((string) Session::get('role') === 'instructor'
            && !(new Course())->isInstructorForCourse($courseId, (int) Session::get('user_id'))) {
            http_response_code(403);
            require __DIR__ . '/../../views/errors/403.php';
            exit;
        }
        try {
            $count = (new Assessment())->publishFinalGrades($courseId, (int) Session::get('user_id'));
            Session::flash('success', 'Published final grades for ' . $count . ' student(s).');
        } catch (\Throwable $exception) {
            Session::flash('error', $exception->getMessage());
        }
        $this->redirect('/assessments?course_id=' . $courseId);
    }
}
