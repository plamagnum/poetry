<div class="card" style="max-width:480px;margin:0 auto">
    <h1>Вхід в адмін-панель</h1>

    <?php if (!empty($error)): ?>
        <div class="flash error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="/admin/login">
        <div class="form-group">
            <label>Ім'я користувача</label>
            <input type="text" name="username" value="">
        </div>
        <div class="form-group">
            <label>Пароль</label>
            <input type="password" name="password" value="">
        </div>
        <button class="btn" type="submit">Увійти</button>
    </form>
</div>