<?php if (!isset($_SESSION)) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User - Clinic Report System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/theme.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/sidebar.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/pages.css">
    <script src="<?= BASE_URL ?>/public/js/theme.js"></script>
    <style>
        .panel { max-width: 680px; }
        .panel h1 { font-size: 22px; font-weight: 800; color: var(--text-primary); display: flex; align-items: center; gap: 10px; margin-bottom: 28px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 20px; }
        .required { color: #ef4444; }
        .pw-hint { font-size: 12px; color: var(--text-muted); margin-top: 6px; }
        .pw-wrap { position: relative; }
        .pw-wrap input { padding-right: 44px; }
        .toggle-pw { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--text-muted); font-size: 15px; padding: 0; }
        .toggle-pw:hover { color: var(--brand); }

        /* Role cards — dark mode aware */
        .role-grid { display: grid; grid-template-columns: repeat(2,1fr); gap: 12px; }
        .role-card {
            border: 2px solid var(--border);
            border-radius: 12px; padding: 16px; cursor: pointer;
            transition: var(--transition); display: flex; align-items: center; gap: 12px;
            background: var(--glass-bg);
        }
        .role-card:hover { border-color: var(--brand); background: var(--brand-light); }
        .role-card.selected { border-color: var(--brand); background: var(--brand-light); }
        .role-card input[type=radio] { display: none; }
        .role-icon { width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
        .ri-admin        { background: rgba(139,92,246,.15); color: #8b5cf6; }
        .ri-doctor       { background: rgba(59,130,246,.15);  color: #3b82f6; }
        .ri-receptionist { background: rgba(16,185,129,.15);  color: #10b981; }
        .ri-technician   { background: rgba(249,115,22,.15);  color: #f97316; }
        .role-name { font-weight: 700; font-size: 14px; color: var(--text-primary); }
        .role-desc { font-size: 12px; color: var(--text-muted); margin-top: 2px; }

        .form-actions { display: flex; gap: 12px; margin-top: 8px; }
        @media(max-width:768px){ .form-row{grid-template-columns:1fr;} .role-grid{grid-template-columns:1fr;} }
    </style>
</head>
<body>
<?php require_once BASE_PATH . '/resources/views/layouts/sidebar.php'; ?>
<div class="main-wrapper">

    <div style="margin-bottom:16px;">
        <a href="<?= BASE_URL ?>/users" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Users
        </a>
    </div>

    <?php if (!empty($_SESSION['errors'])): ?>
    <div class="alert alert-error" style="max-width:680px;">
        <i class="fas fa-exclamation-circle"></i>
        <div>
            <?php foreach ($_SESSION['errors'] as $e): ?>
            <div><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php unset($_SESSION['errors']); ?>
    <?php endif; ?>

    <div class="panel">
        <h1><i class="fas fa-user-plus" style="color:var(--brand);"></i> Create New User</h1>

        <form method="POST" action="<?= BASE_URL ?>/users/store">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group">
                    <label>Full Name <span class="required">*</span></label>
                    <input type="text" name="name" placeholder="e.g. Dr. Ramesh Kumar"
                           value="<?= htmlspecialchars($_SESSION['old']['name'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Email Address <span class="required">*</span></label>
                    <input type="email" name="email" placeholder="user@clinic.com"
                           value="<?= htmlspecialchars($_SESSION['old']['email'] ?? '') ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label>Password <span class="required">*</span></label>
                <div class="pw-wrap">
                    <input type="password" name="password" id="pwField"
                           placeholder="Minimum 6 characters" required>
                    <button type="button" class="toggle-pw" onclick="togglePw()">
                        <i class="fas fa-eye" id="pwIcon"></i>
                    </button>
                </div>
                <div class="pw-hint"><i class="fas fa-info-circle"></i> At least 6 characters. Use a strong password.</div>
            </div>

            <div class="form-group">
                <label>Role <span class="required">*</span></label>
                <div class="role-grid">
                    <?php
                    $roles = [
                        'admin'        => ['icon' => 'fas fa-shield-alt',    'class' => 'ri-admin',        'desc' => 'Full system access'],
                        'doctor'       => ['icon' => 'fas fa-user-md',       'class' => 'ri-doctor',       'desc' => 'View & approve reports'],
                        'receptionist' => ['icon' => 'fas fa-concierge-bell','class' => 'ri-receptionist', 'desc' => 'Register patients & reports'],
                        'technician'   => ['icon' => 'fas fa-flask',         'class' => 'ri-technician',   'desc' => 'Enter test results'],
                    ];
                    $oldRole = $_SESSION['old']['role'] ?? '';
                    foreach ($roles as $val => $info):
                    ?>
                    <label class="role-card <?= ($oldRole === $val) ? 'selected' : '' ?>"
                           onclick="selectRole(this,'<?= $val ?>')">
                        <input type="radio" name="role" value="<?= $val ?>" <?= ($oldRole === $val) ? 'checked' : '' ?>>
                        <div class="role-icon <?= $info['class'] ?>"><i class="<?= $info['icon'] ?>"></i></div>
                        <div>
                            <div class="role-name"><?= ucfirst($val) ?></div>
                            <div class="role-desc"><?= $info['desc'] ?></div>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Create User</button>
                <a href="<?= BASE_URL ?>/users" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
            </div>
        </form>
    </div>

</div>
<script>
    <?php unset($_SESSION['old']); ?>
    function togglePw() {
        const f = document.getElementById('pwField');
        const i = document.getElementById('pwIcon');
        if (f.type === 'password') { f.type = 'text'; i.classList.replace('fa-eye','fa-eye-slash'); }
        else { f.type = 'password'; i.classList.replace('fa-eye-slash','fa-eye'); }
    }
    function selectRole(el, val) {
        document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
        el.classList.add('selected');
        el.querySelector('input[type=radio]').checked = true;
    }
</script>
<?php includeSessionTimeout(); ?>
</body>
</html>
