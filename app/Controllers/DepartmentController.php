<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Audit;
use App\Models\Department;
use App\Core\Authorization;
use App\Core\Database;

final class DepartmentController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $this->requirePermission('departments.view');
        $departments = new Department();
        if (Authorization::hasRole(['department_head'])) {
            $own = $this->ownDepartment();
            $rows = $own === null ? [] : [$own];
            $stats = $own === null ? [] : [(new Department())->statsById((int) $own['id'])];
        } else {
            $rows = $departments->all();
            $stats = $departments->stats();
        }
        $this->view('departments/index', ['title' => 'Departments', 'departments' => $rows, 'stats' => $stats]);
    }

    public function create(): void
    {
        $this->requireAuth();
        $this->requireRole(['super_admin']);
        $this->view('departments/form', ['title' => 'Add department', 'department' => null]);
    }

    public function edit(): void
    {
        $this->requireAuth();
        $this->requirePermission('departments.update');
        $department = (new Department())->find((int) ($_GET['id'] ?? 0));
        if ($department === null) {
            Session::flash('error', 'Department not found.');
            $this->redirect('/departments');
        }
        $this->ensureDepartmentScope($department);
        $this->view('departments/form', ['title' => 'Edit department', 'department' => $department]);
    }

    public function store(): void
    {
        $this->requireAuth();
        $this->requireRole(['super_admin']);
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
        $this->requireRole(['super_admin']);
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
        $this->requirePermission('departments.update');
        $this->csrf();
        $id = (int) ($_POST['id'] ?? 0);
        $department = (new Department())->find($id);
        if ($department === null) {
            Session::flash('error', 'Department not found.');
            $this->redirect('/departments');
        }
        $this->ensureDepartmentScope($department);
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

    private function ownDepartment(): ?array
    {
        $config = require __DIR__ . '/../Config/config.php';
        $db = Database::connection($config['db']);
        $statement = $db->prepare('SELECT * FROM departments WHERE head_user_id=:user LIMIT 1');
        $statement->execute(['user' => (int) Session::get('user_id')]);
        $row = $statement->fetch();
        return $row === false ? null : $row;
    }

    private function ensureDepartmentScope(array $department): void
    {
        if (!Authorization::hasRole(['department_head'])) {
            return;
        }
        $own = $this->ownDepartment();
        if ($own === null || (int) $own['id'] !== (int) $department['id']) {
            http_response_code(403);
            require __DIR__ . '/../../views/errors/403.php';
            exit;
        }
    }
}
