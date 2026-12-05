<?php
// Shared bootstrap for /api endpoints. Loads config, starts session, returns
// JSON for any uncaught errors. Each endpoint still validates auth/CSRF/roles.
declare(strict_types=1);

define('SMEIC_API', true);

require_once dirname(__DIR__, 2) . '/config/constants.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/functions.php';

// Force JSON output even on uncaught exceptions.
ini_set('display_errors', '0');
set_exception_handler(function (Throwable $e) {
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
    }
    error_log('[api] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    echo json_encode(['ok' => false, 'error' => 'Server error']);
    exit;
});

send_security_headers();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');

// API sessions use the same idle-timeout policy as page sessions.
if (!session_touch()) {
    json_response(['ok' => false, 'error' => 'Session expired'], 401);
}
