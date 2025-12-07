<div class="card" style="max-width:720px">
    <h1>Додати книгу</h1>
    <?php if ($err = flash('error')): ?><div class="flash error"><?= e($err) ?></div><?php endif; ?>
    <form method="post" action="/admin/books">
        <div class="form-group">
            <label>Назва</label>
            <input type="text" name="title" value="">
        </div>
        <div class="form-group">
            <label>Опис</label>
            <textarea name="description" rows="4"></textarea>
        </div>
        <button class="btn" type="submit">Зберегти</button>
    </form>
</div>