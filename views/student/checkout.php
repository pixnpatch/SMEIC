<section class="page-header" data-reveal>
    <div>
        <span class="page-eyebrow">Checkout</span>
        <h1 class="page-title">One last look.</h1>
        <p class="page-subtitle">Confirm the items and wallet deduction before the order goes to the canteen.</p>
    </div>
    <a class="btn btn-secondary" href="<?= e(url('index.php?action=student/cart')) ?>">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 19l-7-7 7-7"/></svg>
        Back to cart
    </a>
</section>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4" data-reveal>
    <div class="card lg:col-span-2">
        <div class="card-header">
            <div>
                <div>Order items</div>
                <div class="text-xs" style="color: var(--muted); font-weight: 400;"><?= e(count($items)) ?> item<?= count($items) !== 1 ? 's' : '' ?> in this order</div>
            </div>
        </div>
        <div class="card-body p-0">
            <?php foreach ($items as $i): ?>
                <div class="cart-line">
                    <img src="<?= e(menu_image($i['image'])) ?>" class="cart-line-img" alt="">
                    <div class="cart-line-main">
                        <div class="cart-line-name"><?= e($i['name']) ?></div>
                        <div class="cart-line-meta"><?= e(money((float)$i['price'])) ?> each</div>
                    </div>
                    <span class="badge badge-picked_up">&times;<?= e($i['quantity']) ?></span>
                    <div class="cart-line-side">
                        <div class="cart-line-price"><?= e(money((float)$i['price'] * (int)$i['quantity'])) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="card" style="align-self: start;">
        <div class="card-header">Payment &amp; confirm</div>
        <div class="card-body">
            <div class="summary-row">
                <span>Wallet balance</span>
                <span class="num" style="color: var(--green-ink); font-weight: 600;"><?= e(money($balance)) ?></span>
            </div>
            <div class="summary-row">
                <span>Order total</span>
                <span class="num"><?= e(money($total)) ?></span>
            </div>
            <div class="summary-row">
                <span>After payment</span>
                <span class="num" style="font-weight: 600; color: <?= ($balance - $total) < 0 ? 'var(--red-ink)' : 'var(--ink)' ?>;"><?= e(money($balance - $total)) ?></span>
            </div>
            <div class="summary-total">
                <span>Total due</span>
                <span class="num"><?= e(money($total)) ?></span>
            </div>

            <?php if ($balance < $total): ?>
                <div class="login-alert" style="margin-top: 0.9rem;" role="alert">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Insufficient balance. Ask your parent to top up first.</span>
                </div>
                <button class="btn btn-secondary w-full mt-3" style="min-height: 2.9rem;" disabled>Insufficient balance</button>
            <?php else: ?>
                <form method="post" action="<?= e(url('index.php?action=student/checkout')) ?>" class="mt-4">
                    <?= csrf_field() ?>
                    <button class="btn btn-primary w-full" style="min-height: 2.9rem;" onclick="return confirmAction('Place this order? Funds will be deducted from your wallet.')">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M5 13l4 4L19 7"/></svg>
                        Confirm &amp; place order
                    </button>
                </form>
                <p class="text-center mt-2" style="font-size: 0.66rem; color: var(--faint);">
                    By placing the order you agree to deduct <?= e(money($total)) ?> from your wallet.
                </p>
            <?php endif; ?>
        </div>
    </div>
</div>
