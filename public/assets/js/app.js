// SMEIC shared JS — sidebar toggle, toasts, AJAX helper, password eye toggle, cart, utilities.
(function () {
    'use strict';

    // ----- Sidebar toggle (real handler is in footer.php) -----

    // ----- CSRF token (from <meta> tag in header.php) -----
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    // ----- Generic AJAX wrapper -----
    window.smeicAjax = async function (url, options = {}) {
        options.headers = Object.assign({
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-Token': csrf,
        }, options.headers || {});

        if (options.json !== undefined) {
            options.body = JSON.stringify(options.json);
            options.headers['Content-Type'] = 'application/json';
            options.method = options.method || 'POST';
            delete options.json;
        }
        if (!options.method && options.body) options.method = 'POST';

        const res = await fetch(url, options);
        let data = null;
        try { data = await res.json(); } catch (_) { data = { ok: res.ok, raw: true }; }
        return { status: res.status, data: data || { ok: res.ok } };
    };

    // ----- Toast -----
    window.toast = function (msg, type = 'info', ms = 3500) {
        const c = document.getElementById('toast-container');
        if (!c) return;
        const t = document.createElement('div');
        t.className = 'toast toast-' + type;
        t.textContent = msg;
        c.appendChild(t);
        setTimeout(() => {
            t.style.transition = 'opacity 0.4s';
            t.style.opacity = '0';
            setTimeout(() => t.remove(), 400);
        }, ms);
    };

    // ----- Confirm helper -----
    window.confirmAction = function (msg) { return window.confirm(msg); };

    // ----- Auto-dismiss flash messages -----
    setTimeout(() => {
        document.querySelectorAll('.flash-msg').forEach(el => {
            el.style.transition = 'opacity 0.4s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 400);
        });
    }, 4500);

    // ----- Password show/hide eye toggle -----
    // Wrap any <input type="password"> in a relative container with a button.
    function setupPasswordToggle() {
        document.querySelectorAll('input[type="password"]').forEach(input => {
            if (input.dataset.eyeInit === '1') return;
            input.dataset.eyeInit = '1';

            // Skip if already inside a wrapper
            if (input.parentElement?.classList.contains('password-wrapper')) return;

            const wrapper = document.createElement('div');
            wrapper.className = 'password-wrapper relative';
            input.parentNode.insertBefore(wrapper, input);
            wrapper.appendChild(input);
            input.classList.add('!pr-11');

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'password-toggle';
            btn.setAttribute('aria-label', 'Show password');
            btn.setAttribute('tabindex', '-1');
            btn.innerHTML = `
                <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                <svg class="eye-closed hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
            `;
            wrapper.appendChild(btn);

            btn.addEventListener('click', function () {
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                btn.querySelector('.eye-open').classList.toggle('hidden', !isPassword);
                btn.querySelector('.eye-closed').classList.toggle('hidden', isPassword);
                btn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
                input.focus();
                const v = input.value; input.value = ''; input.value = v; // keep cursor
            });
        });
    }
    setupPasswordToggle();
    // Re-run in case views add inputs dynamically
    document.addEventListener('DOMContentLoaded', setupPasswordToggle);
    setTimeout(setupPasswordToggle, 100);

    // ----- Cart helpers (used on student pages) -----
    window.smeicCart = {
        add: async function (itemId, qty) {
            const fd = new FormData();
            fd.append('item_id', itemId);
            fd.append('quantity', qty);
            fd.append('csrf_token', csrf);
            return smeicAjax('api/update-cart.php', { body: fd, method: 'POST' });
        },
        updateBadge: function (count) {
            const badge = document.querySelector('[data-cart-badge]');
            if (!badge) return;
            if (count > 0) {
                badge.textContent = count;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }
    };

    // ----- Notification helpers -----
    window.smeicNotif = {
        markRead: async function (id) {
            return smeicAjax('api/mark-notification-read.php', { json: { id: id || 0 } });
        }
    };

    // ----- Sidebar settings accordion -----
    function setupSidebarSettings() {
        const groups = document.querySelectorAll('[data-settings-group]');
        groups.forEach(group => {
            const btn = group.querySelector('.sidebar-settings-toggle');
            const panel = group.querySelector('.sidebar-settings-panel');
            if (!btn || !panel) return;

            const key = 'smeic.sidebar.settings.' + (document.body.dataset.userType || 'guest');
            const saved = localStorage.getItem(key);
            const expanded = saved === null ? btn.getAttribute('aria-expanded') === 'true' : saved === '1';

            const applyState = (open) => {
                group.classList.toggle('open', open);
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                panel.style.maxHeight = open ? panel.scrollHeight + 'px' : '0px';
                panel.inert = !open;
                localStorage.setItem(key, open ? '1' : '0');
            };

            applyState(expanded);
            btn.addEventListener('click', () => applyState(btn.getAttribute('aria-expanded') !== 'true'));
            btn.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    applyState(btn.getAttribute('aria-expanded') !== 'true');
                }
            });

            window.addEventListener('resize', () => {
                if (btn.getAttribute('aria-expanded') === 'true') {
                    panel.style.maxHeight = panel.scrollHeight + 'px';
                }
            });
        });
    }
    document.addEventListener('DOMContentLoaded', setupSidebarSettings);

    // ----- Topbar material responds as content scrolls beneath it -----
    function setupTopbarMaterial() {
        const topbar = document.querySelector('.topbar');
        if (!topbar) return;

        let frame = null;
        const sync = () => {
            topbar.classList.toggle('is-scrolled', window.scrollY > 6);
            frame = null;
        };
        const onScroll = () => {
            if (frame === null) frame = requestAnimationFrame(sync);
        };

        sync();
        window.addEventListener('scroll', onScroll, { passive: true });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', setupTopbarMaterial);
    } else {
        setupTopbarMaterial();
    }

    // ----- Reveal-on-scroll motion -----
    function setupReveal() {
        const items = document.querySelectorAll('[data-reveal]');
        if (!items.length) return;

        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduced || !('IntersectionObserver' in window)) {
            items.forEach(el => el.classList.add('is-visible'));
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.06, rootMargin: '0px 0px -8% 0px' });

        items.forEach(el => observer.observe(el));
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', setupReveal);
    } else {
        setupReveal();
    }

    // ----- Chart.js theme harmonisation (frontend only) -----
    function themeCharts() {
        if (!window.Chart) return;

        const fontFamily = "'Inter', ui-sans-serif, system-ui, sans-serif";
        const colors = {
            '#6366f1': '#0054a6',
            '#4f46e5': '#0054a6',
            '#818cf8': '#3896ee',
            '#10b981': '#0f7b6c',
            '#34d399': '#4db8a4',
            '#f59e0b': '#9a6708',
            '#fbbf24': '#c9a44a',
            '#ef4444': '#b42318',
            '#06b6d4': '#3896ee',
            '#ec4899': '#4664a8',
            '#f472b6': '#7c9bd0',
            'rgba(16,185,129,0.1)': 'rgba(15,123,108,0.12)',
            'rgba(99,102,241,0.1)': 'rgba(0,84,166,0.12)'
        };
        const mapColor = (value) => {
            if (typeof value !== 'string') return value;
            return colors[value.toLowerCase()] || value;
        };

        const chartHasData = (chart) => {
            const values = [];
            ((chart.data && chart.data.datasets) || []).forEach(dataset => {
                (dataset.data || []).forEach(value => {
                    if (value === null || value === undefined) return;
                    if (typeof value === 'number') { values.push(value); return; }
                    if (typeof value === 'object') {
                        if (typeof value.y === 'number') values.push(value.y);
                        else if (typeof value.x === 'number') values.push(value.x);
                    }
                });
            });
            return values.some(value => Number.isFinite(value) && value !== 0);
        };

        const markChartState = (canvas, chart) => {
            const wrap = canvas.closest('.chart-wrap');
            if (!wrap) return;

            const hasData = chartHasData(chart);
            wrap.classList.toggle('is-empty', !hasData);

            const existing = wrap.querySelector('.chart-empty');
            if (hasData) {
                if (existing) existing.remove();
                return;
            }
            if (existing) return;

            const empty = document.createElement('div');
            empty.className = 'chart-empty';
            empty.setAttribute('role', 'status');
            empty.innerHTML = '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 3v18h18M7 15l4-5 3 3 5-7"/></svg>' +
                '<strong>No activity yet</strong>' +
                '<span>This chart will fill in as orders and revenue come through.</span>';
            wrap.appendChild(empty);
        };

        document.querySelectorAll('canvas').forEach(canvas => {
            const chart = window.Chart.getChart(canvas);
            if (!chart) return;

            // Keep Chart.js option proxies intact: only assign plain values, never
            // replace legend/tooltip option objects (their getters resolve lazily).
            chart.options.color = '#5f748e';
            chart.options.font = { family: fontFamily, size: 11 };

            if (chart.options.scales) {
                Object.keys(chart.options.scales).forEach(key => {
                    const scale = chart.options.scales[key];
                    if (!scale) return;
                    if (scale.ticks) {
                        scale.ticks.color = '#90a4bc';
                        scale.ticks.font = { family: fontFamily, size: 10.5 };
                        scale.ticks.padding = 6;
                    }
                    if (scale.grid) {
                        scale.grid.color = 'rgba(8,36,74,0.07)';
                        scale.grid.drawTicks = false;
                    }
                    if (scale.border) {
                        scale.border.display = false;
                    }
                });
            }

            ((chart.data && chart.data.datasets) || []).forEach(dataset => {
                if (Array.isArray(dataset.backgroundColor)) {
                    dataset.backgroundColor = dataset.backgroundColor.map(mapColor);
                } else if (typeof dataset.backgroundColor === 'string') {
                    dataset.backgroundColor = mapColor(dataset.backgroundColor);
                }
                if (typeof dataset.borderColor === 'string') {
                    dataset.borderColor = mapColor(dataset.borderColor);
                }
                if (typeof dataset.pointBackgroundColor === 'string') {
                    dataset.pointBackgroundColor = mapColor(dataset.pointBackgroundColor);
                }
                if (typeof dataset.pointBorderColor === 'string') {
                    dataset.pointBorderColor = mapColor(dataset.pointBorderColor);
                }
            });

            chart.update('none');
            markChartState(canvas, chart);
        });
    }

    // Inline chart scripts register their DOMContentLoaded handlers before this file,
    // so wait a tick to theme charts after they are created.
    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(themeCharts, 0);
        setTimeout(themeCharts, 350);
    });
    window.addEventListener('load', themeCharts);
})();
