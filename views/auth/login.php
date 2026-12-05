<?php $pageTitle = $pageTitle ?? 'Login'; ?>
<!DOCTYPE html>
<html lang="en" class="js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= e($pageTitle) ?> &mdash; <?= e(APP_NAME) ?></title>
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
<body class="login-page">
    <?php
        $r = $_GET['role'] ?? $_POST['role'] ?? 'student';
        if (!in_array($r, ['admin', 'student', 'parent', 'canteen'], true)) $r = 'student';
    ?>

    <section class="login-story" aria-label="About SMEIC">
        <div class="login-story-top">
            <a href="<?= e(url('index.php')) ?>" class="login-story-brand" aria-label="<?= e(APP_NAME) ?> home">
                <span class="logo-mark" aria-hidden="true">SC</span>
                <span>
                    <span class="brand-kicker">School canteen platform</span>
                    <span class="brand-name"><?= e(APP_NAME) ?></span>
                </span>
            </a>
            <a href="<?= e(url('index.php')) ?>" class="login-story-back">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" width="14" height="14" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 19l-7-7 7-7"/></svg>
                <span>Back to home</span>
            </a>
        </div>

        <div class="login-story-body">
            <span class="login-kicker">Welcome back</span>
            <h1 class="login-heading">The lunch <em>rush,</em> handled.</h1>
            <p class="login-lead">
                One sign-in for the whole school canteen. Orders move forward, wallets stay clear,
                and every role sees exactly the next step.
            </p>

            <div class="login-flow" aria-hidden="true">
                <div class="login-flow-item">
                    <span class="login-flow-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4 6h16M4 12h10M4 18h7"/></svg>
                    </span>
                    <div>
                        <strong>Browse the live menu</strong>
                        <span>Specials and availability stay in sync with the counter.</span>
                    </div>
                </div>
                <div class="login-flow-item">
                    <span class="login-flow-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <div>
                        <strong>Follow the order in real time</strong>
                        <span>Pending through pickup, with no need to ask at the window.</span>
                    </div>
                </div>
                <div class="login-flow-item">
                    <span class="login-flow-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                    </span>
                    <div>
                        <strong>Pick up with a token</strong>
                        <span>Short codes and QR verification keep the queue moving.</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="login-story-foot">
            <span>
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                Secure school account
            </span>
            <span>SMEIC &middot; <?= date('Y') ?></span>
        </div>
    </section>

    <section class="login-panel" aria-label="Sign in">
        <div class="login-card">
            <div class="login-card-head">
                <span class="login-kicker">Sign in</span>
                <h2>Continue to your dashboard.</h2>
                <p>Choose your role, then use the credentials issued by your school.</p>
            </div>

            <div class="role-tabs" role="tablist" aria-label="Choose account role">
                <a href="?action=login&role=admin"   class="role-tab <?= $r==='admin'?'active':'' ?>"<?= $r==='admin'?' aria-current="page"':'' ?>>Admin</a>
                <a href="?action=login&role=student" class="role-tab <?= $r==='student'?'active':'' ?>"<?= $r==='student'?' aria-current="page"':'' ?>>Student</a>
                <a href="?action=login&role=parent"  class="role-tab <?= $r==='parent'?'active':'' ?>"<?= $r==='parent'?' aria-current="page"':'' ?>>Parent</a>
                <a href="?action=login&role=canteen" class="role-tab <?= $r==='canteen'?'active':'' ?>"<?= $r==='canteen'?' aria-current="page"':'' ?>>Canteen</a>
            </div>

            <?php if (!empty($error)): ?>
                <div class="login-alert" role="alert">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($needsHashReset)): ?>
                <div class="login-alert warn" role="alert">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>
                        Seeded password hashes look like placeholders.
                        <a href="<?= e(url('generate_hashes.php')) ?>">Fix in one click</a>
                    </span>
                </div>
            <?php endif; ?>

            <form method="post" class="login-form" autocomplete="off">
                <?= csrf_field() ?>
                <input type="hidden" name="role" value="<?= e($r ?: 'student') ?>">

                <div>
                    <label class="form-label" for="login-identifier"><?= $r === 'student' ? 'Student ID' : ($r === 'parent' ? 'Parent ID or Email' : 'Email Address') ?></label>
                    <input type="text" id="login-identifier" name="identifier" class="form-input" required value="<?= e($identifier ?? '') ?>"
                           placeholder="<?= $r==='student'?'S10001':($r==='parent'?'P10001 or email':'admin@canteen.com') ?>">
                </div>
                <div>
                    <label class="form-label" for="login-password">Password</label>
                    <input type="password" id="login-password" name="password" class="form-input" required placeholder="Enter your password">
                </div>
                <button type="submit" class="btn btn-primary">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    Sign in
                </button>
            </form>

            <div class="login-form-foot">
                <a href="<?= e(url('index.php?action=forgot-password')) ?>">Forgot your password?</a>
            </div>

            <details class="login-demo">
                <summary>Demo credentials</summary>
                <div class="login-demo-grid">
                    <div><strong>Admin</strong><code>admin@canteen.com</code><br>Pass: <code>[REDACTED]</code></div>
                    <div><strong>Student</strong><code>S10001</code><br>Pass: <code>[REDACTED]</code></div>
                    <div><strong>Parent</strong><code>P10001</code><br>Pass: <code>[REDACTED]</code></div>
                    <div><strong>Canteen</strong><code>canteen@canteen.com</code><br>Pass: <code>[REDACTED]</code></div>
                </div>
            </details>

            <p class="login-panel-foot">Protected by school account security &middot; SMEIC <?= date('Y') ?></p>
        </div>
    </section>

    <script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>
