<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Audit;
use App\Models\PasswordReset;
use App\Models\User;

final class PasswordController extends Controller
{
    public function forgotForm(): void
    {
        $this->view('auth/forgot', ['title' => 'Forgot password']);
    }

    public function forgot(): void
    {
        $this->csrf();
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        if ($email !== '') {
            $sent = (new PasswordReset())->request($email);
            if (!$sent) {
                (new Audit())->log(null, 'password_reset_requested', 'Password reset requested for ' . $email);
            }
        }
        Session::flash('success', 'If that account exists, password reset instructions have been sent.');
        $this->redirect('/login');
    }

    public function resetForm(): void
    {
        $this->view('auth/reset', ['title' => 'Reset password', 'token' => (string) ($_GET['token'] ?? '')]);
    }

    public function reset(): void
    {
        $this->csrf();
        $token = (string) ($_POST['token'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['password_confirmation'] ?? '');
        if (strlen($password) < 8 || $password !== $confirm) {
            Session::flash('error', 'Password must have at least 8 characters and match confirmation.');
            $this->redirect('/password/reset?token=' . urlencode($token));
        }
        if (!(new PasswordReset())->reset($token, $password)) {
            Session::flash('error', 'This reset link is invalid or has expired.');
            $this->redirect('/password/reset?token=' . urlencode($token));
        }
        (new Audit())->log(null, 'password_reset', 'Password reset completed.');
        Session::flash('success', 'Password reset successfully. You can now sign in.');
        $this->redirect('/login');
    }

    public function form(): void
    {
        $this->requireAuth();
        $this->view('auth/password', ['title' => 'Change password']);
    }

    public function update(): void
    {
        $this->requireAuth();
        $this->csrf();
        $current = (string) ($_POST['current_password'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['password_confirmation'] ?? '');
        $user = (new User())->find((int) Session::get('user_id'));
        if ($user === null || !password_verify($current, $user['password_hash'])) {
            Session::flash('error', 'Current password is incorrect.');
            $this->redirect('/password');
        }
        if (strlen($password) < 8 || $password !== $confirm) {
            Session::flash('error', 'The new password must have at least 8 characters and match confirmation.');
            $this->redirect('/password');
        }
        (new User())->updatePassword((int) $user['id'], password_hash($password, PASSWORD_DEFAULT));
        (new Audit())->log((int) $user['id'], 'password_changed', 'Password changed.');
        Session::flash('success', 'Password changed successfully.');
        $this->redirect('/password');
    }
}
