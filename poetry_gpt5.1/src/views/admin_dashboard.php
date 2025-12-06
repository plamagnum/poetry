<?php
ob_start();

// вибрані елементи для редагування (id передаються в query-параметрах)
$editBookId        = isset($_GET['edit_book']) ? (int)$_GET['edit_book'] : null;
$editVolumeId      = isset($_GET['edit_volume']) ? (int)$_GET['edit_volume'] : null;
$editCollectionId  = isset($_GET['edit_collection']) ? (int)$_GET['edit_collection'] : null;
$editPoemId        = isset($_GET['edit_poem']) ? (int)$_GET['edit_poem'] : null;

function pickById(array $list, ?int $id): ?array {
    if (!$id) return null;
    foreach ($list as $item) {
        if ((int)$item['id'] === $id) return $item;
    }
    return null;
}

$editBook       = pickById($books, $editBookId);
$editVolume     = pickById($volumes, $editVolumeId);
$editCollection = pickById($collections, $editCollectionId);
$editPoem       = pickById($poems, $editPoemId);
?>
<div class="card">
  <h2>Адмін-панель</h2>
  <div class="muted">Керуйте книгами, томами, збірками та віршами.</div>
  <div class="actions" style="margin-top:8px;">
    <a class="link" href="/admin">Очистити редагування</a>
    <a class="link" href="/admin/logout">Вийти</a>
  </div>
</div>

<div class="grid grid-2">

  <!-- Книги -->
  <div class="card">
    <h3>Книги</h3>
    <ul>
    <?php foreach ($books as $b): ?>
      <li>
        <?php echo htmlspecialchars($b['title']); ?>
        <span class="actions">
          <a class="link" href="/admin?edit_book=<?php echo $b['id']; ?>">редагувати</a>
          <a class="link" href="/admin/book/delete/<?php echo $b['id']; ?>">видалити</a>
        </span>
      </li>
    <?php endforeach; ?>
    </ul>
    <form method="post" action="/admin/book/save">
      <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
      <input type="hidden" name="id" value="<?php echo $editBook['id'] ?? ''; ?>">
      <input name="title" placeholder="Назва" required maxlength="255"
             value="<?php echo htmlspecialchars($editBook['title'] ?? ''); ?>">
      <textarea name="description" placeholder="Опис"><?php echo htmlspecialchars($editBook['description'] ?? ''); ?></textarea>
      <button type="submit"><?php echo $editBook ? 'Оновити книгу' : 'Зберегти книгу'; ?></button>
    </form>
  </div>

  <!-- Томи -->
  <div class="card">
    <h3>Томи</h3>
    <ul>
    <?php foreach ($volumes as $v): ?>
      <li>
        <?php echo htmlspecialchars($v['title']); ?> (<?php echo htmlspecialchars($v['book_title']); ?>)
        <span class="actions">
          <a class="link" href="/admin?edit_volume=<?php echo $v['id']; ?>">редагувати</a>
          <a class="link" href="/admin/volume/delete/<?php echo $v['id']; ?>">видалити</a>
        </span>
      </li>
    <?php endforeach; ?>
    </ul>
    <form method="post" action="/admin/volume/save">
      <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
      <input type="hidden" name="id" value="<?php echo $editVolume['id'] ?? ''; ?>">
      <select name="book_id" required>
        <option value="">Книга...</option>
        <?php foreach ($books as $b): ?>
          <option value="<?php echo $b['id']; ?>"
            <?php echo (isset($editVolume['book_id']) && (int)$editVolume['book_id'] === (int)$b['id']) ? 'selected' : ''; ?>>
            <?php echo htmlspecialchars($b['title']); ?>
          </option>
        <?php endforeach; ?>
      </select>
      <input name="title" placeholder="Назва" required maxlength="255"
             value="<?php echo htmlspecialchars($editVolume['title'] ?? ''); ?>">
      <textarea name="description" placeholder="Опис"><?php echo htmlspecialchars($editVolume['description'] ?? ''); ?></textarea>
      <button type="submit"><?php echo $editVolume ? 'Оновити том' : 'Зберегти том'; ?></button>
    </form>
  </div>

  <!-- Збірки -->
  <div class="card">
    <h3>Збірки</h3>
    <ul>
    <?php foreach ($collections as $c): ?>
      <li>
        <?php echo htmlspecialchars($c['title']); ?> (<?php echo htmlspecialchars($c['book_title']." / ".$c['volume_title']); ?>)
        <span class="actions">
          <a class="link" href="/admin?edit_collection=<?php echo $c['id']; ?>">редагувати</a>
          <a class="link" href="/admin/collection/delete/<?php echo $c['id']; ?>">видалити</a>
        </span>
      </li>
    <?php endforeach; ?>
    </ul>
    <form method="post" action="/admin/collection/save">
      <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
      <input type="hidden" name="id" value="<?php echo $editCollection['id'] ?? ''; ?>">
      <select name="volume_id" required>
        <option value="">Том...</option>
        <?php foreach ($volumes as $v): ?>
          <option value="<?php echo $v['id']; ?>"
            <?php echo (isset($editCollection['volume_id']) && (int)$editCollection['volume_id'] === (int)$v['id']) ? 'selected' : ''; ?>>
            <?php echo htmlspecialchars($v['book_title']." — ".$v['title']); ?>
          </option>
        <?php endforeach; ?>
      </select>
      <input name="title" placeholder="Назва" required maxlength="255"
             value="<?php echo htmlspecialchars($editCollection['title'] ?? ''); ?>">
      <textarea name="description" placeholder="Опис"><?php echo htmlspecialchars($editCollection['description'] ?? ''); ?></textarea>
      <button type="submit"><?php echo $editCollection ? 'Оновити збірку' : 'Зберегти збірку'; ?></button>
    </form>
  </div>

  <!-- Вірші -->
  <div class="card">
    <h3>Вірші</h3>
    <ul>
    <?php foreach ($poems as $p): ?>
      <li>
        <?php echo htmlspecialchars($p['title']); ?> (<?php echo htmlspecialchars($p['book_title']." / ".$p['volume_title']." / ".$p['collection_title']); ?>)
        <span class="actions">
          <a class="link" href="/admin?edit_poem=<?php echo $p['id']; ?>">редагувати</a>
          <a class="link" href="/admin/poem/delete/<?php echo $p['id']; ?>">видалити</a>
        </span>
      </li>
    <?php endforeach; ?>
    </ul>
    <form method="post" action="/admin/poem/save">
      <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
      <input type="hidden" name="id" value="<?php echo $editPoem['id'] ?? ''; ?>">
      <select name="collection_id" required>
        <option value="">Збірка...</option>
        <?php foreach ($collections as $c): ?>
          <option value="<?php echo $c['id']; ?>"
            <?php echo (isset($editPoem['collection_id']) && (int)$editPoem['collection_id'] === (int)$c['id']) ? 'selected' : ''; ?>>
            <?php echo htmlspecialchars($c['book_title']." / ".$c['volume_title']." / ".$c['title']); ?>
          </option>
        <?php endforeach; ?>
      </select>
      <input name="title" placeholder="Назва вірша" required maxlength="255"
             value="<?php echo htmlspecialchars($editPoem['title'] ?? ''); ?>">
      <textarea name="body" placeholder="Текст вірша" required rows="6"><?php echo htmlspecialchars($editPoem['body'] ?? ''); ?></textarea>
      <button type="submit"><?php echo $editPoem ? 'Оновити вірш' : 'Зберегти вірш'; ?></button>
    </form>
  </div>
</div>
<?php
$content = ob_get_clean();
$title = "Адмін";
include __DIR__ . '/layout.php';