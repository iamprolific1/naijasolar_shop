<?php
declare(strict_types=1);
namespace NaijaSolarShop\Core;

final class Router
{
    private array $routes = [];
    public function get(string $path, callable $handler): void { $this->add('GET', $path, $handler); }
    public function post(string $path, callable $handler): void { $this->add('POST', $path, $handler); }
    private function add(string $method, string $path, callable $handler): void
    {
        $pattern = preg_replace_callback('/\{([a-zA-Z][a-zA-Z0-9_]*)\}/', static fn(array $m) => '(?P<' . $m[1] . '>[^/]+)', $path);
        $this->routes[] = [$method, '#^' . $pattern . '$#', $handler];
    }
    public function dispatch(Request $request): void
    {
        foreach ($this->routes as [$method, $pattern, $handler]) {
            if ($method !== $request->method() || !preg_match($pattern, $request->path(), $matches)) continue;
            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            $handler(...array_values($params));
            return;
        }
        Response::notFound();
    }
}
