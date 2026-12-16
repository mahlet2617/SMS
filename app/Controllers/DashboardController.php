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
        if ($role === 'admin') {
            $this->view('dashboard/admin', ['title' => 'Administrator Dashboard', 'stats' => $dashboard->admin()]);
        } elseif ($role === 'instructor') {
            $this->view('dashboard/instructor', ['title' => 'Instructor Dashboard', 'stats' => $dashboard->instructor($userId)]);
        } else {
            $this->view('dashboard/student', ['title' => 'Student Dashboard', 'stats' => $dashboard->student($userId)]);
        }
    }
}
