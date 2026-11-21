<?php
declare(strict_types=1);
namespace NaijaSolarShop\Core;

final class View
{
    public static function render(string $view, array $data = [], bool $layout = true): string
    {
        $file = BASE_PATH . '/resources/views/' . $view . '.php';
        if (!is_file($file)) throw new \RuntimeException('View not found: ' . $view);
        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        $content = (string) ob_get_clean();
        if (!$layout) return $content;
        ob_start();
        require BASE_PATH . '/resources/views/layouts/app.php';
        return (string) ob_get_clean();
    }
}
