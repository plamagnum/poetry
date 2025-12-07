<div class="card">
    <div class="breadcrumbs">
        <a href="/">Книги</a> › <?= e($book['title']) ?>
    </div>

    <h1><?= e($book['title']) ?></h1>
    <p class="muted"><?= e($book['description'] ?? '') ?></p>

    <h3>Томи</h3>
    <?php if ($volumes): ?>
        <ul class="list">
            <?php foreach ($volumes as $vol): ?>
                <li>
                    <a href="<?= url('/volumes/' . $vol['id']) ?>"><?= e($vol['title']) ?> (том <?= e($vol['volume_number']) ?>)</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Томи відсутні.</p>
    <?php endif; ?>
</div>