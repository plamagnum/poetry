<div class="card" style="max-width:720px">
    <h1>Додати збірку</h1>
    <?php if ($err = flash('error')): ?><div class="flash error"><?= e($err) ?></div><?php endif; ?>
    <form method="post" action="/admin/collections">
        <div class="form-group">
            <label>Том</label>
            <select name="volume_id">
                <option value="0">-- оберіть том --</option>
                <?php foreach ($volumes as $v): ?>
                    <option value="<?= $v['id'] ?>"><?= e($v['book']['title'] ?? '') ?> / <?= e($v['title']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Назва</label>
            <input type="text" name="title" value="">
        </div>
        <div class="form-group">
            <label>Опис</label>
            <textarea name="description"></textarea>
        </div>
        <button class="btn" type="submit">Зберегти</button>
    </form>
</div>