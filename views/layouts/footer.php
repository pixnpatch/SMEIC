<?php $isBlank = (($__layout__ ?? 'main') === 'blank'); ?>

<?php if ($isBlank): ?>
    </main>

    <footer class="auth-footer">
        &copy; <?= date('Y') ?> <?= e(APP_NAME) ?> &middot; Developed by team SMEIC
    </footer>

    <div id="toast-container" class="toast-container"></div>
<?php else: ?>
    </main>
    </div><!-- /app-main -->

    <footer class="app-footer">
        &copy; <?= date('Y') ?> <?= e(APP_NAME) ?> &middot; Developed by team SMEIC
    </footer>

    <div id="toast-container" class="toast-container"></div>
    <div id="sidebar-backdrop" class="sidebar-backdrop hidden" style="display:none" onclick="closeSidebar()"></div>
<?php endif; ?>

<script src="<?= e(url('assets/js/app.js')) ?>"></script>
<script src="<?= e(url('assets/js/notifications.js')) ?>"></script>
<script>
(function () {
    if (<?= $isBlank ? 'true' : 'false' ?>) return;

    var closeTimer = null;

    function closeSidebar() {
        var sb = document.getElementById('sidebar');
        var bd = document.getElementById('sidebar-backdrop');
        var toggle = document.getElementById('sidebarToggle');
        if (sb) {
            sb.classList.remove('open', 'is-dragging', 'is-settling');
            sb.style.transform = '';
        }
        document.body.classList.remove('sidebar-open');
        if (toggle) toggle.setAttribute('aria-expanded', 'false');
        if (bd) {
            bd.classList.remove('open', 'is-dragging');
            bd.style.opacity = '';
            clearTimeout(closeTimer);
            closeTimer = setTimeout(function () {
                bd.classList.add('hidden');
                bd.style.display = 'none';
            }, 260);
        }
    }

    function openSidebar() {
        var sb = document.getElementById('sidebar');
        var bd = document.getElementById('sidebar-backdrop');
        var toggle = document.getElementById('sidebarToggle');
        if (sb) {
            sb.classList.remove('is-dragging', 'is-settling');
            sb.style.transform = '';
            sb.classList.add('open');
        }
        document.body.classList.add('sidebar-open');
        if (toggle) toggle.setAttribute('aria-expanded', 'true');
        if (bd) {
            clearTimeout(closeTimer);
            bd.classList.remove('hidden', 'is-dragging');
            bd.style.opacity = '';
            bd.style.display = 'block';
            requestAnimationFrame(function () { bd.classList.add('open'); });
        }
    }

    function toggleSidebar() {
        var sb = document.getElementById('sidebar');
        if (sb && sb.classList.contains('open')) closeSidebar();
        else openSidebar();
    }

    // Fluid drawer: 1:1 horizontal tracking, soft edges, projected release.
    function setupSidebarSwipe() {
        var sb = document.getElementById('sidebar');
        if (!sb || sb.dataset.swipeBound === '1') return;
        sb.dataset.swipeBound = '1';

        var bd = document.getElementById('sidebar-backdrop');
        var reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
        var active = false, decided = false, suppressClick = false;
        var startX = 0, startY = 0, lastX = 0, lastT = 0;
        var currentX = 0, velocity = 0, width = 1, pointerId = null;

        function isMobile() { return window.matchMedia('(max-width: 899px)').matches; }

        function unbindMove() {
            sb.removeEventListener('pointermove', onMove);
            sb.removeEventListener('pointerup', onUp);
            sb.removeEventListener('pointercancel', onCancel);
        }

        function settle(close) {
            if (!active) return;
            active = false;
            unbindMove();

            if (!decided) return;
            suppressClick = true;
            setTimeout(function () { suppressClick = false; }, 380);

            sb.classList.remove('is-dragging');
            if (bd) bd.classList.remove('is-dragging');

            if (close) {
                if (bd) bd.style.opacity = '0';
                sb.style.transform = 'translateX(-100%)';
                closeSidebar();
                setTimeout(function () {
                    sb.classList.remove('is-settling');
                    sb.style.transform = '';
                    if (bd) bd.style.opacity = '';
                }, reduced.matches ? 0 : 340);
            } else {
                sb.classList.add('is-settling');
                if (bd) bd.style.opacity = '';
                sb.style.transform = 'translateX(0px)';
                setTimeout(function () {
                    sb.classList.remove('is-settling');
                    sb.style.transform = '';
                }, reduced.matches ? 0 : 350);
            }
        }

        function onDown(e) {
            if (!isMobile() || !sb.classList.contains('open')) return;
            if (e.pointerType === 'mouse' && e.button !== 0) return;
            active = true;
            decided = false;
            currentX = 0;
            velocity = 0;
            startX = e.clientX;
            startY = e.clientY;
            lastX = e.clientX;
            lastT = performance.now();
            pointerId = e.pointerId;
            width = sb.getBoundingClientRect().width || 1;
            sb.addEventListener('pointermove', onMove, { passive: false });
            sb.addEventListener('pointerup', onUp);
            sb.addEventListener('pointercancel', onCancel);
        }

        function onMove(e) {
            if (!active || e.pointerId !== pointerId) return;
            var dx = e.clientX - startX;
            var dy = e.clientY - startY;

            if (!decided) {
                if (Math.abs(dx) < 10 && Math.abs(dy) < 10) return;
                // A vertical gesture belongs to the navigation list, not the drawer.
                if (Math.abs(dy) > Math.abs(dx)) { settle(false); return; }
                decided = true;
                sb.classList.add('is-dragging');
                if (bd) bd.classList.add('is-dragging');
                try { sb.setPointerCapture(e.pointerId); } catch (_) {}
            }

            if (e.cancelable) e.preventDefault();

            // Track the finger exactly; past the open edge, apply gentle resistance.
            currentX = dx < 0 ? dx : Math.min(28, dx * 0.16);
            sb.style.transform = 'translateX(' + currentX + 'px)';
            if (bd) {
                var progress = Math.max(0, Math.min(1, 1 - Math.abs(currentX) / width));
                bd.style.opacity = String(progress);
            }

            var now = performance.now();
            var dt = now - lastT;
            if (dt > 0) velocity = velocity * 0.6 + ((e.clientX - lastX) / dt) * 0.4;
            lastX = e.clientX;
            lastT = now;
        }

        function onUp() {
            if (!active || !decided) { settle(false); return; }
            var pxPerSecond = velocity * 1000;
            var projection = (pxPerSecond / 1000) * 0.998 / (1 - 0.998);
            var projectedX = currentX + projection;
            var close = projectedX < -width * 0.42 || currentX < -width * 0.3;
            if (pxPerSecond > 450) close = false;
            settle(close);
        }

        function onCancel() { settle(false); }

        sb.addEventListener('pointerdown', onDown, { passive: true });
        sb.addEventListener('click', function (e) {
            if (!suppressClick) return;
            e.preventDefault();
            e.stopPropagation();
            suppressClick = false;
        }, true);

        window.addEventListener('resize', function () {
            if (isMobile() || !active) return;
            active = false;
            unbindMove();
            sb.classList.remove('is-dragging', 'is-settling');
            sb.style.transform = '';
            if (bd) { bd.classList.remove('is-dragging'); bd.style.opacity = ''; }
        });
    }

    function bind() {
        setupSidebarSwipe();
        var btn = document.getElementById('sidebarToggle');
        if (btn && !btn.dataset.bound) {
            btn.dataset.bound = '1';
            btn.addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); toggleSidebar(); });
        }
        var closeBtn = document.getElementById('sidebarClose');
        if (closeBtn && !closeBtn.dataset.bound) {
            closeBtn.dataset.bound = '1';
            closeBtn.addEventListener('click', function (e) { e.preventDefault(); closeSidebar(); });
        }
        document.querySelectorAll('#sidebar .sidebar-link, #sidebar .sidebar-sublink').forEach(function (link) {
            if (link.dataset.navBound === '1') return;
            link.dataset.navBound = '1';
            link.addEventListener('click', function () {
                if (window.matchMedia('(max-width: 899px)').matches) closeSidebar();
            });
        });
    }

    // Expose globally
    window.closeSidebar = closeSidebar;
    window.openSidebar = openSidebar;
    window.toggleSidebar = toggleSidebar;

    // Bind on load and again after DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bind);
    } else {
        bind();
    }

    // Close on Escape
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeSidebar();
    });

    // Keep drawer state sane across resize
    window.addEventListener('resize', function () {
        if (!window.matchMedia('(max-width: 899px)').matches) {
            var sb = document.getElementById('sidebar');
            var bd = document.getElementById('sidebar-backdrop');
            if (sb) sb.classList.remove('open');
            document.body.classList.remove('sidebar-open');
            if (bd) { bd.classList.remove('open'); bd.classList.add('hidden'); bd.style.display = 'none'; }
        }
    });

    // Re-bind if body changes (e.g. login -> dashboard navigation)
    setTimeout(bind, 50);
})();
</script>
</body>
</html>
