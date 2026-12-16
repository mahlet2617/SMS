<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Core\Auth;
use App\Core\Database;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Grade;
use App\Models\Student;

$config = require __DIR__ . '/../app/Config/config.php';
$db = Database::connection($config['db']);
$failures = [];
$passed = 0;

$test = static function (string $name, callable $callback) use (&$failures, &$passed): void {
    try {
        $callback();
        ++$passed;
        echo "PASS  {$name}\n";
    } catch (Throwable $exception) {
        $failures[] = $name . ': ' . $exception->getMessage();
        echo "FAIL  {$name}\n";
    }
};

$expectException = static function (callable $callback, string $message): void {
    try {
        $callback();
    } catch (Throwable) {
        return;
    }
    throw new RuntimeException($message);
};

$test('invalid login is rejected', static function (): void {
    if (Auth::attempt('not-a-user@sms.local', 'wrong-password')) {
        throw new RuntimeException('Invalid credentials were accepted.');
    }
});

$test('duplicate student IDs are rejected', static function () use ($db, $expectException): void {
    $department = (int) $db->query('SELECT id FROM departments WHERE status=1 LIMIT 1')->fetchColumn();
    $student = new Student();
    $data = [
        'name' => 'Test Student',
        'student_id' => 'TEST-DUP-ID',
        'email' => 'test-dup-id@sms.local',
        'phone' => '',
        'department_id' => $department,
        'study_year' => 1,
        'password' => 'TestPassword123',
        'registration_date' => '2026-09-01',
    ];
    $student->create($data);
    $data['email'] = 'test-dup-id-other@sms.local';
    $expectException(static fn() => $student->create($data), 'Duplicate student ID was accepted.');
});

$test('duplicate email addresses are rejected', static function () use ($db, $expectException): void {
    $department = (int) $db->query('SELECT id FROM departments WHERE status=1 LIMIT 1')->fetchColumn();
    $student = new Student();
    $data = [
        'name' => 'Test Student',
        'student_id' => 'TEST-DUP-EMAIL',
        'email' => 'test-dup-email@sms.local',
        'phone' => '',
        'department_id' => $department,
        'study_year' => 1,
        'password' => 'TestPassword123',
        'registration_date' => '2026-09-01',
    ];
    $student->create($data);
    $data['student_id'] = 'TEST-DUP-EMAIL-OTHER';
    $expectException(static fn() => $student->create($data), 'Duplicate email was accepted.');
});

$test('course capacity rejects the 41st enrollment', static function () use ($db, $expectException): void {
    $department = (int) $db->query('SELECT id FROM departments WHERE status=1 LIMIT 1')->fetchColumn();
    $semester = (int) $db->query('SELECT id FROM semesters WHERE status=1 LIMIT 1')->fetchColumn();
    $course = new Course();
    $courseId = $course->create([
        'department_id' => $department,
        'semester_id' => $semester,
        'code' => 'TEST-CAPACITY',
        'name' => 'Capacity Test',
        'credit_hours' => 3,
        'capacity' => 1,
        'description' => '',
    ]);
    $student = new Student();
    $first = $student->create([
        'name' => 'Capacity Student 1',
        'student_id' => 'TEST-CAP-1',
        'email' => 'test-cap-1@sms.local',
        'phone' => '',
        'department_id' => $department,
        'study_year' => 1,
        'password' => 'TestPassword123',
        'registration_date' => '2026-09-01',
    ]);
    $second = $student->create([
        'name' => 'Capacity Student 2',
        'student_id' => 'TEST-CAP-2',
        'email' => 'test-cap-2@sms.local',
        'phone' => '',
        'department_id' => $department,
        'study_year' => 1,
        'password' => 'TestPassword123',
        'registration_date' => '2026-09-01',
    ]);
    $enrollment = new Enrollment();
    $enrollment->enroll($first, $courseId);
    $expectException(static fn() => $enrollment->enroll($second, $courseId), 'Over-capacity enrollment was accepted.');
});

$test('duplicate enrollment is rejected', static function () use ($db, $expectException): void {
    $department = (int) $db->query('SELECT id FROM departments WHERE status=1 LIMIT 1')->fetchColumn();
    $semester = (int) $db->query('SELECT id FROM semesters WHERE status=1 LIMIT 1')->fetchColumn();
    $courseId = (new Course())->create([
        'department_id' => $department,
        'semester_id' => $semester,
        'code' => 'TEST-DUP-ENROLL',
        'name' => 'Duplicate Enrollment Test',
        'credit_hours' => 3,
        'capacity' => 40,
        'description' => '',
    ]);
    $studentId = (new Student())->create([
        'name' => 'Duplicate Enrollment Student',
        'student_id' => 'TEST-DUP-ENROLL',
        'email' => 'test-dup-enroll@sms.local',
        'phone' => '',
        'department_id' => $department,
        'study_year' => 1,
        'password' => 'TestPassword123',
        'registration_date' => '2026-09-01',
    ]);
    $enrollment = new Enrollment();
    $enrollment->enroll($studentId, $courseId);
    $expectException(static fn() => $enrollment->enroll($studentId, $courseId), 'Duplicate enrollment was accepted.');
});

$test('grade bounds reject negative and over-100 scores', static function () use ($db, $expectException): void {
    $department = (int) $db->query('SELECT id FROM departments WHERE status=1 LIMIT 1')->fetchColumn();
    $semester = (int) $db->query('SELECT id FROM semesters WHERE status=1 LIMIT 1')->fetchColumn();
    $courseId = (new Course())->create([
        'department_id' => $department,
        'semester_id' => $semester,
        'code' => 'TEST-GRADE',
        'name' => 'Grade Test',
        'credit_hours' => 3,
        'capacity' => 40,
        'description' => '',
    ]);
    $studentId = (new Student())->create([
        'name' => 'Grade Student',
        'student_id' => 'TEST-GRADE',
        'email' => 'test-grade@sms.local',
        'phone' => '',
        'department_id' => $department,
        'study_year' => 1,
        'password' => 'TestPassword123',
        'registration_date' => '2026-09-01',
    ]);
    $enrollmentId = (new Enrollment())->enroll($studentId, $courseId);
    $adminId = (int) $db->query("SELECT id FROM users WHERE email='admin@sms.local'")->fetchColumn();
    $grade = new Grade();
    $expectException(static fn() => $grade->save($enrollmentId, -1, $adminId), 'Negative grade was accepted.');
    $expectException(static fn() => $grade->save($enrollmentId, 101, $adminId), 'Over-100 grade was accepted.');
});

$db->exec("DELETE g FROM grades g JOIN enrollments e ON e.id=g.enrollment_id JOIN students s ON s.id=e.student_id WHERE s.student_id LIKE 'TEST-%'");
$db->exec("DELETE e FROM enrollments e JOIN students s ON s.id=e.student_id WHERE s.student_id LIKE 'TEST-%'");
$db->exec("DELETE c FROM courses c WHERE c.code LIKE 'TEST-%'");
$db->exec("DELETE s FROM students s WHERE s.student_id LIKE 'TEST-%'");
$db->exec("DELETE u FROM users u WHERE u.email LIKE 'test-%@sms.local'");

if ($failures !== []) {
    echo "\nFailures:\n- " . implode("\n- ", $failures) . "\n";
    exit(1);
}

echo "\n{$passed} tests passed.\n";
