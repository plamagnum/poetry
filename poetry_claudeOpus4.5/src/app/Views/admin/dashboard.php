<div class="card">
    <h1>Адмін-панель</h1>

    <div style="display:flex;gap:12px;flex-wrap:wrap">
        <div class="card" style="min-width:150px">
            <strong>Книг</strong>
            <div><?= (int)($stats['books'] ?? 0) ?></div>
        </div>
        <div class="card" style="min-width:150px">
            <strong>Томів</strong>
            <div><?= (int)($stats['volumes'] ?? 0) ?></div>
        </div>
        <div class="card" style="min-width:150px">
            <strong>Збірок</strong>
            <div><?= (int)($stats['collections'] ?? 0) ?></div>
        </div>
        <div class="card" style="min-width:150px">
            <strong>Віршів</strong>
            <div><?= (int)($stats['poems'] ?? 0) ?></div>
        </div>
    </div>
</div>