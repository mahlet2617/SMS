<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Audit;
use App\Models\Department;
use App\Models\Student;

final class StudentController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $this->requirePermission('students.view');
        $query = trim((string) ($_GET['q'] ?? ''));
        $status = isset($_GET['status']) ? (int) $_GET['status'] : 1;
        $department = isset($_GET['department']) ? (int) $_GET['department'] : 0;
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = (new Student())->paginate($query, $status, $department, $page, 15);
        $this->view('students/index', [
            'title' => 'Students',
            'students' => $result['rows'],
            'total' => $result['total'],
            'page' => $page,
            'perPage' => 15,
            'query' => $query,
            'status' => $status,
            'department' => $department,
            'departments' => (new Department())->all(),
        ]);
    }

    public function create(): void
    {
        $this->requireAuth();
        $this->requirePermission('students.create');
        $this->view('students/form', ['title' => 'Register student', 'departments' => (new Department())->all(), 'student' => null]);
    }

    public function edit(): void
    {
        $this->requireAuth();
        $this->requirePermission('students.update');
        $id = (int) ($_GET['id'] ?? 0);
        $student = (new Student())->find($id);
        if ($student === null) {
            Session::flash('error', 'Student not found.');
            $this->redirect('/students');
        }
        $this->view('students/form', ['title' => 'Edit student', 'departments' => (new Department())->all(), 'student' => $student]);
    }

    public function store(): void
    {
        $this->requireAuth();
        $this->requirePermission('students.create');
        $this->csrf();
        $data = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'student_id' => trim((string) ($_POST['student_id'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'department_id' => (int) ($_POST['department_id'] ?? 0),
            'study_year' => (int) ($_POST['study_year'] ?? 0),
            'password' => (string) ($_POST['password'] ?? ''),
            'registration_date' => (string) ($_POST['registration_date'] ?? date('Y-m-d')),
        ];
        $errors = Validator::required($data, ['name','student_id','email','department_id','study_year','password','registration_date']);
        if (!Validator::email($data['email'])) {
            $errors['email'] = 'Enter a valid email address.';
        }
        if (strlen($data['password']) < 8) {
            $errors['password'] = 'Password must contain at least 8 characters.';
        }
        if ($errors !== []) {
            Session::flash('error', 'Please correct the highlighted fields.');
            $this->view('students/form', ['title' => 'Register student', 'departments' => (new Department())->all(), 'student' => $data, 'errors' => $errors]);
            return;
        }
        try {
            $id = (new Student())->create($data);
            (new Audit())->log((int) Session::get('user_id'), 'student_created', 'Created student #' . $id);
            Session::flash('success', 'Student registered successfully.');
            $this->redirect('/students');
        } catch (\PDOException $exception) {
            Session::flash('error', 'Student ID or email already exists.');
            $this->redirect('/students/create');
        }
    }

    public function deactivate(): void
    {
        $this->requireAuth();
        $this->requirePermission('students.deactivate');
        $this->csrf();
        $id = (int) ($_POST['id'] ?? 0);
        (new Student())->deactivate($id);
        (new Audit())->log((int) Session::get('user_id'), 'student_deactivated', 'Deactivated student #' . $id);
        Session::flash('success', 'Student deactivated. Academic history was preserved.');
        $this->redirect('/students');
    }

    public function update(): void
    {
        $this->requireAuth();
        $this->requirePermission('students.update');
        $this->csrf();
        $id = (int) ($_POST['id'] ?? 0);
        $data = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'student_id' => trim((string) ($_POST['student_id'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'department_id' => (int) ($_POST['department_id'] ?? 0),
            'study_year' => (int) ($_POST['study_year'] ?? 0),
            'registration_date' => (string) ($_POST['registration_date'] ?? ''),
        ];
        $errors = Validator::required($data, ['name','student_id','email','department_id','study_year','registration_date']);
        if (!Validator::email($data['email'])) {
            $errors['email'] = 'Enter a valid email address.';
        }
        if ($errors !== []) {
            Session::flash('error', 'Please correct the required fields.');
            $this->redirect('/students/edit?id=' . $id);
        }
        try {
            (new Student())->update($id, $data);
            (new Audit())->log((int) Session::get('user_id'), 'student_updated', 'Updated student #' . $id);
            Session::flash('success', 'Student updated.');
            $this->redirect('/students');
        } catch (\PDOException) {
            Session::flash('error', 'Email already exists.');
            $this->redirect('/students/edit?id=' . $id);
        }
    }
}
