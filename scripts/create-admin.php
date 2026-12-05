<?php
/**
 * CLI account installer.
 *
 * Creates or resets the admin account, or the canteen manager account, with a
 * strong password. Run from the project root:
 *
 *   php scripts/create-admin.php --email=admin@example.com
 *   php scripts/create-admin.php --role=canteen --email=manager@example.com --name="Canteen Manager"
 *
 * Optional: --password="..." (must meet the application password policy).
 * When omitted, a strong password is generated and printed once.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('This script can only be run from the command line.');
}

require_once dirname(__DIR__) . '/config/constants.php';
require_once dirname(__DIR__) . '/config/database.php';

function installer_fail(string $message): void
{
    fwrite(STDERR, 'Error: ' . $message . PHP_EOL);
    exit(1);
}

function installer_password_error(string $password): ?string
{
    $length = strlen($password);
    if ($length < PASSWORD_MIN_LENGTH) return 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters.';
    if ($length > PASSWORD_MAX_LENGTH) return 'Password must be at most ' . PASSWORD_MAX_LENGTH . ' characters.';
    if (!preg_match('/[A-Z]/', $password)) return 'Password must include an uppercase letter.';
    if (!preg_match('/[a-z]/', $password)) return 'Password must include a lowercase letter.';
    if (!preg_match('/\d/', $password)) return 'Password must include a number.';
    if (!preg_match('/[^A-Za-z0-9]/', $password)) return 'Password must include a symbol.';
    return null;
}

function installer_generate_password(int $length = 20): string
{
    $sets = ['ABCDEFGHJKLMNPQRSTUVWXYZ', 'abcdefghijkmnopqrstuvwxyz', '23456789', '@#$%&*!?'];
    $chars = [];
    foreach ($sets as $set) {
        $chars[] = $set[random_int(0, strlen($set) - 1)];
    }
    $all = implode('', $sets);
    while (count($chars) < $length) {
        $chars[] = $all[random_int(0, strlen($all) - 1)];
    }
    for ($i = count($chars) - 1; $i > 0; $i--) {
        $j = random_int(0, $i);
        [$chars[$i], $chars[$j]] = [$chars[$j], $chars[$i]];
    }
    return implode('', $chars);
}

$options = getopt('', ['role::', 'email:', 'name::', 'password::']);
$role = strtolower(trim((string)($options['role'] ?? 'admin')));
$email = strtolower(trim((string)($options['email'] ?? '')));
$name = trim((string)($options['name'] ?? 'Canteen Manager'));
$password = (string)($options['password'] ?? '');

if (!in_array($role, ['admin', 'canteen'], true)) {
    installer_fail('--role must be "admin" or "canteen".');
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    installer_fail('Provide a valid --email address.');
}

$passwordWasGenerated = false;
if ($password === '') {
    $password = installer_generate_password(20);
    $passwordWasGenerated = true;
} else {
    $policyError = installer_password_error($password);
    if ($policyError !== null) {
        installer_fail($policyError);
    }
}

$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => PASSWORD_HASH_COST]);
if (!is_string($hash) || $hash === '') {
    installer_fail('Could not hash the password.');
}

$pdo = db();
$pdo->beginTransaction();

try {
    if ($role === 'admin') {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE role = 'admin' ORDER BY id ASC LIMIT 1");
        $stmt->execute();
        $existingId = (int)($stmt->fetchColumn() ?: 0);

        if ($existingId > 0) {
            $pdo->prepare("UPDATE users SET email = ?, password = ?, force_password_change = 1, is_active = 1 WHERE id = ?")
                ->execute([$email, $hash, $existingId]);
        } else {
            $pdo->prepare("INSERT INTO users (role, ref_id, email, password, force_password_change, is_active) VALUES ('admin', 0, ?, ?, 1, 1)")
                ->execute([$email, $hash]);
        }
    } else {
        $stmt = $pdo->prepare("SELECT id FROM canteen_staff WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $staffId = (int)($stmt->fetchColumn() ?: 0);

        if ($staffId === 0) {
            $baseUsername = preg_replace('/[^a-z0-9._-]/', '', strtok($email, '@') ?: 'manager');
            $username = substr($baseUsername !== '' ? $baseUsername : 'manager', 0, 40);
            $suffix = 0;
            $check = $pdo->prepare("SELECT id FROM canteen_staff WHERE username = ? LIMIT 1");
            while (true) {
                $candidate = $suffix === 0 ? $username : $username . $suffix;
                $check->execute([$candidate]);
                if (!$check->fetch()) {
                    $username = $candidate;
                    break;
                }
                $suffix++;
                if ($suffix > 99) {
                    installer_fail('Could not allocate a unique staff username.');
                }
            }

            $pdo->prepare("INSERT INTO canteen_staff (full_name, email, phone, username, password, force_password_change, is_active, role, can_verify_tokens, can_complete_orders, can_view_pending_orders)
                           VALUES (?, ?, NULL, ?, ?, 1, 1, 'manager', 1, 1, 1)")
                ->execute([$name !== '' ? $name : 'Canteen Manager', $email, $username, $hash]);
            $staffId = (int)$pdo->lastInsertId();
        } else {
            $pdo->prepare("UPDATE canteen_staff SET password = ?, force_password_change = 1, is_active = 1, role = 'manager' WHERE id = ?")
                ->execute([$hash, $staffId]);
        }

        $user = $pdo->prepare("SELECT id FROM users WHERE role = 'canteen' AND ref_id = ? LIMIT 1");
        $user->execute([$staffId]);
        $userId = (int)($user->fetchColumn() ?: 0);

        if ($userId > 0) {
            $pdo->prepare("UPDATE users SET email = ?, password = ?, force_password_change = 1, is_active = 1 WHERE id = ?")
                ->execute([$email, $hash, $userId]);
        } else {
            $pdo->prepare("INSERT INTO users (role, ref_id, email, password, force_password_change, is_active) VALUES ('canteen', ?, ?, ?, 1, 1)")
                ->execute([$staffId, $email, $hash]);
        }
    }

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    installer_fail('Database update failed: ' . $e->getMessage());
}

echo PHP_EOL;
echo ucfirst($role) . ' account ready.' . PHP_EOL;
echo 'Email:    ' . $email . PHP_EOL;
if ($passwordWasGenerated) {
    echo 'Password: ' . $password . PHP_EOL;
    echo 'Store this password securely — it is shown only once.' . PHP_EOL;
} else {
    echo 'Password: (the value supplied with --password)' . PHP_EOL;
}
echo 'The account must change its password at first login.' . PHP_EOL . PHP_EOL;
