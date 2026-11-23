<?php
declare(strict_types=1);

namespace App\Routing;

use App\Http\Response;
use Closure;

final class Router
{
    /** @var list<Route> */
    private array $routes = [];

    public function add(string $method, string $pattern, Closure $handler): void
    {
        $this->routes[] = new Route(strtoupper($method), $pattern, $handler);
    }

    public function get(string $pattern, Closure $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }

    public function post(string $pattern, Closure $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }

    public function dispatch(string $method, string $path): Response
    {
        $allowedMethods = [];

        foreach ($this->routes as $route) {
            $params = $route->match($method, $path);
            if ($params !== null) {
                return ($route->handler)(...$params);
            }

            if ($route->matchesPath($path) !== null) {
                $allowedMethods[] = $route->method;
            }
        }

        if ($allowedMethods !== []) {
            $allowed = implode(', ', array_unique($allowedMethods));
            return Response::html(
                '<h1>405 Method Not Allowed</h1><p>Разрешённые методы: ' . htmlspecialchars($allowed, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>',
                405,
                ['Allow' => $allowed],
            );
        }

        return Response::html('<h1>404 Страница не найдена</h1>', 404);
    }
}