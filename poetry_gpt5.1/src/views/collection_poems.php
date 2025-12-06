<?php ob_start(); ?>
<div class="card">
  <div class="muted">Книга: <?php echo htmlspecialchars($collection['book_title']); ?> · Том: <?php echo htmlspecialchars($collection['volume_title']); ?></div>
  <h2>Збірка: <?php echo htmlspecialchars($collection['title']); ?></h2>
  <?php if (!empty($collection['description'])): ?>
    <p class="muted"><?php echo nl2br(htmlspecialchars($collection['description'])); ?></p>
  <?php endif; ?>
  <h3>Вірші</h3>
  <ul>
    <?php foreach ($poems as $p): ?>
      <li><a class="link" href="/poem/<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['title']); ?></a></li>
    <?php endforeach; ?>
  </ul>
</div>
<?php
$content = ob_get_clean();
$title = $collection['title'];
$breadcrumb = navLink("/book/{$collection['book_id']}", $collection['book_title']) .
              navLink("/volume/{$collection['volume_id']}", $collection['volume_title']) .
              navLink("/collection/{$collection['id']}", $collection['title']);
include __DIR__ . '/layout.php';