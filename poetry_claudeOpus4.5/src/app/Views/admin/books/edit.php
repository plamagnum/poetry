<div class="card" style="max-width:720px">
    <h1>Редагувати книгу</h1>
    <?php if ($err = flash('error')): ?><div class="flash error"><?= e($err) ?></div><?php endif; ?>
    <form method="post" action="/admin/books/<?= $book['id'] ?>">
        <div class="form-group">
            <label>Назва</label>
            <input type="text" name="title" value="<?= e($book['title']) ?>">
        </div>
        <div class="form-group">
            <label>Опис</label>
            <textarea name="description" rows="4"><?= e($book['description']) ?></textarea>
        </div>
        <button class="btn" type="submit">Оновити</button>
    </form>
</div>