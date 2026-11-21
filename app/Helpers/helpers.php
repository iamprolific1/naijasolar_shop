<?php
declare(strict_types=1);

function e(mixed $value): string { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $path = '/'): string
{
    $base = rtrim((string) (require BASE_PATH . '/config/app.php')['url'], '/');
    if ($base === '') {
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $base = str_ends_with($script, '/public/index.php')
            ? substr($script, 0, -strlen('/public/index.php'))
            : (str_ends_with($script, '/index.php') ? substr($script, 0, -strlen('/index.php')) : '');
        $base = rtrim($base, '/');
    }
    return $base . '/' . ltrim($path, '/');
}
function asset(string $path): string { return url('/assets/' . ltrim($path, '/')); }
function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return (string) $_SESSION['_csrf'];
}
function verify_csrf(): void
{
    $token = (string) ($_POST['_token'] ?? '');
    if (!hash_equals(csrf_token(), $token)) {
        error_log('[csrf] rejected request for ' . (string) ($_SERVER['REQUEST_URI'] ?? 'unknown'));
        http_response_code(403);
        if (str_contains(strtolower((string) ($_SERVER['HTTP_ACCEPT'] ?? '')), 'application/json')) {
            header('Content-Type: application/json; charset=utf-8');
            header('Cache-Control: no-store, private');
            exit(json_encode(['ok'=>false,'message'=>'Your session expired. Refresh the page and submit your enquiry again.'], JSON_UNESCAPED_SLASHES));
        }
        exit('Your session expired. Please go back and try again.');
    }
}
