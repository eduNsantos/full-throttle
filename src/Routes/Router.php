<?php

namespace App\Routes;

class Router
{
    private array $routes = [];

    public function get(string $uri, callable $action, array $middlewares = [])
    {
        $this->addRoute('GET', $uri, $action, $middlewares);
    }

    public function post(string $uri, callable $action, array $middlewares = [])
    {
        $this->addRoute('POST', $uri, $action, $middlewares);
    }

    private function addRoute(string $method, string $uri, callable $action, array $middlewares)
    {
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'action' => $action,
            'middlewares' => $middlewares
        ];
    }

    public function dispatch(string $method, string $uri)
    {
        foreach ($this->routes as $route) {

            if ($route['method'] !== $method) {
                continue;
            }

            $pattern = preg_replace('#\{([^}]+)\}#', '([^/]+)', $route['uri']);
            $pattern = "#^{$pattern}$#";

            if (preg_match($pattern, $uri, $matches)) {

                array_shift($matches);

                $request = [
                    'params' => $matches,
                    'uri' => $uri,
                    'method' => $method
                ];

                return $this->runMiddlewares(
                    $route['middlewares'],
                    $request,
                    $route['action']
                );
            }
        }

        http_response_code(404);
        return "Rota não encontrada";
    }

    private function runMiddlewares(array $middlewares, $request, callable $action)
    {
        $next = function ($request) use ($action) {
            return $action($request);
        };

        while ($middleware = array_pop($middlewares)) {

            $next = function ($request) use ($middleware, $next) {
                $instance = new $middleware();
                return $instance->handle($request, $next);
            };
        }

        return $next($request);
    }
}