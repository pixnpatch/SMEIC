<section class="page-header" data-reveal>
    <div>
        <span class="page-eyebrow">Order history</span>
        <h1 class="page-title">Your orders, in one place.</h1>
        <p class="page-subtitle">Track anything in progress or revisit a past pickup.</p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('index.php?action=student/menu')) ?>">Order something</a>
</section>

<?php if (empty($orders)): ?>
    <div class="card" data-reveal><div class="card-body"><div class="empty-state">
        <svg class="empty-state-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        No orders yet.
        <div class="mt-3"><a class="btn btn-primary" href="<?= e(url('index.php?action=student/menu')) ?>">Place your first order</a></div>
    </div></div></div>
<?php else: ?>
<div data-reveal>
    <?php foreach ($orders as $o): ?>
        <div class="order-ticket">
            <div class="order-ticket-head">
                <span class="order-ticket-id"><?= e($o['order_number']) ?></span>
                <span class="badge badge-<?= e($o['status']) ?>"><?= e(ucfirst(str_replace('_',' ',$o['status']))) ?></span>
                <span style="margin-left: auto; font-size: 0.7rem; color: var(--faint);"><?= e(dt_fmt($o['created_at'])) ?></span>
            </div>
            <div class="order-ticket-body" style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                <div style="min-width: 0; flex: 1;">
                    <div style="font-size: 0.68rem; font-weight: 650; letter-spacing: 0.08em; text-transform: uppercase; color: var(--faint);">Order total</div>
                    <div class="order-ticket-total" style="margin-left: 0;"><?= e(money((float)$o['total_amount'])) ?></div>
                </div>
                <a class="btn btn-secondary btn-sm" href="<?= e(url('index.php?action=student/order-tracking&id=' . $o['id'])) ?>">
                    Track order
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
