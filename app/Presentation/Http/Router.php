<?php

declare(strict_types=1);

namespace App\Presentation\Http;

use App\Presentation\Http\Middleware\MiddlewareInterface;

/**
 * Router simples baseado em correspondência exata de método + caminho.
 *
 * Não há necessidade de segmentos dinâmicos: todas as rotas do sistema
 * são estáticas (ver seção 16 da especificação).
 */
final class Router
{
    /**
     * @var array<string, array{handler: callable(Request): Response, middlewares: MiddlewareInterface[]}>
     */
    private array $routes = [];

    /**
     * @param callable(Request): Response $handler
     * @param MiddlewareInterface[] $middlewares
     */
    public function get(string $path, callable $handler, array $middlewares = []): void
    {
        $this->add('GET', $path, $handler, $middlewares);
    }

    /**
     * @param callable(Request): Response $handler
     * @param MiddlewareInterface[] $middlewares
     */
    public function post(string $path, callable $handler, array $middlewares = []): void
    {
        $this->add('POST', $path, $handler, $middlewares);
    }

    /**
     * @param callable(Request): Response $handler
     * @param MiddlewareInterface[] $middlewares
     */
    private function add(string $method, string $path, callable $handler, array $middlewares): void
    {
        $key = $this->routeKey($method, $path);

        $this->routes[$key] = [
            'handler' => $handler,
            'middlewares' => $middlewares,
        ];
    }

    public function dispatch(Request $request): Response
    {
        $key = $this->routeKey($request->method(), $request->path());
        $route = $this->routes[$key] ?? null;

        if ($route === null) {
            return Response::html('Página não encontrada.', 404);
        }

        $pipeline = array_reduce(
            array_reverse($route['middlewares']),
            static function (callable $next, MiddlewareInterface $middleware): callable {
                return static fn (Request $request): Response => $middleware->handle($request, $next);
            },
            static fn (Request $request): Response => ($route['handler'])($request),
        );

        return $pipeline($request);
    }

    private function routeKey(string $method, string $path): string
    {
        $normalizedPath = rtrim($path, '/') === '' ? '/' : rtrim($path, '/');

        return strtoupper($method) . ' ' . $normalizedPath;
    }
}
