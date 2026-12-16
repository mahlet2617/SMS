<?php
$pageTitle = 'Instructor Dashboard';
$pageDescription = 'Manage assigned course performance and academic records.';
require __DIR__ . '/../components/page_header.php';
$cards = [
    ['label' => 'Assigned Courses', 'value' => $stats['courses'], 'icon' => 'book', 'tone' => 'blue', 'description' => 'Courses in your teaching portfolio'],
    ['label' => 'Enrolled Students', 'value' => $stats['students'], 'icon' => 'users', 'tone' => 'cyan', 'description' => 'Students across assigned courses'],
    ['label' => 'Pending Grades', 'value' => $stats['pending_grades'], 'icon' => 'grades', 'tone' => 'amber', 'description' => 'Entries awaiting completion'],
];
?>
<div class="stat-grid stat-grid-three">
    <?php foreach ($cards as $stat): ?><?php require __DIR__ . '/../components/stat_card.php'; ?><?php endforeach; ?>
</div>
<section class="panel table-panel">
    <div class="panel-heading"><div><h2>Course performance</h2><p>Enrollment totals for your assigned courses</p></div><a class="text-link" href="/courses">View courses <?= ui_icon('arrow') ?></a></div>
    <div class="table-wrap"><table class="premium-table" data-sortable><thead><tr><th data-sort>Code</th><th data-sort>Course</th><th data-sort>Students</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($stats['course_stats'] as $row): ?><tr><td><span class="mono"><?= htmlspecialchars($row['code']) ?></span></td><td><strong><?= htmlspecialchars($row['name']) ?></strong></td><td><?= (int) $row['students'] ?></td><td><a class="button small" href="/grades?course_id=<?= (int) $row['id'] ?>"><?= ui_icon('grades') ?>Grades</a><a class="button small" href="/attendance?course_id=<?= (int) $row['id'] ?>"><?= ui_icon('attendance') ?>Attendance</a></td></tr><?php endforeach; ?>
    </tbody></table>
    <?php if ($stats['course_stats'] === []): ?><div class="empty-state"><span><?= ui_icon('book') ?></span><strong>No assigned courses</strong><p>Courses assigned to you will appear here.</p></div><?php endif; ?>
    </div>
</section>
