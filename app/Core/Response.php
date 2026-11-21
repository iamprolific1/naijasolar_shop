<?php
declare(strict_types=1);
namespace NaijaSolarShop\Core;

final class Response
{
    public static function redirect(string $path, int $status = 303): never
    {
        http_response_code($status);
        header('Location: ' . url($path));
        exit;
    }
    public static function notFound(): never { http_response_code(404); echo View::render('pages/not-found'); exit; }
    public static function json(array $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, private');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
        exit;
    }
}
