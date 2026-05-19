<?php
// Redirect logged-in users to dashboard
if (session_status() === PHP_SESSION_NONE)
    session_start();

$timeout_message = null;
if (isset($_GET['msg']) && $_GET['msg'] === 'inactivity') {
    $timeout_message = 'Your session has expired due to inactivity. Please login again.';
}

if (isset($_SESSION['user']) && !empty($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/dashboard');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pathology Clinic Management System</title>

    <!-- Google Fonts - only what's needed -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700;900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* ─── RESET & BASE ─────────────────────────────────────── */
        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --blue: #3b82f6;
            --blue-dark: #2563eb;
            --blue-deep: #1d4ed8;
            --purple: #8b5cf6;
            --text: #111827;
            --muted: #6b7280;
            --border: rgba(59, 130, 246, .18);
            --card-bg: rgba(255, 255, 255, .92);
            --font: 'DM Sans', system-ui, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font);
            background: #fff;
            color: var(--text);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            padding-top: 68px;
        }

        /* ─── BACKGROUND — GPU-only, no 3D transforms ──────────── */
        /*
         * Previously: rotateX(60deg) translateZ() perspective-3d on a grid,
         * multiple animated backdrop-filter: blur() layers, 7 JS-spawned shape
         * objects each with 6-face CSS 3D cubes, 25 animated particles.
         * ALL of that triggered continuous composite layers & layout repaints.
         *
         * Now: two static radial-gradient orbs that float with
         * transform: translate() only — the browser's GPU fast path.
         */
        .bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            /* subtle dot-grid via SVG data URI — zero DOM nodes */
            background-image:
                radial-gradient(ellipse 80% 60% at 10% 0%, rgba(59, 130, 246, .12) 0%, transparent 60%),
                radial-gradient(ellipse 70% 50% at 90% 100%, rgba(139, 92, 246, .10) 0%, transparent 60%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60'%3E%3Ccircle cx='1' cy='1' r='1' fill='rgba(59,130,246,.08)'/%3E%3C/svg%3E"),
                #fff;
        }

        /* Two floating orbs — only opacity + transform animated (GPU composited) */
        .bg-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            /* static blur — not animated */
            will-change: transform;
        }

        .bg-orb-1 {
            width: 520px;
            height: 520px;
            background: rgba(59, 130, 246, .22);
            top: -120px;
            left: -80px;
            animation: orbFloat1 22s ease-in-out infinite;
        }

        .bg-orb-2 {
            width: 420px;
            height: 420px;
            background: rgba(139, 92, 246, .18);
            bottom: -80px;
            right: -60px;
            animation: orbFloat2 28s ease-in-out infinite;
        }

        @keyframes orbFloat1 {

            0%,
            100% {
                transform: translate(0, 0);
            }

            50% {
                transform: translate(40px, 30px);
            }
        }

        @keyframes orbFloat2 {

            0%,
            100% {
                transform: translate(0, 0);
            }

            50% {
                transform: translate(-30px, -40px);
            }
        }

        /* ─── CONTENT LAYER ─────────────────────────────────────── */
        .content {
            position: relative;
            z-index: 1;
        }

        /* ─── NAV ────────────────────────────────────────────────── */
        .nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            background: rgba(255, 255, 255, .9);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            padding: 14px 0;
        }

        .nav-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-logo {
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .nav-logo i {
            color: var(--blue);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: var(--font);
            font-weight: 700;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
            border-radius: 9px;
        }

        .btn-sm {
            padding: 10px 22px;
            font-size: 14px;
        }

        .btn-lg {
            padding: 15px 32px;
            font-size: 16px;
        }

        .btn-xl {
            padding: 17px 40px;
            font-size: 17px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--blue), var(--blue-deep));
            color: #fff;
            box-shadow: 0 4px 18px rgba(59, 130, 246, .35);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 28px rgba(59, 130, 246, .45);
        }

        .btn-outline {
            background: #fff;
            color: var(--blue-dark);
            border: 2px solid var(--border);
            box-shadow: 0 2px 10px rgba(59, 130, 246, .08);
        }

        .btn-outline:hover {
            transform: translateY(-3px);
            border-color: var(--blue);
            box-shadow: 0 6px 20px rgba(59, 130, 246, .18);
        }

        /* ─── NOTIFICATIONS ─────────────────────────────────────── */
        .notif {
            position: fixed;
            top: 78px;
            left: 50%;
            transform: translateX(-50%) translateY(-8px);
            padding: 14px 28px;
            border-radius: 12px;
            color: #fff;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 200;
            animation: notifIn .3s ease forwards;
        }

        .notif-error {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            box-shadow: 0 6px 24px rgba(239, 68, 68, .4);
        }

        .notif-success {
            background: linear-gradient(135deg, #10b981, #059669);
            box-shadow: 0 6px 24px rgba(16, 185, 129, .4);
        }

        @keyframes notifIn {
            to {
                transform: translateX(-50%) translateY(0);
                opacity: 1;
            }

            from {
                transform: translateX(-50%) translateY(-18px);
                opacity: 0;
            }
        }

        /* ─── HERO ───────────────────────────────────────────────── */
        .hero {
            max-width: 1200px;
            margin: 0 auto;
            padding: 64px 28px 80px;
            text-align: center;
        }

        /* Staggered fade-up — CSS only, no JS timers */
        .fade-up {
            opacity: 0;
            transform: translateY(32px);
            animation: fadeUp .7s ease forwards;
        }

        .d1 {
            animation-delay: .05s;
        }

        .d2 {
            animation-delay: .15s;
        }

        .d3 {
            animation-delay: .25s;
        }

        .d4 {
            animation-delay: .35s;
        }

        .d5 {
            animation-delay: .45s;
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(59, 130, 246, .08);
            border: 1px solid rgba(59, 130, 246, .25);
            border-radius: 999px;
            padding: 7px 18px;
            font-size: 13px;
            font-weight: 700;
            color: var(--blue-dark);
            margin-bottom: 24px;
        }

        .hero-title {
            font-size: clamp(36px, 6vw, 62px);
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: -.03em;
            color: var(--text);
            margin-bottom: 22px;
        }

        .hero-title .grad {
            background: linear-gradient(135deg, var(--blue) 0%, var(--purple) 60%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-sub {
            font-size: clamp(16px, 2.2vw, 20px);
            color: var(--muted);
            max-width: 680px;
            margin: 0 auto 44px;
        }

        .hero-btns {
            display: flex;
            gap: 14px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 64px;
        }

        /* ─── STATS CARD ─────────────────────────────────────────── */
        .stats-card {
            max-width: 900px;
            margin: 0 auto;
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 48px 48px 36px;
            box-shadow: 0 8px 32px rgba(59, 130, 246, .10), 0 2px 8px rgba(0, 0, 0, .04);
            transition: transform .35s ease, box-shadow .35s ease;
        }

        .stats-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 16px 48px rgba(59, 130, 246, .16), 0 4px 16px rgba(0, 0, 0, .06);
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat {
            text-align: center;
        }

        .stat-num {
            font-size: clamp(28px, 4vw, 44px);
            font-weight: 900;
            background: linear-gradient(135deg, var(--blue), var(--purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.1;
            margin-bottom: 6px;
        }

        .stat-lbl {
            font-size: 13px;
            color: var(--muted);
            font-weight: 500;
        }

        .window-bar {
            background: #f9fafb;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dots {
            display: flex;
            gap: 5px;
        }

        .dot {
            width: 11px;
            height: 11px;
            border-radius: 50%;
        }

        .dot-r {
            background: #ef4444;
        }

        .dot-y {
            background: #f59e0b;
        }

        .dot-g {
            background: #10b981;
        }

        .win-label {
            flex: 1;
            font-size: 13px;
            color: var(--muted);
            font-weight: 500;
        }

        .win-label i {
            color: var(--blue);
            margin-right: 4px;
        }

        /* ─── FEATURES ───────────────────────────────────────────── */
        .features {
            padding: 100px 28px;
            background: #f9fafb;
            position: relative;
        }

        .features::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, .25), transparent);
        }

        .section-wrap {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-hdr {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title {
            font-size: clamp(26px, 4vw, 42px);
            font-weight: 900;
            letter-spacing: -.025em;
            margin-bottom: 12px;
        }

        .section-sub {
            font-size: 18px;
            color: var(--muted);
            max-width: 600px;
            margin: 0 auto;
        }

        .grid-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
            gap: 24px;
        }

        /* scroll-reveal — IntersectionObserver adds .visible */
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity .6s ease, transform .6s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .feat-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 28px;
            transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
        }

        .feat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 32px rgba(59, 130, 246, .13);
            border-color: rgba(59, 130, 246, .3);
        }

        .feat-icon {
            width: 50px;
            height: 50px;
            background: rgba(59, 130, 246, .08);
            border: 1px solid rgba(59, 130, 246, .2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: var(--blue);
            margin-bottom: 16px;
            transition: background .3s ease, color .3s ease, box-shadow .3s ease;
        }

        .feat-card:hover .feat-icon {
            background: linear-gradient(135deg, var(--blue), var(--blue-deep));
            color: #fff;
            box-shadow: 0 6px 20px rgba(59, 130, 246, .35);
        }

        .feat-title {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .feat-desc {
            font-size: 14px;
            color: var(--muted);
            line-height: 1.6;
        }

        /* ─── CTA ────────────────────────────────────────────────── */
        .cta {
            padding: 100px 28px;
            background: #fff;
        }

        .cta-box {
            max-width: 820px;
            margin: 0 auto;
            text-align: center;
            background: #f9fafb;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 72px 52px;
            box-shadow: 0 8px 32px rgba(59, 130, 246, .10);
            transition: transform .35s ease, box-shadow .35s ease;
        }

        .cta-box:hover {
            transform: translateY(-8px);
            box-shadow: 0 16px 48px rgba(59, 130, 246, .16);
        }

        .cta-title {
            font-size: clamp(24px, 3.5vw, 38px);
            font-weight: 900;
            letter-spacing: -.025em;
            margin-bottom: 14px;
        }

        .cta-sub {
            font-size: 17px;
            color: var(--muted);
            margin-bottom: 36px;
        }

        /* ─── FOOTER ─────────────────────────────────────────────── */
        footer {
            padding: 48px 28px 36px;
            background: #f9fafb;
            border-top: 1px solid var(--border);
            text-align: center;
        }

        .foot-text {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.8;
        }

        /* ─── RESPONSIVE ─────────────────────────────────────────── */
        @media (max-width:640px) {
            .stats-row {
                grid-template-columns: repeat(2, 1fr);
            }

            .stats-card {
                padding: 32px 20px 24px;
            }

            .hero-btns {
                flex-direction: column;
                align-items: stretch;
            }

            .hero-btns .btn {
                justify-content: center;
            }

            .cta-box {
                padding: 48px 24px;
            }
        }
    </style>
</head>

<body>

    <!-- Lightweight background — no JS, no DOM shapes, no 3D transforms -->
    <div class="bg" aria-hidden="true">
        <div class="bg-orb bg-orb-1"></div>
        <div class="bg-orb bg-orb-2"></div>
    </div>

    <div class="content">

        <!-- NAV -->
        <nav class="nav">
            <div class="nav-inner">
                <div class="nav-logo">
                    <i class="fas fa-flask"></i>
                    <span>Clinic Report</span>
                </div>
                <a href="<?= BASE_URL ?>/login" class="btn btn-primary btn-sm">
                    <i class="fas fa-sign-in-alt"></i> Sign in
                </a>
            </div>
        </nav>

        <!-- NOTIFICATION -->
        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] === 'inactivity'): ?>
                <div id="notif" class="notif notif-error">
                    <i class="fas fa-exclamation-circle"></i>
                    You have been logged out due to inactivity
                </div>
            <?php elseif ($_GET['msg'] === 'success'): ?>
                <div id="notif" class="notif notif-success">
                    <i class="fas fa-check-circle"></i>
                    You have been logged out successfully
                </div>
            <?php endif; ?>
            <script>
                setTimeout(function () {
                    var n = document.getElementById('notif');
                    if (n) { n.style.opacity = '0'; n.style.transition = 'opacity .3s'; setTimeout(function () { n.remove(); }, 300); }
                }, 5000);
            </script>
        <?php endif; ?>

        <!-- HERO -->
        <section class="hero">
            <div class="badge fade-up d1">
                <i class="fas fa-star"></i>
                Professional Laboratory Management
            </div>

            <h1 class="hero-title fade-up d2">
                The complete platform for<br>
                <span class="grad">pathology clinics</span>
            </h1>

            <p class="hero-sub fade-up d3">
                Streamline patient management, automate report generation, and enhance clinic operations with our
                comprehensive pathology management system.
            </p>

            <div class="hero-btns fade-up d4">
                <a href="<?= BASE_URL ?>/login" class="btn btn-primary btn-lg">
                    <i class="fas fa-rocket"></i> Get started
                </a>
                <a href="#features" class="btn btn-outline btn-lg">
                    <i class="fas fa-play-circle"></i> Explore features
                </a>
            </div>

            <!-- Stats card -->
            <div class="stats-card fade-up d5">
                <div class="stats-row">
                    <div class="stat">
                        <div class="stat-num">100%</div>
                        <div class="stat-lbl">Automated</div>
                    </div>
                    <div class="stat">
                        <div class="stat-num">24/7</div>
                        <div class="stat-lbl">Available</div>
                    </div>
                    <div class="stat">
                        <div class="stat-num">Secure</div>
                        <div class="stat-lbl">HIPAA Ready</div>
                    </div>
                    <div class="stat">
                        <div class="stat-num">Fast</div>
                        <div class="stat-lbl">Real-time</div>
                    </div>
                </div>
                <div class="window-bar">
                    <div class="dots">
                        <div class="dot dot-r"></div>
                        <div class="dot dot-y"></div>
                        <div class="dot dot-g"></div>
                    </div>
                    <div class="win-label">
                        <i class="fas fa-chart-line"></i> Dashboard Preview — Real-time Analytics
                    </div>
                </div>
            </div>
        </section>

        <!-- FEATURES -->
        <section id="features" class="features">
            <div class="section-wrap">
                <div class="section-hdr reveal">
                    <h2 class="section-title">Everything you need to run your clinic</h2>
                    <p class="section-sub">Powerful features designed specifically for pathology laboratories.</p>
                </div>

                <div class="grid-features">
                    <?php
                    $features = [
                        ['fas fa-users', 'Patient Management', 'Auto-generated patient IDs, comprehensive records, and lightning-fast search capabilities.'],
                        ['fas fa-file-medical', 'Report Generation', 'Professional PDF reports with QR code verification and automatic email delivery.'],
                        ['fas fa-shield-alt', 'Enterprise Security', 'Role-based access control, audit logs, and HIPAA-compliant data protection.'],
                        ['fas fa-chart-line', 'Analytics Dashboard', 'Real-time insights, financial tracking, and comprehensive reporting tools.'],
                        ['fas fa-user-md', 'Multi-Role Access', 'Separate interfaces for Admin, Doctor, Receptionist, and Technician roles.'],
                        ['fas fa-flask', 'Test Templates', 'Customizable test parameters with dynamic fields and automated calculations.'],
                        ['fas fa-qrcode', 'QR Verification', 'Secure online report verification with unique QR codes for authenticity.'],
                        ['fas fa-envelope', 'Email Automation', 'Automatic report delivery to patients with secure download links.'],
                    ];
                    foreach ($features as $f): ?>
                        <div class="feat-card reveal">
                            <div class="feat-icon"><i class="<?= $f[0] ?>"></i></div>
                            <h3 class="feat-title"><?= $f[1] ?></h3>
                            <p class="feat-desc"><?= $f[2] ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="cta">
            <div class="cta-box reveal">
                <h2 class="cta-title">Ready to transform your clinic?</h2>
                <p class="cta-sub">Join modern pathology laboratories using our platform.</p>
                <a href="<?= BASE_URL ?>/login" class="btn btn-primary btn-xl">
                    <i class="fas fa-rocket"></i> Start now
                </a>
            </div>
        </section>

        <!-- FOOTER -->
        <footer class="reveal">
            <div class="foot-text">
                © 2026 Pathology Clinic Management System. All rights reserved.<br>
                Professional Laboratory Management Solution
            </div>
        </footer>

    </div><!-- /content -->

    <script>
        // Scroll-reveal — minimal, unobserve after trigger
        (function () {
            var els = document.querySelectorAll('.reveal');
            if (!els.length) return;
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (e.isIntersecting) {
                        e.target.classList.add('visible');
                        io.unobserve(e.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
            els.forEach(function (el) { io.observe(el); });
        })();

        // Smooth anchor scroll
        document.querySelectorAll('a[href^="#"]').forEach(function (a) {
            a.addEventListener('click', function (e) {
                var t = document.querySelector(this.getAttribute('href'));
                if (t) { e.preventDefault(); t.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
            });
        });
    </script>

</body>

</html>