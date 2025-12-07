<div class="card">
    <div class="breadcrumbs">
        <a href="/">Книги</a> › 
        <a href="<?= url('/books/' . $book['id']) ?>"><?= e($book['title']) ?></a> › 
        <a href="<?= url('/volumes/' . $volume['id']) ?>"><?= e($volume['title']) ?></a> › 
        <?= e($collection['title']) ?>
    </div>

    <h1><?= e($collection['title']) ?></h1>
    <p class="muted"><?= e($collection['description'] ?? '') ?></p>

    <h3>Вірші</h3>
    <?php if ($poems): ?>
        <ul class="list">
            <?php foreach ($poems as $p): ?>
                <li><a href="<?= url('/poems/' . $p['id']) ?>"><?= e($p['title']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Вірші відсутні.</p>
    <?php endif; ?>
</div>