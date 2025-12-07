<div class="card" style="max-width:720px">
    <h1>Додати том</h1>
    <?php if ($err = flash('error')): ?><div class="flash error"><?= e($err) ?></div><?php endif; ?>
    <form method="post" action="/admin/volumes">
        <div class="form-group">
            <label>Книга</label>
            <select name="book_id">
                <option value="0">-- оберіть книгу --</option>
                <?php foreach ($books as $b): ?>
                    <option value="<?= $b['id'] ?>"><?= e($b['title']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Назва тому</label>
            <input type="text" name="title" value="">
        </div>
        <div class="form-group">
            <label>Номер тому</label>
            <input type="text" name="volume_number" value="1">
        </div>
        <div class="form-group">
            <label>Опис</label>
            <textarea name="description"></textarea>
        </div>
        <button class="btn" type="submit">Зберегти</button>
    </form>
</div>