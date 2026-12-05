<?php $pageTitle = $pageTitle ?? APP_NAME; ?>
<!DOCTYPE html>
<html lang="en" class="js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="SMEIC connects admins, students, parents, and canteen staff with wallet transfers, live order tracking, menu management, and instant notifications.">
    <meta name="theme-color" content="#0054A6">
    <meta name="color-scheme" content="light">
    <link rel="icon" type="image/svg+xml" href="<?= e(url('assets/img/favicon.svg')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
</head>
<body class="landing-page">
    <div class="landing-grain" aria-hidden="true"></div>
    <div class="landing-glow" aria-hidden="true"></div>

    <header class="landing-nav">
        <a href="<?= e(url('index.php')) ?>" class="landing-brand" aria-label="<?= e(APP_NAME) ?> home">
            <span class="logo-mark" aria-hidden="true">SC</span>
            <span>
                <span class="brand-kicker">School canteen platform</span>
                <span class="brand-name"><?= e(APP_NAME) ?></span>
            </span>
        </a>

        <nav class="landing-nav-links" aria-label="Page sections">
            <a href="#features">Product</a>
            <a href="#roles">Roles</a>
            <a href="#how">How it works</a>
        </nav>

        <div class="landing-nav-actions">
            <a href="#features" class="btn btn-ghost btn-sm">Explore <span class="nav-label">product</span></a>
            <a href="<?= e(url('index.php?action=login')) ?>" class="btn btn-primary btn-sm">
                Sign in
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
        </div>
    </header>

    <main class="landing-shell">
        <section class="hero">
            <div class="hero-copy">
                <span class="hero-eyebrow" data-reveal>
                    <span class="live-dot" aria-hidden="true"></span>
                    Built for the school day
                </span>
                <h1 class="hero-title" data-reveal style="--delay: 60ms">
                    Lunchtime,<br>without the <em>line.</em>
                </h1>
                <p class="hero-lead" data-reveal style="--delay: 120ms">
                    SMEIC is one calm place for canteen orders, wallet top-ups, menu planning,
                    and pickup. Students order ahead, parents stay in the loop, and the counter keeps moving.
                </p>

                <div class="hero-actions" data-reveal style="--delay: 180ms">
                    <a href="<?= e(url('index.php?action=login')) ?>" class="btn btn-primary btn-lg">
                        Open the canteen
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                    <a href="#how" class="btn btn-secondary btn-lg">See how it works</a>
                </div>

                <div class="hero-proof" data-reveal style="--delay: 240ms">
                    <div class="avatar-stack" aria-hidden="true">
                        <span>A</span><span>S</span><span>P</span><span>C</span>
                    </div>
                    <p>
                        <strong>One sign-in, four focused workspaces.</strong>
                        Admin, student, parent, and canteen staff each see exactly what they need.
                    </p>
                </div>
            </div>

            <div class="hero-visual" data-reveal style="--delay: 200ms">
                <div class="product-window" role="img" aria-label="Preview of the student canteen dashboard showing wallet balance, today's order, and pickup token">
                    <div class="product-chrome">
                        <div class="traffic" aria-hidden="true"><span></span><span></span><span></span></div>
                        <span class="product-chrome-title">Student dashboard</span>
                        <span class="product-live">Live</span>
                    </div>
                    <div class="product-body">
                        <div class="product-greeting">
                            <div>
                                <h3>Good morning, Aarav.</h3>
                                <p>Wednesday &middot; Canteen open until 1:30 pm</p>
                            </div>
                            <span class="product-badge">Class <strong>8B</strong></span>
                        </div>

                        <div class="product-stats">
                            <div class="product-stat">
                                <span>Wallet</span>
                                <strong>&#8377;412.50</strong>
                            </div>
                            <div class="product-stat">
                                <span>This week</span>
                                <strong>&#8377;186</strong>
                            </div>
                            <div class="product-stat">
                                <span>Orders</span>
                                <strong>24</strong>
                            </div>
                        </div>

                        <div class="product-order">
                            <div class="product-order-head">
                                <span class="product-order-id">#ORD-2041</span>
                                <span class="product-status">Preparing</span>
                            </div>
                            <div class="product-progress">
                                <div class="progress-track">
                                    <div class="progress-fill" style="--progress: 62%"></div>
                                </div>
                                <div class="product-progress-labels">
                                    <span class="is-done">Pending</span>
                                    <span class="is-done">Accepted</span>
                                    <span class="is-current">Preparing</span>
                                    <span>Ready</span>
                                    <span>Picked up</span>
                                </div>
                            </div>
                            <div class="product-food">
                                <span class="product-food-icon" aria-hidden="true">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4 11h16M5 11a7 7 0 0114 0M3 15h18M6 19h12"/></svg>
                                </span>
                                <div>
                                    <div class="product-food-name">Paneer wrap + fresh lime</div>
                                    <div class="product-food-meta">Pickup counter 2 &middot; ~6 min</div>
                                </div>
                                <div class="product-token" aria-label="Pickup token 4 8 2 7">
                                    <span>4</span><span>8</span><span>2</span><span>7</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="hero-float" aria-hidden="true">
                    <span class="float-check">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    <div>
                        <strong>Order ready for pickup</strong>
                        <span>Counter 2 &middot; token 4827</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="role-strip" aria-label="Supported roles" data-reveal>
            <div class="role-strip-item">
                <span class="role-strip-icon" aria-hidden="true">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4.5 6.5h15M5 6.5V18a1.5 1.5 0 001.5 1.5h11A1.5 1.5 0 0019 18V6.5M9 10.5h6"/></svg>
                </span>
                <div><strong>Admin</strong><span>Oversight, reports, and audit</span></div>
            </div>
            <div class="role-strip-item">
                <span class="role-strip-icon" aria-hidden="true">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 14l9-5-9-5-9 5 9 5zM4 11v5.5c0 1.5 3.5 3 8 3s8-1.5 8-3V11"/></svg>
                </span>
                <div><strong>Student</strong><span>Menu, wallet, and pickup</span></div>
            </div>
            <div class="role-strip-item">
                <span class="role-strip-icon" aria-hidden="true">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </span>
                <div><strong>Parent</strong><span>Top-ups and child activity</span></div>
            </div>
            <div class="role-strip-item">
                <span class="role-strip-icon" aria-hidden="true">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4 10h16M5 10a7 7 0 0114 0M3 14h18M6 18h12"/></svg>
                </span>
                <div><strong>Canteen</strong><span>Orders, specials, and tokens</span></div>
            </div>
        </section>

        <section id="features" class="landing-section">
            <div class="section-head">
                <span class="section-kicker" data-reveal>Inside the product</span>
                <h2 class="section-title" data-reveal style="--delay: 60ms">A quieter way to run the busiest hour.</h2>
                <p class="section-lead" data-reveal style="--delay: 120ms">
                    Every screen is built around one question: what does this person need to do next?
                    No clutter, no double entry, no guessing at the counter.
                </p>
            </div>

            <div class="bento">
                <article class="bento-card span-7" data-reveal>
                    <span class="bento-icon brand" aria-hidden="true">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <h3>Live order tracking, end to end</h3>
                    <p>Pending, accepted, preparing, ready, picked up. Students see the same status the kitchen sees, so nobody has to ask.</p>
                    <div class="bento-visual">
                        <div class="mini-timeline" aria-hidden="true">
                            <span class="mini-step done"><i></i>Pending</span>
                            <span class="mini-line done"></span>
                            <span class="mini-step done"><i></i>Accepted</span>
                            <span class="mini-line done"></span>
                            <span class="mini-step active"><i></i>Preparing</span>
                            <span class="mini-line"></span>
                            <span class="mini-step"><i></i>Ready</span>
                            <span class="mini-line"></span>
                            <span class="mini-step"><i></i>Picked up</span>
                        </div>
                    </div>
                </article>

                <article class="bento-card span-5" data-reveal style="--delay: 60ms">
                    <span class="bento-icon green" aria-hidden="true">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 10h18M5 10a7 7 0 0114 0M3 14h18M6 18h12"/></svg>
                    </span>
                    <h3>Wallets that make sense</h3>
                    <p>Parents top up once, students spend at the counter. Every movement is logged with a balance after.</p>
                    <div class="bento-visual">
                        <div class="mini-wallet" aria-hidden="true">
                            <div>
                                <div class="mini-wallet-label">Available balance</div>
                                <div class="mini-wallet-value">&#8377;412.50</div>
                            </div>
                            <span class="mini-wallet-arrow">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M5 12h14m0 0l-5-5m5 5l-5 5"/></svg>
                            </span>
                        </div>
                    </div>
                </article>

                <article class="bento-card span-5" data-reveal style="--delay: 100ms">
                    <span class="bento-icon amber" aria-hidden="true">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4 6h16M4 12h10M4 18h7"/></svg>
                    </span>
                    <h3>A menu everyone can act on</h3>
                    <p>Canteen staff publish dishes and daily specials; students and parents browse the same source of truth.</p>
                    <div class="role-chips" aria-hidden="true">
                        <span class="role-chip"><i></i>Veg</span>
                        <span class="role-chip"><i></i>Snacks</span>
                        <span class="role-chip"><i></i>Drinks</span>
                        <span class="role-chip"><i></i>Specials</span>
                    </div>
                </article>

                <article class="bento-card span-7" data-reveal style="--delay: 160ms">
                    <span class="bento-icon" aria-hidden="true">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                    </span>
                    <h3>Pickup tokens and QR, built in</h3>
                    <p>Each order gets a short token and a scannable code. The counter verifies it in seconds, even at the busiest window.</p>
                    <div class="bento-visual" style="display:flex; align-items:center; gap:0.8rem; flex-wrap:wrap;">
                        <div class="mini-token" aria-label="Token 4 8 2 7">
                            <span>4</span><span>8</span><span>2</span><span>7</span>
                        </div>
                        <div class="mini-orders" style="flex:1; min-width:11rem;">
                            <div class="mini-order"><span class="dot"></span><strong>#ORD-2038</strong><span class="mini-order-meta">Ready &middot; Counter 1</span></div>
                            <div class="mini-order"><span class="dot"></span><strong>#ORD-2039</strong><span class="mini-order-meta">Picked up &middot; 12:42</span></div>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <section id="how" class="landing-section">
            <div class="how-panel">
                <div class="how-head">
                    <span class="section-kicker" data-reveal>How it works</span>
                    <h2 data-reveal style="--delay: 60ms">Three steps from hungry to heading back to class.</h2>
                    <p data-reveal style="--delay: 120ms">
                        The flow stays the same whether it is a quiet Tuesday or the first lunch rush of the term.
                    </p>
                </div>

                <div class="how-steps">
                    <div class="how-step" data-reveal>
                        <div class="how-step-num">01 <span>Order</span></div>
                        <h3>Pick something good</h3>
                        <p>Browse the live menu, check the wallet balance, and add to cart. The total is confirmed before checkout.</p>
                    </div>
                    <div class="how-step" data-reveal style="--delay: 80ms">
                        <div class="how-step-num">02 <span>Prepare</span></div>
                        <h3>The kitchen takes it from here</h3>
                        <p>The canteen accepts the order, marks it preparing, and moves it to ready. Status updates as it goes.</p>
                    </div>
                    <div class="how-step" data-reveal style="--delay: 160ms">
                        <div class="how-step-num">03 <span>Pick up</span></div>
                        <h3>Show the token, take the tray</h3>
                        <p>The student brings the pickup token or QR. Staff verify, hand over the order, and the loop is closed.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="roles" class="landing-section">
            <div class="section-head">
                <span class="section-kicker" data-reveal>One platform, four views</span>
                <h2 class="section-title" data-reveal style="--delay: 60ms">Everyone gets the screen they actually need.</h2>
                <p class="section-lead" data-reveal style="--delay: 120ms">
                    Roles are enforced at sign-in. Each workspace keeps the same visual language while focusing on its own job.
                </p>
            </div>

            <div class="role-grid">
                <article class="role-card" data-reveal>
                    <div class="role-card-top">
                        <span class="role-card-icon" aria-hidden="true">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4.5 6.5h15M5 6.5V18a1.5 1.5 0 001.5 1.5h11A1.5 1.5 0 0019 18V6.5M9 10.5h6"/></svg>
                        </span>
                        <span class="role-card-label">Oversight</span>
                    </div>
                    <h3>Admin</h3>
                    <p>See the whole operation without hunting through screens. Numbers first, detail on demand.</p>
                    <ul>
                        <li>Revenue and order trends</li>
                        <li>Student and parent records</li>
                        <li>Top-ups, reports, audit log</li>
                    </ul>
                </article>

                <article class="role-card" data-reveal style="--delay: 60ms">
                    <div class="role-card-top">
                        <span class="role-card-icon" aria-hidden="true">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 14l9-5-9-5-9 5 9 5zM4 11v5.5c0 1.5 3.5 3 8 3s8-1.5 8-3V11"/></svg>
                        </span>
                        <span class="role-card-label">Everyday</span>
                    </div>
                    <h3>Student</h3>
                    <p>Order between classes with a wallet balance that is always visible and a status that stays current.</p>
                    <ul>
                        <li>Browse menu and specials</li>
                        <li>Cart and one-tap checkout</li>
                        <li>Track order and pickup token</li>
                    </ul>
                </article>

                <article class="role-card" data-reveal style="--delay: 120ms">
                    <div class="role-card-top">
                        <span class="role-card-icon" aria-hidden="true">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </span>
                        <span class="role-card-label">Support</span>
                    </div>
                    <h3>Parent</h3>
                    <p>Keep lunch money topped up and see what is being ordered, without needing a separate app.</p>
                    <ul>
                        <li>Transfer funds to children</li>
                        <li>Review spending by category</li>
                        <li>Suggest dishes and track orders</li>
                    </ul>
                </article>

                <article class="role-card" data-reveal style="--delay: 180ms">
                    <div class="role-card-top">
                        <span class="role-card-icon" aria-hidden="true">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4 10h16M5 10a7 7 0 0114 0M3 14h18M6 18h12"/></svg>
                        </span>
                        <span class="role-card-label">Front line</span>
                    </div>
                    <h3>Canteen</h3>
                    <p>Move orders through the queue with minimal taps, and keep the menu and specials current.</p>
                    <ul>
                        <li>Accept, prepare, mark ready</li>
                        <li>Verify tokens and QR codes</li>
                        <li>Manage dishes and daily specials</li>
                    </ul>
                </article>
            </div>
        </section>

        <section class="landing-cta" data-reveal>
            <div>
                <span class="section-kicker">Ready when you are</span>
                <h2>Let the canteen run itself for a minute.</h2>
                <p>Sign in with your school account and pick up exactly where the day left off.</p>
            </div>
            <a href="<?= e(url('index.php?action=login')) ?>" class="btn btn-lg">
                Sign in to SMEIC
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
        </section>
    </main>

    <footer class="landing-footer">
        <span class="footer-brand">
            <span class="logo-mark" aria-hidden="true">SC</span>
            <?= e(APP_NAME) ?>
        </span>
        <p>School canteen operations &middot; Built by team SMEIC</p>
        <p>&copy; <?= date('Y') ?> All rights reserved</p>
    </footer>

    <script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>
