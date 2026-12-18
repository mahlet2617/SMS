<?php

$pageTitle = 'Academic foundation';
$pageDescription = 'Manage faculties, programs, course sections, and announcements.';
require __DIR__ . '/../components/page_header.php';
?>

<section class="dashboard-grid">
    <div class="panel">
        <div class="panel-heading"><div><h2>Faculties</h2><p><?= count($faculties) ?> records</p></div></div>
        <div class="table-wrap"><table class="premium-table"><thead><tr><th>Name</th><th>Code</th><th>Dean</th></tr></thead><tbody>
        <?php foreach ($faculties as $row): ?>
            <tr><td><?= htmlspecialchars($row['name']) ?></td><td><?= htmlspecialchars($row['code']) ?></td><td><?= htmlspecialchars($row['dean_name'] ?? '-') ?></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
        <form method="post" action="/academic" class="form-grid">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
            <input type="hidden" name="type" value="faculty">
            <label><span>Name *</span><input name="name" required></label>
            <label><span>Code *</span><input name="code" required></label>
            <div class="form-actions full"><button class="button primary" type="submit">Add faculty</button></div>
        </form>
    </div>

    <div class="panel">
        <div class="panel-heading"><div><h2>Programs</h2><p><?= count($programs) ?> records</p></div></div>
        <div class="table-wrap"><table class="premium-table"><thead><tr><th>Name</th><th>Code</th><th>Department</th></tr></thead><tbody>
        <?php foreach ($programs as $row): ?>
            <tr><td><?= htmlspecialchars($row['name']) ?></td><td><?= htmlspecialchars($row['code']) ?></td><td><?= htmlspecialchars($row['department_name'] ?? '-') ?></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
        <form method="post" action="/academic" class="form-grid">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
            <input type="hidden" name="type" value="program">
            <label><span>Name *</span><input name="name" required></label>
            <label><span>Code *</span><input name="code" required></label>
            <label><span>Department</span><select name="department_id"><option value="">None</option><?php foreach ($departments as $department): ?><option value="<?= (int)$department['id'] ?>"><?= htmlspecialchars($department['name']) ?></option><?php endforeach; ?></select></label>
            <label><span>Degree level</span><input name="degree_level" value="bachelor"></label>
            <label><span>Duration years</span><input name="duration_years" type="number" min="1" value="4"></label>
            <div class="form-actions full"><button class="button primary" type="submit">Add program</button></div>
        </form>
    </div>
</section>

<section class="dashboard-grid">
    <div class="panel">
        <div class="panel-heading"><div><h2>Course prerequisites</h2><p>Server-side course dependency records</p></div></div>
        <div class="table-wrap"><table class="premium-table"><thead><tr><th>Course</th><th>Prerequisite</th><th></th></tr></thead><tbody>
        <?php foreach ($prerequisites as $row): ?>
            <tr><td><?= htmlspecialchars($row['course_code'].' '.$row['course_name']) ?></td><td><?= htmlspecialchars($row['prerequisite_code'].' '.$row['prerequisite_name']) ?></td>
            <td><form method="post" action="/academic"><input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>"><input type="hidden" name="type" value="prerequisite_remove"><input type="hidden" name="course_id" value="<?= (int)$row['course_id'] ?>"><input type="hidden" name="prerequisite_course_id" value="<?= (int)$row['prerequisite_course_id'] ?>"><button class="button small danger" type="submit">Remove</button></form></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
        <form method="post" action="/academic" class="form-grid">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
            <input type="hidden" name="type" value="prerequisite">
            <label><span>Course *</span><select name="course_id" required><option value="">Select</option><?php foreach ($courses as $course): ?><option value="<?= (int)$course['id'] ?>"><?= htmlspecialchars($course['code'].' '.$course['name']) ?></option><?php endforeach; ?></select></label>
            <label><span>Prerequisite *</span><select name="prerequisite_course_id" required><option value="">Select</option><?php foreach ($courses as $course): ?><option value="<?= (int)$course['id'] ?>"><?= htmlspecialchars($course['code'].' '.$course['name']) ?></option><?php endforeach; ?></select></label>
            <div class="form-actions full"><button class="button primary" type="submit">Add prerequisite</button></div>
        </form>
    </div>

    <div class="panel">
        <div class="panel-heading"><div><h2>Classrooms</h2><p><?= count($classrooms) ?> rooms</p></div></div>
        <div class="table-wrap"><table class="premium-table"><thead><tr><th>Name</th><th>Building</th><th>Capacity</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($classrooms as $room): ?><tr>
            <td><?= htmlspecialchars($room['name']) ?></td><td><?= htmlspecialchars($room['building'] ?? '-') ?></td><td><?= (int)$room['capacity'] ?></td>
            <td><details><summary>Edit</summary><form method="post" action="/academic" class="form-grid">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>"><input type="hidden" name="type" value="classroom_update"><input type="hidden" name="id" value="<?= (int)$room['id'] ?>">
                <label><span>Name</span><input name="name" value="<?= htmlspecialchars($room['name']) ?>" required></label>
                <label><span>Building</span><input name="building" value="<?= htmlspecialchars($room['building'] ?? '') ?>"></label>
                <label><span>Capacity</span><input name="capacity" type="number" min="1" value="<?= (int)$room['capacity'] ?>" required></label>
                <div class="form-actions full"><button class="button small" type="submit">Update</button></div>
            </form></details>
            <form method="post" action="/academic" style="display:inline"><input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>"><input type="hidden" name="type" value="classroom_delete"><input type="hidden" name="id" value="<?= (int)$room['id'] ?>"><button class="button small danger" type="submit">Delete</button></form></td>
        </tr><?php endforeach; ?>
        </tbody></table></div>
        <form method="post" action="/academic" class="form-grid">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
            <input type="hidden" name="type" value="classroom">
            <label><span>Name *</span><input name="name" required></label>
            <label><span>Building</span><input name="building"></label>
            <label><span>Capacity *</span><input name="capacity" type="number" min="1" value="30" required></label>
            <div class="form-actions full"><button class="button primary" type="submit">Add classroom</button></div>
        </form>
    </div>
</section>

<section class="panel">
    <div class="panel-heading"><div><h2>Section schedules</h2><p>Conflicts are rejected for sections and classrooms</p></div></div>
    <div class="table-wrap"><table class="premium-table"><thead><tr><th>Course / section</th><th>Day</th><th>Time</th><th>Room</th><th>Actions</th></tr></thead><tbody>
    <?php $days=['','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday']; foreach ($schedules as $schedule): ?>
        <tr><td><?= htmlspecialchars($schedule['course_code'].' · '.$schedule['section_code']) ?></td><td><?= $days[(int)$schedule['day_of_week']] ?></td><td><?= htmlspecialchars(substr($schedule['start_time'],0,5).'–'.substr($schedule['end_time'],0,5)) ?></td><td><?= htmlspecialchars(($schedule['classroom_name'] ?? '-') . ($schedule['building'] ? ' · '.$schedule['building'] : '')) ?></td>
        <td><details><summary>Edit</summary><form method="post" action="/academic" class="form-grid">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>"><input type="hidden" name="type" value="schedule_update"><input type="hidden" name="id" value="<?= (int)$schedule['id'] ?>">
            <label><span>Section</span><select name="section_id"><?php foreach ($sections as $section): ?><option value="<?= (int)$section['id'] ?>" <?= (int)$section['id'] === (int)$schedule['section_id'] ? 'selected' : '' ?>><?= htmlspecialchars($section['course_code'].' · '.$section['code']) ?></option><?php endforeach; ?></select></label>
            <label><span>Room</span><select name="classroom_id"><option value="">No room</option><?php foreach ($classrooms as $room): ?><option value="<?= (int)$room['id'] ?>" <?= (int)$room['id'] === (int)($schedule['classroom_id'] ?? 0) ? 'selected' : '' ?>><?= htmlspecialchars($room['name']) ?></option><?php endforeach; ?></select></label>
            <label><span>Day</span><select name="day_of_week"><?php for($d=1;$d<=7;$d++): ?><option value="<?= $d ?>" <?= $d === (int)$schedule['day_of_week'] ? 'selected' : '' ?>><?= $days[$d] ?></option><?php endfor; ?></select></label>
            <label><span>Start</span><input name="start_time" type="time" value="<?= htmlspecialchars(substr($schedule['start_time'],0,5)) ?>" required></label>
            <label><span>End</span><input name="end_time" type="time" value="<?= htmlspecialchars(substr($schedule['end_time'],0,5)) ?>" required></label>
            <div class="form-actions full"><button class="button small" type="submit">Update</button></div>
        </form></details>
        <form method="post" action="/academic" style="display:inline"><input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>"><input type="hidden" name="type" value="schedule_delete"><input type="hidden" name="id" value="<?= (int)$schedule['id'] ?>"><button class="button small danger" type="submit">Delete</button></form></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
    <form method="post" action="/academic" class="form-grid">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
        <input type="hidden" name="type" value="schedule">
        <label><span>Section *</span><select name="section_id" required><option value="">Select</option><?php foreach ($sections as $section): ?><option value="<?= (int)$section['id'] ?>"><?= htmlspecialchars($section['course_code'].' · '.$section['code']) ?></option><?php endforeach; ?></select></label>
        <label><span>Classroom</span><select name="classroom_id"><option value="">No room</option><?php foreach ($classrooms as $room): ?><option value="<?= (int)$room['id'] ?>"><?= htmlspecialchars($room['name']) ?></option><?php endforeach; ?></select></label>
        <label><span>Day *</span><select name="day_of_week" required><?php for($d=1;$d<=7;$d++): ?><option value="<?= $d ?>"><?= $days[$d] ?></option><?php endfor; ?></select></label>
        <label><span>Start *</span><input name="start_time" type="time" required></label>
        <label><span>End *</span><input name="end_time" type="time" required></label>
        <div class="form-actions full"><button class="button primary" type="submit">Add schedule</button></div>
    </form>
</section>

<section class="dashboard-grid">
    <div class="panel">
        <div class="panel-heading"><div><h2>Sections</h2><p><?= count($sections) ?> records</p></div></div>
        <div class="table-wrap"><table class="premium-table"><thead><tr><th>Course</th><th>Section</th><th>Semester</th><th>Capacity</th></tr></thead><tbody>
        <?php foreach ($sections as $row): ?>
            <tr><td><?= htmlspecialchars($row['course_code'].' '.$row['course_name']) ?></td><td><?= htmlspecialchars($row['code']) ?></td><td><?= htmlspecialchars($row['semester_name']) ?></td><td><?= (int)$row['capacity'] ?></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
        <form method="post" action="/academic" class="form-grid">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
            <input type="hidden" name="type" value="section">
            <label><span>Course *</span><select name="course_id" required><option value="">Select</option><?php foreach ($courses as $course): ?><option value="<?= (int)$course['id'] ?>"><?= htmlspecialchars($course['code'].' '.$course['name']) ?></option><?php endforeach; ?></select></label>
            <label><span>Semester *</span><select name="semester_id" required><option value="">Select</option><?php foreach ($semesters as $semester): ?><option value="<?= (int)$semester['id'] ?>"><?= htmlspecialchars($semester['name']) ?></option><?php endforeach; ?></select></label>
            <label><span>Section code *</span><input name="code" required></label>
            <label><span>Capacity</span><input name="capacity" type="number" min="1" value="40"></label>
            <div class="form-actions full"><button class="button primary" type="submit">Add section</button></div>
        </form>
    </div>

    <div class="panel">
        <div class="panel-heading"><div><h2>Announcements</h2><p><?= count($announcements) ?> records</p></div></div>
        <div class="table-wrap"><table class="premium-table"><thead><tr><th>Title</th><th>Audience</th><th>Author</th></tr></thead><tbody>
        <?php foreach ($announcements as $row): ?>
            <tr><td><?= htmlspecialchars($row['title']) ?></td><td><?= htmlspecialchars($row['audience']) ?></td><td><?= htmlspecialchars($row['author_name']) ?></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
        <form method="post" action="/academic" class="form-grid">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
            <input type="hidden" name="type" value="announcement">
            <label><span>Title *</span><input name="title" required></label>
            <label><span>Audience</span><input name="audience" value="all"></label>
            <label class="full"><span>Body *</span><textarea name="body" required></textarea></label>
            <label><span>Published at</span><input name="published_at" type="datetime-local"></label>
            <label><span>Expires at</span><input name="expires_at" type="datetime-local"></label>
            <div class="form-actions full"><button class="button primary" type="submit">Publish announcement</button></div>
        </form>
    </div>
</section>
