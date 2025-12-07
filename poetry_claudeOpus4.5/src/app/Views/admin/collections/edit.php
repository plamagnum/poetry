<div class="card" style="max-width:720px">
    <h1>Редагувати збірку</h1>
    <?php if ($err = flash('error')): ?><div class="flash error"><?= e($err) ?></div><?php endif; ?>
    <form method="post" action="/admin/collections/<?= $collection['id'] ?>">
        <div class="form-group">
            <label>Том</label>
            <select name="volume_id">
                <?php foreach ($volumes as $v): ?>
                    <option value="<?= $v['id'] ?>" <?= $v['id'] == $collection['volume_id'] ? 'selected' : '' ?>><?= e($v['book']['title'] ?? '') ?> / <?= e($v['title']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Назва</label>
            <input type="text" name="title" value="<?= e($collection['title']) ?>">
        </div>
        <div class="form-group">
            <label>Опис</label>
            <textarea name="description"><?= e($collection['description']) ?></textarea>
        </div>
        <button class="btn" type="submit">Оновити</button>
    </form>
</div>