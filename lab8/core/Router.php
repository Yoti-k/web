<?php
declare(strict_types=1);

/** Простая маршрутизация запросов по имени маршрута. */
final class Router
{
    private array $routes = [];

    public function get(string $route, callable $handler): void
    {
        $this->routes[$route] = $handler;
    }

    public function dispatch(string $route): void
    {
        $handler = $this->routes[$route] ?? null;
        if ($handler === null) {
            http_response_code(404);
            (new View())->render('error/notFound', [
                'title' => 'Страница не найдена',
                'message' => 'Маршрут ' . $route . ' не зарегистрирован.',
            ]);
            return;
        }
        $handler();
    }
}
