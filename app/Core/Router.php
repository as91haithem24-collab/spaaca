<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, $handler): void { $this->add('GET', $path, $handler); }
    public function post(string $path, $handler): void { $this->add('POST', $path, $handler); }
    public function put(string $path, $handler): void { $this->add('PUT', $path, $handler); }
    public function delete(string $path, $handler): void { $this->add('DELETE', $path, $handler); }

    private function add(string $method, string $path, $handler): void
    {
        // {lang} is special-cased to only match supported locales (ar|en).
        // Without this, "/{lang}" would greedily match ANY single-segment
        // path (e.g. "/menu", "/whatever") and silently render the homepage
        // instead of a proper 404 or the real route for that path.
        $locales = implode('|', array_map('preg_quote', Lang::supportedLocales()));
        $pattern = preg_replace('#\{lang\}#', '(?P<lang>' . $locales . ')', $path);

        // Any other {param} segment stays generic.
        $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern);

        $this->routes[] = [
            'method'  => $method,
            'pattern' => '#^' . $pattern . '$#u',
            'handler' => $handler,
        ];
    }

    public function dispatch(Request $request): void
    {
        $path = rtrim($request->path, '/') ?: '/';
        $pathMatchedDifferentMethod = false;

        foreach ($this->routes as $route) {
            if (!preg_match($route['pattern'], $path, $matches)) {
                continue;
            }

            if ($route['method'] !== $request->method) {
                $pathMatchedDifferentMethod = true;
                continue;
            }

            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            $request->params = $params;

            [$controllerClass, $action] = $route['handler'];

            if (!class_exists($controllerClass) || !method_exists($controllerClass, $action)) {
                error_log("[Router] Missing handler {$controllerClass}::{$action}");
                Response::serverError();
                return;
            }

            $controller = new $controllerClass();
            $controller->$action($request, ...array_values($params));
            return;
        }

        if ($pathMatchedDifferentMethod) {
            Response::methodNotAllowed();
            return;
        }

        Response::notFound();
    }
}
