<?php
$pageTitle = 'Enrollments';
$pageDescription = 'Review and manage university course registrations.';
$pageAction = '<a class="button primary" href="/courses">' . ui_icon('plus') . 'New enrollment</a>';
require __DIR__ . '/../components/page_header.php';
?>
<section class="panel table-panel">
    <div class="panel-heading"><div><h2>Enrollment records</h2><p>Current registration status across courses</p></div></div>
    <div class="table-wrap">
        <table class="premium-table" data-sortable>
            <thead><tr><th data-sort>Student</th><th data-sort>Student ID</th><th data-sort>Course</th><th data-sort>Department</th><th data-sort>Status</th><th data-sort>Enrolled</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($enrollments as $enrollment): ?>
                <tr>
                    <td><div class="person-cell"><?= ui_avatar($enrollment['name']) ?><span><strong><?= htmlspecialchars($enrollment['name']) ?></strong><small><?= htmlspecialchars($enrollment['email']) ?></small></span></div></td>
                    <td><span class="mono"><?= htmlspecialchars($enrollment['student_id']) ?></span></td>
                    <td><strong><?= htmlspecialchars($enrollment['code']) ?></strong><small><?= htmlspecialchars($enrollment['course_name']) ?></small></td>
                    <td><?= htmlspecialchars($enrollment['department_name']) ?></td>
                    <td><span class="status <?= $enrollment['status'] === 'cancelled' || $enrollment['status'] === 'rejected' ? 'inactive' : '' ?>"><?= htmlspecialchars(ucfirst($enrollment['status'])) ?></span></td>
                    <td><?= htmlspecialchars(date('M j, Y', strtotime($enrollment['enrolled_at']))) ?></td>
                    <td>
                        <?php if ($enrollment['status'] !== 'cancelled'): ?><?= ui_action_menu([['label' => 'Cancel enrollment', 'form' => '/enrollments/cancel', 'fields' => ['id' => (int) $enrollment['id']], 'confirm' => 'Cancel this enrollment?', 'tone' => 'danger']]) ?><?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php if ($enrollments === []): ?><div class="empty-state"><span><?= ui_icon('enrollment') ?></span><strong>No enrollments found</strong><p>Course registrations will appear here.</p></div><?php endif; ?>
    </div>
</section>
