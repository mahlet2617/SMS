<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Audit;
use App\Models\Course;
use App\Models\Department;
use App\Models\Instructor;

final class CourseController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $this->requirePermission(['courses.view','enrollments.view']);
        $query = trim((string) ($_GET['q'] ?? ''));
        $department = (int) ($_GET['department'] ?? 0);
        $role = (string) Session::get('role');
        $courses = $role === 'instructor'
            ? (new Course())->allForInstructor((int) Session::get('user_id'), $query)
            : (new Course())->all($query, $department);
        $this->view('courses/index', [
            'title' => 'Courses',
            'courses' => $courses,
            'departments' => (new Department())->all(),
            'query' => $query,
            'department' => $department,
            'role' => $role,
        ]);
    }

    public function create(): void
    {
        $this->requireAuth();
        $this->requirePermission('courses.create');
        $this->view('courses/form', [
            'title' => 'Create course',
            'departments' => (new Department())->all(),
            'semesters' => (new \App\Models\Academic())->semesters(),
            'instructors' => (new Instructor())->all(),
            'course' => null,
            'assignedInstructorId' => 0,
        ]);
    }

    public function edit(): void
    {
        $this->requireAuth();
        $this->requirePermission('courses.update');
        $id = (int) ($_GET['id'] ?? 0);
        $course = (new Course())->find($id);
        if ($course === null) {
            Session::flash('error', 'Course not found.');
            $this->redirect('/courses');
        }
        $assigned = (new Course())->instructors($id);
        $this->view('courses/form', [
            'title' => 'Edit course',
            'departments' => (new Department())->all(),
            'semesters' => (new \App\Models\Academic())->semesters(),
            'instructors' => (new Instructor())->all(),
            'course' => $course,
            'assignedInstructorId' => (int) ($assigned[0]['id'] ?? 0),
        ]);
    }

    public function store(): void
    {
        $this->requireAuth();
        $this->requirePermission('courses.create');
        $this->csrf();
        $data = [
            'department_id' => (int) ($_POST['department_id'] ?? 0),
            'semester_id' => (int) ($_POST['semester_id'] ?? 0),
            'code' => strtoupper(trim((string) ($_POST['code'] ?? ''))),
            'name' => trim((string) ($_POST['name'] ?? '')),
            'credit_hours' => (int) ($_POST['credit_hours'] ?? 0),
            'capacity' => (int) ($_POST['capacity'] ?? 40),
            'description' => trim((string) ($_POST['description'] ?? '')),
        ];
        $errors = Validator::required($data, ['department_id','semester_id','code','name','credit_hours','capacity']);
        if ($errors !== []) {
            Session::flash('error', 'Complete all required course fields.');
            $this->redirect('/courses/create');
        }
        try {
            $id = (new Course())->create($data);
            if (!empty($_POST['instructor_id'])) {
                (new Course())->assignInstructor($id, (int) $_POST['instructor_id']);
            }
            (new Audit())->log((int) Session::get('user_id'), 'course_created', 'Created course #' . $id);
            Session::flash('success', 'Course created.');
            $this->redirect('/courses');
        } catch (\PDOException) {
            Session::flash('error', 'Course code already exists.');
            $this->redirect('/courses/create');
        }
    }

    public function update(): void
    {
        $this->requireAuth();
        $this->requirePermission('courses.update');
        $this->csrf();
        $id = (int) ($_POST['id'] ?? 0);
        $data = [
            'department_id' => (int) ($_POST['department_id'] ?? 0),
            'semester_id' => (int) ($_POST['semester_id'] ?? 0),
            'code' => strtoupper(trim((string) ($_POST['code'] ?? ''))),
            'name' => trim((string) ($_POST['name'] ?? '')),
            'credit_hours' => (int) ($_POST['credit_hours'] ?? 0),
            'capacity' => (int) ($_POST['capacity'] ?? 40),
            'description' => trim((string) ($_POST['description'] ?? '')),
        ];
        if (Validator::required($data, ['department_id','semester_id','code','name','credit_hours','capacity']) !== []) {
            Session::flash('error', 'Complete all required course fields.');
            $this->redirect('/courses/edit?id=' . $id);
        }
        try {
            (new Course())->update($id, $data);
            if (!empty($_POST['instructor_id'])) {
                (new Course())->assignInstructor($id, (int) $_POST['instructor_id']);
            }
            (new Audit())->log((int) Session::get('user_id'), 'course_updated', 'Updated course #' . $id);
            Session::flash('success', 'Course updated.');
            $this->redirect('/courses');
        } catch (\PDOException) {
            Session::flash('error', 'Course code already exists.');
            $this->redirect('/courses/edit?id=' . $id);
        }
    }

    public function deactivate(): void
    {
        $this->requireAuth();
        $this->requirePermission('courses.update');
        $this->csrf();
        $id = (int) ($_POST['id'] ?? 0);
        (new Course())->deactivate($id);
        (new Audit())->log((int) Session::get('user_id'), 'course_deactivated', 'Deactivated course #' . $id);
        Session::flash('success', 'Course deactivated.');
        $this->redirect('/courses');
    }
}
