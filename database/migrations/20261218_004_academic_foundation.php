<?php

declare(strict_types=1);

return static function (PDO $db): void {
    $db->exec(
        'CREATE TABLE IF NOT EXISTS faculties (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            code VARCHAR(20) NOT NULL,
            dean_user_id INT UNSIGNED NULL,
            status TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_faculty_code (code),
            FOREIGN KEY (dean_user_id) REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB'
    );

    $db->exec(
        'CREATE TABLE IF NOT EXISTS programs (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            faculty_id INT UNSIGNED NULL,
            department_id INT UNSIGNED NULL,
            name VARCHAR(160) NOT NULL,
            code VARCHAR(32) NOT NULL,
            degree_level VARCHAR(32) NOT NULL DEFAULT \'bachelor\',
            duration_years TINYINT UNSIGNED NOT NULL DEFAULT 4,
            status TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_program_code (code),
            FOREIGN KEY (faculty_id) REFERENCES faculties(id) ON DELETE SET NULL,
            FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
        ) ENGINE=InnoDB'
    );

    $db->exec(
        'CREATE TABLE IF NOT EXISTS course_prerequisites (
            course_id INT UNSIGNED NOT NULL,
            prerequisite_course_id INT UNSIGNED NOT NULL,
            PRIMARY KEY (course_id, prerequisite_course_id),
            FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
            FOREIGN KEY (prerequisite_course_id) REFERENCES courses(id) ON DELETE CASCADE,
            CONSTRAINT chk_prerequisite_not_self CHECK (course_id <> prerequisite_course_id)
        ) ENGINE=InnoDB'
    );

    $db->exec(
        'CREATE TABLE IF NOT EXISTS course_sections (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            course_id INT UNSIGNED NOT NULL,
            code VARCHAR(32) NOT NULL,
            semester_id INT UNSIGNED NOT NULL,
            capacity INT UNSIGNED NOT NULL DEFAULT 40,
            status TINYINT(1) NOT NULL DEFAULT 1,
            UNIQUE KEY uq_course_section (course_id, code, semester_id),
            FOREIGN KEY (course_id) REFERENCES courses(id),
            FOREIGN KEY (semester_id) REFERENCES semesters(id),
            CONSTRAINT chk_section_capacity CHECK (capacity > 0)
        ) ENGINE=InnoDB'
    );

    $db->exec(
        'CREATE TABLE IF NOT EXISTS section_instructors (
            section_id INT UNSIGNED NOT NULL,
            instructor_id INT UNSIGNED NOT NULL,
            assigned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (section_id, instructor_id),
            FOREIGN KEY (section_id) REFERENCES course_sections(id) ON DELETE CASCADE,
            FOREIGN KEY (instructor_id) REFERENCES instructors(id) ON DELETE CASCADE
        ) ENGINE=InnoDB'
    );

    $db->exec(
        'CREATE TABLE IF NOT EXISTS classrooms (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(64) NOT NULL,
            building VARCHAR(64) NULL,
            capacity INT UNSIGNED NOT NULL DEFAULT 30,
            status TINYINT(1) NOT NULL DEFAULT 1,
            UNIQUE KEY uq_classroom_name (name),
            CONSTRAINT chk_classroom_capacity CHECK (capacity > 0)
        ) ENGINE=InnoDB'
    );

    $db->exec(
        'CREATE TABLE IF NOT EXISTS section_schedules (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            section_id INT UNSIGNED NOT NULL,
            classroom_id INT UNSIGNED NULL,
            day_of_week TINYINT UNSIGNED NOT NULL,
            start_time TIME NOT NULL,
            end_time TIME NOT NULL,
            FOREIGN KEY (section_id) REFERENCES course_sections(id) ON DELETE CASCADE,
            FOREIGN KEY (classroom_id) REFERENCES classrooms(id) ON DELETE SET NULL,
            CONSTRAINT chk_schedule_day CHECK (day_of_week BETWEEN 1 AND 7),
            CONSTRAINT chk_schedule_time CHECK (end_time > start_time)
        ) ENGINE=InnoDB'
    );
};
