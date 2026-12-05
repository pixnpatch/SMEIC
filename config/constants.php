<?php
// Application-wide constants. Loaded once by front controller.

// ---------------------------------------------------------------------------
// Optional local overrides (never commit config/local.php).
// Copy config/local.example.php to config/local.php for machine-specific values.
// ---------------------------------------------------------------------------
$localConfig = [];
$localConfigFile = __DIR__ . DIRECTORY_SEPARATOR . 'local.php';
if (is_file($localConfigFile)) {
    $loadedConfig = require $localConfigFile;
    if (is_array($loadedConfig)) {
        $localConfig = $loadedConfig;
    }
}

$configValue = static function (string $key, $default = null) use ($localConfig) {
    $envKey = 'SMEIC_' . strtoupper($key);
    $envValue = getenv($envKey);
    if ($envValue !== false && $envValue !== '') {
        return $envValue;
    }
    return $localConfig[$key] ?? $default;
};

$configBool = static function (string $key, bool $default = false) use ($configValue): bool {
    $value = $configValue($key, $default ? '1' : '0');
    if (is_bool($value)) {
        return $value;
    }
    return in_array(strtolower((string)$value), ['1', 'true', 'yes', 'on'], true);
};

// Application name
define('APP_NAME', 'SMEIC - School Canteen');

// Environment: production (secure default) or local.
define('APP_ENV', (string)$configValue('app_env', 'production'));

// Base URL — override with SMEIC_BASE_URL or config/local.php in production.
$defaultBaseUrl = rtrim((string)$configValue('base_url', 'http://localhost/SMEIC/public'), '/');

// In local development, derive the base URL from the current request so the app
// works over both localhost and a LAN address. Cookies are host-specific, so
// redirects must stay on the host the user actually opened. Production always
// uses the explicitly configured BASE_URL.
if (APP_ENV === 'local' && PHP_SAPI !== 'cli' && !empty($_SERVER['HTTP_HOST'])) {
    $requestHost = (string)$_SERVER['HTTP_HOST'];
    if (preg_match('/^[A-Za-z0-9.\-]+(:\d+)?$/', $requestHost)) {
        $requestScheme = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') ? 'https' : 'http';
        $scriptName = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        $basePath = rtrim(dirname($scriptName), '/');
        if ($basePath === '.' || $basePath === '\\') {
            $basePath = '';
        } elseif (str_ends_with($basePath, '/api')) {
            $basePath = substr($basePath, 0, -4);
        }
        $defaultBaseUrl = $requestScheme . '://' . $requestHost . $basePath;
    }
}

define('BASE_URL', $defaultBaseUrl);

// Force HTTPS redirects (enable only after SSL is working).
define('FORCE_HTTPS', $configBool('force_https', false));

// File system path to the public directory
define('PUBLIC_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR);

// Upload path for menu images
define('UPLOAD_PATH', PUBLIC_PATH . 'assets' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR);
define('MENU_UPLOAD_PATH', UPLOAD_PATH . 'menu' . DIRECTORY_SEPARATOR);
define('MENU_UPLOAD_URL', BASE_URL . '/assets/uploads/menu/');

// Exports / logs
define('EXPORT_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR . 'exports' . DIRECTORY_SEPARATOR);
define('LOG_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR);
define('RATE_LIMIT_PATH', LOG_PATH . 'security' . DIRECTORY_SEPARATOR);

// Mail configuration. Use "log" only on local machines; production always sends mail.
define('MAIL_DRIVER', strtolower((string)$configValue('mail_driver', 'mail')));
define('MAIL_FROM', (string)$configValue('mail_from', 'no-reply@localhost'));
define('MAIL_FROM_NAME', (string)$configValue('mail_from_name', APP_NAME));

// 3-minute pickup reminder window (in seconds)
define('PICKUP_REMINDER_AFTER', 3 * 60);
define('PICKUP_REMINDER_MAX', 3);

// Low-balance threshold for students
define('LOW_BALANCE_THRESHOLD', 50);

// Session security
define('SESSION_NAME', 'SMEIC_SESSID');
define('SESSION_LIFETIME', 60 * 60 * 4); // 4 hours absolute cookie lifetime
define('SESSION_IDLE_TIMEOUT', 60 * 60); // 1 hour inactivity
define('SESSION_REGENERATE_INTERVAL', 30 * 60); // rotate session id every 30 minutes

// Password policy
define('PASSWORD_MIN_LENGTH', 12);
define('PASSWORD_MAX_LENGTH', 128);
define('PASSWORD_HASH_COST', 12);

// Login throttling (per account identifier + IP, and a wider per-IP guard)
define('LOGIN_MAX_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_SECONDS', 900); // 15 minutes
define('LOGIN_IP_MAX_ATTEMPTS', 20);
define('LOGIN_IP_WINDOW_SECONDS', 3600); // 1 hour

// Password reset throttling and token lifetime
define('PASSWORD_RESET_MAX_REQUESTS', 3);
define('PASSWORD_RESET_WINDOW_SECONDS', 3600);
define('PASSWORD_RESET_TOKEN_TTL', 3600);

// Currency (Nepali Rupee)
define('CURRENCY', 'रु');

// Token settings
define('TOKEN_LENGTH', 6);
define('TOKEN_EXPIRY_HOURS', 24);

// Rate limiting for token verification
define('TOKEN_VERIFY_MAX_ATTEMPTS', 5);
define('TOKEN_VERIFY_LOCKOUT_SECONDS', 900); // 15 minutes

// Timezone (Nepal)
date_default_timezone_set('Asia/Kathmandu');
