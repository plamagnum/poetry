<div class="card">
    <h1>Книги</h1>
    <?php if ($msg = flash('success')): ?><div class="flash success"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($err = flash('error')): ?><div class="flash error"><?= e($err) ?></div><?php endif; ?>

    <p><a href="/admin/books/create" class="btn">Додати книгу</a></p>

    <?php if ($books): ?>
        <table style="width:100%;border-collapse:collapse">
            <thead>
                <tr style="text-align:left">
                    <th>Назва</th><th>Опис</th><th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $b): ?>
                    <tr>
                        <td><?= e($b['title']) ?></td>
                        <td><?= e($b['description'] ?? '') ?></td>
                        <td>
                            <a href="/admin/books/<?= $b['id'] ?>/edit" class="btn secondary">Редагувати</a>
                            <form method="post" action="/admin/books/<?= $b['id'] ?>/delete" style="display:inline">
                                <button class="btn" type="submit" onclick="return confirm('Видалити книгу?')">Видалити</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Книги відсутні</p>
    <?php endif; ?>
</div>