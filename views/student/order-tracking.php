<section class="page-header" data-reveal>
    <div>
        <span class="page-eyebrow">Live tracking</span>
        <h1 class="page-title">Follow your order.</h1>
        <p class="page-subtitle">The status below updates as the canteen moves your order forward.</p>
    </div>
    <a class="btn btn-secondary" href="<?= e(url('index.php?action=student/orders')) ?>">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 19l-7-7 7-7"/></svg>
        All orders
    </a>
</section>

<?php if (!$order): ?>
    <div class="card" data-reveal><div class="card-body"><div class="empty-state">
        <svg class="empty-state-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        No active or recent orders.
        <div class="mt-3"><a class="btn btn-primary" href="<?= e(url('index.php?action=student/menu')) ?>">Place an order</a></div>
    </div></div></div>
<?php else: ?>

<div class="card mb-4" data-reveal>
    <div class="card-body">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="page-eyebrow" style="margin-bottom: 0.3rem;">Order</div>
                <div style="font-family: var(--font-mono); font-size: 1.2rem; font-weight: 600; color: var(--ink);"><?= e($order['order_number']) ?></div>
                <div style="font-size: 0.74rem; color: var(--muted); margin-top: 0.2rem;">Placed <?= e(dt_fmt($order['created_at'])) ?></div>
            </div>
            <div class="text-right">
                <div class="num" style="font-family: var(--font-serif); font-size: 2.1rem; color: var(--brand-ink); line-height: 1;"><?= e(money((float)$order['total_amount'])) ?></div>
                <span class="badge badge-<?= e($order['status']) ?> mt-1"><?= e(ucfirst(str_replace('_',' ',$order['status']))) ?></span>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4" data-reveal>
    <div class="card-header">
        <div>
            <div>Status timeline</div>
            <div class="text-xs" style="color: var(--muted); font-weight: 400;">Pending through pickup</div>
        </div>
    </div>
    <div class="card-body">
        <?php
        $steps = ['pending'=>'Order Placed','accepted'=>'Accepted','preparing'=>'Preparing','ready'=>'Ready for Pickup','picked_up'=>'Picked Up'];
        $currentIdx = array_search($order['status'], array_keys($steps), true);
        if ($currentIdx === false) $currentIdx = 0;
        ?>
        <div class="timeline">
            <?php $i = 0; foreach ($steps as $key => $label):
                $cls = '';
                if ($i < $currentIdx) $cls = 'done';
                elseif ($i === $currentIdx) $cls = 'done current';
            ?>
                <div class="timeline-step <?= $cls ?>">
                    <div class="dot"></div>
                    <div>
                        <div style="font-size: 0.7rem;"><?= e($label) ?></div>
                        <?php if ($key === 'accepted' && !empty($order['prepared_time_minutes'])): ?>
                            <div style="font-size: 0.6rem; color: var(--faint);">Prep: <?= e($order['prepared_time_minutes']) ?> min</div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if ($i < count($steps) - 1): ?><div class="timeline-connector <?= $i < $currentIdx ? 'done' : '' ?>"></div><?php endif; ?>
            <?php $i++; endforeach; ?>
        </div>
    </div>
</div>

<?php if ($order['status'] === 'ready'): ?>
<div class="order-status-banner mb-4" data-reveal>
    <div class="text-center">
        <span class="status-icon" aria-hidden="true">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M5 13l4 4L19 7"/></svg>
        </span>
        <h2>Your order is ready.</h2>
        <p>Show this token to the canteen staff to collect your order.</p>
        <?php if (!empty($order['pickup_token'])): ?>
            <div class="mt-4">
                <div class="token-display">
                    <?php for ($i = 0; $i < strlen($order['pickup_token']); $i++): ?>
                        <span class="token-digit"><?= e($order['pickup_token'][$i]) ?></span>
                    <?php endfor; ?>
                </div>
            </div>
            <?php if (!empty($order['token_generated_at'])): ?>
                <?php
                    $generated = strtotime($order['token_generated_at']);
                    $expiresAt = $generated + (TOKEN_EXPIRY_HOURS * 3600);
                    $remaining = $expiresAt - time();
                    if ($remaining > 0) {
                        $hours = (int)floor($remaining / 3600);
                        $minutes = (int)floor(($remaining % 3600) / 60);
                        echo '<div class="mt-2 inline-flex items-center gap-2 px-3 py-1.5 rounded-full" style="background: rgba(255,255,255,0.6); color: var(--green-ink); font-size: 0.76rem; font-weight: 550;"><svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Expires in ' . $hours . 'h ' . $minutes . 'm</div>';
                    }
                ?>
            <?php endif; ?>
        <?php endif; ?>
        <form method="post" action="<?= e(url('index.php?action=student/pickup')) ?>" class="mt-5">
            <?= csrf_field() ?>
            <input type="hidden" name="order_id" value="<?= e($order['id']) ?>">
            <button class="btn btn-success btn-lg">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M5 13l4 4L19 7"/></svg>
                I have picked up the order
            </button>
        </form>
    </div>
</div>
<?php endif; ?>

<div class="card" data-reveal>
    <div class="card-header">
        <div>
            <div>Items in this order</div>
            <div class="text-xs" style="color: var(--muted); font-weight: 400;">What the kitchen is preparing</div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Item</th><th>Qty</th><th class="text-right">Price</th><th class="text-right">Subtotal</th></tr></thead>
            <tbody>
            <?php foreach ($items as $it): ?>
                <tr>
                    <td style="font-weight: 500; color: var(--ink);"><?= e($it['name']) ?></td>
                    <td><span class="badge badge-picked_up">&times;<?= e($it['quantity']) ?></span></td>
                    <td class="text-right num"><?= e(money((float)$it['price'])) ?></td>
                    <td class="text-right font-semibold num"><?= e(money((float)$it['price'] * (int)$it['quantity'])) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

<div class="card mt-4" data-reveal>
    <div class="card-header">Order reference</div>
    <div class="card-body">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <div style="font-size: 0.62rem; font-weight: 650; letter-spacing: 0.09em; text-transform: uppercase; color: var(--faint);">Order number</div>
                <div class="num mt-1" style="font-family: var(--font-mono); font-weight: 600; color: var(--ink);"><?= e($order['order_number']) ?></div>
            </div>
            <div>
                <div style="font-size: 0.62rem; font-weight: 650; letter-spacing: 0.09em; text-transform: uppercase; color: var(--faint);">Pickup token</div>
                <div class="num mt-1" style="font-family: var(--font-mono); font-size: 1.1rem; font-weight: 600; letter-spacing: 0.16em; color: var(--brand-ink);"><?= e($order['pickup_token']) ?></div>
            </div>
        </div>
        <p style="font-size: 0.72rem; color: var(--muted); margin-top: 0.8rem;">Show this token to the canteen staff when collecting your order, or open your token page from your account.</p>
    </div>
</div>

<?php if ($order && in_array($order['status'], ['pending','accepted','preparing','ready'], true)): ?>
<script>
setInterval(async () => {
    try {
        const r = await smeicAjax('api/get-order-status.php?id=<?= e((int)($order['id'] ?? 0)) ?>');
        if (r.data && r.data.data && r.data.data.status && r.data.data.status !== '<?= e($order['status']) ?>') {
            location.reload();
        }
    } catch (e) {}
}, 10000);
</script>
<?php endif; ?>
<?php endif; ?>
