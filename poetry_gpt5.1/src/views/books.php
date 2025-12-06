<?php ob_start(); ?>
<div class="card">
  <h2>Книги</h2>
  <div class="grid grid-2">
    <?php foreach ($books as $b): ?>
      <div class="card">
        <div class="muted">Книга</div>
        <h3><a class="link" href="/book/<?php echo $b['id']; ?>"><?php echo htmlspecialchars($b['title']); ?></a></h3>
        <?php if (!empty($b['description'])): ?>
          <div class="muted"><?php echo nl2br(htmlspecialchars($b['description'])); ?></div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php
$content = ob_get_clean();
$title = "Книги";
include __DIR__ . '/layout.php';