<?php

declare(strict_types=1);

namespace App\Core;

use App\Middleware\CsrfMiddleware;
use App\Middleware\Middleware;

final class Router
{
    /** @var list<array{method: string, regex: string, handler: array{class-string, string}, middleware: list<Middleware>}> */
    private array $routes = [];

    /**
     * @param array{class-string, string} $handler
     * @param list<Middleware> $middleware
     */
    public function get(string $pattern, array $handler, array $middleware = []): void
    {
        $this->add('GET', $pattern, $handler, $middleware);
    }

    /**
     * @param array{class-string, string} $handler
     * @param list<Middleware> $middleware
     */
    public function post(string $pattern, array $handler, array $middleware = []): void
    {
        // Semua POST wajib membawa token CSRF, jadi tidak bisa terlupa per route.
        $this->add('POST', $pattern, $handler, [new CsrfMiddleware(), ...$middleware]);
    }

    public function dispatch(Request $request): void
    {
        $allowed = [];

        foreach ($this->routes as $route) {
            if (preg_match($route['regex'], $request->path, $match) !== 1) {
                continue;
            }

            if ($route['method'] !== $request->method) {
                $allowed[] = $route['method'];
                continue;
            }

            foreach ($route['middleware'] as $middleware) {
                $middleware->handle($request);
            }

            [$class, $action] = $route['handler'];
            $params = array_map('intval', array_slice($match, 1));
            (new $class($request))->$action(...$params);

            return;
        }

        if ($allowed !== []) {
            header('Allow: ' . implode(', ', array_unique($allowed)));
            throw new HttpException(405, 'Metode request tidak didukung untuk halaman ini.');
        }

        throw new HttpException(404, 'Halaman yang Anda cari tidak ditemukan.');
    }

    /** Parameter {nama} hanya cocok dengan angka (dipakai untuk ID) dan dikirim sebagai integer. */
    private function add(string $method, string $pattern, array $handler, array $middleware): void
    {
        $this->routes[] = [
            'method' => $method,
            'regex' => '#^' . preg_replace('/\{\w+\}/', '(\d{1,10})', $pattern) . '$#D',
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }
}
