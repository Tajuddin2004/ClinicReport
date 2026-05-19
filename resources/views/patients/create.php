<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['user'])) { header('Location: ' . BASE_URL . '/login'); exit; }
$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Patient - Clinic Report System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/theme.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/sidebar.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/pages.css">
    <script src="<?= BASE_URL ?>/public/js/theme.js"></script>
    <style>
        .panel { max-width: 860px; }
        .panel h1 { font-size: 22px; font-weight: 800; color: var(--text-primary); display: flex; align-items: center; gap: 10px; margin-bottom: 6px; }
        .panel .subtitle { font-size: 13px; color: var(--text-muted); margin-bottom: 28px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { display: flex; flex-direction: column; }
        .form-group.full { grid-column: 1 / -1; }
        /* Radio group dark mode */
        .radio-group { display: flex; gap: 20px; flex-wrap: wrap; }
        .radio-group label {
            display: flex; align-items: center; gap: 8px;
            padding: 10px 18px; border-radius: 10px;
            border: 1.5px solid var(--border);
            background: var(--glass-bg); cursor: pointer;
            font-size: 14px; font-weight: 500; color: var(--text-secondary);
            transition: var(--transition);
        }
        .radio-group label:hover { border-color: var(--brand); color: var(--brand); background: var(--brand-light); }
        .radio-group input[type=radio] { accent-color: var(--brand); width: 16px; height: 16px; }
        .form-actions { display: flex; gap: 12px; justify-content: flex-end; margin-top: 28px; padding-top: 20px; border-top: 1px solid var(--border-light); }
        @media(max-width:768px){ .form-grid{grid-template-columns:1fr;} }
    </style>
</head>
<body>
<?php require_once BASE_PATH . '/resources/views/layouts/sidebar.php'; ?>
<div class="main-wrapper">

    <div class="page-header" style="flex-direction:column;align-items:flex-start;gap:0;">
        <a href="<?= BASE_URL ?>/patients" class="btn btn-sm btn-secondary" style="margin-bottom:16px;">
            <i class="fas fa-arrow-left"></i> Back to Patients
        </a>
    </div>

    <div class="panel">
        <h1><i class="fas fa-user-plus" style="color:var(--brand);"></i> Register New Patient</h1>
        <div class="subtitle">Patient ID will be auto-generated: PAT-<?= date('Ymd') ?>-XXX</div>

        <?php if (!empty($_SESSION['errors'])): ?>
        <div class="alert alert-error" style="margin-bottom:20px;">
            <i class="fas fa-exclamation-circle"></i>
            <div><?php foreach ($_SESSION['errors'] as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; unset($_SESSION['errors']); ?></div>
        </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/patients/store">
            <?= csrf_field() ?>
            <div class="form-grid">
                <div class="form-group full">
                    <label>Patient Name <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="name" required placeholder="Full name" value="<?= htmlspecialchars($old['name'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Care Of (C/O)</label>
                    <input type="text" name="care_of" placeholder="Guardian / Father name" value="<?= htmlspecialchars($old['care_of'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Age <span style="color:#ef4444;">*</span></label>
                    <input type="number" name="age" required min="0" max="150" placeholder="e.g. 25" value="<?= htmlspecialchars($old['age'] ?? '') ?>">
                </div>
                <div class="form-group full">
                    <label>Gender <span style="color:#ef4444;">*</span></label>
                    <div class="radio-group">
                        <label><input type="radio" name="gender" value="Male" required> Male</label>
                        <label><input type="radio" name="gender" value="Female"> Female</label>
                        <label><input type="radio" name="gender" value="Other"> Other</label>
                    </div>
                </div>
                <div class="form-group">
                    <label>Mobile <span style="color:#ef4444;">*</span></label>
                    <input type="tel" name="mobile" required placeholder="10-digit mobile" value="<?= htmlspecialchars($old['mobile'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="patient@email.com" value="<?= htmlspecialchars($old['email'] ?? '') ?>">
                </div>
                <div class="form-group full">
                    <label>Address</label>
                    <textarea name="address" rows="3" placeholder="Full address..."><?= htmlspecialchars($old['address'] ?? '') ?></textarea>
                </div>
            </div>
            <div class="form-actions">
                <a href="<?= BASE_URL ?>/patients" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-user-plus"></i> Register Patient</button>
            </div>
        </form>
    </div>

</div>
<?php includeSessionTimeout(); ?>
</body>
</html>