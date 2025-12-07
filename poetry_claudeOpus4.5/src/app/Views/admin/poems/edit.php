<div class="card" style="max-width:800px">
    <h1>Редагувати вірш</h1>
    <?php if ($err = flash('error')): ?><div class="flash error"><?= e($err) ?></div><?php endif; ?>
    <form method="post" action="/admin/poems/<?= $poem['id'] ?>">
        <div class="form-group">
            <label>Збірка</label>
            <select name="collection_id">
                <?php foreach ($collections as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $c['id'] == $poem['collection_id'] ? 'selected' : '' ?>>
                        <?= e($c['book']['title'] ?? '') ?> / <?= e($c['volume']['title'] ?? '') ?> / <?= e($c['title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Назва</label>
            <input type="text" name="title" value="<?= e($poem['title']) ?>">
        </div>
        <div class="form-group">
            <label>Текст вірша</label>
            <textarea name="content" rows="8"><?= e($poem['content']) ?></textarea>
        </div>
        <div class="form-group">
            <label>Автор</label>
            <input type="text" name="author" value="<?= e($poem['author']) ?>">
        </div>
        <div class="form-group">
            <label>Рік написання</label>
            <input type="text" name="year_written" value="<?= e($poem['year_written'] ?? '') ?>">
        </div>
        <button class="btn" type="submit">Оновити</button>
    </form>
</div>