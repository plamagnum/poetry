<div class="card">
    <h1>Томи</h1>
    <?php if ($msg = flash('success')): ?><div class="flash success"><?= e($msg) ?></div><?php endif; ?>
    <p><a href="/admin/volumes/create" class="btn">Додати том</a></p>

    <?php if ($volumes): ?>
        <ul class="list">
            <?php foreach ($volumes as $v): ?>
                <li>
                    <?= e($v['title']) ?> (<?= e($v['volume_number']) ?>) — <strong><?= e($v['book']['title'] ?? '') ?></strong>
                    <div style="margin-top:6px">
                        <a href="/admin/volumes/<?= $v['id'] ?>/edit" class="btn secondary">Редагувати</a>
                        <form method="post" action="/admin/volumes/<?= $v['id'] ?>/delete" style="display:inline">
                            <button class="btn" type="submit" onclick="return confirm('Видалити том?')">Видалити</button>
                        </form>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Томи відсутні.</p>
    <?php endif; ?>
</div>