<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Core\Database;
use App\Models\Assessment;

$config = require __DIR__ . '/../app/Config/config.php';
$dbName = (string) ($config['db']['name'] ?? '');
if (!str_contains(strtolower($dbName), 'test') && !str_contains(strtolower($dbName), 'isolated')) {
    fwrite(STDERR, "Refusing to run: DB_NAME must contain test or isolated.\n");
    exit(2);
}
$db = Database::connection($config['db']);
$model = new Assessment($db);

$department = (int) $db->query("SELECT id FROM departments LIMIT 1")->fetchColumn();
$semester = (int) $db->query("SELECT id FROM semesters LIMIT 1")->fetchColumn();
$studentRole = (int) $db->query("SELECT id FROM roles WHERE name='student'")->fetchColumn();
$admin = (int) $db->query("SELECT id FROM users LIMIT 1")->fetchColumn();
if (!$department || !$semester || !$studentRole || !$admin) {
    throw new RuntimeException('Isolated database lacks required baseline records.');
}

$suffix = bin2hex(random_bytes(4));
$email = 'assessment-' . $suffix . '@sms.local';
$studentIdCode = 'ASSESS-' . strtoupper($suffix);

$db->beginTransaction();
$db->prepare('INSERT INTO users(role_id,name,email,password_hash,status) VALUES(:role,:name,:email,:hash,1)')
    ->execute(['role' => $studentRole, 'name' => 'Assessment Student', 'email' => $email, 'hash' => password_hash('TestPassword123', PASSWORD_DEFAULT)]);
$userId = (int) $db->lastInsertId();
$db->prepare('INSERT INTO students(user_id,department_id,student_id,study_year,registration_date,status)
              VALUES(:user,:department,:student,1,CURRENT_DATE,1)')
    ->execute(['user' => $userId, 'department' => $department, 'student' => $studentIdCode]);
$studentId = (int) $db->lastInsertId();
$db->prepare('INSERT INTO courses(department_id,semester_id,code,name,credit_hours,capacity,status)
              VALUES(:department,:semester,:code,:name,3,40,1)')
    ->execute(['department' => $department, 'semester' => $semester, 'code' => 'ASSESS-' . strtoupper($suffix), 'name' => 'Assessment Test']);
$courseId = (int) $db->lastInsertId();
$db->prepare("INSERT INTO enrollments(student_id,course_id,status) VALUES(:student,:course,'approved')")
    ->execute(['student' => $studentId, 'course' => $courseId]);
$enrollmentId = (int) $db->lastInsertId();
$db->commit();

try {
    $a1 = $model->create(['course_id' => $courseId, 'name' => 'Midterm', 'assessment_type' => 'midterm', 'weight' => 40, 'max_score' => 100]);
    $a2 = $model->create(['course_id' => $courseId, 'name' => 'Final', 'assessment_type' => 'final', 'weight' => 60, 'max_score' => 100]);
    $model->saveScore($a1, $enrollmentId, 80, $admin);
    $model->saveScore($a2, $enrollmentId, 90, $admin);
    $published = $model->publishFinalGrades($courseId, $admin);
    if ($published !== 1) {
        throw new RuntimeException('Expected one published grade.');
    }
    $grade = $db->prepare('SELECT score FROM grades WHERE enrollment_id=:enrollment');
    $grade->execute(['enrollment' => $enrollmentId]);
    $score = (float) $grade->fetchColumn();
    if (abs($score - 86) > 0.01) {
        throw new RuntimeException('Weighted final score expected 86, got ' . $score);
    }
    echo "Assessment publication test passed.\n";
} finally {
    $db->exec('DELETE FROM grades WHERE enrollment_id=' . (int) $enrollmentId);
    $db->exec('DELETE FROM enrollments WHERE id=' . (int) $enrollmentId);
    $db->exec('DELETE FROM courses WHERE id=' . (int) $courseId);
    $db->exec('DELETE FROM students WHERE id=' . (int) $studentId);
    $db->exec('DELETE FROM users WHERE id=' . (int) $userId);
}
