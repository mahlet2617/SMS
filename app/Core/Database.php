<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use RuntimeException;

final class Database
{
    private static ?PDO $connection = null;

    public static function connection(array $config): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $config['host'],
            $config['port'],
            $config['name']
        );

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        $host = strtolower(trim((string) ($config['host'] ?? '127.0.0.1')));
        $isLocalHost = in_array($host, ['localhost', '127.0.0.1', '::1'], true);
        $useSsl = array_key_exists('ssl', $config) && $config['ssl'] !== null
            ? (bool) $config['ssl']
            : !$isLocalHost;

        if ($useSsl) {
            $sslCaAttr = defined('Pdo\\Mysql::ATTR_SSL_CA')
                ? \Pdo\Mysql::ATTR_SSL_CA
                : PDO::MYSQL_ATTR_SSL_CA;
            $sslVerifyAttr = defined('Pdo\\Mysql::ATTR_SSL_VERIFY_SERVER_CERT')
                ? \Pdo\Mysql::ATTR_SSL_VERIFY_SERVER_CERT
                : PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT;

            $caPath = trim((string) ($config['ssl_ca'] ?? ''));
            if ($caPath === '') {
                foreach ([
                    '/etc/ssl/certs/ca-certificates.crt',
                    '/etc/pki/tls/certs/ca-bundle.crt',
                    '/etc/ssl/cert.pem',
                ] as $candidate) {
                    if (is_file($candidate)) {
                        $caPath = $candidate;
                        break;
                    }
                }
            }

            if ($caPath !== '' && is_file($caPath)) {
                $options[$sslCaAttr] = $caPath;
                $options[$sslVerifyAttr] = true;
            } else {
                $options[$sslVerifyAttr] = false;
            }
        }

        try {
            self::$connection = new PDO($dsn, $config['user'], $config['password'], $options);
        } catch (PDOException $exception) {
            throw new RuntimeException('Database connection failed.', 0, $exception);
        }

        return self::$connection;
    }
}
