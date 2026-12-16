<?php
$pageTitle = $role === 'instructor' ? 'My Courses' : 'Courses';
$pageDescription = 'Search and manage course enrollment and academic operations.';
$pageAction = $role === 'admin' ? '<a class="button primary" href="/courses/create">' . ui_icon('plus') . 'Create course</a>' : '';
require __DIR__ . '/../components/page_header.php';
?>
<form method="get" action="/courses" class="toolbar panel">
    <input type="search" name="q" value="<?= htmlspecialchars($query) ?>" placeholder="Search code or course name">
    <?php if ($role !== 'instructor'): ?><select name="department"><option value="0">All departments</option><?php foreach ($departments as $d): ?><option value="<?= (int) $d['id'] ?>" <?= $department === (int) $d['id'] ? 'selected' : '' ?>><?= htmlspecialchars($d['name']) ?></option><?php endforeach; ?></select><?php endif; ?>
    <button class="button" type="submit">Search</button>
</form>
<section class="panel table-panel"><div class="panel-heading"><div><h2>Course catalog</h2><p><?= count($courses) ?> course<?= count($courses) === 1 ? '' : 's' ?> found</p></div></div><div class="table-wrap"><table class="premium-table" data-sortable><thead><tr><th data-sort>Code</th><th data-sort>Course</th><th data-sort>Department</th><th data-sort>Semester</th><th data-sort>Credits</th><th data-sort>Enrollment</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($courses as $course): ?><tr><td><?= htmlspecialchars($course['code']) ?></td><td><?= htmlspecialchars($course['name']) ?></td><td><?= htmlspecialchars($course['department_name']) ?></td><td><?= htmlspecialchars($course['semester_name']) ?></td><td><?= (int) $course['credit_hours'] ?></td><td><?= (int) $course['enrolled'] ?>/<?= (int) $course['capacity'] ?></td><td>
<?php if ($role === 'student' && (int) $course['status'] === 1): ?><form method="post" action="/enrollments" class="inline-form"><input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>"><input type="hidden" name="course_id" value="<?= (int) $course['id'] ?>"><button class="button small primary">Enroll</button></form>
<?php elseif ($role === 'instructor'): ?><a class="button small" href="/grades?course_id=<?= (int) $course['id'] ?>">Grades</a> <a class="button small" href="/attendance?course_id=<?= (int) $course['id'] ?>">Attendance</a>
<?php elseif ($role === 'admin'): ?><?= ui_action_menu([
    ['label' => 'Edit course', 'href' => '/courses/edit?id=' . (int) $course['id']],
    ['label' => 'Enter grades', 'href' => '/grades?course_id=' . (int) $course['id']],
    ['label' => 'Record attendance', 'href' => '/attendance?course_id=' . (int) $course['id']],
    ...((int) $course['status'] === 1 ? [['label' => 'Deactivate', 'form' => '/courses/deactivate', 'fields' => ['id' => (int) $course['id']], 'confirm' => 'Deactivate this course?', 'tone' => 'danger']] : []),
]) ?><?php endif; ?>
</td></tr><?php endforeach; ?>
</tbody></table><?php if ($courses === []): ?><div class="empty-state"><span><?= ui_icon('book') ?></span><strong>No courses found</strong><p>Try another search or create a course.</p></div><?php endif; ?></div></section>
