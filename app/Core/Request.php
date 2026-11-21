<?php
declare(strict_types=1);
namespace NaijaSolarShop\Core;

final class Request
{
    public function method(): string { return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'); }
    public function path(): string
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $base = str_ends_with($script, '/public/index.php')
            ? substr($script, 0, -strlen('/public/index.php'))
            : (str_ends_with($script, '/index.php') ? substr($script, 0, -strlen('/index.php')) : '');
        $base = rtrim($base, '/');
        if ($base !== '' && str_starts_with($path, $base)) $path = substr($path, strlen($base)) ?: '/';
        $path = preg_replace('#^/public(?=/|$)#', '', $path) ?: '/';
        return '/' . trim($path, '/');
    }
    public function input(string $key, mixed $default = null): mixed { return $_POST[$key] ?? $_GET[$key] ?? $default; }
}
