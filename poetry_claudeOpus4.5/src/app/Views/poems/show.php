<div class="card">
    <div class="breadcrumbs">
        <a href="/">Книги</a> › 
        <a href="<?= url('/books/' . $book['id']) ?>"><?= e($book['title']) ?></a> › 
        <a href="<?= url('/volumes/' . $volume['id']) ?>"><?= e($volume['title']) ?></a> › 
        <a href="<?= url('/collections/' . $collection['id']) ?>"><?= e($collection['title']) ?></a> › 
        <?= e($poem['title']) ?>
    </div>

    <h1 class="poem-title"><?= e($poem['title']) ?></h1>
    <?php if (!empty($poem['author'])): ?>
        <div style="color:var(--muted);margin-bottom:6px">Автор: <?= e($poem['author']) ?> <?= $poem['year_written'] ? ' (' . e($poem['year_written']) . ')' : '' ?></div>
    <?php endif; ?>

    <div class="poem-content"><?= e($poem['content']) ?></div>
</div>