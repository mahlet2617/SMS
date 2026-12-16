<?php
$pageTitle = 'Official Academic Transcript';
$pageDescription = 'Printable record for ' . $student['name'] . '.';
$pageAction = '<button class="button primary no-print" type="button" onclick="window.print()">' . ui_icon('reports') . 'Print / Save PDF</button>';
require __DIR__ . '/../components/page_header.php';
?>
<section class="panel transcript">
    <header><div><span class="transcript-brand">U</span><div><strong>Univa University Suite</strong><p>Official academic transcript</p></div></div><div class="transcript-seal">U</div></header>
    <dl><div><dt>Student</dt><dd><?= htmlspecialchars($student['name']) ?></dd></div><div><dt>Student ID</dt><dd><?= htmlspecialchars($student['student_id']) ?></dd></div><div><dt>Department</dt><dd><?= htmlspecialchars($student['department_name']) ?></dd></div><div><dt>Study Year</dt><dd><?= (int) $student['study_year'] ?></dd></div><div><dt>Attendance</dt><dd><?= number_format((float) $attendance,1) ?>%</dd></div></dl>
    <div class="table-wrap"><table class="premium-table"><thead><tr><th>Academic year</th><th>Semester</th><th>Course</th><th>Credits</th><th>Score</th><th>Letter</th><th>Points</th></tr></thead><tbody>
    <?php $credits=0;$weighted=0; foreach ($grades as $grade): ?><?php $credits += (int) $grade['credit_hours']; $weighted += (float) $grade['grade_points']*(int) $grade['credit_hours']; ?><tr><td><?= htmlspecialchars($grade['academic_year_name']) ?></td><td><?= htmlspecialchars($grade['semester_name']) ?></td><td><?= htmlspecialchars($grade['code'] . ' · ' . $grade['name']) ?></td><td><?= (int) $grade['credit_hours'] ?></td><td><?= htmlspecialchars($grade['score'] ?? 'Pending') ?></td><td><?= htmlspecialchars($grade['letter_grade'] ?? '—') ?></td><td><?= htmlspecialchars($grade['grade_points'] ?? '—') ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
    <?php if ($grades === []): ?><div class="empty-state"><span><?= ui_icon('reports') ?></span><strong>No academic records</strong><p>Approved course grades will appear here.</p></div><?php endif; ?>
    <div class="summary"><strong>Academic summary</strong><span>Total credit hours: <b><?= $credits ?></b></span><span>GPA: <b><?= $credits > 0 ? number_format($weighted/$credits,2) : '0.00' ?></b></span></div>
</section>
