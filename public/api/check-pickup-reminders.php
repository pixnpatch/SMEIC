<?php
// API: dispatch pickup reminders for orders that have been ready for 3+ minutes.
// Students can only trigger reminders for their own orders; canteen/admin for all.
declare(strict_types=1);
require_once __DIR__ . '/_bootstrap.php';

$role = (string)($_SESSION['role'] ?? '');
if (empty($_SESSION['user_id']) || !in_array($role, ['student', 'canteen', 'admin'], true)) {
    json_response(['ok' => false, 'error' => 'Unauthorized'], 403);
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    json_response(['ok' => false, 'error' => 'Method Not Allowed'], 405);
}
if (!csrf_check()) {
    json_response(['ok' => false, 'error' => 'Invalid CSRF token'], 400);
}

$studentId = $role === 'student' ? (int)$_SESSION['user_id'] : null;
$count = dispatch_pickup_reminders($studentId);
json_response(['ok' => true, 'sent' => $count]);
