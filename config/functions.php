<?php
// Global helper functions: escaping, sessions, CSRF, auth, redirects, security.

// ---------------------------------------------------------------------------
// Session bootstrap
// ---------------------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.gc_maxlifetime', (string)SESSION_LIFETIME);

    $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (!empty($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);

    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => $isSecure,
    ]);
    session_start();
}

/** Whether the current request is over HTTPS. */
function request_is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (!empty($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
}

/** Best-effort client IP (do not trust proxy headers unless explicitly configured). */
function client_ip(): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    return filter_var($ip, FILTER_VALIDATE_IP) ? (string)$ip : '0.0.0.0';
}

/** Send hardened security headers. Safe to call more than once. */
function send_security_headers(): void
{
    if (headers_sent()) {
        return;
    }

    header_remove('X-Powered-By');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 0');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=()');
    header('Cross-Origin-Opener-Policy: same-origin');
    header('Cross-Origin-Resource-Policy: same-origin');
    header('X-Permitted-Cross-Domain-Policies: none');

    if (request_is_https()) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }

    $csp = "default-src 'self'; "
        . "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.tailwindcss.com https://cdn.jsdelivr.net; "
        . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.tailwindcss.com; "
        . "font-src 'self' https://fonts.gstatic.com data:; "
        . "img-src 'self' data: blob: https:; "
        . "connect-src 'self'; "
        . "media-src 'self'; "
        . "object-src 'none'; "
        . "frame-ancestors 'self'; "
        . "base-uri 'self'; "
        . "form-action 'self'; "
        . "worker-src 'self' blob:; "
        . "manifest-src 'self'";
    if (request_is_https()) {
        $csp .= "; upgrade-insecure-requests";
    }
    header('Content-Security-Policy: ' . $csp);

    // Authenticated pages can contain one-time passwords and personal data.
    if (!empty($_SESSION['user_id'])) {
        header('Cache-Control: no-store, private');
    }
}

/**
 * Enforce idle timeout and periodically rotate the session id.
 * Returns false when the session has expired and has been cleared.
 */
function session_touch(): bool
{
    if (empty($_SESSION['user_id'])) {
        return true;
    }

    $now = time();
    $lastActivity = (int)($_SESSION['last_activity'] ?? $now);
    if (($now - $lastActivity) > SESSION_IDLE_TIMEOUT) {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE && !headers_sent()) {
            session_regenerate_id(true);
        }
        log_security_event('session.idle_timeout');
        return false;
    }

    $_SESSION['last_activity'] = $now;
    if (empty($_SESSION['session_started_at'])) {
        $_SESSION['session_started_at'] = $now;
    }
    if (($now - (int)$_SESSION['session_started_at']) > SESSION_REGENERATE_INTERVAL) {
        if (session_status() === PHP_SESSION_ACTIVE && !headers_sent()) {
            session_regenerate_id(true);
            $_SESSION['session_started_at'] = $now;
        }
    }
    return true;
}

/** Escape output. */
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/** Redirect helper with header-injection protection. */
function redirect(string $url): void
{
    if (preg_match('/[\r\n]/', $url)) {
        http_response_code(500);
        exit('Invalid redirect target.');
    }
    header('Location: ' . $url);
    exit;
}

/** Generate URL relative to BASE_URL. */
function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

/** CSRF token (per session). */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Rotate the CSRF token after a privilege change. */
function csrf_rotate(): void
{
    unset($_SESSION['csrf_token']);
}

/** Emit hidden input for CSRF. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Validate CSRF token. */
function csrf_check(): bool
{
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($token) || strlen($token) !== 64 || !ctype_xdigit($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

/** Require a POST request (405 otherwise). */
function require_post(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Method Not Allowed');
    }
}

/** Flash messages. */
function flash_set(string $type, string $msg): void
{
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg];
}

function flash_get(): array
{
    $msgs = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $msgs;
}

/** Get current logged-in user info. */
function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    return [
        'user_id'  => $_SESSION['user_id'],
        'role'     => $_SESSION['role'] ?? null,
        'name'     => $_SESSION['name'] ?? null,
        'username' => $_SESSION['username'] ?? null,
        'force_change' => $_SESSION['force_change'] ?? 0,
    ];
}

/** Require login (any role). */
function require_login(): void
{
    if (empty($_SESSION['user_id'])) {
        flash_set('error', 'Please log in to continue.');
        redirect(url('index.php?action=login'));
    }
}

/** Require specific role. */
function require_role(array $roles): void
{
    require_login();
    if (!in_array($_SESSION['role'] ?? '', $roles, true)) {
        flash_set('error', 'Unauthorized access.');
        redirect(url('index.php?action=login'));
    }
}

/** Sanitize a string. */
function clean_str($v): string
{
    return trim(filter_var((string)$v, FILTER_SANITIZE_SPECIAL_CHARS));
}

/** Generate next student/parent ID like S10003 or P10005. */
function generate_id(string $prefix, string $table, string $column): string
{
    if (!preg_match('/^[A-Za-z0-9_]+$/', $table) || !preg_match('/^[A-Za-z0-9_]+$/', $column)) {
        throw new InvalidArgumentException('Invalid identifier.');
    }
    $pdo = db();
    $stmt = $pdo->prepare("SELECT $column FROM $table WHERE $column LIKE ? ORDER BY $column DESC LIMIT 1");
    $stmt->execute([$prefix . '%']);
    $last = $stmt->fetchColumn();
    $num = 10000;
    if ($last && preg_match('/(\d+)$/', (string)$last, $m)) {
        $num = (int)$m[1];
    }
    return $prefix . str_pad((string)($num + 1), 5, '0', STR_PAD_LEFT);
}

/** Generate a strong random password containing all required character classes. */
function generate_strong_password(int $len = 16): string
{
    $len = max(4, $len);
    $sets = [
        'ABCDEFGHJKLMNPQRSTUVWXYZ',
        'abcdefghijkmnopqrstuvwxyz',
        '23456789',
        '@#$%&*!?',
    ];

    $chars = [];
    foreach ($sets as $set) {
        $chars[] = $set[random_int(0, strlen($set) - 1)];
    }

    $all = implode('', $sets);
    while (count($chars) < $len) {
        $chars[] = $all[random_int(0, strlen($all) - 1)];
    }

    // Fisher-Yates shuffle with a CSPRNG
    for ($i = count($chars) - 1; $i > 0; $i--) {
        $j = random_int(0, $i);
        [$chars[$i], $chars[$j]] = [$chars[$j], $chars[$i]];
    }
    return implode('', $chars);
}

/** Backwards-compatible alias used by older controllers. */
function random_password(int $len = 10): string
{
    return generate_strong_password(max(8, $len));
}

/** Hash a password with the application's configured cost. */
function password_hash_secure(string $password): string
{
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => PASSWORD_HASH_COST]);
}

/** Return an error message when a password does not meet policy, or null when valid. */
function password_policy_error(string $password): ?string
{
    $length = strlen($password);
    if ($length < PASSWORD_MIN_LENGTH) {
        return 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters.';
    }
    if ($length > PASSWORD_MAX_LENGTH) {
        return 'Password must be at most ' . PASSWORD_MAX_LENGTH . ' characters.';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        return 'Password must include at least one uppercase letter.';
    }
    if (!preg_match('/[a-z]/', $password)) {
        return 'Password must include at least one lowercase letter.';
    }
    if (!preg_match('/\d/', $password)) {
        return 'Password must include at least one number.';
    }
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        return 'Password must include at least one symbol.';
    }

    $common = [
        'password', 'password1', '123456', '12345678', 'qwerty', 'letmein',
        'welcome', 'admin@123', 'student@123', 'parent@123', 'canteen@123',
    ];
    if (in_array(strtolower($password), $common, true)) {
        return 'Choose a less common password.';
    }
    return null;
}

/** Format currency. */
function money($amount): string
{
    return CURRENCY . number_format((float)$amount, 2);
}

/** Pretty date/time. */
function dt_fmt(?string $val, string $fmt = 'd M Y, h:i A'): string
{
    if (!$val) return '-';
    $ts = strtotime($val);
    return $ts ? date($fmt, $ts) : '-';
}

/** Log a message (without allowing log injection). */
function app_log(string $msg): void
{
    if (!is_dir(LOG_PATH)) {
        @mkdir(LOG_PATH, 0750, true);
    }
    $msg = str_replace(["\r", "\n"], ' ', $msg);
    @error_log('[' . date('Y-m-d H:i:s') . '] ' . $msg . PHP_EOL, 3, LOG_PATH . 'app.log');
}

/** Write a structured security event without sensitive values. */
function log_security_event(string $event, array $context = []): void
{
    if (!is_dir(LOG_PATH)) {
        @mkdir(LOG_PATH, 0750, true);
    }

    $safe = [];
    foreach ($context as $key => $value) {
        if (in_array(strtolower((string)$key), ['password', 'token', 'csrf', 'secret', 'api_key'], true)) {
            $safe[$key] = '[redacted]';
        } elseif (is_scalar($value) || $value === null) {
            $safe[$key] = $value;
        } else {
            $safe[$key] = '[data]';
        }
    }

    $line = json_encode([
        'time'    => date('c'),
        'event'   => $event,
        'ip'      => client_ip(),
        'user_id' => $_SESSION['user_id'] ?? null,
        'role'    => $_SESSION['role'] ?? null,
        'context' => $safe,
    ], JSON_UNESCAPED_SLASHES);
    if ($line !== false) {
        @file_put_contents(LOG_PATH . 'security.log', $line . PHP_EOL, FILE_APPEND | LOCK_EX);
    }
}

/** Audit log entry. */
function audit(int $adminId, string $action, string $details = ''): void
{
    try {
        $stmt = db()->prepare("INSERT INTO audit_logs (admin_id, action, details, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$adminId, $action, $details]);
    } catch (Throwable $e) {
        app_log('Audit log failed: ' . $e->getMessage());
    }
}

/** Render a view file with given variables. */
function view(string $path, array $data = []): void
{
    extract($data, EXTR_SKIP);
    $full = dirname(__DIR__) . '/views/' . ltrim($path, '/') . '.php';
    if (!is_file($full)) {
        http_response_code(404);
        echo '<h2>View not found: ' . e($path) . '</h2>';
        return;
    }
    require $full;
}

/** Render a view inside a layout (with header/footer). */
function render_with_layout(string $viewPath, array $data = [], string $layout = 'main'): void
{
    $data['__view__'] = $viewPath;
    $data['__layout__'] = $layout;
    extract($data, EXTR_SKIP);

    $layoutHeader = dirname(__DIR__) . '/views/layouts/header.php';
    if (is_file($layoutHeader)) require $layoutHeader;

    $layoutSidebar = dirname(__DIR__) . '/views/layouts/sidebar.php';
    if (is_file($layoutSidebar)) require $layoutSidebar;

    $viewFile = dirname(__DIR__) . '/views/' . ltrim($viewPath, '/') . '.php';
    if (is_file($viewFile)) {
        require $viewFile;
    } else {
        echo '<div class="p-6"><h2>View not found</h2></div>';
    }

    $layoutFooter = dirname(__DIR__) . '/views/layouts/footer.php';
    if (is_file($layoutFooter)) require $layoutFooter;
}

/** JSON response helper. */
function json_response(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/** Read JSON body with a hard size limit. */
function json_input(): array
{
    if (!empty($_SERVER['CONTENT_LENGTH']) && (int)$_SERVER['CONTENT_LENGTH'] > 1048576) {
        return [];
    }
    $body = file_get_contents('php://input');
    if (!$body) return [];
    $data = json_decode($body, true);
    return is_array($data) ? $data : [];
}

// ---------------------------------------------------------------------------
// Rate limiting (file-backed so it survives session resets)
// ---------------------------------------------------------------------------
function rate_limit_file(string $scope, string $identity): string
{
    if (!is_dir(RATE_LIMIT_PATH)) {
        @mkdir(RATE_LIMIT_PATH, 0750, true);
    }
    return RATE_LIMIT_PATH . hash('sha256', $scope . '|' . strtolower($identity)) . '.json';
}

function rate_limit_state(string $file): array
{
    $default = ['count' => 0, 'first' => 0, 'last' => 0, 'locked_until' => 0];
    if (!is_file($file)) {
        return $default;
    }
    $raw = @file_get_contents($file);
    $data = $raw ? json_decode($raw, true) : null;
    if (!is_array($data)) {
        return $default;
    }
    return [
        'count'        => (int)($data['count'] ?? 0),
        'first'        => (int)($data['first'] ?? 0),
        'last'         => (int)($data['last'] ?? 0),
        'locked_until' => (int)($data['locked_until'] ?? 0),
    ];
}

function rate_limit_write(string $file, array $state): void
{
    $json = json_encode($state, JSON_UNESCAPED_SLASHES);
    if ($json === false) return;

    $fp = @fopen($file, 'c+');
    if (!$fp) {
        app_log('rate limit write failed: ' . $file);
        return;
    }
    if (flock($fp, LOCK_EX)) {
        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, $json);
        fflush($fp);
        flock($fp, LOCK_UN);
    }
    fclose($fp);
}

/**
 * Check a rate-limit bucket.
 * @return array{allowed:bool,retry_after:int,remaining:int}
 */
function rate_limit_check(string $scope, string $identity, int $max, int $window, int $lock): array
{
    $state = rate_limit_state(rate_limit_file($scope, $identity));
    $now = time();

    if ($state['locked_until'] > $now) {
        return [
            'allowed'     => false,
            'retry_after' => $state['locked_until'] - $now,
            'remaining'   => 0,
        ];
    }

    if ($state['first'] > 0 && ($now - $state['first']) > $window) {
        $state = ['count' => 0, 'first' => 0, 'last' => 0, 'locked_until' => 0];
    }

    $remaining = max(0, $max - $state['count']);
    return [
        'allowed'     => $remaining > 0,
        'retry_after' => 0,
        'remaining'   => $remaining,
    ];
}

/** Increment a rate-limit bucket after a failed attempt. */
function rate_limit_hit(string $scope, string $identity, int $max, int $window, int $lock): void
{
    $file = rate_limit_file($scope, $identity);
    $fp = @fopen($file, 'c+');
    if (!$fp) {
        app_log('rate limit open failed: ' . $file);
        return;
    }

    if (flock($fp, LOCK_EX)) {
        $raw = stream_get_contents($fp);
        $data = $raw ? json_decode($raw, true) : null;
        $state = is_array($data) ? [
            'count'        => (int)($data['count'] ?? 0),
            'first'        => (int)($data['first'] ?? 0),
            'last'         => (int)($data['last'] ?? 0),
            'locked_until' => (int)($data['locked_until'] ?? 0),
        ] : ['count' => 0, 'first' => 0, 'last' => 0, 'locked_until' => 0];

        $now = time();
        if ($state['locked_until'] > $now) {
            flock($fp, LOCK_UN);
            fclose($fp);
            return;
        }
        if ($state['first'] === 0 || ($now - $state['first']) > $window) {
            $state = ['count' => 0, 'first' => $now, 'last' => 0, 'locked_until' => 0];
        }

        $state['count']++;
        $state['last'] = $now;
        if ($state['count'] >= $max) {
            $state['locked_until'] = $now + $lock;
        }

        $json = json_encode($state, JSON_UNESCAPED_SLASHES);
        if ($json !== false) {
            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, $json);
            fflush($fp);
        }
        flock($fp, LOCK_UN);
    }
    fclose($fp);
}

/** Clear a rate-limit bucket after a successful attempt. */
function rate_limit_clear(string $scope, string $identity): void
{
    @unlink(rate_limit_file($scope, $identity));
}

/** Human-readable retry-after message. */
function rate_limit_message(int $seconds): string
{
    $minutes = max(1, (int)ceil($seconds / 60));
    return 'Too many attempts. Please try again in ' . $minutes . ' minute' . ($minutes === 1 ? '' : 's') . '.';
}

// ---------------------------------------------------------------------------
// Email
// ---------------------------------------------------------------------------
function send_email(string $to, string $subject, string $body): bool
{
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    // The log driver is strictly a local-development convenience. It can never
    // run in production, so reset tokens are never written to disk there.
    if (MAIL_DRIVER === 'log' && APP_ENV !== 'production') {
        if (!is_dir(LOG_PATH)) {
            @mkdir(LOG_PATH, 0750, true);
        }
        $line = '[' . date('c') . '] To: ' . $to . ' | Subject: ' . $subject . PHP_EOL . $body . PHP_EOL . PHP_EOL;
        return @file_put_contents(LOG_PATH . 'mail-dev.log', $line, FILE_APPEND | LOCK_EX) !== false;
    }

    $from = filter_var(MAIL_FROM, FILTER_VALIDATE_EMAIL) ? MAIL_FROM : 'no-reply@localhost';
    $fromName = preg_replace('/[\r\n]+/', ' ', MAIL_FROM_NAME);
    $subject = preg_replace('/[\r\n]+/', ' ', $subject);

    $headers = [
        'From: ' . $fromName . ' <' . $from . '>',
        'Reply-To: ' . $from,
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'X-Mailer: SMEIC',
    ];

    return @mail($to, $subject, $body, implode("\r\n", $headers));
}

// ---------------------------------------------------------------------------
// Wallet helpers
// ---------------------------------------------------------------------------
function get_student_balance(int $studentId): float
{
    $stmt = db()->prepare("SELECT balance FROM wallets WHERE student_id = ?");
    $stmt->execute([$studentId]);
    return (float)($stmt->fetchColumn() ?: 0);
}

function get_parent_balance(int $parentId): float
{
    $stmt = db()->prepare("SELECT wallet_balance FROM parents WHERE id = ?");
    $stmt->execute([$parentId]);
    return (float)($stmt->fetchColumn() ?: 0);
}

/** Push a notification to a user (student or parent or canteen). */
function notify(int $userId, string $userType, string $title, string $message): void
{
    try {
        $stmt = db()->prepare("INSERT INTO notifications (user_id, user_type, title, message, is_read, created_at) VALUES (?, ?, ?, ?, 0, NOW())");
        $stmt->execute([$userId, $userType, $title, $message]);
    } catch (Throwable $e) {
        app_log('notify() failed: ' . $e->getMessage());
    }
}

/** Pickup reminder trigger (called by polling endpoints). */
function send_pickup_reminder(int $orderId): bool
{
    $pdo = db();
    $stmt = $pdo->prepare("SELECT o.*, s.id AS s_id, s.full_name AS s_name FROM orders o JOIN students s ON s.id = o.student_id WHERE o.id = ?");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch();
    if (!$order || $order['status'] !== 'ready') {
        return false;
    }
    if ((int)$order['pickup_reminder_count'] >= PICKUP_REMINDER_MAX) {
        return false;
    }

    // Atomic increment prevents duplicate reminders from concurrent polls.
    $upd = $pdo->prepare("UPDATE orders SET pickup_reminder_count = pickup_reminder_count + 1 WHERE id = ? AND status = 'ready' AND pickup_reminder_count < ?");
    $upd->execute([$orderId, PICKUP_REMINDER_MAX]);
    if ($upd->rowCount() !== 1) {
        return false;
    }

    $count = (int)$order['pickup_reminder_count'] + 1;
    notify(
        (int)$order['s_id'],
        'student',
        'Pickup Reminder #' . $count,
        'Your order ' . $order['order_number'] . ' is ready. Please pick it up from the canteen.'
    );
    return true;
}

/** Dispatch pickup reminders for all eligible ready orders (optionally one student). */
function dispatch_pickup_reminders(?int $studentId = null): int
{
    $pdo = db();
    $sql = "SELECT id FROM orders
            WHERE status = 'ready'
              AND ready_at IS NOT NULL
              AND TIMESTAMPDIFF(SECOND, ready_at, NOW()) >= ?
              AND pickup_reminder_count < ?";
    $params = [PICKUP_REMINDER_AFTER, PICKUP_REMINDER_MAX];
    if ($studentId !== null) {
        $sql .= " AND student_id = ?";
        $params[] = $studentId;
    }
    $sql .= " ORDER BY ready_at ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $count = 0;
    while ($row = $stmt->fetch()) {
        if (send_pickup_reminder((int)$row['id'])) {
            $count++;
        }
    }
    return $count;
}

/** Get active daily special. */
function get_active_special(): ?array
{
    $stmt = db()->prepare("SELECT ds.*, mi.name, mi.description, mi.price, mi.image, mi.category
                            FROM daily_specials ds
                            JOIN menu_items mi ON mi.id = ds.menu_item_id
                            WHERE ds.is_active = 1 AND ds.expires_at > NOW()
                            ORDER BY ds.special_date DESC LIMIT 1");
    $stmt->execute();
    $row = $stmt->fetch();
    return $row ?: null;
}

/** Menu image URL helper. */
function menu_image(?string $filename): string
{
    if (!$filename) return url('assets/img/placeholder.png');
    $path = MENU_UPLOAD_PATH . $filename;
    if (is_file($path)) return MENU_UPLOAD_URL . rawurlencode($filename);
    return url('assets/img/placeholder.png');
}

/** Generate a cryptographically secure, unique 6-digit pickup token. */
function generate_pickup_token(): string
{
    $min = (int)str_repeat('1', TOKEN_LENGTH);
    $max = (int)str_repeat('9', TOKEN_LENGTH);
    $pdo = db();
    $stmt = $pdo->prepare("SELECT 1 FROM orders WHERE pickup_token = ? LIMIT 1");

    for ($i = 0; $i < 25; $i++) {
        $token = (string)random_int($min, $max);
        $stmt->execute([$token]);
        if (!$stmt->fetchColumn()) {
            return $token;
        }
    }
    throw new RuntimeException('Unable to generate a unique pickup token. Please try again.');
}

/** Check if a pickup token is expired. */
function is_token_expired(?string $tokenGeneratedAt): bool
{
    if (!$tokenGeneratedAt) return false;
    $generated = strtotime($tokenGeneratedAt);
    return ($generated + (TOKEN_EXPIRY_HOURS * 3600)) < time();
}

// ---------------------------------------------------------------------------
// Token-verification throttling (file-backed, survives cookie clearing)
// ---------------------------------------------------------------------------
function token_rate_identity(): string
{
    return (int)($_SESSION['user_id'] ?? 0) . '|' . client_ip();
}

/** Rate-limit check for token verification. */
function check_token_rate_limit(): array
{
    return rate_limit_check(
        'token_verify',
        token_rate_identity(),
        TOKEN_VERIFY_MAX_ATTEMPTS,
        TOKEN_VERIFY_LOCKOUT_SECONDS,
        TOKEN_VERIFY_LOCKOUT_SECONDS
    );
}

/** Increment token verification attempt counter. */
function increment_token_rate_limit(): void
{
    rate_limit_hit(
        'token_verify',
        token_rate_identity(),
        TOKEN_VERIFY_MAX_ATTEMPTS,
        TOKEN_VERIFY_LOCKOUT_SECONDS,
        TOKEN_VERIFY_LOCKOUT_SECONDS
    );
}

/** Reset token verification rate limit after success. */
function reset_token_rate_limit(): void
{
    rate_limit_clear('token_verify', token_rate_identity());
}

/** Log token verification attempts without storing the reusable token. */
function log_token_verification(int $orderId, string $token, bool $success, ?int $staffId = null, string $ip = ''): void
{
    try {
        $tokenHash = substr(hash('sha256', $token), 0, 20);
        $pdo = db();
        $pdo->prepare("INSERT INTO token_verification_log (order_id, token, success, staff_id, ip_address, created_at) VALUES (?, ?, ?, ?, ?, NOW())")
            ->execute([$orderId, $tokenHash, $success ? 1 : 0, $staffId, $ip ?: client_ip()]);
    } catch (Throwable $e) {
        app_log('token verification log failed: ' . $e->getMessage());
    }
}
