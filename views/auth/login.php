<?php
$visualTitle = 'Build a smarter university experience.';
$visualLead = 'Manage students, faculty, courses, and academic performance from one secure workspace.';
?>
<main class="auth-shell">
<?php require __DIR__ . '/../components/auth_visual.php'; ?>
<section class="auth-form-area">
    <div class="auth-form-wrap">
        <div class="mobile-brand"><span>U</span><strong>Univa</strong></div>
        <span class="eyebrow">Welcome back</span>
        <h2>Sign in to your workspace</h2>
        <p class="auth-lead">Enter your university account details to continue.</p>
        <?php if (!empty($error)): ?><div class="inline-alert error"><?= ui_icon('alert') ?><span><?= htmlspecialchars((string) $error) ?></span></div><?php endif; ?>
        <?php if (!empty($success)): ?><div class="inline-alert success"><?= ui_icon('check') ?><span><?= htmlspecialchars((string) $success) ?></span></div><?php endif; ?>
        <form method="post" action="/login" class="auth-form" data-loading-form>
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
            <label class="field"><span>Email address</span><div class="input-wrap"><?= ui_icon('mail') ?><input type="email" name="email" required autocomplete="username" placeholder="name@university.edu"></div></label>
            <label class="field"><span>Password</span><div class="input-wrap"><?= ui_icon('lock') ?><input type="password" name="password" required autocomplete="current-password" placeholder="Enter your password" data-password-input><button type="button" class="password-toggle" data-password-toggle aria-label="Show password"><?= ui_icon('eye') ?></button></div></label>
            <div class="form-meta"><label class="check-label"><input type="checkbox" name="remember" value="1"><span>Remember me</span></label><a href="/password/forgot">Forgot password?</a></div>
            <button type="submit" class="button primary auth-submit"><span>Sign in securely</span><?= ui_icon('arrow') ?></button>
        </form>
        <button id="passkey-login" class="button secondary auth-submit" type="button" style="margin-top:12px">Sign in with a passkey</button>
        <div id="passkey-login-status" role="status" style="margin-top:12px"></div>
        <script>window.SMS_CSRF_TOKEN=<?= json_encode(App\Core\Csrf::token(), JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) ?>;</script>
        <div class="auth-footer"><span>Protected by secure role-based access</span><small>© <?= date('Y') ?> Univa University Suite</small></div>
    </div>
</section>
</main>
