<?php
/**
 * Точка входу в додаток
 */

// Підключення bootstrap
require_once __DIR__ . '/../bootstrap.php';

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\BookController;
use App\Controllers\VolumeController;
use App\Controllers\CollectionController;
use App\Controllers\PoemController;
use App\Controllers\Admin\AdminController;
use App\Controllers\Admin\AdminBookController;
use App\Controllers\Admin\AdminVolumeController;
use App\Controllers\Admin\AdminCollectionController;
use App\Controllers\Admin\AdminPoemController;

// Ініціалізація роутера
$router = new Router();

// Публічні маршрути
$router->get('/', HomeController::class, 'index');
$router->get('/books/{id}', BookController::class, 'show');
$router->get('/volumes/{id}', VolumeController::class, 'show');
$router->get('/collections/{id}', CollectionController::class, 'show');
$router->get('/poems/{id}', PoemController::class, 'show');

// Адмін маршрути - авторизація
$router->get('/admin/login', AdminController::class, 'login');
$router->post('/admin/login', AdminController::class, 'login');
$router->get('/admin/logout', AdminController::class, 'logout');
$router->get('/admin', AdminController::class, 'dashboard');

// Адмін маршрути - книги
$router->get('/admin/books', AdminBookController::class, 'index');
$router->get('/admin/books/create', AdminBookController::class, 'create');
$router->post('/admin/books', AdminBookController::class, 'store');
$router->get('/admin/books/{id}/edit', AdminBookController::class, 'edit');
$router->post('/admin/books/{id}', AdminBookController::class, 'update');
$router->post('/admin/books/{id}/delete', AdminBookController::class, 'delete');

// Адмін маршрути - томи
$router->get('/admin/volumes', AdminVolumeController::class, 'index');
$router->get('/admin/volumes/create', AdminVolumeController::class, 'create');
$router->post('/admin/volumes', AdminVolumeController::class, 'store');
$router->get('/admin/volumes/{id}/edit', AdminVolumeController::class, 'edit');
$router->post('/admin/volumes/{id}', AdminVolumeController::class, 'update');
$router->post('/admin/volumes/{id}/delete', AdminVolumeController::class, 'delete');

// Адмін маршрути - збірки
$router->get('/admin/collections', AdminCollectionController::class, 'index');
$router->get('/admin/collections/create', AdminCollectionController::class, 'create');
$router->post('/admin/collections', AdminCollectionController::class, 'store');
$router->get('/admin/collections/{id}/edit', AdminCollectionController::class, 'edit');
$router->post('/admin/collections/{id}', AdminCollectionController::class, 'update');
$router->post('/admin/collections/{id}/delete', AdminCollectionController::class, 'delete');

// Адмін маршрути - вірші
$router->get('/admin/poems', AdminPoemController::class, 'index');
$router->get('/admin/poems/create', AdminPoemController::class, 'create');
$router->post('/admin/poems', AdminPoemController::class, 'store');
$router->get('/admin/poems/{id}/edit', AdminPoemController::class, 'edit');
$router->post('/admin/poems/{id}', AdminPoemController::class, 'update');
$router->post('/admin/poems/{id}/delete', AdminPoemController::class, 'delete');

// Обробка запиту
$router->dispatch();