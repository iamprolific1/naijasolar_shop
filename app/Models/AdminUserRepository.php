<?php
declare(strict_types=1);

namespace NaijaSolarShop\Models;

use NaijaSolarShop\Core\Database;

final class AdminUserRepository
{
    public function findByEmail(string $email): ?array
    {
        $statement = Database::connection()->prepare('SELECT id, email, display_name, password_hash, is_active FROM admin_users WHERE email = ? LIMIT 1');
        $statement->execute([strtolower(trim($email))]);
        $admin = $statement->fetch();
        return $admin ?: null;
    }

    public function findActiveById(int $id): ?array
    {
        $statement = Database::connection()->prepare('SELECT id, email, display_name FROM admin_users WHERE id = ? AND is_active = 1 LIMIT 1');
        $statement->execute([$id]);
        $admin = $statement->fetch();
        return $admin ?: null;
    }

    public function isRateLimited(string $emailHash, string $ipHash): bool
    {
        $statement = Database::connection()->prepare(<<<'SQL'
            SELECT
                (SELECT COUNT(*) FROM admin_login_attempts WHERE email_hash = ? AND attempted_at >= (NOW() - INTERVAL 15 MINUTE)) AS email_attempts,
                (SELECT COUNT(*) FROM admin_login_attempts WHERE ip_hash = ? AND attempted_at >= (NOW() - INTERVAL 15 MINUTE)) AS ip_attempts
            SQL);
        $statement->execute([$emailHash, $ipHash]);
        $counts = $statement->fetch();
        return (int) ($counts['email_attempts'] ?? 0) >= 5 || (int) ($counts['ip_attempts'] ?? 0) >= 20;
    }

    public function recordFailedLogin(string $emailHash, string $ipHash): void
    {
        $pdo = Database::connection();
        $pdo->exec('DELETE FROM admin_login_attempts WHERE attempted_at < (NOW() - INTERVAL 1 DAY)');
        $statement = $pdo->prepare('INSERT INTO admin_login_attempts (email_hash, ip_hash) VALUES (?, ?)');
        $statement->execute([$emailHash, $ipHash]);
    }

    public function clearFailedLogins(string $emailHash, string $ipHash): void
    {
        $statement = Database::connection()->prepare('DELETE FROM admin_login_attempts WHERE email_hash = ? AND ip_hash = ?');
        $statement->execute([$emailHash, $ipHash]);
    }
}
