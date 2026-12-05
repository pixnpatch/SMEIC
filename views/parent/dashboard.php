<section class="dash-hero" data-reveal>
    <div class="dash-hero-copy">
        <span class="page-eyebrow">Parent workspace</span>
        <h1 class="page-title">Good to see you, <?= e($parent['full_name']) ?>.</h1>
        <p class="page-subtitle">Parent ID <code><?= e($parent['parent_id']) ?></code> &middot; Keep lunch money topped up and see how it is spent.</p>
    </div>
    <div class="dash-hero-actions">
        <div class="dash-hero-balance">
            <span class="icon-tile" aria-hidden="true">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 10h18M5 10a7 7 0 0114 0M3 14h18M6 18h12"/></svg>
            </span>
            <div>
                <div class="label">Your wallet</div>
                <div class="value"><?= e(money((float)$parent['wallet_balance'])) ?></div>
            </div>
        </div>
        <a class="btn btn-primary" href="<?= e(url('index.php?action=parent/transfer')) ?>">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
            Transfer funds
        </a>
    </div>
</section>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 mb-6" data-reveal>
    <div class="kpi-card kpi-indigo">
        <div class="kpi-label">Your wallet</div>
        <div class="kpi-value"><?= e(money((float)$parent['wallet_balance'])) ?></div>
        <div class="kpi-sub">Available to transfer</div>
    </div>
    <?php foreach ($children as $c): ?>
        <div class="kpi-card kpi-emerald">
            <div class="kpi-label"><?= e($c['full_name']) ?>'s wallet</div>
            <div class="kpi-value"><?= e(money((float)($c['balance'] ?? 0))) ?></div>
            <div class="kpi-sub">Behavior: <strong><?= e($c['behavioral_score']) ?></strong>/100</div>
        </div>
    <?php endforeach; ?>
</div>

<?php if (!empty($special)): ?>
<div class="special-banner" data-reveal>
    <div class="special-content">
        <img src="<?= e(menu_image($special['image'])) ?>" class="special-img" alt="">
        <div class="min-w-0 flex-1">
            <div class="special-label">Today&rsquo;s special</div>
            <div class="special-name"><?= e($special['name']) ?></div>
            <div class="special-desc"><?= e(money((float)$special['price'])) ?> &middot; Available at the counter today</div>
        </div>
        <a class="btn btn-warning" href="<?= e(url('index.php?action=parent/preferences')) ?>">Suggest to child</a>
    </div>
</div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4" data-reveal>
    <div class="card">
        <div class="card-header">
            <div>
                <div>Child&rsquo;s recent orders</div>
                <div class="text-xs" style="color: var(--muted); font-weight: 400;">The latest activity from your linked students</div>
            </div>
            <a class="btn btn-ghost btn-sm" href="<?= e(url('index.php?action=parent/child-orders')) ?>">View all</a>
        </div>
        <div class="card-body">
            <?php if (empty($children)): ?>
                <div class="empty-state" style="padding: 1.6rem 0.5rem;">No children linked. Please contact the admin office.</div>
            <?php else: foreach ($children as $c):
                $orders = $childOrders[$c['id']] ?? []; ?>
                <div class="mb-4 last:mb-0">
                    <div class="flex items-center gap-2.5 mb-2.5">
                        <span class="avatar" style="width: 1.75rem; height: 1.75rem; font-size: 0.65rem;" aria-hidden="true"><?= e(strtoupper(substr($c['full_name'], 0, 1))) ?></span>
                        <div style="font-weight: 560; color: var(--ink-soft); font-size: 0.82rem;">
                            <?= e($c['full_name']) ?>
                            <span style="color: var(--faint); font-size: 0.68rem; font-weight: 400;"><?= e($c['student_id']) ?></span>
                        </div>
                    </div>
                    <?php if (empty($orders)): ?>
                        <p style="color: var(--faint); font-size: 0.74rem; padding-left: 2.4rem;">No orders yet.</p>
                    <?php else: foreach (array_slice($orders, 0, 3) as $o): ?>
                        <div class="action-row" style="padding-left: 2.4rem;">
                            <a class="action-row-main num" href="<?= e(url('index.php?action=parent/order-detail&id=' . $o['id'])) ?>" style="font-size: 0.74rem; color: var(--brand-ink); text-decoration: none; font-weight: 500;">
                                <?= e($o['order_number']) ?>
                            </a>
                            <span class="num" style="font-size: 0.74rem; font-weight: 550; color: var(--ink-soft);"><?= e(money((float)$o['total_amount'])) ?></span>
                            <span class="badge badge-<?= e($o['status']) ?>"><?= e(ucfirst(str_replace('_',' ',$o['status']))) ?></span>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <div>Spending by category</div>
                <div class="text-xs" style="color: var(--muted); font-weight: 400;">Where the lunch money goes</div>
            </div>
        </div>
        <div class="card-body chart-wrap chart-wrap--fixed">
            <?php if (empty($spendByCategory)): ?>
                <div class="empty-state" style="padding: 2.6rem 0.5rem;">No spending recorded yet. The chart will appear after the first order.</div>
            <?php else: ?>
                <canvas id="spendChart" height="220" aria-label="Spending by category chart" role="img"></canvas>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if (!empty($spendByCategory)): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    new Chart(document.getElementById('spendChart'), {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_keys($spendByCategory)) ?>,
            datasets: [{
                data: <?= json_encode(array_values($spendByCategory)) ?>,
                backgroundColor: ['#0054a6', '#3896ee', '#0f7b6c', '#9a6708', '#4664a8', '#5f748e'],
                borderWidth: 0,
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '62%',
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 9, boxHeight: 9, usePointStyle: true, pointStyle: 'circle', padding: 16 } } }
        }
    });
});
</script>
<?php endif; ?>
