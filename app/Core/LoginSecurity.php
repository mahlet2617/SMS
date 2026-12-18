<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

final class LoginSecurity
{
    public static function ipAddress(): string
    {
        $address = $_SERVER['REMOTE_ADDR'] ?? '';
        return is_string($address) && filter_var($address, FILTER_VALIDATE_IP) ? $address : '0.0.0.0';
    }

    public static function blocked(string $email): bool
    {
        $config = require __DIR__ . '/../Config/config.php';
        $db = Database::connection($config['db']);
        $statement = $db->prepare(
            'SELECT COUNT(*) FROM login_attempts
             WHERE identifier=:identifier
             AND attempted_at >= DATE_SUB(CURRENT_TIMESTAMP, INTERVAL 15 MINUTE)'
        );
        $statement->execute(['identifier' => strtolower(trim($email))]);
        return (int) $statement->fetchColumn() >= 5;
    }

    public static function recordAttempt(string $email): void
    {
        $config = require __DIR__ . '/../Config/config.php';
        $db = Database::connection($config['db']);
        $statement = $db->prepare(
            'INSERT INTO login_attempts(identifier, ip_address) VALUES(:identifier, :ip)'
        );
        $statement->execute([
            'identifier' => strtolower(trim($email)),
            'ip' => self::ipAddress(),
        ]);
    }

    public static function recordHistory(?int $userId, string $email, bool $succeeded): void
    {
        $config = require __DIR__ . '/../Config/config.php';
        $db = Database::connection($config['db']);
        $statement = $db->prepare(
            'INSERT INTO login_history(user_id,email,succeeded,ip_address,user_agent)
             VALUES(:user_id,:email,:succeeded,:ip,:user_agent)'
        );
        $agent = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
        $statement->execute([
            'user_id' => $userId,
            'email' => strtolower(trim($email)),
            'succeeded' => $succeeded ? 1 : 0,
            'ip' => self::ipAddress(),
            'user_agent' => substr($agent, 0, 255),
        ]);
    }
}
