<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Audit;

final class AuditController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $this->requirePermission('audit.view');
        $this->view('audit/index', ['title' => 'Audit logs', 'logs' => (new Audit())->recent()]);
    }
}
