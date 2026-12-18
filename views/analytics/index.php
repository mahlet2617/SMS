<?php
$pageTitle = 'Advanced analytics';
$pageDescription = 'Department, enrollment, and attendance reports for authorized users.';
require __DIR__ . '/../components/page_header.php';
?>
<section class="dashboard-grid">
    <div class="panel"><div class="panel-heading"><div><h2>Department analytics</h2></div></div>
        <div class="table-wrap"><table class="premium-table"><thead><tr><th>Department</th><th>Students</th><th>Enrollments</th></tr></thead><tbody>
        <?php foreach ($departments as $row): ?><tr><td><?= htmlspecialchars($row['name']) ?></td><td><?= (int)$row['students'] ?></td><td><?= (int)$row['enrollments'] ?></td></tr><?php endforeach; ?>
        </tbody></table></div>
    </div>
    <div class="panel"><div class="panel-heading"><div><h2>Attendance</h2></div></div>
        <div class="stat-grid stat-grid-three">
            <div class="stat-card"><strong><?= (int)($attendance['present'] ?? 0) ?></strong><span>Present</span></div>
            <div class="stat-card"><strong><?= (int)($attendance['absent'] ?? 0) ?></strong><span>Absent</span></div>
            <div class="stat-card"><strong><?= (int)($attendance['late'] ?? 0) ?></strong><span>Late</span></div>
        </div>
    </div>
</section>
