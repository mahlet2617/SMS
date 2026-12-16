<?php
$pageTitle = $course['code'] . ' · ' . $course['name'];
$pageDescription = 'Record attendance for a course session.';
$pageAction = '<a class="button secondary" href="/courses">' . ui_icon('arrow') . 'Back to courses</a>';
require __DIR__ . '/../components/page_header.php';
?>
<section class="panel table-panel">
    <div class="panel-heading"><div><h2>Attendance roster</h2><p>Record present, absent, late, or excused status</p></div></div>
    <div class="table-wrap">
        <table class="premium-table" data-sortable>
            <thead><tr><th data-sort>Student ID</th><th data-sort>Name</th><th>Record attendance</th></tr></thead>
            <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><span class="mono"><?= htmlspecialchars($student['student_id']) ?></span></td>
                    <td><div class="person-cell"><?= ui_avatar($student['name']) ?><span><strong><?= htmlspecialchars($student['name']) ?></strong><small>Enrolled student</small></span></div></td>
                    <td><form method="post" action="/attendance" class="toolbar attendance-toolbar" data-loading-form><input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>"><input type="hidden" name="course_id" value="<?= (int) $course['id'] ?>"><input type="hidden" name="student_id" value="<?= (int) $student['student_pk'] ?>"><input type="date" name="session_date" value="<?= date('Y-m-d') ?>" required><select name="status"><option value="present">Present</option><option value="absent">Absent</option><option value="late">Late</option><option value="excused">Excused</option></select><button class="button primary small" type="submit">Record</button></form></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php if ($students === []): ?><div class="empty-state"><span><?= ui_icon('attendance') ?></span><strong>No approved students</strong><p>Approved course enrollments will appear here.</p></div><?php endif; ?>
    </div>
</section>
