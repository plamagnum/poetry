<?php
namespace App\Core;

/**
 * Клас маршрутизації
 */
class Router
{
    private array $routes = [];
    private array $params = [];
    
    /**
     * Додавання маршруту GET
     */
    public function get(string $path, string $controller, string $action): self
    {
        $this->addRoute('GET', $path, $controller, $action);
        return $this;
    }
    
    /**
     * Додавання маршруту POST
     */
    public function post(string $path, string $controller, string $action): self
    {
        $this->addRoute('POST', $path, $controller, $action);
        return $this;
    }
    
    /**
     * Додавання маршруту
     */
    private function addRoute(string $method, string $path, string $controller, string $action): void
    {
        // Перетворення шляху в регулярний вираз
        $pattern = preg_replace('/\{([a-zA-Z]+)\}/', '(?P<$1>[0-9]+)', $path);
        $pattern = '#^' . $pattern . '$#';
        
        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'path' => $path,
            'controller' => $controller,
            'action' => $action
        ];
    }
    
    /**
     * Обробка запиту
     */
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = rtrim($uri, '/') ?: '/';
        
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            
            if (preg_match($route['pattern'], $uri, $matches)) {
                // Витягуємо параметри
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                
                $controllerClass = $route['controller'];
                $action = $route['action'];
                
                if (! class_exists($controllerClass)) {
                    $this->notFound();
                    return;
                }
                
                $controller = new $controllerClass();
                
                if (! method_exists($controller, $action)) {
                    $this->notFound();
                    return;
                }
                
                // Виклик методу контролера з параметрами
                call_user_func_array([$controller, $action], $params);
                return;
            }
        }
        
        $this->notFound();
    }
    
    /**
     * Обробка 404 помилки
     */
    private function notFound(): void
    {
        http_response_code(404);
        require __DIR__ . '/../Views/errors/404.php';
    }
}