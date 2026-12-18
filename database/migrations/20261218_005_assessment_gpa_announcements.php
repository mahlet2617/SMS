<?php

declare(strict_types=1);

return static function (PDO $db): void {
    $db->exec(
        'CREATE TABLE IF NOT EXISTS assessments (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            course_id INT UNSIGNED NOT NULL,
            name VARCHAR(120) NOT NULL,
            assessment_type VARCHAR(32) NOT NULL,
            weight DECIMAL(5,2) NOT NULL,
            max_score DECIMAL(7,2) NOT NULL DEFAULT 100,
            status TINYINT(1) NOT NULL DEFAULT 1,
            FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
            CONSTRAINT chk_assessment_weight CHECK (weight >= 0 AND weight <= 100),
            CONSTRAINT chk_assessment_max_score CHECK (max_score > 0)
        ) ENGINE=InnoDB'
    );

    $db->exec(
        'CREATE TABLE IF NOT EXISTS assessment_grades (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            assessment_id BIGINT UNSIGNED NOT NULL,
            enrollment_id BIGINT UNSIGNED NOT NULL,
            score DECIMAL(7,2) NOT NULL,
            entered_by INT UNSIGNED NOT NULL,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uq_assessment_enrollment (assessment_id, enrollment_id),
            FOREIGN KEY (assessment_id) REFERENCES assessments(id) ON DELETE CASCADE,
            FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE,
            FOREIGN KEY (entered_by) REFERENCES users(id),
            CONSTRAINT chk_assessment_grade_score CHECK (score >= 0)
        ) ENGINE=InnoDB'
    );

    $db->exec(
        'CREATE TABLE IF NOT EXISTS grade_scales (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(64) NOT NULL,
            letter VARCHAR(3) NOT NULL,
            min_score DECIMAL(5,2) NOT NULL,
            max_score DECIMAL(5,2) NOT NULL,
            grade_points DECIMAL(4,2) NOT NULL,
            status TINYINT(1) NOT NULL DEFAULT 1,
            UNIQUE KEY uq_grade_scale_letter (name, letter),
            CONSTRAINT chk_grade_scale_score CHECK (min_score >= 0 AND max_score <= 100 AND max_score >= min_score)
        ) ENGINE=InnoDB'
    );

    $db->exec(
        'CREATE TABLE IF NOT EXISTS academic_results (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            student_id INT UNSIGNED NOT NULL,
            semester_id INT UNSIGNED NOT NULL,
            semester_gpa DECIMAL(4,2) NOT NULL,
            cumulative_gpa DECIMAL(4,2) NOT NULL,
            academic_standing VARCHAR(32) NOT NULL,
            calculated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_academic_result (student_id, semester_id),
            FOREIGN KEY (student_id) REFERENCES students(id),
            FOREIGN KEY (semester_id) REFERENCES semesters(id)
        ) ENGINE=InnoDB'
    );

    $db->exec(
        'CREATE TABLE IF NOT EXISTS announcements (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            author_user_id INT UNSIGNED NOT NULL,
            title VARCHAR(160) NOT NULL,
            body TEXT NOT NULL,
            audience VARCHAR(32) NOT NULL DEFAULT \'all\',
            course_id INT UNSIGNED NULL,
            published_at DATETIME NULL,
            expires_at DATETIME NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (author_user_id) REFERENCES users(id),
            FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
            INDEX idx_announcements_published (published_at, expires_at)
        ) ENGINE=InnoDB'
    );
};
