<?php

declare(strict_types=1);

return [
    'app' => [
        'name' => 'University Student Management System',
        'base_url' => getenv('APP_BASE_URL') ?: '',
        'timezone' => 'UTC',
    ],
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'name' => getenv('DB_NAME') ?: 'sms',
        'user' => getenv('DB_USER') ?: 'sms_app',
        'password' => getenv('DB_PASSWORD') ?: 'sms_app_password',
        'ssl' => getenv('DB_SSL') !== false ? filter_var(getenv('DB_SSL'), FILTER_VALIDATE_BOOLEAN) : null,
        'ssl_ca' => getenv('DB_SSL_CA') ?: '',
    ],
    'session' => [
        'name' => 'sms_session',
        'lifetime' => 28800,
    ],
];
