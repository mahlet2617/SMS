<?php
$errorCode = '503';
$errorTitle = 'Service temporarily unavailable';
$errorMessage = 'The database service is temporarily unavailable. Please try again later.';
$errorAction = '/login';
$errorActionLabel = 'Try sign in again';
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Service unavailable · University SMS</title><link rel="stylesheet" href="/assets/css/app.css"></head><body class="auth-page"><?php require __DIR__ . '/../components/error_page.php'; ?><script src="/assets/js/app.js"></script></body></html>
