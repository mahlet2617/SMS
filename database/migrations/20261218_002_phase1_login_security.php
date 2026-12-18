<?php

declare(strict_types=1);

return static function (PDO $db): void {
    $db->exec(
        'CREATE TABLE IF NOT EXISTS login_history (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id INT UNSIGNED NULL,
            email VARCHAR(190) NOT NULL,
            succeeded TINYINT(1) NOT NULL,
            ip_address VARCHAR(45) NULL,
            user_agent VARCHAR(255) NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
            INDEX idx_login_history_email_time (email, created_at),
            INDEX idx_login_history_user_time (user_id, created_at)
        ) ENGINE=InnoDB'
    );
    $db->exec(
        'CREATE TABLE IF NOT EXISTS login_attempts (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            identifier VARCHAR(190) NOT NULL,
            ip_address VARCHAR(45) NULL,
            attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_login_attempt_identifier_time (identifier, attempted_at),
            INDEX idx_login_attempt_ip_time (ip_address, attempted_at)
        ) ENGINE=InnoDB'
    );
};
