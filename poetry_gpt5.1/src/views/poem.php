<?php ob_start(); ?>
<div class="card">
  <div class="muted">
    Книга: <?php echo htmlspecialchars($poem['book_title']); ?> ·
    Том: <?php echo htmlspecialchars($poem['volume_title']); ?> ·
    Збірка: <?php echo htmlspecialchars($poem['collection_title']); ?>
  </div>
  <h2><?php echo htmlspecialchars($poem['title']); ?></h2>
  <div class="poem"><?php echo nl2br(htmlspecialchars($poem['body'])); ?></div>
</div>
<?php
$content = ob_get_clean();
$title = $poem['title'];
$breadcrumb = navLink("/book/{$poem['book_id']}", $poem['book_title']) .
              navLink("/volume/{$poem['volume_id']}", $poem['volume_title']) .
              navLink("/collection/{$poem['collection_id']}", $poem['collection_title']) .
              navLink("/poem/{$poem['id']}", $poem['title']);
include __DIR__ . '/layout.php';