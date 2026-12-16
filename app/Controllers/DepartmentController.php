<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Audit;
use App\Models\Department;

final class DepartmentController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $this->requireRole(['admin']);
        $this->view('departments/index', ['title' => 'Departments', 'departments' => (new Department())->all(), 'stats' => (new Department())->stats()]);
    }

    public function create(): void
    {
        $this->requireAuth();
        $this->requireRole(['admin']);
        $this->view('departments/form', ['title' => 'Add department', 'department' => null]);
    }

    public function edit(): void
    {
        $this->requireAuth();
        $this->requireRole(['admin']);
        $department = (new Department())->find((int) ($_GET['id'] ?? 0));
        if ($department === null) {
            Session::flash('error', 'Department not found.');
            $this->redirect('/departments');
        }
        $this->view('departments/form', ['title' => 'Edit department', 'department' => $department]);
    }

    public function store(): void
    {
        $this->requireAuth();
        $this->requireRole(['admin']);
        $this->csrf();
        $data = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'code' => strtoupper(trim((string) ($_POST['code'] ?? ''))),
            'description' => trim((string) ($_POST['description'] ?? '')),
        ];
        $errors = Validator::required($data, ['name','code']);
        if ($errors !== []) {
            Session::flash('error', 'Name and code are required.');
            $this->redirect('/departments/create');
        }
        try {
            $id = (new Department())->create($data);
            (new Audit())->log((int) Session::get('user_id'), 'department_created', 'Created department #' . $id);
            Session::flash('success', 'Department created.');
            $this->redirect('/departments');
        } catch (\PDOException) {
            Session::flash('error', 'Department code already exists.');
            $this->redirect('/departments/create');
        }
    }

    public function deactivate(): void
    {
        $this->requireAuth();
        $this->requireRole(['admin']);
        $this->csrf();
        $id = (int) ($_POST['id'] ?? 0);
        (new Department())->deactivate($id);
        (new Audit())->log((int) Session::get('user_id'), 'department_deactivated', 'Deactivated department #' . $id);
        Session::flash('success', 'Department deactivated.');
        $this->redirect('/departments');
    }

    public function update(): void
    {
        $this->requireAuth();
        $this->requireRole(['admin']);
        $this->csrf();
        $id = (int) ($_POST['id'] ?? 0);
        $data = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'code' => strtoupper(trim((string) ($_POST['code'] ?? ''))),
            'description' => trim((string) ($_POST['description'] ?? '')),
        ];
        if (Validator::required($data, ['name','code']) !== []) {
            Session::flash('error', 'Name and code are required.');
            $this->redirect('/departments/edit?id=' . $id);
        }
        try {
            (new Department())->update($id, $data);
            (new Audit())->log((int) Session::get('user_id'), 'department_updated', 'Updated department #' . $id);
            Session::flash('success', 'Department updated.');
            $this->redirect('/departments');
        } catch (\PDOException) {
            Session::flash('error', 'Department code already exists.');
            $this->redirect('/departments/edit?id=' . $id);
        }
    }
}
