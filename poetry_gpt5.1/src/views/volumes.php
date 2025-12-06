<?php ob_start(); ?>
<div class="card">
  <div class="muted">Книга</div>
  <h2><?php echo htmlspecialchars($book['title']); ?> — томи</h2>
  <div class="grid grid-2">
  <?php foreach ($volumes as $v): ?>
    <div class="card">
      <div class="muted">Том</div>
      <h3><a class="link" href="/volume/<?php echo $v['id']; ?>"><?php echo htmlspecialchars($v['title']); ?></a></h3>
      <?php if (!empty($v['description'])): ?>
        <div class="muted"><?php echo nl2br(htmlspecialchars($v['description'])); ?></div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
  </div>
</div>
<?php
$content = ob_get_clean();
$title = $book['title'];
$breadcrumb = navLink("/book/{$book['id']}", $book['title']);
include __DIR__ . '/layout.php';