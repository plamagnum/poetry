<?php ob_start(); ?>
<div class="card">
  <div class="muted">Книга: <?php echo htmlspecialchars($volume['book_title']); ?></div>
  <h2><?php echo htmlspecialchars($volume['title']); ?> — збірки</h2>
  <div class="grid grid-2">
  <?php foreach ($collections as $c): ?>
    <div class="card">
      <div class="muted">Збірка</div>
      <h3><a class="link" href="/collection/<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['title']); ?></a></h3>
      <?php if (!empty($c['description'])): ?>
        <div class="muted"><?php echo nl2br(htmlspecialchars($c['description'])); ?></div>
      <?php endif; ?>
      <div class="actions">
        <a class="link" href="/collection/<?php echo $c['id']; ?>">Вірші</a>
      </div>
    </div>
  <?php endforeach; ?>
  </div>
</div>
<?php
$content = ob_get_clean();
$title = $volume['title'];
$breadcrumb = navLink("/book/{$volume['book_id']}", $volume['book_title']) .
              navLink("/volume/{$volume['id']}", $volume['title']);
include __DIR__ . '/layout.php';