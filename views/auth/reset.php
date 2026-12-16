<?php
$visualTitle = 'A fresh start for secure access.';
$visualLead = 'Choose a strong password to restore secure access to your university workspace.';
?>
<main class="auth-shell">
<?php require __DIR__ . '/../components/auth_visual.php'; ?>
<section class="auth-form-area">
    <div class="auth-form-wrap">
        <div class="mobile-brand"><span>U</span><strong>Univa</strong></div>
        <span class="eyebrow">Secure reset</span>
        <h2>Choose a new password</h2>
        <p class="auth-lead">This secure link expires after one hour.</p>
        <form method="post" action="/password/reset" class="auth-form" data-loading-form>
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
            <label class="field"><span>New password</span><div class="input-wrap"><?= ui_icon('lock') ?><input type="password" name="password" minlength="8" required placeholder="Minimum 8 characters" data-password-input><button type="button" class="password-toggle" data-password-toggle aria-label="Show password"><?= ui_icon('eye') ?></button></div></label>
            <label class="field"><span>Confirm password</span><div class="input-wrap"><?= ui_icon('lock') ?><input type="password" name="password_confirmation" minlength="8" required placeholder="Repeat your password" data-password-input><button type="button" class="password-toggle" data-password-toggle aria-label="Show password"><?= ui_icon('eye') ?></button></div></label>
            <button type="submit" class="button primary auth-submit"><span>Reset password</span><?= ui_icon('arrow') ?></button>
        </form>
        <div class="auth-footer"><a href="/login">Return to sign in</a><small>Secure password reset</small></div>
    </div>
</section>
</main>
