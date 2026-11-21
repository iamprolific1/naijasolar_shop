<?php
declare(strict_types=1);

namespace NaijaSolarShop\Controllers;

use NaijaSolarShop\Core\Request;
use NaijaSolarShop\Core\Response;
use NaijaSolarShop\Core\View;
use NaijaSolarShop\Models\AdminUserRepository;
use NaijaSolarShop\Services\AdminAuthService;

final class AdminAuthController extends Controller
{
    private AdminUserRepository $admins;
    private AdminAuthService $auth;

    public function __construct()
    {
        $this->admins = new AdminUserRepository();
        $this->auth = new AdminAuthService($this->admins);
    }

    public function loginForm(): void
    {
        if ($this->currentAdmin()) Response::redirect('/admin/dashboard');
        $data = [
            'title' => 'Admin sign in',
            'currentPath' => (new Request())->path(),
            'loginError' => $_SESSION['_admin_login_error'] ?? null,
            'loginEmail' => $_SESSION['_admin_login_email'] ?? '',
        ];
        $content = View::render('admin/login', $data, false);
        echo View::render('admin/layout', $data + ['content' => $content, 'admin' => null], false);
        unset($_SESSION['_admin_login_error'], $_SESSION['_admin_login_email']);
    }

    public function login(): never
    {
        verify_csrf();
        $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        if (strlen((string) (getenv('APP_KEY') ?: '')) < 32) {
            $_SESSION['_admin_login_error'] = 'Admin sign-in is not configured. Set a random APP_KEY of at least 32 characters on the server.';
            Response::redirect('/admin');
        }
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        if ($this->auth->login($email, $password, $ip)) Response::redirect('/admin/dashboard');

        $_SESSION['_admin_login_email'] = substr($email, 0, 254);
        $_SESSION['_admin_login_error'] = 'We could not sign you in. Check your details or try again later.';
        Response::redirect('/admin');
    }

    public function logout(): never
    {
        verify_csrf();
        unset($_SESSION['admin_user_id'], $_SESSION['admin_authenticated_at']);
        session_regenerate_id(true);
        Response::redirect('/admin');
    }

    public function currentAdmin(): ?array
    {
        $id = filter_var($_SESSION['admin_user_id'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $id === null || $id < 1) return null;
        $authenticatedAt = (int) ($_SESSION['admin_authenticated_at'] ?? 0);
        if ($authenticatedAt < 1 || time() - $authenticatedAt > 8 * 60 * 60) {
            unset($_SESSION['admin_user_id'], $_SESSION['admin_authenticated_at']);
            return null;
        }
        $admin = $this->admins->findActiveById((int) $id);
        if (!$admin) unset($_SESSION['admin_user_id'], $_SESSION['admin_authenticated_at']);
        return $admin;
    }

    public function requireAdmin(): array
    {
        $admin = $this->currentAdmin();
        if (!$admin) Response::redirect('/admin');
        return $admin;
    }
}
