<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use App\Core\Database;
use App\Models\AcademicFoundation;

$config = require __DIR__ . '/../app/Config/config.php';
$dbName = (string) ($config['db']['name'] ?? '');
if (!str_contains(strtolower($dbName), 'test') && !str_contains(strtolower($dbName), 'isolated')) {
    fwrite(STDERR, "Refusing to run: DB_NAME must contain test or isolated.\n");
    exit(2);
}
$db = Database::connection($config['db']);
$model = new AcademicFoundation($db);

$department = (int) $db->query("SELECT id FROM departments LIMIT 1")->fetchColumn();
$semester = (int) $db->query("SELECT id FROM semesters LIMIT 1")->fetchColumn();
if (!$department || !$semester) {
    throw new RuntimeException('Isolated database lacks baseline department and semester.');
}

$db->beginTransaction();
$db->exec("DELETE FROM courses WHERE code LIKE 'AFTEST-%'");
$insert = $db->prepare(
    'INSERT INTO courses(department_id,semester_id,code,name,credit_hours,capacity,description,status)
     VALUES(:department,:semester,:code,:name,3,40,NULL,1)'
);
$insert->execute(['department' => $department, 'semester' => $semester, 'code' => 'AFTEST-A', 'name' => 'Foundation A']);
$a = (int) $db->lastInsertId();
$insert->execute(['department' => $department, 'semester' => $semester, 'code' => 'AFTEST-B', 'name' => 'Foundation B']);
$b = (int) $db->lastInsertId();

$model->addPrerequisiteSafe($a, $b);
$rows = $db->query("SELECT COUNT(*) FROM course_prerequisites WHERE course_id={$a} AND prerequisite_course_id={$b}")->fetchColumn();
if ((int) $rows !== 1) {
    throw new RuntimeException('Prerequisite was not created.');
}
$model->removePrerequisite($a, $b);

$failedCycle = false;
try {
    $model->addPrerequisiteSafe($a, $b);
    $model->addPrerequisiteSafe($b, $a);
} catch (Throwable) {
    $failedCycle = true;
}
if (!$failedCycle) {
    throw new RuntimeException('Circular prerequisite was accepted.');
}

$roomId = $model->createClassroom(['name' => 'AFTEST-ROOM', 'building' => 'Test', 'capacity' => 30]);
$sectionInsert = $db->prepare(
    'INSERT INTO course_sections(course_id,code,semester_id,capacity,status)
     VALUES(:course,:code,:semester,40,1)'
);
$sectionInsert->execute(['course' => $a, 'code' => 'AFTEST', 'semester' => $semester]);
$sectionId = (int) $db->lastInsertId();
$model->createSchedule([
    'section_id' => $sectionId,
    'classroom_id' => $roomId,
    'day_of_week' => 1,
    'start_time' => '09:00',
    'end_time' => '10:00',
]);
$conflict = false;
try {
    $model->createSchedule([
        'section_id' => $sectionId,
        'classroom_id' => $roomId,
        'day_of_week' => 1,
        'start_time' => '09:30',
        'end_time' => '10:30',
    ]);
} catch (Throwable) {
    $conflict = true;
}
if (!$conflict) {
    throw new RuntimeException('Schedule conflict was accepted.');
}

$db->rollBack();
echo "Academic foundation tests passed.\n";
