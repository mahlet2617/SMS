<?php

require_once __DIR__ . '/icon.php';
$errorCode = $errorCode ?? 'Error';
$errorTitle = $errorTitle ?? 'Something went wrong';
$errorMessage = $errorMessage ?? 'The requested operation could not be completed.';
$errorAction = $errorAction ?? '/dashboard';
$errorActionLabel = $errorActionLabel ?? 'Return to dashboard';
?>
<main class="auth-shell error-shell">
    <section class="auth-visual">
        <div class="auth-brand"><span>U</span><div><strong>Univa</strong><small>University Suite</small></div></div>
        <div class="visual-copy">
            <span class="eyebrow light">Secure university workspace</span>
            <h1><?= htmlspecialchars($errorCode) ?></h1>
            <p><?= htmlspecialchars($errorMessage) ?></p>
        </div>
        <div class="campus-art"><img src="/assets/images/campus-illustration.svg" alt="Modern university campus illustration"></div>
    </section>
    <section class="auth-form-area">
        <div class="auth-form-wrap error-card">
            <span class="error-code"><?= htmlspecialchars($errorCode) ?></span>
            <span class="eyebrow">University Suite</span>
            <h2><?= htmlspecialchars($errorTitle) ?></h2>
            <p class="auth-lead"><?= htmlspecialchars($errorMessage) ?></p>
            <a class="button primary auth-submit" href="<?= htmlspecialchars($errorAction) ?>"><?= ui_icon('arrow') ?><?= htmlspecialchars($errorActionLabel) ?></a>
            <div class="auth-footer"><span>Need help? Contact your system administrator.</span><small>Secure academic operations</small></div>
        </div>
    </section>
</main>
