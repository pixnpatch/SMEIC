<?php $pageTitle = $pageTitle ?? 'Reset Password'; ?>
<div class="auth-page">
    <div class="auth-card">
        <div class="card">
            <div class="card-header">
                <div class="flex items-center gap-3">
                    <span class="auth-card-icon" aria-hidden="true">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </span>
                    <div>
                        <div class="auth-card-title">Set a new password</div>
                        <div class="auth-card-sub">Choose a password you have not used before</div>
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
                <form method="post" class="form-grid" autocomplete="off">
                    <?= csrf_field() ?>
                    <input type="hidden" name="token" value="<?= e($token) ?>">
                    <div>
                        <label class="form-label" for="new-password">New password</label>
                        <input type="password" id="new-password" name="new_password" class="form-input" minlength="12" maxlength="128" required autocomplete="new-password">
                        <div class="form-hint">At least 12 characters with upper, lower, number, and symbol.</div>
                    </div>
                    <div>
                        <label class="form-label" for="confirm-password">Confirm new password</label>
                        <input type="password" id="confirm-password" name="confirm_password" class="form-input" minlength="12" maxlength="128" required autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn btn-primary w-full" style="min-height: 2.9rem;">Reset password</button>
                </form>
                <p class="auth-note">
                    <a href="<?= e(url('index.php?action=login')) ?>">&larr; Back to login</a>
                </p>
            </div>
        </div>
    </div>
</div>
