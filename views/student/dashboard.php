<section class="dash-hero" data-reveal>
    <div class="dash-hero-copy">
        <span class="page-eyebrow">Student workspace</span>
        <h1 class="page-title">Good to see you, <?= e($stu['full_name']) ?>.</h1>
        <p class="page-subtitle">
            Student ID <code><?= e($stu['student_id']) ?></code> &middot; Class <?= e($stu['class_name']) ?>
        </p>
    </div>
    <div class="dash-hero-actions">
        <div class="dash-hero-balance">
            <span class="icon-tile" aria-hidden="true">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 10h18M5 10a7 7 0 0114 0M3 14h18M6 18h12"/></svg>
            </span>
            <div>
                <div class="label">Wallet balance</div>
                <div class="value"><?= e(money($balance)) ?></div>
            </div>
        </div>
        <a href="<?= e(url('index.php?action=student/menu')) ?>" class="btn btn-primary">
            Browse menu
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
        </a>
    </div>
</section>

<?php if ((float)$balance < LOW_BALANCE_THRESHOLD): ?>
    <div class="surface-panel mb-4" style="border-color: var(--amber-line); background: var(--amber-soft);" role="status">
        <div class="flex items-start gap-3">
            <span class="icon-tile amber" aria-hidden="true" style="background: rgba(255, 255, 255, 0.65); border-color: var(--amber-line);">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </span>
            <div class="flex-1">
                <div class="font-semibold" style="color: var(--amber-ink); font-size: 0.86rem;">Your wallet is running low</div>
                <div class="text-sm" style="color: var(--amber-ink); opacity: 0.8;">
                    Balance is <strong><?= e(money($balance)) ?></strong>. Ask your parent to transfer funds before the next break.
                </div>
            </div>
            <a class="btn btn-warning btn-sm" href="<?= e(url('index.php?action=student/profile')) ?>">View wallet</a>
        </div>
    </div>
<?php endif; ?>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6" data-reveal>
    <div class="kpi-card kpi-indigo">
        <div class="kpi-label">Wallet</div>
        <div class="kpi-value"><?= e(money($balance)) ?></div>
        <div class="kpi-sub">Available balance</div>
    </div>
    <div class="kpi-card kpi-blue">
        <div class="kpi-label">Spent this month</div>
        <div class="kpi-value"><?= e(money($monthSpend)) ?></div>
        <div class="kpi-sub"><?= e(date('M Y')) ?></div>
    </div>
    <div class="kpi-card kpi-emerald">
        <div class="kpi-label">Total orders</div>
        <div class="kpi-value"><?= e(number_format($orderCount)) ?></div>
        <div class="kpi-sub">All time</div>
    </div>
    <div class="kpi-card kpi-pink">
        <div class="kpi-label">Behavior score</div>
        <div class="kpi-value"><?= e($stu['behavioral_score']) ?><span style="font-size: 0.9rem; color: var(--faint); font-weight: 500;"> / 100</span></div>
        <div class="kpi-sub">Keep it up</div>
    </div>
</div>

<?php if ($currentOrder): ?>
<div class="card mb-4" data-reveal>
    <div class="card-header">
        <div class="flex items-center gap-3">
            <span class="icon-tile amber" aria-hidden="true">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
            <div>
                <div>Current order</div>
                <div class="text-xs" style="color: var(--muted); font-weight: 400;">Order <code><?= e($currentOrder['order_number']) ?></code></div>
            </div>
        </div>
        <a class="btn btn-ghost btn-sm" href="<?= e(url('index.php?action=student/order-tracking&id=' . $currentOrder['id'])) ?>">
            Track order
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
        </a>
    </div>
    <div class="card-body">
        <div class="timeline">
            <?php
            $steps = ['pending'=>'Pending','accepted'=>'Accepted','preparing'=>'Preparing','ready'=>'Ready','picked_up'=>'Picked Up'];
            $currentIdx = array_search($currentOrder['status'], array_keys($steps), true);
            $i = 0;
            foreach ($steps as $key => $label):
                $cls = '';
                if ($i < $currentIdx) $cls = 'done';
                elseif ($i === $currentIdx) $cls = 'done current';
            ?>
                <div class="timeline-step <?= $cls ?>">
                    <div class="dot"></div><span><?= e($label) ?></span>
                </div>
                <?php if ($i < count($steps) - 1): ?><div class="timeline-connector <?= $i < $currentIdx ? 'done' : '' ?>"></div><?php endif; ?>
            <?php $i++; endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if (!empty($suggestions)): ?>
<div class="card mb-4" data-reveal style="border-color: var(--amber-line);">
    <div class="card-header">
        <div class="flex items-center gap-2.5">
            <span class="icon-tile amber" aria-hidden="true">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </span>
            <div>
                <div>From your parent</div>
                <div class="text-xs" style="color: var(--muted); font-weight: 400;">A few suggestions for today</div>
            </div>
        </div>
    </div>
    <div class="card-body grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
        <?php foreach ($suggestions as $s): ?>
            <div class="surface-muted p-4 card-hover">
                <div class="font-semibold" style="color: var(--ink); font-size: 0.85rem;"><?= e($s['name']) ?></div>
                <div class="num mt-1" style="color: var(--brand-ink); font-size: 0.8rem; font-weight: 600;"><?= e(money((float)$s['price'])) ?></div>
                <?php if (!empty($s['note'])): ?>
                    <div class="mt-2" style="color: var(--amber-ink); font-size: 0.76rem; font-style: italic;">&ldquo;<?= e($s['note']) ?>&rdquo;</div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4" data-reveal>
    <div class="card">
        <div class="card-header">Quick actions</div>
        <div class="card-body">
            <div class="quick-grid">
                <a class="quick-action primary" href="<?= e(url('index.php?action=student/menu')) ?>">
                    <span class="icon-tile" aria-hidden="true">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4 6h16M4 12h10M4 18h7"/></svg>
                    </span>
                    Menu
                </a>
                <a class="quick-action" href="<?= e(url('index.php?action=student/cart')) ?>">
                    <span class="icon-tile" aria-hidden="true">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </span>
                    Cart
                </a>
                <a class="quick-action" href="<?= e(url('index.php?action=student/orders')) ?>">
                    <span class="icon-tile" aria-hidden="true">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </span>
                    Orders
                </a>
                <a class="quick-action" href="<?= e(url('index.php?action=student/token')) ?>">
                    <span class="icon-tile" aria-hidden="true">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                    </span>
                    My token
                </a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span>Most ordered</span>
            <a href="<?= e(url('index.php?action=student/menu')) ?>" class="text-xs" style="font-weight: 500;">Browse all</a>
        </div>
        <div class="card-body">
            <?php if (empty($topItems)): ?>
                <div class="empty-state" style="padding: 1.6rem 0.5rem;">
                    <svg class="empty-state-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h10M4 18h7"/></svg>
                    No orders yet. Your favourites will appear here after your first pickup.
                </div>
            <?php else: foreach ($topItems as $ti): ?>
                <div class="action-row">
                    <span class="icon-tile" aria-hidden="true">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4 11h16M5 11a7 7 0 0114 0M3 15h18M6 19h12"/></svg>
                    </span>
                    <span class="action-row-main">
                        <span class="action-row-title"><?= e($ti['name']) ?></span>
                        <span class="action-row-meta">Ordered <?= e($ti['qty']) ?> time<?= (int)$ti['qty'] === 1 ? '' : 's' ?></span>
                    </span>
                    <span class="badge badge-preparing"><?= e($ti['qty']) ?> pcs</span>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</div>
