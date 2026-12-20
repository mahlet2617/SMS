<?php

use App\Core\Csrf;
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$navItems = [
    'super_admin' => [
        ['Dashboard','/dashboard','grid'],
        ['Students','/students','users'],
        ['Instructors','/instructors','user'],
        ['Departments','/departments','building'],
        ['Academic','/academic','book'],
        ['Academic Results','/academic-results','grades'],
        ['Courses','/courses','book'],
        ['Assessments','/assessments','grades'],
        ['Enrollments','/enrollments','enrollment'],
        ['Grades','/grades','grades'],
        ['Attendance','/attendance','attendance'],
        ['Reports','/reports','reports'],
        ['Analytics','/analytics','reports'],
        ['Notifications','/notifications','bell'],
        ['Announcements','/announcements','reports'],
        ['Audit Logs','/audit','reports'],
        ['Settings','/settings','settings'],
        ['Roles & Permissions','/rbac','lock'],
    ],
    'registrar' => [
        ['Dashboard','/dashboard','grid'],
        ['Academic','/academic','book'],
        ['Academic Results','/academic-results','grades'],
        ['Students','/students','users'],
        ['Courses','/courses','book'],
        ['Assessments','/assessments','grades'],
        ['Enrollments','/enrollments','enrollment'],
        ['Reports','/reports','reports'],
        ['Analytics','/analytics','reports'],
        ['Notifications','/notifications','bell'],
        ['Announcements','/announcements','reports'],
    ],
    'department_head' => [
        ['Dashboard','/dashboard','grid'],
        ['Academic','/academic','book'],
        ['Academic Results','/academic-results','grades'],
        ['Students','/students','users'],
        ['Instructors','/instructors','user'],
        ['Courses','/courses','book'],
        ['Assessments','/assessments','grades'],
        ['Reports','/reports','reports'],
        ['Analytics','/analytics','reports'],
        ['Notifications','/notifications','bell'],
        ['Announcements','/announcements','reports'],
    ],
    'instructor' => [
        ['Dashboard','/dashboard','grid'],
        ['My Courses','/courses','book'],
        ['Grades','/grades','grades'],
        ['Attendance','/attendance','attendance'],
        ['Reports','/reports','reports'],
        ['Notifications','/notifications','bell'],
        ['Announcements','/announcements','reports'],
    ],
    'student' => [
        ['Dashboard','/dashboard','grid'],
        ['My Courses','/courses','book'],
        ['Transcript','/reports/transcript','reports'],
        ['Notifications','/notifications','bell'],
        ['Announcements','/announcements','reports'],
    ],
];
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <span class="brand-mark">U</span>
        <span class="brand-copy"><strong>Univa</strong><small>University Suite</small></span>
    </div>
    <button class="sidebar-collapse" id="sidebarCollapse" aria-label="Collapse sidebar"><?= ui_icon('menu') ?></button>
    <nav class="sidebar-nav" aria-label="Main navigation">
        <?php foreach ($navItems[$role] ?? $navItems['student'] as [$label,$href,$icon]): ?>
            <a class="<?= $path === $href || str_starts_with($path, $href . '/') ? 'active' : '' ?>" href="<?= $href ?>">
                <?= ui_icon($icon) ?><span><?= htmlspecialchars($label) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-bottom">
        <a href="/password"><?= ui_icon('lock') ?><span>Change password</span></a>
        <a href="/passkeys"><?= ui_icon('lock') ?><span>Passkeys</span></a>
        <form method="post" action="/logout">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
            <button type="submit"><?= ui_icon('logout') ?><span>Sign out</span></button>
        </form>
    </div>
</aside>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
