<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function json(mixed $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_SLASHES);
        exit;
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . $path);
        exit;
    }

    protected function csrf(): void
    {
        $token = $_POST['_csrf'] ?? null;
        if ($token === null && str_contains((string) ($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json')) {
            $body = json_decode((string) file_get_contents('php://input'), true);
            if (is_array($body)) {
                $token = $body['_csrf'] ?? null;
            }
        }
        if (!Csrf::verify(is_string($token) ? $token : null)) {
            $this->json(['error' => 'Invalid CSRF token.'], 419);
        }
    }

    protected function requireRole(array $roles): void
    {
        if (!Authorization::hasRole($roles)) {
            http_response_code(403);
            require __DIR__ . '/../../views/errors/403.php';
            exit;
        }
    }

    protected function requirePermission(string|array $permissions): void
    {
        $permissions = is_array($permissions) ? $permissions : [$permissions];
        foreach ($permissions as $permission) {
            if (Authorization::hasPermission($permission)) {
                return;
            }
        }
        http_response_code(403);
        require __DIR__ . '/../../views/errors/403.php';
        exit;
    }

    protected function requireAuth(): void
    {
        if (!Session::get('user_id')) {
            Session::flash('error', 'Please sign in to continue.');
            $this->redirect('/login');
        }
    }

    protected function view(string $template, array $data = []): void
    {
        extract($data);
        require __DIR__ . '/../../views/layout.php';
    }
}
