<?php
$pageTitle = $course['code'] . ' · ' . $course['name'];
$pageDescription = 'Enter or update grades from 0 to 100.';
$pageAction = '<a class="button secondary" href="/courses">' . ui_icon('arrow') . 'Back to courses</a>';
require __DIR__ . '/../components/page_header.php';
?>
<section class="panel table-panel">
    <div class="panel-heading"><div><h2>Grade entry</h2><p>Scores are converted using the configured grading rules</p></div></div>
    <div class="table-wrap">
        <table class="premium-table" data-sortable>
            <thead><tr><th data-sort>Student ID</th><th data-sort>Name</th><th>Score</th><th data-sort>Letter</th><th data-sort>Points</th></tr></thead>
            <tbody>
            <?php foreach ($grades as $grade): ?>
                <tr>
                    <td><span class="mono"><?= htmlspecialchars($grade['student_id']) ?></span></td>
                    <td><div class="person-cell"><?= ui_avatar($grade['name']) ?><span><strong><?= htmlspecialchars($grade['name']) ?></strong><small>Enrolled student</small></span></div></td>
                    <td><form method="post" action="/grades" class="toolbar grade-toolbar" data-loading-form><input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>"><input type="hidden" name="course_id" value="<?= (int) $course['id'] ?>"><input type="hidden" name="enrollment_id" value="<?= (int) $grade['enrollment_id'] ?>"><input type="number" name="score" min="0" max="100" step="0.01" value="<?= htmlspecialchars($grade['score'] ?? '') ?>" required><button class="button primary small" type="submit">Save</button></form></td>
                    <td><span class="status"><?= htmlspecialchars($grade['letter_grade'] ?? 'Pending') ?></span></td>
                    <td><?= htmlspecialchars($grade['grade_points'] ?? '—') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php if ($grades === []): ?><div class="empty-state"><span><?= ui_icon('grades') ?></span><strong>No approved students</strong><p>Approved course enrollments will appear here.</p></div><?php endif; ?>
    </div>
</section>
