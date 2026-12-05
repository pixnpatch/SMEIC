<section class="page-header" data-reveal>
    <div>
        <span class="page-eyebrow"><?= $type==='order' ? 'Pickup pass' : 'Identity pass' ?></span>
        <h1 class="page-title"><?= $type==='order' ? 'Your pickup token.' : 'Your student token.' ?></h1>
        <p class="page-subtitle"><?= $type==='order' ? 'Show this code to the canteen staff when your order is ready.' : 'Use your student ID for identification at the counter.' ?></p>
    </div>
    <?php if ($type === 'order' && $order): ?>
        <a class="btn btn-secondary" href="<?= e(url('index.php?action=student/order-tracking&id=' . (int)$order['id'])) ?>">Back to order</a>
    <?php endif; ?>
</section>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4" data-reveal>
    <div class="card" style="background: radial-gradient(520px 280px at 100% 0%, rgba(56,150,238,0.20), transparent 62%), linear-gradient(155deg, var(--dark), #08284f); border-color: rgba(255,255,255,0.08); color: var(--cream);">
        <div class="card-header" style="border-color: rgba(255,255,255,0.1); color: var(--cream);">
            <span><?= $type==='order' ? 'Pickup token' : 'Student token' ?></span>
            <?php if ($type === 'order' && $order && $order['status'] === 'ready' && !$tokenExpired): ?>
                <span class="badge badge-ready">Active</span>
            <?php elseif ($type === 'order' && $tokenExpired): ?>
                <span class="badge badge-cancelled">Expired</span>
            <?php endif; ?>
        </div>
        <div class="card-body text-center" style="padding-block: clamp(2rem, 5vw, 3rem);">
            <?php if ($type === 'order'): ?>
                <?php if ($tokenExpired): ?>
                    <span class="icon-tile" aria-hidden="true" style="width: 3.2rem; height: 3.2rem; margin: 0 auto 1rem; border-radius: 999px; background: rgba(180,35,24,0.18); border-color: rgba(242,120,107,0.25); color: #f2786b;">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <div style="font-family: var(--font-serif); font-size: 1.6rem; color: #f8d8d3;">Token expired</div>
                    <p style="font-size: 0.8rem; color: rgba(226,240,255,0.6); margin-top: 0.4rem; max-width: 24rem; margin-inline: auto;">
                        This token has expired after <?= e(TOKEN_EXPIRY_HOURS) ?> hours. A new token will be generated for your next order.
                    </p>
                <?php elseif ($order && $order['status'] === 'ready'): ?>
                    <div style="font-size: 0.62rem; font-weight: 650; letter-spacing: 0.14em; text-transform: uppercase; color: rgba(226,240,255,0.45); margin-bottom: 0.7rem;">Your pickup token</div>
                    <div class="token-display" id="tokenDisplay" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.12);">
                        <?php for ($i = 0; $i < strlen($token); $i++): ?>
                            <span class="token-digit" style="background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.14); color: #f5faff; box-shadow: none;"><?= e($token[$i]) ?></span>
                        <?php endfor; ?>
                    </div>
                    <div class="mt-4 inline-flex items-center gap-2 px-4 py-2 rounded-full" style="background: rgba(26,122,92,0.22); border: 1px solid rgba(63,191,145,0.3); color: #a9e5cc; font-size: 0.8rem; font-weight: 550;">
                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Expires in <?= e($remainingTime) ?>
                    </div>
                    <p style="font-size: 0.78rem; color: rgba(226,240,255,0.58); margin-top: 0.8rem;">Show this code to the canteen staff to collect your order.</p>
                <?php elseif ($order && in_array($order['status'], ['pending','accepted','preparing'], true)): ?>
                    <span class="icon-tile amber" aria-hidden="true" style="width: 3.2rem; height: 3.2rem; margin: 0 auto 1rem; border-radius: 999px;">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <div style="font-family: var(--font-serif); font-size: 1.6rem; color: #f7e4c3;">Preparing your order</div>
                    <div class="token-display token-display-dimmed mt-4" style="background: rgba(255,255,255,0.04); border-color: rgba(255,255,255,0.1);">
                        <?php for ($i = 0; $i < strlen($token); $i++): ?>
                            <span class="token-digit" style="background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.1); color: #f5faff; box-shadow: none;"><?= e($token[$i]) ?></span>
                        <?php endfor; ?>
                    </div>
                    <p style="font-size: 0.78rem; color: rgba(226,240,255,0.58); margin-top: 0.8rem;">The token becomes active once the order is marked ready.</p>
                <?php else: ?>
                    <div style="color: rgba(226,240,255,0.5); font-size: 0.84rem;">No active token.</div>
                <?php endif; ?>
            <?php else: ?>
                <div style="font-size: 0.62rem; font-weight: 650; letter-spacing: 0.14em; text-transform: uppercase; color: rgba(226,240,255,0.45); margin-bottom: 0.7rem;">Student identity</div>
                <div class="num" style="font-family: var(--font-mono); font-size: clamp(1.8rem, 5vw, 2.4rem); font-weight: 500; letter-spacing: 0.18em; color: #f5faff;"><?= e($token) ?></div>
                <p style="font-size: 0.78rem; color: rgba(226,240,255,0.58); margin-top: 0.8rem;">Your student ID for identification at the counter.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Student details</div>
        <div class="card-body">
            <div class="flex items-center gap-3 mb-4">
                <span class="avatar" style="width: 2.6rem; height: 2.6rem; font-size: 0.9rem;" aria-hidden="true"><?= e(strtoupper(substr($stu['full_name'], 0, 1))) ?></span>
                <div>
                    <div style="font-weight: 560; color: var(--ink);"><?= e($stu['full_name']) ?></div>
                    <div style="font-size: 0.72rem; color: var(--muted);"><?= e($stu['class_name']) ?> &middot; Roll <?= e($stu['roll_no']) ?></div>
                </div>
            </div>
            <div class="summary-row">
                <span>Student ID</span>
                <span><code><?= e($stu['student_id']) ?></code></span>
            </div>
            <div class="summary-row">
                <span>Class</span>
                <span><?= e($stu['class_name']) ?></span>
            </div>
            <div class="summary-row" style="border-bottom: 0;">
                <span>Roll number</span>
                <span><?= e($stu['roll_no']) ?></span>
            </div>
            <?php if ($type === 'order' && $order): ?>
                <div class="summary-row" style="border-top: 1px solid var(--line-soft); border-bottom: 0;">
                    <span>Order</span>
                    <span class="num" style="font-family: var(--font-mono); font-size: 0.76rem;"><?= e($order['order_number']) ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if ($type === 'order' && $order && $order['status'] === 'ready' && !$tokenExpired): ?>
<script>
setInterval(() => {
    location.reload();
}, 60000);
</script>
<?php endif; ?>
