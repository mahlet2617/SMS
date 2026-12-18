<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Dashboard;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $role = (string) Session::get('role');
        $userId = (int) Session::get('user_id');
        $dashboard = new Dashboard();
        if ($role === 'super_admin') {
            $this->view('dashboard/admin', ['title' => 'Administrator Dashboard', 'stats' => $dashboard->admin()]);
        } elseif ($role === 'registrar') {
            $this->view('dashboard/admin', ['title' => 'Registrar Dashboard', 'stats' => $dashboard->admin()]);
        } elseif ($role === 'department_head') {
            $this->view('dashboard/admin', ['title' => 'Department Head Dashboard', 'stats' => $dashboard->departmentHead($userId)]);
        } elseif ($role === 'instructor') {
            $this->view('dashboard/instructor', ['title' => 'Instructor Dashboard', 'stats' => $dashboard->instructor($userId)]);
        } elseif ($role === 'student') {
            $this->view('dashboard/student', ['title' => 'Student Dashboard', 'stats' => $dashboard->student($userId)]);
        } else {
            http_response_code(403);
            require __DIR__ . '/../../views/errors/403.php';
            exit;
        }
    }
}
