<?php

$pageTitle = 'Academic results';
$pageDescription = 'Calculate GPA, CGPA, standing, and graduation eligibility.';
require __DIR__ . '/../components/page_header.php';
?>

<section class="panel" style="padding:20px">
    <form method="get" action="/academic-results" class="toolbar">
        <select name="student_id" required>
            <option value="">Select student</option>
            <?php foreach ($students as $student): ?>
                <option value="<?= (int)$student['id'] ?>" <?= (int)$student['id'] === $studentId ? 'selected' : '' ?>><?= htmlspecialchars($student['student_id'].' · '.$student['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="button primary" type="submit">View results</button>
    </form>
</section>

<?php if ($studentId > 0): ?>
<section class="stat-grid stat-grid-three">
    <div class="stat-card"><strong><?= number_format((float)($calculation['cgpa'] ?? 0),2) ?></strong><span>CGPA</span></div>
    <div class="stat-card"><strong><?= number_format((float)($calculation['completed_credits'] ?? 0),1) ?> / <?= number_format((float)($calculation['required_credits'] ?? 0),1) ?></strong><span>Credits</span></div>
    <div class="stat-card"><strong><?= ($calculation['eligible'] ?? false) ? 'Eligible' : 'Not eligible' ?></strong><span>Graduation</span></div>
</section>

<section class="panel table-panel">
    <div class="panel-heading"><div><h2>Published academic results</h2><p>Calculated from graded enrollments</p></div></div>
    <div class="table-wrap"><table class="premium-table"><thead><tr><th>Semester</th><th>Semester GPA</th><th>Cumulative GPA</th><th>Standing</th></tr></thead><tbody>
    <?php foreach ($results as $row): ?>
        <tr><td><?= htmlspecialchars($row['semester_name']) ?></td><td><?= number_format((float)$row['semester_gpa'],2) ?></td><td><?= number_format((float)$row['cumulative_gpa'],2) ?></td><td><?= htmlspecialchars($row['academic_standing']) ?></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
    <?php if ($results === []): ?><div class="empty-state"><strong>No published results</strong><p>Calculate results after grades are entered.</p></div><?php endif; ?>
</section>

<form method="post" action="/academic-results/calculate" class="page-actions">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
    <input type="hidden" name="student_id" value="<?= (int)$studentId ?>">
    <button class="button primary" type="submit">Calculate and publish</button>
</form>
<?php endif; ?>
