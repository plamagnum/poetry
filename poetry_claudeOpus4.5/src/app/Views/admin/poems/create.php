<div class="card" style="max-width:800px">
    <h1>Додати вірш</h1>
    <?php if ($err = flash('error')): ?><div class="flash error"><?= e($err) ?></div><?php endif; ?>
    <form method="post" action="/admin/poems">
        <div class="form-group">
            <label>Збірка</label>
            <select name="collection_id">
                <option value="0">-- оберіть збірку --</option>
                <?php foreach ($collections as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= e($c['book']['title'] ?? '') ?> / <?= e($c['volume']['title'] ?? '') ?> / <?= e($c['title']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Назва</label>
            <input type="text" name="title" value="">
        </div>
        <div class="form-group">
            <label>Текст вірша</label>
            <textarea name="content" rows="8"></textarea>
        </div>
        <div class="form-group">
            <label>Автор</label>
            <input type="text" name="author" value="">
        </div>
        <div class="form-group">
            <label>Рік написання</label>
            <input type="text" name="year_written" value="">
        </div>
        <button class="btn" type="submit">Зберегти</button>
    </form>
</div>