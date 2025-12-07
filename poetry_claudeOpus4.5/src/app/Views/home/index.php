<div class="card">
    <h1><?= e($title ?? 'Книги') ?></h1>

    <?php if ($books): ?>
        <ul class="list">
            <?php foreach ($books as $book): ?>
                <li>
                    <a href="<?= url('/books/' . $book['id']) ?>"><?= e($book['title']) ?></a>
                    <div class="muted" style="color:var(--muted)"><?= e($book['description'] ?? '') ?></div>
                    <small style="color:var(--muted)"><?= (int)$book['volumes_count'] ?> том(ів)</small>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Книги відсутні.</p>
    <?php endif; ?>
</div>