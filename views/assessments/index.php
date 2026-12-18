<?php

$pageTitle = 'Assessments';
$pageDescription = 'Configure assessments and enter student scores.';
require __DIR__ . '/../components/page_header.php';
?>

<section class="panel" style="padding:20px">
    <form method="get" action="/assessments" class="toolbar">
        <label class="sr-only" for="assessment-course">Course</label>
        <select id="assessment-course" name="course_id" required>
            <option value="">Select course</option>
            <?php foreach ($courses as $course): ?>
                <option value="<?= (int)$course['id'] ?>" <?= (int)$course['id'] === $courseId ? 'selected' : '' ?>><?= htmlspecialchars($course['code'].' '.$course['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="button primary" type="submit">Open course</button>
    </form>
</section>

<?php if ($courseId): ?>
<section class="dashboard-grid">
    <div class="panel">
        <div class="panel-heading"><div><h2>Assessment definitions</h2><p>Weights for the selected course</p></div></div>
        <div class="table-wrap"><table class="premium-table"><thead><tr><th>Name</th><th>Type</th><th>Weight</th><th>Max score</th></tr></thead><tbody>
        <?php foreach ($assessments as $assessment): ?>
            <tr><td><?= htmlspecialchars($assessment['name']) ?></td><td><?= htmlspecialchars($assessment['assessment_type']) ?></td><td><?= number_format((float)$assessment['weight'],2) ?>%</td><td><?= number_format((float)$assessment['max_score'],2) ?></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
        <form method="post" action="/assessments" class="form-grid">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
            <input type="hidden" name="course_id" value="<?= (int)$courseId ?>">
            <label><span>Name *</span><input name="name" required></label>
            <label><span>Type</span><select name="assessment_type"><option>assignment</option><option>quiz</option><option>midterm</option><option>final</option></select></label>
            <label><span>Weight % *</span><input name="weight" type="number" min="0" max="100" step="0.01" required></label>
            <label><span>Max score *</span><input name="max_score" type="number" min="0.01" step="0.01" value="100" required></label>
            <div class="form-actions full"><button class="button primary" type="submit">Create assessment</button></div>
        </form>
    </div>

    <div class="panel">
        <div class="panel-heading"><div><h2>Enter scores</h2><p>Authorized assigned-course users only</p></div></div>
        <?php if ($assessments === []): ?>
            <div class="empty-state"><strong>No assessments</strong><p>Create an assessment first.</p></div>
        <?php else: ?>
            <?php foreach ($students as $student): ?>
                <?php foreach ($assessments as $assessment): ?>
                    <form method="post" action="/assessments/score" class="toolbar">
                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
                        <input type="hidden" name="course_id" value="<?= (int)$courseId ?>">
                        <input type="hidden" name="assessment_id" value="<?= (int)$assessment['id'] ?>">
                        <input type="hidden" name="enrollment_id" value="<?= (int)$student['enrollment_id'] ?>">
                        <strong><?= htmlspecialchars($student['name']) ?></strong>
                        <span><?= htmlspecialchars($assessment['name']) ?></span>
                        <input name="score" type="number" min="0" max="<?= (float)$assessment['max_score'] ?>" step="0.01" aria-label="Score">
                        <button class="button small" type="submit">Save</button>
                    </form>
                <?php endforeach; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php if ($courseId): ?>
<form method="post" action="/assessments/publish" class="page-actions">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
    <input type="hidden" name="course_id" value="<?= (int)$courseId ?>">
    <button class="button primary" type="submit">Calculate and publish final grades</button>
</form>
<?php endif; ?>
