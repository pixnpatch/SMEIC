<?php $pageTitle = $pageTitle ?? 'Forgot Password'; ?>
<div class="auth-page">
    <div class="auth-card">
        <div class="card">
            <div class="card-header">
                <div class="flex items-center gap-3">
                    <span class="auth-card-icon" aria-hidden="true">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </span>
                    <div>
                        <div class="auth-card-title">Forgot your password?</div>
                        <div class="auth-card-sub">We will send a reset link to your registered email</div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="login-alert" role="alert" style="margin-top: 0; margin-bottom: 0.9rem;">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span><?= e($error) ?></span>
                    </div>
                <?php endif; ?>
                <?php if (!empty($sent)): ?>
                    <div class="flash-msg flash-success" role="status" style="margin-bottom: 0.9rem;">
                        If an account exists, a reset link has been sent.
                    </div>
                <?php endif; ?>
                <form method="post" class="form-grid" autocomplete="on">
                    <?= csrf_field() ?>
                    <div>
                        <label class="form-label" for="reset-email">Your registered email</label>
                        <input type="email" id="reset-email" name="email" class="form-input" required autocomplete="email" placeholder="you@example.com">
                    </div>
                    <button type="submit" class="btn btn-primary w-full" style="min-height: 2.9rem;">Send reset link</button>
                </form>
                <p class="auth-hint mt-4">
                    The reset link expires in one hour and can be used only once.
                </p>
                <p class="auth-note">
                    <a href="<?= e(url('index.php?action=login')) ?>">&larr; Back to login</a>
                </p>
            </div>
        </div>
    </div>
</div>
