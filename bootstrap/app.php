<?php
declare(strict_types=1);

if (!defined('BASE_PATH')) define('BASE_PATH', dirname(__DIR__));

if (is_file(BASE_PATH . '/.env')) {
    foreach (file(BASE_PATH . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
        [$key, $value] = explode('=', $line, 2);
        $value = trim($value, " \	\n\r\0\x0B\"'");
        if (getenv(trim($key)) === false) putenv(trim($key) . '=' . $value);
    }
}

require BASE_PATH . '/vendor/autoload.php';

$config = require BASE_PATH . '/config/app.php';
if (PHP_SAPI !== 'cli') {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        $sessionDirectory = BASE_PATH . '/storage/sessions';
        if (!is_dir($sessionDirectory) && !mkdir($sessionDirectory, 0775, true) && !is_dir($sessionDirectory)) {
            throw new RuntimeException('Session storage directory could not be created.');
        }
        session_save_path($sessionDirectory);
        session_set_cookie_params([
            'lifetime' => 60 * 60 * 24 * 30,
            'httponly' => true,
            'secure' => $config['session_secure'],
            'samesite' => 'Lax',
            'path' => '/',
        ]);
        ini_set('session.gc_maxlifetime', (string) (60 * 60 * 24 * 30));
        if (!session_start()) throw new RuntimeException('Session could not be started.');
    }
    if (!isset($_SESSION['_started'])) {
        session_regenerate_id(true);
        $_SESSION['_started'] = time();
    }
}

set_exception_handler(static function (Throwable $error) use ($config): void {
    $logDirectory = BASE_PATH . '/storage/logs';
    if (!is_dir($logDirectory)) @mkdir($logDirectory, 0775, true);
    error_log(sprintf("[%s] %s in %s:%d\n%s\n", date(DATE_ATOM), $error->getMessage(), $error->getFile(), $error->getLine(), $error->getTraceAsString()), 3, $logDirectory . '/app.log');
    http_response_code(500);
    if ($config['debug']) {
        echo '<h1>Application error</h1><pre>' . htmlspecialchars($error->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</pre>';
    } else {
        echo 'An unexpected error occurred.';
    }
});

return $config;
