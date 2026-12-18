<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Audit;
use App\Models\Setting;
use App\Core\Database;

final class SettingsController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $this->requirePermission('settings.manage');
        $config = require __DIR__ . '/../Config/config.php';
        $db = Database::connection($config['db']);
        $gradingRules = $db->query('SELECT * FROM grading_rules ORDER BY min_score DESC')->fetchAll();
        $this->view('settings/index', [
            'title' => 'System settings',
            'settings' => (new Setting())->all(),
            'gradingRules' => $gradingRules,
        ]);
    }

    public function update(): void
    {
        $this->requireAuth();
        $this->requirePermission('settings.manage');
        $this->csrf();
        if (($_POST['action'] ?? '') === 'grading_rules') {
            $rules = $_POST['rules'] ?? [];
            if (!is_array($rules)) {
                Session::flash('error', 'Invalid grading rules.');
                $this->redirect('/settings');
            }
            $config = require __DIR__ . '/../Config/config.php';
            $db = Database::connection($config['db']);
            $db->beginTransaction();
            try {
                $statement = $db->prepare(
                    'UPDATE grading_rules SET name=:name,min_score=:min,max_score=:max,
                     letter=:letter,grade_points=:points,status=:status WHERE id=:id'
                );
                foreach ($rules as $id => $rule) {
                    $min = (float) ($rule['min_score'] ?? -1);
                    $max = (float) ($rule['max_score'] ?? -1);
                    $points = (float) ($rule['grade_points'] ?? -1);
                    if ($min < 0 || $max > 100 || $max < $min || $points < 0) {
                        throw new \RuntimeException('Invalid grading rule range or points.');
                    }
                    $letter = strtoupper(trim((string) ($rule['letter'] ?? '')));
                    if ($letter === '') {
                        throw new \RuntimeException('A letter grade is required.');
                    }
                    $statement->execute([
                        'id' => (int) $id,
                        'name' => trim((string) ($rule['name'] ?? $letter)),
                        'min' => $min,
                        'max' => $max,
                        'letter' => $letter,
                        'points' => $points,
                        'status' => (int) ($rule['status'] ?? 0) === 1 ? 1 : 0,
                    ]);
                }
                $db->commit();
            } catch (\Throwable $exception) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                Session::flash('error', $exception->getMessage());
                $this->redirect('/settings');
            }
            (new Audit())->log((int) Session::get('user_id'), 'grading_policy_updated', 'Grading policy updated.');
            Session::flash('success', 'Grading policy updated.');
            $this->redirect('/settings');
        }
        $settings = $_POST['settings'] ?? [];
        if (!is_array($settings)) {
            Session::flash('error', 'Invalid settings.');
            $this->redirect('/settings');
        }
        foreach ($settings as $key => $value) {
            if (!is_string($key) || !is_string($value)) {
                continue;
            }
            (new Setting())->update($key, trim($value));
        }
        (new Audit())->log((int) Session::get('user_id'), 'settings_updated', 'System settings updated.');
        Session::flash('success', 'System settings updated.');
        $this->redirect('/settings');
    }
}
