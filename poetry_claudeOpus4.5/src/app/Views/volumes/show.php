<div class="card">
    <div class="breadcrumbs">
        <a href="/">Книги</a> › <a href="<?= url('/books/' . $book['id']) ?>"><?= e($book['title']) ?></a> › <?= e($volume['title']) ?>
    </div>

    <h1><?= e($volume['title']) ?> (том <?= e($volume['volume_number']) ?>)</h1>
    <p class="muted"><?= e($volume['description'] ?? '') ?></p>

    <h3>Збірки</h3>
    <?php if ($collections): ?>
        <ul class="list">
            <?php foreach ($collections as $c): ?>
                <li>
                    <a href="<?= url('/collections/' . $c['id']) ?>"><?= e($c['title']) ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Збірки відсутні.</p>
    <?php endif; ?>
</div>