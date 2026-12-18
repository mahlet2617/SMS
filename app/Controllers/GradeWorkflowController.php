<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\GradeWorkflow;

final class GradeWorkflowController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $this->requirePermission(['grades.approve','grades.update']);
        $this->view('grades/workflow', [
            'title' => 'Grade corrections',
            'requests' => (new GradeWorkflow())->pending(),
        ]);
    }

    public function approve(): void
    {
        $this->requireAuth();
        $this->requirePermission('grades.approve');
        $this->csrf();
        try {
            (new GradeWorkflow())->approveCorrection((int) ($_POST['request_id'] ?? 0), (int) Session::get('user_id'));
            Session::flash('success', 'Grade correction approved.');
        } catch (\Throwable $exception) {
            Session::flash('error', $exception->getMessage());
        }
        $this->redirect('/grade-workflow');
    }
}
