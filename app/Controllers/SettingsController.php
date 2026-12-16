<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Audit;
use App\Models\Setting;

final class SettingsController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $this->requireRole(['admin']);
        $this->view('settings/index', ['title' => 'System settings', 'settings' => (new Setting())->all()]);
    }

    public function update(): void
    {
        $this->requireAuth();
        $this->requireRole(['admin']);
        $this->csrf();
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
