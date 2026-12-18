<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\LoginSecurity;
use App\Core\Session;
use App\Models\Audit;
use App\Models\User;

final class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::check()) {
            $this->redirect('/dashboard');
        }
        $this->view('auth/login', ['title' => 'Sign in']);
    }

    public function login(): void
    {
        $this->csrf();
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        if (LoginSecurity::blocked($email)) {
            Session::flash('error', 'Too many failed login attempts. Try again later.');
            $this->redirect('/login');
        }
        if ($email === '' || $password === '') {
            Session::flash('error', 'Email and password are required.');
            $this->redirect('/login');
        }
        if (!Auth::attempt($email, $password)) {
            LoginSecurity::recordAttempt($email);
            LoginSecurity::recordHistory(null, $email, false);
            (new Audit())->log(null, 'login_failed', 'Invalid login attempt for ' . $email);
            Session::flash('error', 'Invalid email or password.');
            $this->redirect('/login');
        }
        LoginSecurity::recordHistory((int) Session::get('user_id'), $email, true);
        if (!empty($_POST['remember'])) {
            $params = session_get_cookie_params();
            setcookie(session_name(), session_id(), time() + 2592000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        (new User())->touchLogin((int) Session::get('user_id'));
        (new Audit())->log((int) Session::get('user_id'), 'login', 'User signed in.');
        $this->redirect('/dashboard');
    }

    public function logout(): void
    {
        $this->csrf();
        $userId = Session::get('user_id');
        if ($userId !== null) {
            (new Audit())->log((int) $userId, 'logout', 'User signed out.');
        }
        Auth::logout();
        $this->redirect('/login');
    }
}
