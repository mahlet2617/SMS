<?php

use App\Core\Csrf;

$searchAction = $role === 'admin' ? '/students' : '/courses';
?>
<header class="topbar">
    <button class="mobile-menu" id="menuButton" aria-label="Open navigation"><?= ui_icon('menu') ?></button>
    <div class="page-context">
        <span class="breadcrumb">University Suite <b>/</b> <?= htmlspecialchars($title ?? 'Dashboard') ?></span>
        <strong><?= htmlspecialchars($title ?? 'Dashboard') ?></strong>
    </div>
    <form class="global-search" action="<?= $searchAction ?>" method="get">
        <?= ui_icon('search') ?>
        <input type="search" name="q" placeholder="Search university records..." aria-label="Global search">
        <kbd>⌘ K</kbd>
    </form>
    <div class="topbar-actions">
        <span class="current-date"><?= ui_icon('calendar') ?><?= htmlspecialchars(date('D, M j')) ?></span>
        <div class="dropdown">
            <button class="icon-button dropdown-toggle" type="button" aria-label="Notifications" aria-expanded="false">
                <?= ui_icon('bell') ?>
                <?php if ($notificationCount > 0): ?><span class="notification-badge"><?= (int) $notificationCount ?></span><?php endif; ?>
            </button>
            <div class="dropdown-menu notification-menu">
                <div class="dropdown-heading"><strong>Notifications</strong><a href="/notifications">View all</a></div>
                <?php foreach ($recentNotifications as $notification): ?>
                    <a class="notification-item" href="/notifications">
                        <span class="notification-dot <?= (int) $notification['is_read'] === 1 ? 'read' : '' ?>"></span>
                        <span><strong><?= htmlspecialchars($notification['title']) ?></strong><small><?= htmlspecialchars(mb_substr($notification['message'],0,70)) ?></small></span>
                    </a>
                <?php endforeach; ?>
                <?php if ($recentNotifications === []): ?><div class="dropdown-empty">You're all caught up.</div><?php endif; ?>
            </div>
        </div>
        <div class="dropdown profile-dropdown">
            <button class="profile-button dropdown-toggle" type="button" aria-expanded="false">
                <?= ui_avatar($name ?? 'User') ?>
                <span><strong><?= htmlspecialchars($name ?? 'User') ?></strong><small><?= htmlspecialchars(ucfirst((string) $role)) ?></small></span>
                <?= ui_icon('chevron') ?>
            </button>
            <div class="dropdown-menu profile-menu">
                <a href="/password"><?= ui_icon('lock') ?>Change password</a>
                <form method="post" action="/logout">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
                    <button type="submit"><?= ui_icon('logout') ?>Sign out</button>
                </form>
            </div>
        </div>
    </div>
</header>
