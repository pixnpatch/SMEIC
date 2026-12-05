<?php
declare(strict_types=1);

class AuthController
{
    public function login(): void
    {
        if (!empty($_SESSION['user_id']) && empty($_SESSION['force_change'])) {
            $this->redirectByRole($_SESSION['role']);
        }

        $role = $_GET['role'] ?? $_POST['role'] ?? '';
        $error = '';
        $identifier = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_check()) {
                $error = 'Invalid CSRF token. Please reload the page.';
            } else {
                $role = (string)($_POST['role'] ?? '');
                $identifier = trim((string)($_POST['identifier'] ?? ''));
                $password = (string)($_POST['password'] ?? '');

                if (!in_array($role, ['admin', 'student', 'parent', 'canteen'], true)) {
                    $error = 'Please select a valid role.';
                } elseif ($identifier === '' || $password === '') {
                    $error = 'Please provide both login ID and password.';
                } elseif (strlen($identifier) > 190 || strlen($password) > PASSWORD_MAX_LENGTH) {
                    $error = 'Invalid login credentials.';
                    log_security_event('login.invalid_length', ['role' => $role]);
                } else {
                    $limitKey = strtolower($identifier) . '|' . client_ip();
                    $accountLimit = rate_limit_check(
                        'login',
                        $limitKey,
                        LOGIN_MAX_ATTEMPTS,
                        LOGIN_LOCKOUT_SECONDS,
                        LOGIN_LOCKOUT_SECONDS
                    );
                    $ipLimit = rate_limit_check(
                        'login_ip',
                        client_ip(),
                        LOGIN_IP_MAX_ATTEMPTS,
                        LOGIN_IP_WINDOW_SECONDS,
                        LOGIN_IP_WINDOW_SECONDS
                    );

                    if (!$accountLimit['allowed'] || !$ipLimit['allowed']) {
                        $retry = max((int)$accountLimit['retry_after'], (int)$ipLimit['retry_after']);
                        $error = rate_limit_message($retry);
                        log_security_event('login.locked', ['role' => $role]);
                    } else {
                        [$ok, $user] = $this->authenticate($role, $identifier, $password);
                        if (!$ok) {
                            rate_limit_hit(
                                'login',
                                $limitKey,
                                LOGIN_MAX_ATTEMPTS,
                                LOGIN_LOCKOUT_SECONDS,
                                LOGIN_LOCKOUT_SECONDS
                            );
                            rate_limit_hit(
                                'login_ip',
                                client_ip(),
                                LOGIN_IP_MAX_ATTEMPTS,
                                LOGIN_IP_WINDOW_SECONDS,
                                LOGIN_IP_WINDOW_SECONDS
                            );
                            $error = 'Invalid login credentials.';
                            log_security_event('login.failed', ['role' => $role, 'identifier' => $identifier]);
                        } else {
                            rate_limit_clear('login', $limitKey);

                            // New session id and a clean session payload prevent fixation.
                            session_regenerate_id(true);
                            $_SESSION = [];
                            $_SESSION['user_id']  = (int)$user['user_id'];
                            $_SESSION['role']     = (string)$user['role'];
                            $_SESSION['name']     = (string)$user['name'];
                            $_SESSION['username'] = (string)$user['username'];
                            $_SESSION['force_change'] = (int)($user['force_change'] ?? 0);
                            $_SESSION['last_activity'] = time();
                            $_SESSION['session_started_at'] = time();
                            csrf_rotate();

                            log_security_event('login.success', ['role' => $user['role']]);

                            if ((int)$user['force_change'] === 1) {
                                flash_set('info', 'Please change your temporary password to continue.');
                                redirect(url('index.php?action=change-password'));
                            }
                            flash_set('success', 'Welcome back, ' . $user['name'] . '!');
                            $this->redirectByRole($user['role']);
                        }
                    }
                }
            }
        }

        $pageTitle = 'Login';
        require dirname(__DIR__) . '/views/auth/login.php';
    }

    public function logout(): void
    {
        log_security_event('logout');
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 42000,
                'path'     => $p['path'],
                'domain'   => $p['domain'],
                'secure'   => $p['secure'],
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
        session_destroy();
        session_start();
        session_regenerate_id(true);
        flash_set('info', 'You have been logged out.');
        redirect(url('index.php?action=login'));
    }

    public function changePassword(): void
    {
        require_login();
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_check()) {
                $error = 'Invalid CSRF token.';
            } else {
                $current = (string)($_POST['current_password'] ?? '');
                $new     = (string)($_POST['new_password'] ?? '');
                $confirm = (string)($_POST['confirm_password'] ?? '');

                $policyError = password_policy_error($new);
                if ($policyError !== null) {
                    $error = $policyError;
                } elseif ($new !== $confirm) {
                    $error = 'New passwords do not match.';
                } else {
                    [$ok, $msg] = $this->changePasswordForCurrentUser($current, $new);
                    if ($ok) {
                        $this->markForceChangeOff();
                        $_SESSION['force_change'] = 0;
                        $_SESSION['last_activity'] = time();
                        session_regenerate_id(true);
                        csrf_rotate();
                        $success = 'Password changed successfully.';
                        flash_set('success', $success);
                        $this->redirectByRole($_SESSION['role']);
                    } else {
                        $error = $msg;
                    }
                }
            }
        }

        $pageTitle = 'Change Password';
        render_with_layout('auth/change-password', [
            'pageTitle' => $pageTitle,
            'error'     => $error,
            'success'   => $success,
            'forced'    => !empty($_SESSION['force_change']),
        ], 'blank');
    }

    public function forgotPassword(): void
    {
        $error = '';
        $sent = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_check()) {
                $error = 'Invalid CSRF token.';
            } else {
                $email = strtolower(trim((string)($_POST['email'] ?? '')));
                if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $error = 'Please provide a valid email address.';
                } else {
                    // Always show the same result so the endpoint cannot be used
                    // to discover which email addresses have accounts.
                    $sent = true;
                    $limitKey = $email . '|' . client_ip();
                    $limit = rate_limit_check(
                        'password_reset',
                        $limitKey,
                        PASSWORD_RESET_MAX_REQUESTS,
                        PASSWORD_RESET_WINDOW_SECONDS,
                        PASSWORD_RESET_WINDOW_SECONDS
                    );
                    if ($limit['allowed']) {
                        rate_limit_hit(
                            'password_reset',
                            $limitKey,
                            PASSWORD_RESET_MAX_REQUESTS,
                            PASSWORD_RESET_WINDOW_SECONDS,
                            PASSWORD_RESET_WINDOW_SECONDS
                        );
                        $this->requestReset($email);
                    } else {
                        log_security_event('password_reset.rate_limited', ['email' => $email]);
                    }
                }
            }
        }

        $pageTitle = 'Forgot Password';
        render_with_layout('auth/forgot-password', [
            'pageTitle' => $pageTitle,
            'error'     => $error,
            'sent'      => $sent,
        ], 'blank');
    }

    public function resetPassword(): void
    {
        // Never leak the reset token through the Referer header.
        if (!headers_sent()) {
            header('Referrer-Policy: no-referrer');
        }

        $token = (string)($_GET['token'] ?? $_POST['token'] ?? '');
        $error = '';

        if ($token === '' || strlen($token) !== 64 || !ctype_xdigit($token)) {
            $error = 'Invalid reset link.';
        } else {
            $tokenHash = hash('sha256', $token);
            $pdo = db();

            $attemptKey = substr($tokenHash, 0, 16) . '|' . client_ip();
            $attempts = rate_limit_check('reset_token', $attemptKey, 10, 3600, 3600);
            if (!$attempts['allowed']) {
                $error = rate_limit_message((int)$attempts['retry_after']);
            } else {
                $stmt = $pdo->prepare("SELECT * FROM password_resets WHERE token = ? AND expires_at > NOW() ORDER BY id DESC LIMIT 1");
                $stmt->execute([$tokenHash]);
                $reset = $stmt->fetch();

                if (!$reset) {
                    rate_limit_hit('reset_token', $attemptKey, 10, 3600, 3600);
                    $error = 'This reset link is invalid or has expired.';
                } else {
                    rate_limit_clear('reset_token', $attemptKey);

                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        if (!csrf_check()) {
                            $error = 'Invalid CSRF token.';
                        } else {
                            $new = (string)($_POST['new_password'] ?? '');
                            $confirm = (string)($_POST['confirm_password'] ?? '');
                            $policyError = password_policy_error($new);

                            if ($policyError !== null) {
                                $error = $policyError;
                            } elseif ($new !== $confirm) {
                                $error = 'Passwords do not match.';
                            } else {
                                $hash = password_hash_secure($new);
                                $u = $pdo->prepare("SELECT id, role, ref_id FROM users WHERE email = ? AND is_active = 1 LIMIT 1");
                                $u->execute([$reset['email']]);
                                $urow = $u->fetch();

                                if (!$urow) {
                                    $error = 'Account not found.';
                                } else {
                                    $pdo->beginTransaction();
                                    try {
                                        $pdo->prepare("UPDATE users SET password = ?, force_password_change = 0 WHERE id = ?")
                                            ->execute([$hash, $urow['id']]);
                                        if ($urow['role'] === 'parent') {
                                            $pdo->prepare("UPDATE parents SET password = ?, force_password_change = 0 WHERE id = ?")
                                                ->execute([$hash, $urow['ref_id']]);
                                        } elseif ($urow['role'] === 'canteen') {
                                            $pdo->prepare("UPDATE canteen_staff SET password = ?, force_password_change = 0 WHERE id = ?")
                                                ->execute([$hash, $urow['ref_id']]);
                                        }
                                        // Single-use: remove every reset token for this email.
                                        $pdo->prepare("DELETE FROM password_resets WHERE email = ?")->execute([$reset['email']]);
                                        $pdo->commit();
                                    } catch (Throwable $e) {
                                        $pdo->rollBack();
                                        app_log('password reset failed: ' . $e->getMessage());
                                        $error = 'Password reset failed. Please try again.';
                                    }

                                    if ($error === '') {
                                        csrf_rotate();
                                        if (session_status() === PHP_SESSION_ACTIVE && !headers_sent()) {
                                            session_regenerate_id(true);
                                        }
                                        log_security_event('password_reset.completed', ['email' => $reset['email']]);
                                        flash_set('success', 'Password reset successful. Please log in.');
                                        redirect(url('index.php?action=login'));
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        $pageTitle = 'Reset Password';
        render_with_layout('auth/reset-password', [
            'pageTitle' => $pageTitle,
            'error'     => $error,
            'token'     => $token,
        ], 'blank');
    }

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------
    private function authenticate(string $role, string $identifier, string $password): array
    {
        $pdo = db();

        if ($role === 'admin') {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin' AND is_active = 1 LIMIT 1");
            $stmt->execute([$identifier]);
            $u = $stmt->fetch();
            if (!$u || !password_verify($password, $u['password'])) {
                return [false, null];
            }
            $this->rehashUserPassword($u, $password, 'admin');
            return [true, [
                'user_id'      => (int)$u['id'],
                'role'         => 'admin',
                'name'         => (string)$u['email'],
                'username'     => (string)$u['email'],
                'force_change' => (int)$u['force_password_change'],
            ]];
        }

        if ($role === 'canteen') {
            // Disabled canteen accounts must not be able to log in, even if the
            // users table row is still active.
            $stmt = $pdo->prepare("SELECT u.*, cs.full_name AS cs_name, cs.force_password_change AS cs_force
                                   FROM users u
                                   JOIN canteen_staff cs ON cs.id = u.ref_id
                                   WHERE u.email = ? AND u.role = 'canteen' AND u.is_active = 1 AND cs.is_active = 1
                                   LIMIT 1");
            $stmt->execute([$identifier]);
            $u = $stmt->fetch();
            if (!$u || !password_verify($password, $u['password'])) {
                return [false, null];
            }
            $this->rehashUserPassword($u, $password, 'canteen');
            return [true, [
                'user_id'      => (int)$u['id'],
                'role'         => 'canteen',
                'name'         => (string)($u['cs_name'] ?? $u['email']),
                'username'     => (string)$u['email'],
                'force_change' => max((int)$u['force_password_change'], (int)($u['cs_force'] ?? 0)),
            ]];
        }

        if ($role === 'parent') {
            $col = preg_match('/^P\d+$/i', $identifier) ? 'parent_id' : 'email';
            $stmt = $pdo->prepare("SELECT * FROM parents WHERE $col = ? LIMIT 1");
            $stmt->execute([$identifier]);
            $p = $stmt->fetch();
            if (!$p || !password_verify($password, $p['password'])) {
                return [false, null];
            }
            if (password_needs_rehash($p['password'], PASSWORD_BCRYPT, ['cost' => PASSWORD_HASH_COST])) {
                $hash = password_hash_secure($password);
                $pdo->prepare("UPDATE parents SET password = ? WHERE id = ?")->execute([$hash, $p['id']]);
                $pdo->prepare("UPDATE users SET password = ? WHERE ref_id = ? AND role = 'parent'")->execute([$hash, $p['id']]);
            }
            return [true, [
                'user_id'      => (int)$p['id'],
                'role'         => 'parent',
                'name'         => (string)$p['full_name'],
                'username'     => (string)$p['parent_id'],
                'force_change' => (int)$p['force_password_change'],
            ]];
        }

        if ($role === 'student') {
            $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ? AND is_deleted = 0 LIMIT 1");
            $stmt->execute([$identifier]);
            $s = $stmt->fetch();
            if (!$s || !password_verify($password, $s['password'])) {
                return [false, null];
            }
            if (password_needs_rehash($s['password'], PASSWORD_BCRYPT, ['cost' => PASSWORD_HASH_COST])) {
                $pdo->prepare("UPDATE students SET password = ? WHERE id = ?")
                    ->execute([password_hash_secure($password), $s['id']]);
            }
            return [true, [
                'user_id'      => (int)$s['id'],
                'role'         => 'student',
                'name'         => (string)$s['full_name'],
                'username'     => (string)$s['student_id'],
                'force_change' => (int)$s['force_password_change'],
            ]];
        }

        return [false, null];
    }

    private function rehashUserPassword(array $user, string $plain, string $role): void
    {
        if (!password_needs_rehash($user['password'], PASSWORD_BCRYPT, ['cost' => PASSWORD_HASH_COST])) {
            return;
        }
        $hash = password_hash_secure($plain);
        db()->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hash, $user['id']]);
        if ($role === 'canteen') {
            db()->prepare("UPDATE canteen_staff SET password = ? WHERE id = ?")->execute([$hash, $user['ref_id']]);
        }
    }

    private function changePasswordForCurrentUser(string $current, string $new): array
    {
        $pdo = db();
        $role = $_SESSION['role'] ?? '';
        $uid  = (int)($_SESSION['user_id'] ?? 0);

        if ($role === 'admin' || $role === 'canteen') {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$uid]);
            $u = $stmt->fetch();
            if (!$u || !password_verify($current, $u['password'])) {
                return [false, 'Current password is incorrect.'];
            }
            if (password_verify($new, $u['password'])) {
                return [false, 'New password must be different from the current password.'];
            }

            $hash = password_hash_secure($new);
            $pdo->beginTransaction();
            try {
                $pdo->prepare("UPDATE users SET password = ?, force_password_change = 0 WHERE id = ?")->execute([$hash, $uid]);
                if ($role === 'canteen') {
                    $pdo->prepare("UPDATE canteen_staff SET password = ?, force_password_change = 0 WHERE id = ?")
                        ->execute([$hash, (int)$u['ref_id']]);
                }
                $pdo->commit();
            } catch (Throwable $e) {
                $pdo->rollBack();
                app_log('password change failed: ' . $e->getMessage());
                return [false, 'Password change failed. Please try again.'];
            }
            return [true, 'ok'];
        }

        if ($role === 'parent') {
            $stmt = $pdo->prepare("SELECT * FROM parents WHERE id = ?");
            $stmt->execute([$uid]);
            $p = $stmt->fetch();
            if (!$p || !password_verify($current, $p['password'])) {
                return [false, 'Current password is incorrect.'];
            }
            if (password_verify($new, $p['password'])) {
                return [false, 'New password must be different from the current password.'];
            }

            $hash = password_hash_secure($new);
            $pdo->beginTransaction();
            try {
                $pdo->prepare("UPDATE parents SET password = ?, force_password_change = 0 WHERE id = ?")->execute([$hash, $uid]);
                $pdo->prepare("UPDATE users SET password = ?, force_password_change = 0 WHERE ref_id = ? AND role = 'parent'")->execute([$hash, $uid]);
                $pdo->commit();
            } catch (Throwable $e) {
                $pdo->rollBack();
                app_log('password change failed: ' . $e->getMessage());
                return [false, 'Password change failed. Please try again.'];
            }
            return [true, 'ok'];
        }

        if ($role === 'student') {
            $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
            $stmt->execute([$uid]);
            $s = $stmt->fetch();
            if (!$s || !password_verify($current, $s['password'])) {
                return [false, 'Current password is incorrect.'];
            }
            if (password_verify($new, $s['password'])) {
                return [false, 'New password must be different from the current password.'];
            }

            $pdo->prepare("UPDATE students SET password = ?, force_password_change = 0 WHERE id = ?")
                ->execute([password_hash_secure($new), $uid]);
            return [true, 'ok'];
        }

        return [false, 'Unknown role.'];
    }

    private function markForceChangeOff(): void
    {
        $pdo = db();
        $role = $_SESSION['role'] ?? '';
        $uid  = (int)($_SESSION['user_id'] ?? 0);

        if ($role === 'admin' || $role === 'canteen') {
            $pdo->prepare("UPDATE users SET force_password_change = 0 WHERE id = ?")->execute([$uid]);
            if ($role === 'canteen') {
                $stmt = $pdo->prepare("SELECT ref_id FROM users WHERE id = ?");
                $stmt->execute([$uid]);
                $r = $stmt->fetch();
                if ($r) {
                    $pdo->prepare("UPDATE canteen_staff SET force_password_change = 0 WHERE id = ?")->execute([(int)$r['ref_id']]);
                }
            }
        } elseif ($role === 'parent') {
            $pdo->prepare("UPDATE parents SET force_password_change = 0 WHERE id = ?")->execute([$uid]);
            $pdo->prepare("UPDATE users SET force_password_change = 0 WHERE ref_id = ? AND role = 'parent'")->execute([$uid]);
        } elseif ($role === 'student') {
            $pdo->prepare("UPDATE students SET force_password_change = 0 WHERE id = ?")->execute([$uid]);
        }
    }

    private function requestReset(string $email): bool
    {
        $pdo = db();
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$email]);
        if (!$stmt->fetch()) {
            // Do not reveal whether the address exists.
            return true;
        }

        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);
        $expires = date('Y-m-d H:i:s', time() + PASSWORD_RESET_TOKEN_TTL);

        try {
            $pdo->beginTransaction();
            $pdo->prepare("DELETE FROM password_resets WHERE email = ?")->execute([$email]);
            $pdo->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)")
                ->execute([$email, $tokenHash, $expires]);
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            app_log('password reset token creation failed: ' . $e->getMessage());
            return false;
        }

        $link = url('index.php?action=reset-password&token=' . rawurlencode($token));
        $body = "Hello,\n\n"
            . "Use the following link to reset your SMEIC account password. It expires in 1 hour.\n\n"
            . $link . "\n\n"
            . "If you did not request this, you can safely ignore this email.";

        $sent = send_email($email, 'SMEIC Password Reset', $body);
        log_security_event('password_reset.requested', ['email' => $email, 'mail_sent' => $sent]);
        return $sent;
    }

    private function redirectByRole(?string $role): void
    {
        switch ($role) {
            case 'admin':   redirect(url('index.php?action=admin/dashboard')); break;
            case 'student': redirect(url('index.php?action=student/dashboard')); break;
            case 'parent':  redirect(url('index.php?action=parent/dashboard')); break;
            case 'canteen': redirect(url('index.php?action=canteen/dashboard')); break;
            default:        redirect(url('index.php?action=login'));
        }
    }
}
