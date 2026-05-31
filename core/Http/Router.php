<?php
namespace Core\Http;

use Core\Container\Container;

class Router
{
    private array $routes = [];

    public function get(string $uri, array $action): void
    {
        $this->register('GET', $uri, $action);
    }

    public function post(string $uri, array $action): void
    {
        $this->register('POST', $uri, $action);
    }

    private function register(string $method, string $uri, array $action): void
    {
        $this->routes[] = compact('method', 'uri', 'action');
    }

    public function dispatch(Request $request, Container $container): Response
    {
        foreach ($this->routes as $route) {
            $params = $this->match($route['method'], $route['uri'], $request);
            if ($params !== null) {
                [$controllerClass, $method] = $route['action'];
                $controller = $container->make($controllerClass);
                return $controller->$method($request, ...$params);
            }
        }
        return Response::html('<h1>404 - Page Not Found</h1>', 404);
    }

    private function match(string $method, string $pattern, Request $request): ?array
    {
        if ($method !== $request->method()) {
            return null;
        }
        $regex = preg_replace('/\{[a-z_]+\}/', '([^/]+)', $pattern);
        if (preg_match("@^{$regex}$@", $request->uri(), $matches)) {
            array_shift($matches);
            return $matches;
        }
        return null;
    }
}
