<section class="dash-hero" data-reveal>
    <div class="dash-hero-copy">
        <span class="page-eyebrow">Admin workspace</span>
        <h1 class="page-title">The canteen, at a glance.</h1>
        <p class="page-subtitle">Revenue, orders, students, and wallet movement — one clear operational view.</p>
    </div>
    <div class="dash-hero-actions">
        <a href="<?= e(url('index.php?action=admin/orders')) ?>" class="btn btn-secondary">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            View orders
        </a>
        <a href="<?= e(url('index.php?action=admin/reports')) ?>" class="btn btn-primary">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Export reports
        </a>
    </div>
</section>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6" data-reveal>
    <div class="kpi-card kpi-indigo">
        <div class="kpi-label">Total students</div>
        <div class="kpi-value"><?= e(number_format($totalStudents)) ?></div>
        <div class="kpi-sub">Active accounts</div>
    </div>
    <div class="kpi-card kpi-blue">
        <div class="kpi-label">Orders today</div>
        <div class="kpi-value"><?= e(number_format($ordersToday)) ?></div>
        <div class="kpi-sub">All statuses</div>
    </div>
    <div class="kpi-card kpi-emerald">
        <div class="kpi-label">Revenue this month</div>
        <div class="kpi-value"><?= e(money($revenueMonth)) ?></div>
        <div class="kpi-sub">All time: <strong><?= e(money($revenueAllTime)) ?></strong></div>
    </div>
    <div class="kpi-card kpi-amber">
        <div class="kpi-label">Pending orders</div>
        <div class="kpi-value"><?= e(number_format($pendingOrders)) ?></div>
        <div class="kpi-sub">Awaiting acceptance</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6" data-reveal>
    <div class="card">
        <div class="card-header">
            <div>
                <div>Weekly orders</div>
                <div class="text-xs" style="color: var(--muted); font-weight: 400;">Last 7 days</div>
            </div>
            <span class="badge badge-picked_up">Daily</span>
        </div>
        <div class="card-body chart-wrap"><canvas id="weeklyChart" height="200" aria-label="Weekly orders chart" role="img"></canvas></div>
    </div>
    <div class="card">
        <div class="card-header">
            <div>
                <div>Revenue trend</div>
                <div class="text-xs" style="color: var(--muted); font-weight: 400;">Last 6 months</div>
            </div>
            <span class="badge badge-ready">Growth</span>
        </div>
        <div class="card-body chart-wrap"><canvas id="revenueChart" height="200" aria-label="Revenue trend chart" role="img"></canvas></div>
    </div>
</div>

<div class="card" data-reveal>
    <div class="card-header">
        <div>
            <div>Recent transactions</div>
            <div class="text-xs" style="color: var(--muted); font-weight: 400;">Latest wallet movement across the school</div>
        </div>
        <a href="<?= e(url('index.php?action=admin/transactions')) ?>" class="btn btn-ghost btn-sm">View all</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table">
            <thead><tr><th>When</th><th>User</th><th>Type</th><th class="text-right">Amount</th><th>Reference</th><th class="text-right">Balance</th></tr></thead>
            <tbody>
            <?php if (empty($recentTx)): ?>
                <tr><td colspan="6">
                    <div class="empty-state">
                        <svg class="empty-state-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        No transactions yet.
                    </div>
                </td></tr>
            <?php else: foreach ($recentTx as $t): ?>
                <tr>
                    <td class="whitespace-nowrap" style="color: var(--muted); font-size: 0.72rem;"><?= e(dt_fmt($t['created_at'])) ?></td>
                    <td>
                        <div style="font-weight: 540; color: var(--ink);"><?= e($t['user_name'] ?? '-') ?></div>
                        <div style="font-size: 0.66rem; color: var(--faint);"><?= e($t['user_type']) ?></div>
                    </td>
                    <td><span class="badge badge-<?= e($t['type']) ?>"><?= e(strtoupper($t['type'])) ?></span></td>
                    <td class="text-right font-semibold num"><?= e(money($t['amount'])) ?></td>
                    <td class="num" style="font-size: 0.7rem; color: var(--muted);"><?= e($t['reference']) ?></td>
                    <td class="text-right num" style="color: var(--ink-soft);"><?= e(money((float)($t['balance_after'] ?? 0))) ?></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>
<?= $extraJs ?? '' ?>
