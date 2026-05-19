<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (isset($_SESSION['user']) && !empty($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/dashboard'); exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Clinic Report System</title>
    <meta name="description" content="Secure login to the Pathology Clinic Management System">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ═══════════════════════════════════════════════════════
           NEUMORPHISM DESIGN SYSTEM
           Soft • Extruded • Premium
           ═══════════════════════════════════════════════════════ */
        :root {
            --neu-bg:           #e4e8f0;
            --neu-shadow-dark:  rgba(163, 177, 198, 0.75);
            --neu-shadow-light: rgba(255, 255, 255, 0.95);
            --neu-accent:       #6366f1;
            --neu-accent-2:     #8b5cf6;
            --neu-accent-glow:  rgba(99, 102, 241, 0.30);
            --neu-text:         #2d3748;
            --neu-text-sub:     #64748b;
            --neu-text-muted:   #94a3b8;
            --neu-raised:
                10px 10px 28px var(--neu-shadow-dark),
                -10px -10px 28px var(--neu-shadow-light);
            --neu-raised-sm:
                6px 6px 16px var(--neu-shadow-dark),
                -6px -6px 16px var(--neu-shadow-light);
            --neu-inset:
                inset 5px 5px 12px var(--neu-shadow-dark),
                inset -5px -5px 12px var(--neu-shadow-light);
        }

        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: var(--neu-bg);
            font-family: 'Inter', -apple-system, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
            padding: 20px;
        }

        /* ── Ambient gradient blobs ── */
        .blob {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(80px);
            opacity: 0.35;
        }
        .blob-1 {
            width: 560px; height: 560px;
            top: -180px; left: -180px;
            background: radial-gradient(circle, rgba(99,102,241,0.5), transparent 70%);
            animation: driftA 18s ease-in-out infinite;
        }
        .blob-2 {
            width: 420px; height: 420px;
            bottom: -120px; right: -120px;
            background: radial-gradient(circle, rgba(139,92,246,0.5), transparent 70%);
            animation: driftB 22s ease-in-out infinite;
        }
        .blob-3 {
            width: 300px; height: 300px;
            top: 40%; left: 70%;
            background: radial-gradient(circle, rgba(236,72,153,0.3), transparent 70%);
            animation: driftC 28s ease-in-out infinite;
        }

        @keyframes driftA {
            0%,100% { transform: translate(0,0) scale(1); }
            50%      { transform: translate(60px, 40px) scale(1.08); }
        }
        @keyframes driftB {
            0%,100% { transform: translate(0,0) scale(1); }
            50%      { transform: translate(-50px, -30px) scale(1.06); }
        }
        @keyframes driftC {
            0%,100% { transform: translate(0,0); }
            50%      { transform: translate(-80px, 60px); }
        }

        /* ── Floating neumorphic orbs ── */
        .orb {
            position: fixed;
            border-radius: 50%;
            background: var(--neu-bg);
            pointer-events: none;
        }
        .orb-1 {
            width: 220px; height: 220px;
            top: 6%; left: 3%;
            box-shadow: var(--neu-raised);
            animation: floatOrb 14s ease-in-out infinite;
        }
        .orb-2 {
            width: 130px; height: 130px;
            top: 65%; left: 7%;
            box-shadow: var(--neu-raised-sm);
            animation: floatOrb 18s ease-in-out infinite reverse;
        }
        .orb-3 {
            width: 170px; height: 170px;
            top: 8%; right: 6%;
            box-shadow: var(--neu-raised);
            animation: floatOrb 16s ease-in-out infinite 2s;
        }
        .orb-4 {
            width: 90px; height: 90px;
            bottom: 12%; right: 8%;
            box-shadow: var(--neu-raised-sm);
            animation: floatOrb 20s ease-in-out infinite 4s;
        }
        .orb-5 {
            width: 60px; height: 60px;
            bottom: 30%; left: 18%;
            box-shadow: var(--neu-raised-sm);
            animation: floatOrb 12s ease-in-out infinite 1s;
        }


        @keyframes floatOrb {
            0%,100% { transform: translateY(0) rotate(0deg); }
            33%      { transform: translateY(-18px) rotate(3deg); }
            66%      { transform: translateY(12px) rotate(-3deg); }
        }

        /* ═══════════════════════ LOGIN CARD ═══════════════════════ */
        .login-card {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 430px;
            background: var(--neu-bg);
            border-radius: 32px;
            padding: 52px 44px 44px;
            box-shadow: var(--neu-raised);
            animation: cardIn 0.7s cubic-bezier(0.34, 1.56, 0.64, 1) both;
        }

        @keyframes cardIn {
            from { opacity: 0; transform: translateY(50px) scale(0.94); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* ── Logo ── */
        .logo-ring {
            width: 100px; height: 100px;
            border-radius: 50%;
            background: var(--neu-bg);
            box-shadow: var(--neu-raised);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 32px;
        }
        .logo-core {
            width: 70px; height: 70px;
            border-radius: 50%;
            background: linear-gradient(145deg, #7c7ff5, #5b5be8);
            display: flex; align-items: center; justify-content: center;
            font-size: 28px; color: #fff;
            box-shadow:
                4px 4px 12px rgba(99,102,241,0.5),
                -2px -2px 8px rgba(255,255,255,0.5);
            animation: logoPulse 3s ease-in-out infinite;
        }
        @keyframes logoPulse {
            0%,100% { box-shadow: 4px 4px 12px rgba(99,102,241,0.5), -2px -2px 8px rgba(255,255,255,0.5); }
            50%      { box-shadow: 4px 4px 24px rgba(99,102,241,0.75), -2px -2px 8px rgba(255,255,255,0.5), 0 0 36px rgba(99,102,241,0.35); }
        }

        /* ── Headings ── */
        .card-title {
            text-align: center;
            font-size: 26px; font-weight: 800;
            color: var(--neu-text);
            letter-spacing: -0.03em;
            margin-bottom: 6px;
        }
        .card-sub {
            text-align: center;
            font-size: 13.5px; color: var(--neu-text-sub);
            margin-bottom: 36px;
        }

        /* ── Alerts ── */
        .neu-alert {
            display: flex; align-items: center; gap: 10px;
            padding: 13px 16px;
            border-radius: 14px;
            font-size: 13px; font-weight: 500;
            margin-bottom: 22px;
            box-shadow: var(--neu-inset);
        }
        .neu-alert.error   { color: #c53030; }
        .neu-alert.success { color: #2f855a; }
        .neu-alert .fa-exclamation-circle { color: #fc8181; }
        .neu-alert .fa-check-circle       { color: #68d391; }

        /* ── Labels ── */
        .field-label {
            display: block;
            font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.09em;
            color: var(--neu-text-sub);
            margin-bottom: 10px; padding-left: 2px;
        }

        /* ── Input wrapper — deep inset neumorphic ── */
        .field-group { margin-bottom: 22px; }

        .input-shell {
            position: relative;
            border-radius: 16px;
            background: var(--neu-bg);
            box-shadow: var(--neu-inset);
            transition: box-shadow 0.3s ease;
        }
        .input-shell:focus-within {
            box-shadow:
                inset 5px 5px 14px var(--neu-shadow-dark),
                inset -5px -5px 14px var(--neu-shadow-light),
                0 0 0 3px var(--neu-accent-glow);
        }
        .input-shell .i-icon {
            position: absolute; left: 16px; top: 50%;
            transform: translateY(-50%);
            color: var(--neu-text-muted); font-size: 14px;
            pointer-events: none; transition: color 0.3s;
        }
        .input-shell:focus-within .i-icon { color: var(--neu-accent); }

        .input-shell input {
            width: 100%; height: 54px;
            background: transparent; border: none; outline: none;
            padding: 0 48px 0 48px;
            font-size: 14.5px; font-family: 'Inter', sans-serif;
            color: var(--neu-text); border-radius: 16px;
        }
        .input-shell input::placeholder { color: var(--neu-text-muted); }

        .eye-toggle {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: var(--neu-text-muted); font-size: 14px;
            padding: 4px; transition: color 0.3s;
        }
        .eye-toggle:hover { color: var(--neu-accent); }

        /* ── Forgot ── */
        .forgot-row {
            text-align: right; margin-top: 9px;
        }
        .forgot-row a {
            font-size: 12px; font-weight: 600; color: var(--neu-accent);
            text-decoration: none; opacity: 0.85; transition: opacity 0.2s;
        }
        .forgot-row a:hover { opacity: 1; }

        /* ── Submit btn — neumorphic raised + pressed on active ── */
        .btn-neu {
            width: 100%; height: 56px;
            margin-top: 10px;
            border: none; border-radius: 16px; cursor: pointer;
            background: linear-gradient(145deg, #7174f3, #5558e8);
            color: white;
            font-size: 15px; font-weight: 700;
            font-family: 'Inter', sans-serif;
            letter-spacing: 0.02em;
            display: flex; align-items: center; justify-content: center; gap: 10px;
            position: relative; overflow: hidden;
            box-shadow:
                6px 6px 20px rgba(99,102,241,0.50),
                -3px -3px 10px rgba(255,255,255,0.60),
                inset 0 1px 0 rgba(255,255,255,0.25);
            transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .btn-neu::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.18), transparent);
            border-radius: 16px;
            opacity: 0; transition: opacity 0.3s;
        }
        .btn-neu:hover {
            transform: translateY(-4px) scale(1.01);
            box-shadow:
                8px 14px 30px rgba(99,102,241,0.55),
                -3px -3px 10px rgba(255,255,255,0.60),
                inset 0 1px 0 rgba(255,255,255,0.25);
        }
        .btn-neu:hover::after { opacity: 1; }
        .btn-neu:active {
            transform: translateY(2px) scale(0.98);
            box-shadow:
                inset 4px 4px 12px rgba(0,0,0,0.28),
                inset -2px -2px 8px rgba(255,255,255,0.15);
        }

        /* ── Footer caption ── */
        .card-footer {
            margin-top: 28px;
            text-align: center;
        }
        .card-footer-divider {
            display: flex; align-items: center; gap: 12px;
            margin-bottom: 16px;
        }
        .card-footer-divider::before,
        .card-footer-divider::after {
            content: ''; flex: 1; height: 1px;
            background: linear-gradient(to right, transparent, rgba(99,102,241,0.25), transparent);
        }
        .card-footer-divider span {
            font-size: 11px; color: var(--neu-text-muted);
            text-transform: uppercase; letter-spacing: 0.07em;
        }
        .card-footer-dots {
            display: flex; justify-content: center; align-items: center; gap: 8px;
        }
        .dot-badge {
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--neu-bg);
            box-shadow: var(--neu-raised-sm);
        }
        .dot-badge.active {
            background: linear-gradient(145deg, #7174f3, #5558e8);
            box-shadow: 2px 2px 6px rgba(99,102,241,0.5), -1px -1px 4px rgba(255,255,255,0.5);
        }
        .footer-brand {
            margin-top: 14px;
            font-size: 12px; color: var(--neu-text-muted);
            font-weight: 500;
        }
        .footer-brand span { color: var(--neu-accent); font-weight: 700; }

        /* ── Responsive ── */
        @media (max-width: 480px) {
            .login-card { padding: 40px 28px 36px; }
            .orb { display: none; }
        }
    </style>
</head>
<body>

    <!-- Ambient blobs -->
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>

    <!-- Floating neumorphic orbs -->
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div class="orb orb-4"></div>
    <div class="orb orb-5"></div>

    <!-- Login Card -->
    <div class="login-card">

        <!-- Logo -->
        <div class="logo-ring">
            <div class="logo-core"><i class="fas fa-flask"></i></div>
        </div>

        <h1 class="card-title">Welcome back</h1>
        <p class="card-sub">Sign in to Clinic Report System</p>

        <!-- Alerts -->
        <?php if (isset($_SESSION['error'])): ?>
        <div class="neu-alert error">
            <i class="fas fa-exclamation-circle"></i>
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
        <div class="neu-alert success">
            <i class="fas fa-check-circle"></i>
            <?= htmlspecialchars($_SESSION['success']) ?>
        </div>
        <?php unset($_SESSION['success']); endif; ?>

        <!-- Form -->
        <form method="POST" action="<?= BASE_URL ?>/login" id="loginForm" autocomplete="on">
            <?= csrf_field() ?>            <div class="field-group">
                <label class="field-label" for="email">Email Address</label>
                <div class="input-shell">
                    <i class="fas fa-envelope i-icon"></i>
                    <input
                        type="email" id="email" name="email"
                        placeholder="you@clinic.com"
                        required autocomplete="email"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
            </div>

            <div class="field-group">
                <label class="field-label" for="password">Password</label>
                <div class="input-shell">
                    <i class="fas fa-lock i-icon"></i>
                    <input
                        type="password" id="password" name="password"
                        placeholder="Enter your password"
                        required autocomplete="current-password">
                    <button type="button" class="eye-toggle" id="eyeBtn" onclick="togglePw()" aria-label="Toggle password visibility">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
                <div class="forgot-row">
                    <a href="<?= BASE_URL ?>/forgot-password">Forgot password?</a>
                </div>
            </div>

            <button type="submit" class="btn-neu" id="loginBtn">
                <i class="fas fa-arrow-right-to-bracket"></i> Sign In
            </button>

        </form>

        <!-- Footer -->
        <div class="card-footer">
            <div class="card-footer-divider"><span>Pathology Management</span></div>

            <p class="footer-brand">Secured by <span>Clinic Report</span> &copy; <?= date('Y') ?></p>
        </div>

    </div><!-- /login-card -->

<script>
function togglePw() {
    const inp  = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.classList.replace('fa-eye','fa-eye-slash');
    } else {
        inp.type = 'password';
        icon.classList.replace('fa-eye-slash','fa-eye');
    }
}

document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('loginBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing in…';
    btn.disabled = true;
    btn.style.opacity = '0.85';
});
</script>

</body>
</html>
