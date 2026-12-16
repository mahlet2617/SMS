<?php
$pageTitle = 'Attendance';
$pageDescription = 'Select a course to record student attendance.';
require __DIR__ . '/../components/page_header.php';
?>
<section class="panel table-panel">
    <div class="panel-heading"><div><h2>Choose a course</h2><p>Only courses available to your role are shown</p></div></div>
    <div class="table-wrap">
        <table class="premium-table">
            <thead><tr><th>Code</th><th>Course</th><th>Department</th><th>Semester</th><th>Students</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($courses as $course): ?>
                <tr><td><span class="mono"><?= htmlspecialchars($course['code']) ?></span></td><td><strong><?= htmlspecialchars($course['name']) ?></strong></td><td><?= htmlspecialchars($course['department_name']) ?></td><td><?= htmlspecialchars($course['semester_name']) ?></td><td><?= (int) $course['enrolled'] ?></td><td><a class="button primary small" href="/attendance?course_id=<?= (int) $course['id'] ?>">Record attendance</a></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php if ($courses === []): ?><div class="empty-state"><span><?= ui_icon('attendance') ?></span><strong>No courses available</strong><p>Courses assigned to you will appear here.</p></div><?php endif; ?>
    </div>
</section>
