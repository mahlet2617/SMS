<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Audit;
use App\Models\Department;
use App\Models\Instructor;

final class InstructorController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $this->requirePermission('instructors.view');
        $this->view('instructors/index', ['title' => 'Instructors', 'instructors' => (new Instructor())->all()]);
    }

    public function create(): void
    {
        $this->requireAuth();
        $this->requirePermission('instructors.create');
        $this->view('instructors/form', ['title' => 'Add instructor', 'departments' => (new Department())->all(), 'instructor' => null]);
    }

    public function edit(): void
    {
        $this->requireAuth();
        $this->requirePermission('instructors.update');
        $instructor = (new Instructor())->find((int) ($_GET['id'] ?? 0));
        if ($instructor === null) {
            Session::flash('error', 'Instructor not found.');
            $this->redirect('/instructors');
        }
        $this->view('instructors/form', ['title' => 'Edit instructor', 'departments' => (new Department())->all(), 'instructor' => $instructor]);
    }

    public function store(): void
    {
        $this->requireAuth();
        $this->requirePermission('instructors.create');
        $this->csrf();
        $data = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'employee_id' => trim((string) ($_POST['employee_id'] ?? '')),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'department_id' => (int) ($_POST['department_id'] ?? 0),
            'password' => (string) ($_POST['password'] ?? ''),
        ];
        $errors = Validator::required($data, ['name','email','employee_id','department_id','password']);
        if (!Validator::email($data['email'])) {
            $errors['email'] = 'Enter a valid email address.';
        }
        if ($errors !== []) {
            Session::flash('error', 'Please correct the required fields.');
            $this->redirect('/instructors/create');
        }
        try {
            $id = (new Instructor())->create($data);
            (new Audit())->log((int) Session::get('user_id'), 'instructor_created', 'Created instructor #' . $id);
            Session::flash('success', 'Instructor added.');
            $this->redirect('/instructors');
        } catch (\PDOException) {
            Session::flash('error', 'Email or employee ID already exists.');
            $this->redirect('/instructors/create');
        }
    }

    public function update(): void
    {
        $this->requireAuth();
        $this->requirePermission('instructors.update');
        $this->csrf();
        $id = (int) ($_POST['id'] ?? 0);
        $data = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'department_id' => (int) ($_POST['department_id'] ?? 0),
        ];
        if (Validator::required($data, ['name','email','department_id']) !== [] || !Validator::email($data['email'])) {
            Session::flash('error', 'Complete valid instructor details.');
            $this->redirect('/instructors/edit?id=' . $id);
        }
        try {
            (new Instructor())->update($id, $data);
            (new Audit())->log((int) Session::get('user_id'), 'instructor_updated', 'Updated instructor #' . $id);
            Session::flash('success', 'Instructor updated.');
            $this->redirect('/instructors');
        } catch (\PDOException) {
            Session::flash('error', 'Email already exists.');
            $this->redirect('/instructors/edit?id=' . $id);
        }
    }
}
