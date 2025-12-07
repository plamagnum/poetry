<div class="card">
    <h1>Збірки</h1>
    <?php if ($msg = flash('success')): ?><div class="flash success"><?= e($msg) ?></div><?php endif; ?>
    <p><a href="/admin/collections/create" class="btn">Додати збірку</a></p>

    <?php if ($collections): ?>
        <ul class="list">
            <?php foreach ($collections as $c): ?>
                <li>
                    <?= e($c['title']) ?> — <strong><?= e($c['book']['title'] ?? '') ?> / <?= e($c['volume']['title'] ?? '') ?></strong>
                    <div style="margin-top:6px">
                        <a href="/admin/collections/<?= $c['id'] ?>/edit" class="btn secondary">Редагувати</a>
                        <form method="post" action="/admin/collections/<?= $c['id'] ?>/delete" style="display:inline">
                            <button class="btn" type="submit" onclick="return confirm('Видалити збірку?')">Видалити</button>
                        </form>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Збірки відсутні.</p>
    <?php endif; ?>
</div>