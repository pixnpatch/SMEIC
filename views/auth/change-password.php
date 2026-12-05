<?php $pageTitle = $pageTitle ?? 'Change Password'; ?>
<div class="auth-page">
    <div class="auth-card">
        <div class="card">
            <div class="card-header">
                <div class="flex items-center gap-3">
                    <span class="auth-card-icon" aria-hidden="true">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </span>
                    <div>
                        <div class="auth-card-title"><?= !empty($forced) ? 'Set your new password' : 'Change your password' ?></div>
                        <div class="auth-card-sub">At least 12 characters with upper, lower, number, and symbol</div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <?php if (!empty($forced)): ?>
                    <div class="auth-hint mb-4">Your account needs a new password before you can continue to the dashboard.</div>
                <?php endif; ?>
                <?php if (!empty($error)): ?>
                    <div class="login-alert" role="alert" style="margin-top: 0; margin-bottom: 0.9rem;">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span><?= e($error) ?></span>
                    </div>
                <?php endif; ?>
                <?php if (!empty($success)): ?>
                    <div class="flash-msg flash-success" role="status" style="margin-bottom: 0.9rem;"><?= e($success) ?></div>
                <?php endif; ?>
                <form method="post" class="form-grid" autocomplete="off">
                    <?= csrf_field() ?>
                    <div>
                        <label class="form-label" for="current-password">Current password</label>
                        <input type="password" id="current-password" name="current_password" class="form-input" required autocomplete="current-password">
                    </div>
                    <div>
                        <label class="form-label" for="new-password">New password</label>
                        <input type="password" id="new-password" name="new_password" class="form-input" minlength="12" maxlength="128" required autocomplete="new-password">
                    </div>
                    <div>
                        <label class="form-label" for="confirm-password">Confirm new password</label>
                        <input type="password" id="confirm-password" name="confirm_password" class="form-input" minlength="12" maxlength="128" required autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn btn-primary w-full" style="min-height: 2.9rem;">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M5 13l4 4L19 7"/></svg>
                        Update password
                    </button>
                </form>
                <?php if (empty($forced)): ?>
                    <p class="auth-note"><a href="<?= e(url('index.php')) ?>">Back to dashboard</a></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
