<?php
/**
 * Bootstrap файл - ініціалізація додатку
 */

// Автозавантаження класів (простий PSR-4-подібний)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Запуск сесії
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Завантаження конфігурації БД і ініціалізація PDO
$dbConfig = require __DIR__ . '/config/database.php';
\App\Core\Database::initialize($dbConfig);

// Хелпери
if (! function_exists('e')) {
    function e($string) {
        return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
    }
}

if (! function_exists('url')) {
    function url($path = '') {
        return '/' . ltrim($path, '/');
    }
}

if (! function_exists('isAdmin')) {
    function isAdmin() {
        return isset($_SESSION['admin_id']);
    }
}

if (! function_exists('flash')) {
    function flash($key) {
        if (isset($_SESSION['flash'][$key])) {
            $message = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $message;
        }
        return null;
    }
}

if (! function_exists('setFlash')) {
    function setFlash($key, $message) {
        $_SESSION['flash'][$key] = $message;
    }
}