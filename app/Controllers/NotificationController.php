<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Notification;

final class NotificationController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $this->view('notifications/index', [
            'title' => 'Notifications',
            'notifications' => (new Notification())->forUser((int) Session::get('user_id')),
        ]);
    }

    public function read(): void
    {
        $this->requireAuth();
        $this->csrf();
        (new Notification())->markRead((int) ($_POST['id'] ?? 0), (int) Session::get('user_id'));
        Session::flash('success', 'Notification marked as read.');
        $this->redirect('/notifications');
    }
}
