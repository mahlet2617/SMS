<?php

declare(strict_types=1);

use App\Core\Database;
use App\Core\Router;
use App\Core\Session;

require_once __DIR__ . '/../bootstrap.php';

$config = require __DIR__ . '/../app/Config/config.php';
date_default_timezone_set($config['app']['timezone']);
Session::start($config['session']);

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
