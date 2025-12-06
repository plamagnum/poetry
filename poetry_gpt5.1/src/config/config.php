<?php
return [
    'db' => [
        'host' => getenv('DB_HOST') ?: 'db',
        'name' => getenv('DB_NAME') ?: 'poems',
        'user' => getenv('DB_USER') ?: 'poems_user',
        'pass' => getenv('DB_PASS') ?: 'poems_pass',
        'charset' => 'utf8mb4',
    ],
    'admin' => [
        'session_key' => 'admin_auth',
        'csrf_key' => 'csrf_token',
    ],
];