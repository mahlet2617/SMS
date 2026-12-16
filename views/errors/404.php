<?php
$errorCode = '404';
$errorTitle = 'Page not found';
$errorMessage = 'The page you requested does not exist or may have moved.';
$errorAction = '/dashboard';
$errorActionLabel = 'Return to dashboard';
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>404 · University SMS</title><link rel="stylesheet" href="/assets/css/app.css"></head><body class="auth-page"><?php require __DIR__ . '/../components/error_page.php'; ?><script src="/assets/js/app.js"></script></body></html>
