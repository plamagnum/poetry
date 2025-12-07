<?php
// layouts/main.php - основний лейаут для публічної частини
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e($title ?? 'Poetry Website') ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="brand"><a href="/" class="brand">Бібліотека поезії</a></div>
            <nav class="nav">
                <a href="/">Книги</a>
                <a href="/admin">Адмін</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <?= $content ?>
    </main>

    <footer class="footer">
        © <?= date('Y') ?> — Poetry Website
    </footer>
</body>
</html>