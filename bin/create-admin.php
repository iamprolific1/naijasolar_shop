<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/bootstrap/app.php';

$email = strtolower(trim((string) ($argv[1] ?? '')));
$displayName = trim((string) ($argv[2] ?? ''));
$password = getenv('ADMIN_BOOTSTRAP_PASSWORD') ?: '';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
    fwrite(STDERR, "Usage: php bin/create-admin.php <email> <display-name> (provide password through ADMIN_BOOTSTRAP_PASSWORD)\n");
    exit(2);
}
if ($displayName === '' || strlen($displayName) > 150) {
    fwrite(STDERR, "Display name is required and must be 150 characters or fewer.\n");
    exit(2);
}
if (strlen($password) < 12 || strlen($password) > 200) {
    fwrite(STDERR, "Set ADMIN_BOOTSTRAP_PASSWORD to a password between 12 and 200 characters.\n");
    exit(2);
}

$pdo = NaijaSolarShop\Core\Database::connection();
$statement = $pdo->prepare('INSERT INTO admin_users (email, display_name, password_hash, is_active) VALUES (?, ?, ?, 1)');
try {
    $statement->execute([$email, $displayName, password_hash($password, PASSWORD_DEFAULT)]);
    fwrite(STDOUT, "Admin account created for {$email}.\n");
} catch (PDOException $error) {
    if ((string) $error->getCode() === '23000') {
        fwrite(STDERR, "An admin account with that email already exists.\n");
        exit(1);
    }
    throw $error;
} finally {
    putenv('ADMIN_BOOTSTRAP_PASSWORD');
}
