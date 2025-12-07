<div class="card">
    <h1>Вірші</h1>
    <?php if ($msg = flash('success')): ?><div class="flash success"><?= e($msg) ?></div><?php endif; ?>
    <p><a href="/admin/poems/create" class="btn">Додати вірш</a></p>

    <?php if ($poems): ?>
        <ul class="list">
            <?php foreach ($poems as $p): ?>
                <li>
                    <?= e($p['title']) ?> — <?= e($p['collection']['title'] ?? '') ?>
                    <div style="margin-top:6px">
                        <a href="/admin/poems/<?= $p['id'] ?>/edit" class="btn secondary">Редагувати</a>
                        <form method="post" action="/admin/poems/<?= $p['id'] ?>/delete" style="display:inline">
                            <button class="btn" type="submit" onclick="return confirm('Видалити вірш?')">Видалити</button>
                        </form>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Вірші відсутні.</p>
    <?php endif; ?>
</div>