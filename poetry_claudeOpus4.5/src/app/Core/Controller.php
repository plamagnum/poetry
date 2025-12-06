<?php
namespace App\Core;

/**
 * Базовий клас контролера
 */
abstract class Controller
{
    protected array $data = [];
    
    /**
     * Рендеринг представлення
     */
    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        $this->data = array_merge($this->data, $data);
        extract($this->data);
        
        $viewPath = __DIR__ . '/../Views/' . $view .  '.php';
        $layoutPath = __DIR__ . '/../Views/layouts/' . $layout . '.php';
        
        if (! file_exists($viewPath)) {
            die("Представлення не знайдено: $view");
        }
        
        // Буферизація контенту
        ob_start();
        require $viewPath;
        $content = ob_get_clean();
        
        // Рендеринг з layout
        if (file_exists($layoutPath)) {
            require $layoutPath;
        } else {
            echo $content;
        }
    }
    
    /**
     * Редирект на URL
     */
    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
    
    /**
     * Отримання POST-даних
     */
    protected function getPost(string $key = null, $default = null)
    {
        if ($key === null) {
            return $_POST;
        }
        return $_POST[$key] ?? $default;
    }
    
    /**
     * Отримання GET-даних
     */
    protected function getQuery(string $key = null, $default = null)
    {
        if ($key === null) {
            return $_GET;
        }
        return $_GET[$key] ?? $default;
    }
    
    /**
     * Перевірка методу запиту
     */
    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
    
    /**
     * Відображення помилки 404
     */
    protected function notFound(): void
    {
        http_response_code(404);
        echo '<h1>404 - Сторінку не знайдено</h1>';
        exit;
    }
}