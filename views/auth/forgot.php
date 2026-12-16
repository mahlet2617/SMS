<?php
$visualTitle = 'Recover access with confidence.';
$visualLead = 'Secure password recovery keeps university accounts protected while helping you return to your workspace quickly.';
?>
<main class="auth-shell">
<?php require __DIR__ . '/../components/auth_visual.php'; ?>
<section class="auth-form-area">
    <div class="auth-form-wrap">
        <div class="mobile-brand"><span>U</span><strong>Univa</strong></div>
        <span class="eyebrow">Account recovery</span>
        <h2>Reset your password</h2>
        <p class="auth-lead">Enter your account email. We will send a secure reset link if it exists.</p>
        <form method="post" action="/password/forgot" class="auth-form" data-loading-form>
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
            <label class="field"><span>Email address</span><div class="input-wrap"><?= ui_icon('mail') ?><input type="email" name="email" required autocomplete="email" placeholder="name@university.edu"></div></label>
            <button type="submit" class="button primary auth-submit"><span>Send reset link</span><?= ui_icon('arrow') ?></button>
        </form>
        <div class="auth-footer"><a href="/login">Return to sign in</a><small>Secure account recovery</small></div>
    </div>
</section>
</main>
