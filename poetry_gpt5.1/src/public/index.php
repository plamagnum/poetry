<?php
session_start();

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../lib/helpers.php'; 
require __DIR__ . '/../lib/Database.php';
require __DIR__ . '/../lib/Router.php';
require __DIR__ . '/../lib/View.php';
require __DIR__ . '/../lib/Csrf.php';
require __DIR__ . '/../lib/Validation.php';
require __DIR__ . '/../modules/Library.php';
require __DIR__ . '/../modules/Admin.php';

$config = require __DIR__ . '/../config/config.php';
$db = new Database($config['db']);
$router = new Router();
$library = new Library($db);
$admin = new Admin($db, $config);

// Публічні маршрути
$router->get('/', fn() => $library->books());
$router->get('/book/{id}', fn($p) => $library->volumes($p));
$router->get('/volume/{id}', fn($p) => $library->collections($p));
$router->get('/collection/{id}', fn($p) => $library->collectionPoems($p));
$router->get('/poem/{id}', fn($p) => $library->poem($p));

// Адмін маршрути
$router->get('/admin', fn() => $admin->dashboard());
$router->post('/admin/book/save', fn() => $admin->saveBook());
$router->get('/admin/book/delete/{id}', fn($p) => $admin->deleteBook($p));

$router->post('/admin/volume/save', fn() => $admin->saveVolume());
$router->get('/admin/volume/delete/{id}', fn($p) => $admin->deleteVolume($p));

$router->post('/admin/collection/save', fn() => $admin->saveCollection());
$router->get('/admin/collection/delete/{id}', fn($p) => $admin->deleteCollection($p));

$router->post('/admin/poem/save', fn() => $admin->savePoem());
$router->get('/admin/poem/delete/{id}', fn($p) => $admin->deletePoem($p));

$router->get('/admin/login', fn() => $admin->loginForm());
$router->post('/admin/login', fn() => $admin->login());
$router->get('/admin/logout', fn() => $admin->logout());

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);