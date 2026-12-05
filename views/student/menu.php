<section class="page-header" data-reveal>
    <div>
        <span class="page-eyebrow">Student menu</span>
        <h1 class="page-title">What sounds good today?</h1>
        <p class="page-subtitle">Browse the live canteen menu, check the special, and add items to your cart.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-primary relative" href="<?= e(url('index.php?action=student/cart')) ?>">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            View cart
            <span data-cart-badge class="badge <?= ($cartCount ?? 0) > 0 ? '' : 'hidden' ?>" style="position: absolute; top: -0.45rem; right: -0.4rem; min-width: 1.25rem; justify-content: center; background: var(--ink); color: var(--cream); border: 2px solid var(--canvas);"><?= e((int)($cartCount ?? 0)) ?></span>
        </a>
    </div>
</section>

<?php if (!empty($special)): ?>
    <div class="special-banner" data-reveal>
        <div class="special-content">
            <img src="<?= e(menu_image($special['image'])) ?>" class="special-img" alt="">
            <div class="flex-1 min-w-0">
                <div class="special-label">Today&rsquo;s special</div>
                <div class="special-name"><?= e($special['name']) ?></div>
                <div class="special-desc"><?= e($special['description']) ?></div>
            </div>
            <div class="text-right flex-shrink-0">
                <div class="num" style="font-family: var(--font-serif); font-size: 1.55rem; color: #f5faff;"><?= e(money((float)$special['price'])) ?></div>
                <button class="btn btn-sm mt-1" style="background: #f5faff; color: var(--brand-ink); border-color: transparent;" onclick="addToCart(<?= e($special['id']) ?>, 1)">+ Add</button>
            </div>
        </div>
    </div>
<?php endif; ?>

<form method="get" class="card mb-4 menu-filter-form" data-reveal>
    <input type="hidden" name="action" value="student/menu">
    <div class="card-body flex flex-wrap gap-3 items-end">
        <div style="min-width: 10rem;">
            <label class="form-label" for="menu-category">Category</label>
            <select class="form-select" id="menu-category" name="cat" onchange="this.form.submit()">
                <option value="">All items</option>
                <?php foreach (['veg','nonveg','snacks','drinks','desserts'] as $c): ?>
                    <option value="<?= e($c) ?>" <?= $cat===$c?'selected':'' ?>><?= e(ucfirst($c)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="flex-1" style="min-width: 12rem;">
            <label class="form-label" for="menu-search">Search</label>
            <input class="form-input" id="menu-search" name="q" value="<?= e($q) ?>" placeholder="Search dishes, drinks, snacks...">
        </div>
        <button class="btn btn-secondary">Apply filters</button>
    </div>
</form>

<?php if (empty($items)): ?>
    <div class="card"><div class="card-body"><div class="empty-state">
        <svg class="empty-state-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h10M4 18h7"/></svg>
        No items match your filters.
        <div class="mt-3"><a class="btn btn-secondary btn-sm" href="<?= e(url('index.php?action=student/menu')) ?>">Clear filters</a></div>
    </div></div></div>
<?php else: ?>
<div class="menu-grid" data-reveal>
    <?php foreach ($items as $it): ?>
        <div class="menu-card">
            <img src="<?= e(menu_image($it['image'])) ?>" class="menu-img" alt="<?= e($it['name']) ?>">
            <div class="menu-body">
                <div class="flex items-center justify-between gap-2">
                    <span class="badge badge-<?= e($it['category']) ?>"><?= e(ucfirst($it['category'])) ?></span>
                    <span class="num" style="font-size: 1.05rem; font-weight: 600; color: var(--brand-ink);"><?= e(money((float)$it['price'])) ?></span>
                </div>
                <div class="menu-name"><?= e($it['name']) ?></div>
                <div class="menu-desc"><?= e($it['description']) ?></div>
                <div class="flex items-center gap-1.5 mt-1">
                    <label class="sr-only" for="qty_<?= e($it['id']) ?>">Quantity for <?= e($it['name']) ?></label>
                    <input id="qty_<?= e($it['id']) ?>" type="number" min="1" max="20" value="1" class="form-input" style="width: 3.6rem; min-height: 2rem; padding: 0.25rem; text-align: center; font-size: 0.8rem;">
                    <button class="btn btn-primary btn-sm flex-1" onclick="addToCart(<?= e($it['id']) ?>, document.getElementById('qty_<?= e($it['id']) ?>').value)">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                        Add to cart
                    </button>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<script>
async function addToCart(itemId, qty) {
    try {
        const r = await smeicCart.add(itemId, qty);
        if (r.data && r.data.ok) {
            toast('Added to cart', 'success');
            if (typeof r.data.cart_count !== 'undefined') smeicCart.updateBadge(r.data.cart_count);
        } else {
            toast((r.data && r.data.error) || 'Could not add to cart', 'error');
        }
    } catch (e) { toast('Network error', 'error'); }
}
</script>
