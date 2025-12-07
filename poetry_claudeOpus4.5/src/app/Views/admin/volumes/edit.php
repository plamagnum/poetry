<div class="card" style="max-width:720px">
    <h1>Редагувати том</h1>
    <?php if ($err = flash('error')): ?><div class="flash error"><?= e($err) ?></div><?php endif; ?>
    <form method="post" action="/admin/volumes/<?= $volume['id'] ?>">
        <div class="form-group">
            <label>Книга</label>
            <select name="book_id">
                <?php foreach ($books as $b): ?>
                    <option value="<?= $b['id'] ?>" <?= $b['id'] == $volume['book_id'] ? 'selected' : '' ?>><?= e($b['title']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Назва тому</label>
            <input type="text" name="title" value="<?= e($volume['title']) ?>">
        </div>
        <div class="form-group">
            <label>Номер тому</label>
            <input type="text" name="volume_number" value="<?= e($volume['volume_number']) ?>">
        </div>
        <div class="form-group">
            <label>Опис</label>
            <textarea name="description"><?= e($volume['description']) ?></textarea>
        </div>
        <button class="btn" type="submit">Оновити</button>
    </form>
</div>