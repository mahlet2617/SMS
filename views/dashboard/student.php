<?php
$pageTitle = 'Student Dashboard';
$pageDescription = 'Your current academic overview and progress.';
require __DIR__ . '/../components/page_header.php';
$cards = [
    ['label' => 'Registered Courses', 'value' => $stats['courses'], 'icon' => 'book', 'tone' => 'blue', 'description' => 'Approved course registrations'],
    ['label' => 'Current GPA', 'value' => number_format((float) $stats['gpa'],2), 'icon' => 'grades', 'tone' => 'cyan', 'description' => 'Credit-weighted academic average'],
    ['label' => 'Attendance', 'value' => number_format((float) $stats['attendance'],1) . '%', 'icon' => 'attendance', 'tone' => 'purple', 'description' => 'Present, late, and excused sessions'],
    ['label' => 'Current Semester', 'value' => $stats['current_semester'], 'icon' => 'calendar', 'tone' => 'amber', 'description' => 'Most recent academic period'],
];
?>
<div class="stat-grid student-stat-grid">
    <?php foreach ($cards as $stat): ?>
        <article class="stat-card"><div class="stat-card-top"><span class="stat-icon <?= htmlspecialchars($stat['tone']) ?>"><?= ui_icon($stat['icon']) ?></span></div><div><strong><?= htmlspecialchars((string) $stat['value']) ?></strong><span><?= htmlspecialchars($stat['label']) ?></span><small><?= htmlspecialchars($stat['description']) ?></small></div></article>
    <?php endforeach; ?>
</div>
<section class="quick-actions panel">
    <div><h2>Academic shortcuts</h2><p>Continue your university workflow</p></div>
    <div>
        <a class="quick-action" href="/courses"><span><?= ui_icon('book') ?></span><b>Browse courses</b><small>Review and enroll</small></a>
        <a class="quick-action" href="/reports/transcript"><span><?= ui_icon('reports') ?></span><b>View transcript</b><small>Print academic record</small></a>
        <a class="quick-action" href="/notifications"><span><?= ui_icon('bell') ?></span><b>Notifications</b><small>View updates</small></a>
    </div>
</section>
