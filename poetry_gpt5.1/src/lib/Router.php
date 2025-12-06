<?php
class Router {
    private array $routes = [];

    public function get(string $path, callable $handler): void {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, callable $handler): void {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(string $method, string $path) {
        $path = parse_url($path, PHP_URL_PATH);
        foreach ($this->routes[$method] ?? [] as $route => $handler) {
            $pattern = "@^" . preg_replace('@\{([\w]+)\}@', '(?P<$1>[^/]+)', $route) . "$@";
            if (preg_match($pattern, $path, $matches)) {
                return $handler($matches);
            }
        }
        http_response_code(404);
        echo "Not found";
    }
}