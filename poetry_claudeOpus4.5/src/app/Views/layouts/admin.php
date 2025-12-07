<?php
// layouts/admin.php - лейаут адмін-панелі
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin - <?= e($title ?? '') ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="brand"><a href="/" class="brand">Poetry Admin</a></div>
            <nav class="nav">
                <a href="/admin">Панель</a>
                <a href="/admin/books">Книги</a>
                <a href="/admin/volumes">Томи</a>
                <a href="/admin/collections">Збірки</a>
                <a href="/admin/poems">Вірші</a>
                <a href="/admin/logout" style="float:right">Вийти</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <?= $content ?>
    </main>

    <footer class="footer">
        Адмін-панель — <?= date('Y') ?>
    </footer>
</body>
</html>