<?php
declare(strict_types=1);

namespace NaijaSolarShop\Services;

use NaijaSolarShop\Models\AdminUserRepository;

final class AdminAuthService
{
    public function __construct(private readonly AdminUserRepository $admins)
    {
    }

    public function login(string $email, string $password, string $ip): bool
    {
        $email = strtolower(trim($email));
        $secret = $this->applicationSecret();
        $emailHash = hash_hmac('sha256', $email, $secret);
        $ipHash = hash_hmac('sha256', $ip, $secret);
        if ($this->admins->isRateLimited($emailHash, $ipHash)) return false;

        $admin = filter_var($email, FILTER_VALIDATE_EMAIL) ? $this->admins->findByEmail($email) : null;
        if (!$admin || !(bool) $admin['is_active'] || !password_verify($password, (string) $admin['password_hash'])) {
            $this->admins->recordFailedLogin($emailHash, $ipHash);
            return false;
        }

        if (password_needs_rehash((string) $admin['password_hash'], PASSWORD_DEFAULT)) {
            // A successful login is enough to refresh the stored hash. This is not controlled by form input.
            \NaijaSolarShop\Core\Database::connection()->prepare('UPDATE admin_users SET password_hash = ? WHERE id = ?')->execute([password_hash($password, PASSWORD_DEFAULT), $admin['id']]);
        }
        $this->admins->clearFailedLogins($emailHash, $ipHash);
        session_regenerate_id(true);
        $_SESSION['admin_user_id'] = (int) $admin['id'];
        $_SESSION['admin_authenticated_at'] = time();
        return true;
    }

    private function applicationSecret(): string
    {
        $secret = getenv('APP_KEY') ?: '';
        if (strlen($secret) < 32) throw new \RuntimeException('Configure a random APP_KEY of at least 32 characters before using admin sign-in.');
        return $secret;
    }
}
