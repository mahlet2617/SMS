<?php

declare(strict_types=1);

return static function (PDO $db): void {
    $db->exec(
        'CREATE TABLE IF NOT EXISTS account_status_history (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id INT UNSIGNED NOT NULL,
            changed_by INT UNSIGNED NULL,
            old_status TINYINT(1) NOT NULL,
            new_status TINYINT(1) NOT NULL,
            reason VARCHAR(255) NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id),
            FOREIGN KEY (changed_by) REFERENCES users(id) ON DELETE SET NULL,
            INDEX idx_account_status_history_user (user_id,created_at)
        ) ENGINE=InnoDB'
    );

    $columns = $db->query(
        "SELECT COUNT(*) FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='users'
         AND COLUMN_NAME='suspended_reason'"
    )->fetchColumn();
    if ((int) $columns === 0) {
        $db->exec('ALTER TABLE users ADD COLUMN suspended_reason VARCHAR(255) NULL AFTER status');
    }

    $columns = $db->query(
        "SELECT COUNT(*) FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='grades'
         AND COLUMN_NAME='approval_status'"
    )->fetchColumn();
    if ((int) $columns === 0) {
        $db->exec(
            "ALTER TABLE grades
             ADD COLUMN approval_status ENUM('draft','pending','approved','rejected') NOT NULL DEFAULT 'draft',
             ADD COLUMN published_at DATETIME NULL,
             ADD COLUMN approved_by INT UNSIGNED NULL,
             ADD INDEX idx_grades_approval_status (approval_status),
             ADD FOREIGN KEY (approved_by) REFERENCES users(id)"
        );
    }

    $db->exec(
        'CREATE TABLE IF NOT EXISTS grade_history (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            grade_id BIGINT UNSIGNED NOT NULL,
            enrollment_id BIGINT UNSIGNED NOT NULL,
            old_score DECIMAL(5,2) NULL,
            old_letter_grade VARCHAR(3) NULL,
            old_grade_points DECIMAL(3,2) NULL,
            new_score DECIMAL(5,2) NOT NULL,
            new_letter_grade VARCHAR(3) NOT NULL,
            new_grade_points DECIMAL(3,2) NOT NULL,
            changed_by INT UNSIGNED NOT NULL,
            reason VARCHAR(255) NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (grade_id) REFERENCES grades(id) ON DELETE CASCADE,
            FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE,
            FOREIGN KEY (changed_by) REFERENCES users(id),
            INDEX idx_grade_history_enrollment (enrollment_id,created_at)
        ) ENGINE=InnoDB'
    );

    $db->exec(
        'CREATE TABLE IF NOT EXISTS grade_correction_requests (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            grade_id BIGINT UNSIGNED NOT NULL,
            requested_by INT UNSIGNED NOT NULL,
            requested_score DECIMAL(5,2) NOT NULL,
            reason VARCHAR(255) NOT NULL,
            status VARCHAR(16) NOT NULL DEFAULT "pending",
            reviewed_by INT UNSIGNED NULL,
            reviewed_at DATETIME NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (grade_id) REFERENCES grades(id) ON DELETE CASCADE,
            FOREIGN KEY (requested_by) REFERENCES users(id),
            FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
            INDEX idx_grade_correction_status (status,created_at)
        ) ENGINE=InnoDB'
    );
};
