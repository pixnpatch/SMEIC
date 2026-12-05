<?php
// API: manually trigger a pickup reminder for one ready order (canteen/admin only).
declare(strict_types=1);
require_once __DIR__ . '/_bootstrap.php';

$role = (string)($_SESSION['role'] ?? '');
if (empty($_SESSION['user_id']) || !in_array($role, ['canteen', 'admin'], true)) {
    json_response(['ok' => false, 'error' => 'Unauthorized'], 403);
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    json_response(['ok' => false, 'error' => 'Method Not Allowed'], 405);
}
if (!csrf_check()) {
    json_response(['ok' => false, 'error' => 'Invalid CSRF token'], 400);
}

$in = json_input() ?: $_POST;
$id = (int)($in['id'] ?? 0);
if ($id <= 0) {
    json_response(['ok' => false, 'error' => 'Bad id'], 400);
}

// Only ready orders with remaining reminder allowance can be reminded.
$stmt = db()->prepare("SELECT id, status, pickup_reminder_count FROM orders WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$order = $stmt->fetch();
if (!$order || $order['status'] !== 'ready') {
    json_response(['ok' => false, 'error' => 'Order is not ready'], 400);
}
if ((int)$order['pickup_reminder_count'] >= PICKUP_REMINDER_MAX) {
    json_response(['ok' => false, 'error' => 'Reminder limit reached'], 400);
}

$ok = send_pickup_reminder($id);
json_response(['ok' => $ok]);
