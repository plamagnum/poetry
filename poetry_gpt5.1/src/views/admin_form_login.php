<?php ob_start(); ?>
<div class="card" style="max-width:420px;">
  <h2>Вхід</h2>
  <form method="post" action="/admin/login">
    <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
    <input name="username" placeholder="Користувач" required>
    <input name="password" type="password" placeholder="Пароль" required>
    <button type="submit">Увійти</button>
  </form>
</div>
<?php
$content = ob_get_clean();
$title = "Логін";
include __DIR__ . '/layout.php';