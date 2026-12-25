<?php

use App\Core\Csrf;
use App\Core\Session;
use App\Models\Notification;

$template = isset($template) && is_string($template) ? $template : '';
$role = Session::get('role');
$name = Session::get('name');
$success = Session::flash('success');
$error = Session::flash('error');
$isAuthPage = in_array($template, ['auth/login','auth/forgot','auth/reset'], true);
require_once __DIR__ . '/components/icon.php';
require_once __DIR__ . '/components/action_menu.php';

$notificationCount = 0;
$recentNotifications = [];
if (!$isAuthPage && Session::get('user_id')) {
    $notificationService = new Notification();
    $notificationCount = $notificationService->countUnread((int) Session::get('user_id'));
    $recentNotifications = $notificationService->forUser((int) Session::get('user_id'));
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'SMS') ?> · University SMS</title>
    <meta name="theme-color" content="#142B4A">
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="<?= $isAuthPage ? 'auth-page' : 'app-page' ?>" data-role="<?= htmlspecialchars((string) $role) ?>">
<?php if ($isAuthPage): ?>
    <?php require __DIR__ . '/' . $template . '.php'; ?>
<?php else: ?>
    <?php require __DIR__ . '/components/sidebar.php'; ?>
    <main class="app-shell">
        <?php require __DIR__ . '/components/navbar.php'; ?>
        <section class="content">
            <?php require __DIR__ . '/' . $template . '.php'; ?>
        </section>
        <?php require __DIR__ . '/components/footer.php'; ?>
    </main>
<?php endif; ?>
<?php if ($success): ?><div class="toast toast-success" data-toast><?= ui_icon('check') ?><span><?= htmlspecialchars((string) $success) ?></span></div><?php endif; ?>
<?php if ($error): ?><div class="toast toast-error" data-toast><?= ui_icon('alert') ?><span><?= htmlspecialchars((string) $error) ?></span></div><?php endif; ?>
<script src="/assets/js/app.js"></script>
<script src="/assets/js/passkey.js"></script>
</body>
</html>
