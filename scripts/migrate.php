<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Core\Database;

$config = require __DIR__ . '/../app/Config/config.php';
$command = $argv[1] ?? 'status';

try {
    $db = Database::connection($config['db']);
    $db->exec(
        'CREATE TABLE IF NOT EXISTS schema_migrations (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            version VARCHAR(64) NOT NULL UNIQUE,
            applied_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB'
    );

    $applied = [];
    foreach ($db->query('SELECT version FROM schema_migrations')->fetchAll(PDO::FETCH_COLUMN) as $version) {
        $applied[$version] = true;
    }

    $migrations = glob(__DIR__ . '/../database/migrations/*.php') ?: [];
    sort($migrations);

    if ($command === 'status') {
        foreach ($migrations as $migration) {
            $version = basename($migration, '.php');
            echo ($applied[$version] ?? false ? '[applied] ' : '[pending] ') . $version . PHP_EOL;
        }
        exit(0);
    }

    if ($command !== 'up') {
        fwrite(STDERR, "Usage: php scripts/migrate.php [status|up]\n");
        exit(2);
    }

    foreach ($migrations as $migration) {
        $version = basename($migration, '.php');
        if (isset($applied[$version])) {
            continue;
        }
        $closure = require $migration;
        if (!is_callable($closure)) {
            throw new RuntimeException('Migration ' . $version . ' does not return a callable.');
        }

        $db->beginTransaction();
        try {
            $closure($db);
            // MySQL DDL may implicitly end the transaction. Re-open a short
            // transaction for the migration-history write if necessary.
            if (!$db->inTransaction()) {
                $db->beginTransaction();
            }
            $statement = $db->prepare('INSERT INTO schema_migrations(version) VALUES(:version)');
            $statement->execute(['version' => $version]);
            $db->commit();
            echo 'Applied ' . $version . PHP_EOL;
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }
    }
} catch (Throwable $exception) {
    fwrite(STDERR, 'Migration failed: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
