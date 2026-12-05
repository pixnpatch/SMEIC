<section class="page-header" data-reveal>
    <div>
        <span class="page-eyebrow">Student cart</span>
        <h1 class="page-title">Your tray, so far.</h1>
        <p class="page-subtitle">Review quantities, check your wallet, then confirm the order.</p>
    </div>
    <a class="btn btn-secondary" href="<?= e(url('index.php?action=student/menu')) ?>">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 19l-7-7 7-7"/></svg>
        Continue browsing
    </a>
</section>

<?php if (empty($items)): ?>
    <div class="card" data-reveal>
        <div class="card-body">
            <div class="empty-state">
                <svg class="empty-state-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                Your cart is empty.
                <div class="mt-3">
                    <a class="btn btn-primary" href="<?= e(url('index.php?action=student/menu')) ?>">Browse the menu</a>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4" data-reveal>
    <div class="card lg:col-span-2">
        <div class="card-header">
            <div>
                <div>Items in your cart</div>
                <div class="text-xs" style="color: var(--muted); font-weight: 400;"><?= e(count($items)) ?> item<?= count($items) !== 1 ? 's' : '' ?> ready to review</div>
            </div>
        </div>
        <div class="card-body p-0">
            <?php foreach ($items as $ci): ?>
                <div class="cart-line">
                    <img src="<?= e(menu_image($ci['image'])) ?>" class="cart-line-img" alt="">
                    <div class="cart-line-main">
                        <div class="cart-line-name"><?= e($ci['name']) ?></div>
                        <div class="cart-line-meta">
                            <?= e(money((float)$ci['price'])) ?> each
                            <?php if ((int)$ci['is_available'] !== 1): ?>
                                <span style="color: var(--red-ink); font-weight: 600;"> &middot; Currently unavailable</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="qty-stepper" aria-label="Quantity for <?= e($ci['name']) ?>">
                        <button type="button" class="qty-btn" aria-label="Decrease quantity" onclick="changeQty(<?= e($ci['menu_item_id']) ?>, <?= e($ci['quantity'] - 1) ?>)">&minus;</button>
                        <span class="qty-value"><?= e($ci['quantity']) ?></span>
                        <button type="button" class="qty-btn" aria-label="Increase quantity" onclick="changeQty(<?= e($ci['menu_item_id']) ?>, <?= e($ci['quantity'] + 1) ?>)">+</button>
                    </div>
                    <div class="cart-line-side">
                        <div class="cart-line-price"><?= e(money((float)$ci['price'] * (int)$ci['quantity'])) ?></div>
                        <button type="button" class="btn btn-ghost btn-sm" onclick="removeFromCart(<?= e($ci['menu_item_id']) ?>)">Remove</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="card" style="align-self: start;">
        <div class="card-header">Order summary</div>
        <div class="card-body">
            <div class="summary-row">
                <span>Subtotal</span>
                <span class="num"><?= e(money($total)) ?></span>
            </div>
            <div class="summary-row">
                <span>Wallet balance</span>
                <span class="num" style="color: <?= $balance < $total ? 'var(--red-ink)' : 'var(--green-ink)' ?>; font-weight: 600;"><?= e(money($balance)) ?></span>
            </div>
            <div class="summary-total">
                <span>Total</span>
                <span class="num"><?= e(money($total)) ?></span>
            </div>

            <?php if ($balance < $total): ?>
                <div class="login-alert" style="margin-top: 0.9rem;" role="alert">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Not enough balance. Ask a parent to top up your wallet.</span>
                </div>
            <?php endif; ?>

            <a href="<?= e(url('index.php?action=student/checkout')) ?>" class="btn btn-primary w-full mt-3 <?= $balance < $total ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' ?>" style="min-height: 2.9rem;">
                <?= $balance < $total ? 'Insufficient balance' : 'Proceed to confirm' ?>
                <?php if ($balance >= $total): ?>
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                <?php endif; ?>
            </a>
            <p class="text-center mt-2" style="font-size: 0.66rem; color: var(--faint);">Funds are deducted only when you confirm.</p>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
async function changeQty(itemId, qty) {
    const r = await smeicCart.add(itemId, qty);
    if (r.data && r.data.ok) location.reload();
    else toast((r.data && r.data.error) || 'Failed', 'error');
}
async function removeFromCart(itemId) {
    if (!confirmAction('Remove this item?')) return;
    const r = await smeicCart.add(itemId, 0);
    if (r.data && r.data.ok) location.reload();
    else toast((r.data && r.data.error) || 'Failed', 'error');
}
</script>
