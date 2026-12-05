<section class="dash-hero" data-reveal>
    <div class="dash-hero-copy">
        <span class="page-eyebrow">Canteen workspace</span>
        <h1 class="page-title">Service, without the scramble.</h1>
        <p class="page-subtitle">Today&rsquo;s earnings and order pressure, visible before the bell goes.</p>
    </div>
    <div class="dash-hero-actions">
        <a href="<?= e(url('index.php?action=canteen/token-verification')) ?>" class="btn btn-secondary">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
            Verify token
        </a>
        <a href="<?= e(url('index.php?action=canteen/orders')) ?>" class="btn btn-primary">
            Manage orders
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
        </a>
    </div>
</section>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6" data-reveal>
    <div class="kpi-card kpi-emerald">
        <div class="kpi-label">Today&rsquo;s earnings</div>
        <div class="kpi-value"><?= e(money($todayEarnings)) ?></div>
        <div class="kpi-sub"><?= e(date('D, d M')) ?></div>
    </div>
    <div class="kpi-card kpi-blue">
        <div class="kpi-label">Orders today</div>
        <div class="kpi-value"><?= e(number_format($todayOrders)) ?></div>
        <div class="kpi-sub">Completed: <strong><?= e($todayDone) ?></strong></div>
    </div>
    <div class="kpi-card kpi-amber">
        <div class="kpi-label">Pending</div>
        <div class="kpi-value"><?= e(number_format($pending)) ?></div>
        <div class="kpi-sub">Awaiting action</div>
    </div>
    <div class="kpi-card kpi-pink">
        <div class="kpi-label">Queue shortcut</div>
        <div class="kpi-value" style="font-size: 1.15rem;">Stay ahead</div>
        <div class="mt-2">
            <a class="btn btn-secondary btn-sm" href="<?= e(url('index.php?action=canteen/orders&status=pending')) ?>">
                View pending
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4" data-reveal>
    <div class="card">
        <div class="card-header">
            <div>
                <div>Monthly income</div>
                <div class="text-xs" style="color: var(--muted); font-weight: 400;">Last 6 months</div>
            </div>
            <span class="badge badge-ready">Revenue</span>
        </div>
        <div class="card-body chart-wrap"><canvas id="monthlyChart" height="200" aria-label="Monthly income chart" role="img"></canvas></div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <div>Top selling</div>
                <div class="text-xs" style="color: var(--muted); font-weight: 400;">Last 7 days</div>
            </div>
            <a class="btn btn-ghost btn-sm" href="<?= e(url('index.php?action=canteen/menu')) ?>">Menu</a>
        </div>
        <div class="card-body">
            <?php if (empty($top)): ?>
                <div class="empty-state" style="padding: 2.4rem 0.5rem;">
                    <svg class="empty-state-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 11h16M5 11a7 7 0 0114 0M3 15h18M6 19h12"/></svg>
                    No sales in the last week.
                </div>
            <?php else: foreach ($top as $index => $t): ?>
                <div class="action-row">
                    <span class="icon-tile <?= $index === 0 ? 'brand' : '' ?>" aria-hidden="true" style="<?= $index === 0 ? '' : 'background: var(--surface-2);' ?>">
                        <span style="font-family: var(--font-mono); font-size: 0.68rem; font-weight: 600;">#<?= e($index + 1) ?></span>
                    </span>
                    <span class="action-row-main">
                        <span class="action-row-title"><?= e($t['name']) ?></span>
                        <span class="action-row-meta"><?= e($t['qty']) ?> sold this week</span>
                    </span>
                    <span class="badge badge-preparing"><?= e($t['qty']) ?> pcs</span>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</div>
<?= $extraJs ?? '' ?>
