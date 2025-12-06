<?php
/**
 * Bootstrap файл - ініціалізація додатку
 */

// Автозавантаження класів
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/app/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relativeClass = substr($class, $len);
    $file = $baseDir .  str_replace('\\', '/', $relativeClass) .  '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Запуск сесії
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Завантаження конфігурації
$dbConfig = require __DIR__ . '/config/database.php';

// Ініціалізація бази даних
\App\Core\Database::initialize($dbConfig);

// Функція для безпечного виводу HTML
function e($string) {
    return htmlspecialchars($string ??  '', ENT_QUOTES, 'UTF-8');
}

// Функція для генерації URL
function url($path = '') {
    return '/' . ltrim($path, '/');
}

// Функція для перевірки авторизації адміна
function isAdmin() {
    return isset($_SESSION['admin_id']);
}

// Функція для отримання flash-повідомлень
function flash($key) {
    if (isset($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }
    return null;
}

// Функція для встановлення flash-повідомлень
function setFlash($key, $message) {
    $_SESSION['flash'][$key] = $message;
}