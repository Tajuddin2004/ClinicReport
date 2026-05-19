<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (isset($_SESSION['user'])) { header('Location: ' . BASE_URL . '/dashboard'); exit; }
// $token and $remainingSeconds are injected from the route dispatcher
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — Clinic Report System</title>
    <meta name="description" content="Set a new password for your Clinic Report account">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --neu-bg:           #e4e8f0;
            --neu-shadow-dark:  rgba(163, 177, 198, 0.75);
            --neu-shadow-light: rgba(255, 255, 255, 0.95);
            --neu-accent:       #6366f1;
            --neu-accent-glow:  rgba(99, 102, 241, 0.30);
            --neu-success:      #10b981;
            --neu-text:         #2d3748;
            --neu-text-sub:     #64748b;
            --neu-text-muted:   #94a3b8;
            --neu-raised:       10px 10px 28px var(--neu-shadow-dark), -10px -10px 28px var(--neu-shadow-light);
            --neu-raised-sm:    6px 6px 16px var(--neu-shadow-dark), -6px -6px 16px var(--neu-shadow-light);
            --neu-inset:        inset 5px 5px 12px var(--neu-shadow-dark), inset -5px -5px 12px var(--neu-shadow-light);
        }

        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: var(--neu-bg);
            font-family: 'Inter', -apple-system, sans-serif;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden; position: relative; padding: 20px;
        }

        /* Ambient blobs */
        .blob { position: fixed; border-radius: 50%; pointer-events: none; filter: blur(80px); opacity: 0.35; }
        .blob-1 { width: 560px; height: 560px; top: -180px; left: -180px;
            background: radial-gradient(circle, rgba(99,102,241,0.5), transparent 70%);
            animation: driftA 18s ease-in-out infinite; }
        .blob-2 { width: 420px; height: 420px; bottom: -120px; right: -120px;
            background: radial-gradient(circle, rgba(16,185,129,0.45), transparent 70%);
            animation: driftB 22s ease-in-out infinite; }

        @keyframes driftA { 0%,100% { transform: translate(0,0); } 50% { transform: translate(60px,40px); } }
        @keyframes driftB { 0%,100% { transform: translate(0,0); } 50% { transform: translate(-50px,-30px); } }

        /* Floating orbs */
        .orb { position: fixed; border-radius: 50%; background: var(--neu-bg); pointer-events: none; }
        .orb-1 { width: 200px; height: 200px; top: 6%; left: 3%; box-shadow: var(--neu-raised); animation: floatOrb 14s ease-in-out infinite; }
        .orb-2 { width: 120px; height: 120px; top: 65%; left: 7%; box-shadow: var(--neu-raised-sm); animation: floatOrb 18s ease-in-out infinite reverse; }
        .orb-3 { width: 160px; height: 160px; top: 8%; right: 6%; box-shadow: var(--neu-raised); animation: floatOrb 16s ease-in-out infinite 2s; }
        .orb-4 { width: 80px; height: 80px; bottom: 12%; right: 8%; box-shadow: var(--neu-raised-sm); animation: floatOrb 20s ease-in-out infinite 4s; }

        @keyframes floatOrb {
            0%,100% { transform: translateY(0); } 33% { transform: translateY(-18px); } 66% { transform: translateY(12px); }
        }

        /* Card */
        .login-card {
            position: relative; z-index: 10;
            width: 100%; max-width: 440px;
            background: var(--neu-bg); border-radius: 32px;
            padding: 48px 44px 40px;
            box-shadow: var(--neu-raised);
            animation: cardIn 0.7s cubic-bezier(0.34, 1.56, 0.64, 1) both;
        }
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(50px) scale(0.94); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* Logo */
        .logo-ring {
            width: 100px; height: 100px; border-radius: 50%;
            background: var(--neu-bg); box-shadow: var(--neu-raised);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 28px;
        }
        .logo-core {
            width: 70px; height: 70px; border-radius: 50%;
            background: linear-gradient(145deg, #34d399, #059669);
            display: flex; align-items: center; justify-content: center;
            font-size: 28px; color: #fff;
            box-shadow: 4px 4px 12px rgba(16,185,129,0.5), -2px -2px 8px rgba(255,255,255,0.5);
            animation: logoPulse 3s ease-in-out infinite;
        }
        @keyframes logoPulse {
            0%,100% { box-shadow: 4px 4px 12px rgba(16,185,129,0.5), -2px -2px 8px rgba(255,255,255,0.5); }
            50%      { box-shadow: 4px 4px 24px rgba(16,185,129,0.75), -2px -2px 8px rgba(255,255,255,0.5), 0 0 36px rgba(16,185,129,0.35); }
        }

        .card-title { text-align: center; font-size: 24px; font-weight: 800; color: var(--neu-text); letter-spacing: -0.03em; margin-bottom: 6px; }
        .card-sub   { text-align: center; font-size: 13px; color: var(--neu-text-sub); margin-bottom: 24px; }

        /* Countdown — neumorphic inset panel */
        .countdown-shell {
            border-radius: 16px; padding: 14px 20px;
            box-shadow: var(--neu-inset);
            text-align: center; margin-bottom: 20px;
        }
        .countdown-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.09em; color: var(--neu-text-muted); margin-bottom: 6px; }
        .countdown-timer { font-size: 30px; font-weight: 800; letter-spacing: 4px; color: #b45309; font-variant-numeric: tabular-nums; }
        .countdown-timer.danger { color: #dc2626; animation: blink 0.8s infinite; }
        @keyframes blink { 0%,100% { opacity:1; } 50% { opacity:0.4; } }
        .expired-msg { display: none; color: #c53030; font-size: 13px; font-weight: 600; margin-top: 6px; }
        .expired-msg a { color: #c53030; text-decoration: underline; }

        /* Time badge */
        .time-badge {
            display: flex; align-items: center; gap: 8px;
            border-radius: 12px; padding: 10px 14px; margin-bottom: 18px;
            box-shadow: var(--neu-inset);
            font-size: 12px; font-weight: 600; color: var(--neu-text-sub);
        }
        .time-badge i { color: var(--neu-success); }

        /* Alerts */
        .neu-alert {
            display: flex; align-items: center; gap: 10px;
            padding: 13px 16px; border-radius: 14px;
            font-size: 13px; font-weight: 500; margin-bottom: 18px;
            box-shadow: var(--neu-inset);
        }
        .neu-alert.error { color: #c53030; }

        /* Labels */
        .field-label { display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.09em; color: var(--neu-text-sub); margin-bottom: 10px; padding-left: 2px; }

        /* Inputs */
        .field-group { margin-bottom: 20px; position: relative; }
        .input-shell {
            position: relative; border-radius: 16px;
            background: var(--neu-bg); box-shadow: var(--neu-inset);
            transition: box-shadow 0.3s ease;
        }
        .input-shell:focus-within {
            box-shadow: inset 5px 5px 14px var(--neu-shadow-dark),
                        inset -5px -5px 14px var(--neu-shadow-light),
                        0 0 0 3px var(--neu-accent-glow);
        }
        .input-shell .i-icon { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--neu-text-muted); font-size: 14px; pointer-events: none; transition: color 0.3s; }
        .input-shell:focus-within .i-icon { color: var(--neu-success); }
        .input-shell input {
            width: 100%; height: 54px; background: transparent;
            border: none; outline: none; padding: 0 50px 0 48px;
            font-size: 14.5px; font-family: 'Inter', sans-serif;
            color: var(--neu-text); border-radius: 16px;
        }
        .input-shell input::placeholder { color: var(--neu-text-muted); }
        .eye-toggle { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--neu-text-muted); font-size: 14px; padding: 4px; transition: color 0.3s; }
        .eye-toggle:hover { color: var(--neu-success); }

        /* Strength bar */
        .strength-track { height: 5px; border-radius: 8px; background: var(--neu-bg); box-shadow: var(--neu-inset); margin-top: 10px; overflow: hidden; }
        .strength-fill  { height: 100%; border-radius: 8px; width: 0; transition: width 0.3s, background 0.3s; }
        .strength-hint  { font-size: 11px; color: var(--neu-text-muted); margin-top: 5px; padding-left: 2px; }

        /* Submit button — green for password reset */
        .btn-neu {
            width: 100%; height: 56px; margin-top: 8px;
            border: none; border-radius: 16px; cursor: pointer;
            background: linear-gradient(145deg, #34d399, #059669);
            color: white; font-size: 15px; font-weight: 700;
            font-family: 'Inter', sans-serif; letter-spacing: 0.02em;
            display: flex; align-items: center; justify-content: center; gap: 10px;
            position: relative; overflow: hidden;
            box-shadow: 6px 6px 20px rgba(16,185,129,0.45),
                        -3px -3px 10px rgba(255,255,255,0.60),
                        inset 0 1px 0 rgba(255,255,255,0.25);
            transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .btn-neu:hover {
            transform: translateY(-4px) scale(1.01);
            box-shadow: 8px 14px 30px rgba(16,185,129,0.5),
                        -3px -3px 10px rgba(255,255,255,0.60),
                        inset 0 1px 0 rgba(255,255,255,0.25);
        }
        .btn-neu:active { transform: translateY(2px) scale(0.98); box-shadow: inset 4px 4px 12px rgba(0,0,0,0.28), inset -2px -2px 8px rgba(255,255,255,0.15); }
        .btn-neu:disabled { opacity: 0.45; cursor: not-allowed; transform: none; }

        /* Back link */
        .back-row { text-align: center; margin-top: 22px; }
        .back-row a { font-size: 13px; font-weight: 600; color: var(--neu-accent); text-decoration: none; display: inline-flex; align-items: center; gap: 6px; opacity: 0.85; transition: opacity 0.2s; }
        .back-row a:hover { opacity: 1; }

        /* Footer */
        .card-footer { margin-top: 24px; text-align: center; }
        .card-footer-divider { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; }
        .card-footer-divider::before, .card-footer-divider::after { content: ''; flex: 1; height: 1px; background: linear-gradient(to right, transparent, rgba(99,102,241,0.25), transparent); }
        .card-footer-divider span { font-size: 11px; color: var(--neu-text-muted); text-transform: uppercase; letter-spacing: 0.07em; }
        .footer-brand { font-size: 12px; color: var(--neu-text-muted); font-weight: 500; }
        .footer-brand span { color: var(--neu-accent); font-weight: 700; }

        @media (max-width: 480px) { .login-card { padding: 36px 24px 32px; } .orb { display: none; } }
    </style>
</head>
<body>

<div class="blob blob-1"></div>
<div class="blob blob-2"></div>
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>
<div class="orb orb-4"></div>

<div class="login-card">

    <div class="logo-ring">
        <div class="logo-core"><i class="fas fa-lock-open"></i></div>
    </div>

    <h1 class="card-title">Set New Password</h1>
    <p class="card-sub">Choose a strong password with at least 8 characters.</p>

    <!-- Verified time badge -->
    <div class="time-badge">
        <i class="fas fa-satellite-dish"></i>
        Verified: <?= htmlspecialchars($apiTimeDisplay ?? 'N/A') ?>
    </div>

    <!-- Countdown timer -->
    <div class="countdown-shell" id="countdownWrap">
        <div class="countdown-label">⏳ Link expires in</div>
        <div class="countdown-timer" id="countdownTimer">--:--</div>
        <div class="expired-msg" id="expiredMsg">
            ⛔ This link has expired —
            <a href="<?= BASE_URL ?>/forgot-password">request a new one</a>
        </div>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
    <div class="neu-alert error">
        <i class="fas fa-exclamation-circle"></i>
        <?= htmlspecialchars($_SESSION['error']) ?>
    </div>
    <?php unset($_SESSION['error']); endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/reset-password/<?= htmlspecialchars($token) ?>" id="resetForm">
        <?= csrf_field() ?>        <div class="field-group">
            <label class="field-label" for="password"><i class="fas fa-lock"></i> &nbsp;New Password</label>
            <div class="input-shell">
                <i class="fas fa-key i-icon"></i>
                <input type="password" id="password" name="password"
                       placeholder="Minimum 8 characters" required minlength="8"
                       oninput="checkStrength(this.value)">
                <button type="button" class="eye-toggle" onclick="togglePw('password', this)">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            <div class="strength-track"><div class="strength-fill" id="strengthBar"></div></div>
            <div class="strength-hint" id="strengthHint">Enter a password to see strength</div>
        </div>

        <div class="field-group">
            <label class="field-label" for="password_confirm"><i class="fas fa-check-double"></i> &nbsp;Confirm Password</label>
            <div class="input-shell">
                <i class="fas fa-shield-alt i-icon"></i>
                <input type="password" id="password_confirm" name="password_confirm"
                       placeholder="Re-enter your password" required minlength="8">
                <button type="button" class="eye-toggle" onclick="togglePw('password_confirm', this)">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <button type="submit" id="submitBtn" class="btn-neu">
            <i class="fas fa-shield-alt"></i> Reset Password
        </button>
    </form>

    <div class="back-row">
        <a href="<?= BASE_URL ?>/login"><i class="fas fa-arrow-left"></i> Back to Login</a>
    </div>

    <div class="card-footer">
        <div class="card-footer-divider"><span>Secure Reset</span></div>
        <p class="footer-brand">Secured by <span>Clinic Report</span> &copy; <?= date('Y') ?></p>
    </div>

</div>

<script>
// ── Countdown ──────────────────────────────────────────────
const FORGOT_URL = '<?= addslashes(BASE_URL) ?>/forgot-password';
let remaining = <?= (int)($remainingSeconds ?? 0) ?>;

const timerEl  = document.getElementById('countdownTimer');
const expMsg   = document.getElementById('expiredMsg');
const submitBtn = document.getElementById('submitBtn');
const form     = document.getElementById('resetForm');
const wrap     = document.getElementById('countdownWrap');

function pad(n) { return String(n).padStart(2, '0'); }
function formatTime(s) { return pad(Math.floor(s/60)) + ':' + pad(s%60); }

function onExpired() {
    timerEl.style.display = 'none';
    expMsg.style.display  = 'block';
    submitBtn.disabled    = true;
    form.querySelectorAll('input').forEach(i => i.disabled = true);
    setTimeout(() => { window.location.href = FORGOT_URL; }, 4000);
}

function tick() {
    if (remaining <= 0) { onExpired(); return; }
    timerEl.textContent = formatTime(remaining);
    if (remaining <= 60) timerEl.classList.add('danger');
    remaining--;
    setTimeout(tick, 1000);
}
tick();

// ── Password toggle ────────────────────────────────────────
function togglePw(id, btn) {
    const inp  = document.getElementById(id);
    const icon = btn.querySelector('i');
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        inp.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

// ── Password strength ──────────────────────────────────────
function checkStrength(val) {
    const bar  = document.getElementById('strengthBar');
    const hint = document.getElementById('strengthHint');
    let score  = 0;
    if (val.length >= 8)          score++;
    if (val.length >= 12)         score++;
    if (/[A-Z]/.test(val))        score++;
    if (/[0-9]/.test(val))        score++;
    if (/[^a-zA-Z0-9]/.test(val)) score++;
    const levels = [
        {w:'12%',  bg:'#ef4444', label:'Very weak'},
        {w:'30%',  bg:'#f97316', label:'Weak'},
        {w:'55%',  bg:'#eab308', label:'Fair'},
        {w:'78%',  bg:'#22c55e', label:'Good'},
        {w:'100%', bg:'#16a34a', label:'Strong 💪'},
    ];
    const lv = levels[Math.max(0, score - 1)] || levels[0];
    bar.style.width      = val.length ? lv.w  : '0';
    bar.style.background = val.length ? lv.bg : 'transparent';
    hint.textContent     = val.length ? lv.label : 'Enter a password to see strength';
}
</script>
</body>
</html>
