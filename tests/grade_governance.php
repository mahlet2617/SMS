<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Core\Database;
use App\Models\GradeWorkflow;

$config = require __DIR__ . '/../app/Config/config.php';
$dbName = (string) ($config['db']['name'] ?? '');
if (!str_contains(strtolower($dbName), 'test') && !str_contains(strtolower($dbName), 'isolated')) {
    fwrite(STDERR, "Refusing to run: DB_NAME must contain test or isolated.\n");
    exit(2);
}
$db = Database::connection($config['db']);
$required = $db->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name IN ('grade_history','grade_correction_requests','account_status_history')")->fetchColumn();
if ((int) $required !== 3) {
    throw new RuntimeException('Grade/account governance tables are missing.');
}

$department = (int) $db->query('SELECT id FROM departments LIMIT 1')->fetchColumn();
$semester = (int) $db->query('SELECT id FROM semesters LIMIT 1')->fetchColumn();
$studentRole = (int) $db->query("SELECT id FROM roles WHERE name='student'")->fetchColumn();
$reviewer = (int) $db->query('SELECT id FROM users LIMIT 1')->fetchColumn();
$suffix = bin2hex(random_bytes(4));
$db->beginTransaction();
$db->prepare('INSERT INTO users(role_id,name,email,password_hash,status) VALUES(:role,:name,:email,:hash,1)')
    ->execute(['role' => $studentRole, 'name' => 'Governance Student', 'email' => 'governance-'.$suffix.'@sms.local', 'hash' => password_hash('TestPassword123', PASSWORD_DEFAULT)]);
$userId = (int) $db->lastInsertId();
$db->prepare('INSERT INTO students(user_id,department_id,student_id,study_year,registration_date,status) VALUES(:user,:department,:student,1,CURRENT_DATE,1)')
    ->execute(['user' => $userId, 'department' => $department, 'student' => 'GOV-'.$suffix]);
$studentId = (int) $db->lastInsertId();
$db->prepare('INSERT INTO courses(department_id,semester_id,code,name,credit_hours,capacity,status) VALUES(:department,:semester,:code,:name,3,40,1)')
    ->execute(['department' => $department, 'semester' => $semester, 'code' => 'GOV-'.$suffix, 'name' => 'Governance Course']);
$courseId = (int) $db->lastInsertId();
$db->prepare("INSERT INTO enrollments(student_id,course_id,status) VALUES(:student,:course,'approved')")
    ->execute(['student' => $studentId, 'course' => $courseId]);
$enrollmentId = (int) $db->lastInsertId();
$db->prepare('INSERT INTO grades(enrollment_id,score,letter_grade,grade_points,entered_by,approval_status)
              VALUES(:enrollment,70,"C",2,:entered,"approved")')
    ->execute(['enrollment' => $enrollmentId, 'entered' => $reviewer]);
$gradeId = (int) $db->lastInsertId();
$db->commit();

$workflow = new GradeWorkflow($db);
$requestId = $workflow->requestCorrection($gradeId, $reviewer, 85, 'Isolated correction test');
$workflow->approveCorrection($requestId, $reviewer);
$grade = $db->prepare('SELECT score,letter_grade FROM grades WHERE id=:id');
$grade->execute(['id' => $gradeId]);
$updated = $grade->fetch();
$historyCount = (int) $db->query('SELECT COUNT(*) FROM grade_history WHERE grade_id=' . $gradeId)->fetchColumn();
if ((float) $updated['score'] !== 85.0 || (int) $historyCount !== 1) {
    throw new RuntimeException('Correction approval or history preservation failed.');
}

$db->exec('DELETE FROM grade_correction_requests WHERE grade_id=' . $gradeId);
$db->exec('DELETE FROM grade_history WHERE grade_id=' . $gradeId);
$db->exec('DELETE FROM grades WHERE id=' . $gradeId);
$db->exec('DELETE FROM enrollments WHERE id=' . $enrollmentId);
$db->exec('DELETE FROM courses WHERE id=' . $courseId);
$db->exec('DELETE FROM students WHERE id=' . $studentId);
$db->exec('DELETE FROM users WHERE id=' . $userId);
echo "Grade governance test passed.\n";
