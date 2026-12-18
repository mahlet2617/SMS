<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

final class AnnouncementController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $config = require __DIR__ . '/../Config/config.php';
        $db = Database::connection($config['db']);
        $rows = $db->query(
            "SELECT a.*,u.name AS author_name,c.code AS course_code
             FROM announcements a JOIN users u ON u.id=a.author_user_id
             LEFT JOIN courses c ON c.id=a.course_id
             WHERE (a.published_at IS NULL OR a.published_at<=CURRENT_TIMESTAMP)
             AND (a.expires_at IS NULL OR a.expires_at>=CURRENT_TIMESTAMP)
             ORDER BY COALESCE(a.published_at,a.created_at) DESC"
        )->fetchAll();
        $this->view('announcements/index', [
            'title' => 'Announcements',
            'announcements' => $rows,
        ]);
    }
}
