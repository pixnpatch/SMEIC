<div class="page-header">
    <div>
        <h1 class="page-title">Browse Menu</h1>
        <p class="page-subtitle">See what's available & suggest to your child</p>
    </div>
    <a class="btn btn-secondary" href="<?= e(url('index.php?action=parent/preferences')) ?>">My Suggestions</a>
</div>

<?php if (!empty($special)): ?>
    <div class="special-banner">
        <div class="special-content">
            <img src="<?= e(menu_image($special['image'])) ?>" class="special-img" alt="">
            <div class="flex-1 min-w-0">
                <div class="special-label"><svg style="width:0.75rem;height:0.75rem" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.6l2.45 4.96 5.48.8-3.97 3.86.94 5.46L12 16.1l-4.9 2.58.94-5.46-3.97-3.86 5.48-.8L12 3.6z"/></svg>Today's Special</div>
                <div class="special-name"><?= e($special['name']) ?></div>
                <div class="special-desc truncate"><?= e($special['description']) ?></div>
            </div>
            <div class="text-2xl font-extrabold"><?= e(money((float)$special['price'])) ?></div>
        </div>
    </div>
<?php endif; ?>

<div class="menu-grid">
    <?php foreach ($items as $it): ?>
        <div class="menu-card">
            <img src="<?= e(menu_image($it['image'])) ?>" class="menu-img" alt="">
            <div class="menu-body">
                <div class="flex items-center justify-between gap-2">
                    <span class="badge badge-<?= e($it['category']) ?>"><?= e(ucfirst($it['category'])) ?></span>
                    <span class="text-lg font-extrabold text-indigo-700 num"><?= e(money((float)$it['price'])) ?></span>
                </div>
                <div class="menu-name"><?= e($it['name']) ?></div>
                <div class="menu-desc"><?= e($it['description']) ?></div>
                <form method="post" action="<?= e(url('index.php?action=parent/preferences')) ?>" class="mt-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="menu_item_id" value="<?= e($it['id']) ?>">
                    <button class="btn btn-secondary btn-sm w-full"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21.5 2.5L10.5 13.5M21.5 2.5l-7 19-4-9-9-4 20-6z"/></svg>Suggest to my child</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
</div>
