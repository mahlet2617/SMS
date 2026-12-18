<?php

declare(strict_types=1);

use App\Core\Database;
use App\Core\Router;
use App\Core\Session;

require_once __DIR__ . '/../bootstrap.php';

$config = require __DIR__ . '/../app/Config/config.php';
date_default_timezone_set($config['app']['timezone']);
Session::start($config['session']);
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline'; frame-ancestors 'self'; base-uri 'self'; form-action 'self'");

try {
    Database::connection($config['db']);
} catch (Throwable $exception) {
    http_response_code(503);
    require __DIR__ . '/../views/errors/db.php';
    exit;
}

$router = new Router();
require __DIR__ . '/../routes.php';
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
