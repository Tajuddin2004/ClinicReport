<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['user'])) { header('Location: ' . BASE_URL . '/login'); exit; }

// Check if patient data exists
if (!isset($patient) || empty($patient)) {
    $_SESSION['error'] = 'Patient data not found';
    header('Location: ' . BASE_URL . '/patients');
    exit;
}

$old = $_SESSION['old'] ?? $patient;
unset($_SESSION['old']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Patient</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f8f9fa; }
        .container { max-width: 900px; margin: 0 auto; padding: 32px; }
        .back-link { display: inline-flex; align-items: center; gap: 8px; color: #6366f1; text-decoration: none; margin-bottom: 24px; font-weight: 500; }
        .form-card { background: white; border-radius: 12px; padding: 32px; }
        .form-card h1 { font-size: 24px; font-weight: 700; margin-bottom: 8px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 24px; }
        .form-group { display: flex; flex-direction: column; }
        .form-group.full-width { grid-column: 1 / -1; }
        .form-label { font-weight: 600; margin-bottom: 8px; font-size: 14px; }
        .form-input, .form-textarea { padding: 12px; border: 1px solid #e5e7eb; border-radius: 8px; font-family: 'Inter', sans-serif; font-size: 14px; }
        .form-textarea { min-height: 100px; resize: vertical; }
        .btn { padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; display: inline-flex; align-items: center; gap: 8px; }
        .btn-primary { background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; }
        .form-actions { display: flex; gap: 16px; justify-content: flex-end; margin-top: 24px; }
    </style>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/theme.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/sidebar.css">
    <script src="<?= BASE_URL ?>/public/js/theme.js"></script>
</head>
<body>
    <?php require_once BASE_PATH . '/resources/views/layouts/sidebar.php'; ?>
    <div class="main-wrapper">
    <div class="container">
        <a href="<?= BASE_URL ?>/patients/<?= $patient['id'] ?>" class="back-link"><i class="fas fa-arrow-left"></i> Back to Patient Details</a>
        <div class="form-card">
            <h1>Edit Patient Information</h1>
            <p style="margin: 16px 0; color: #6e40c9; font-weight: 600;">Patient ID: <?= htmlspecialchars($patient['patient_id']) ?></p>
            <form method="POST" action="<?= BASE_URL ?>/patients/<?= $patient['id'] ?>/update">
                <?= csrf_field() ?>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label class="form-label">Patient Name *</label>
                        <input type="text" name="name" class="form-input" required value="<?= htmlspecialchars($old['name'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Care Of (C/O)</label>
                        <input type="text" name="care_of" class="form-input" value="<?= htmlspecialchars($old['care_of'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Age *</label>
                        <input type="number" name="age" class="form-input" required value="<?= htmlspecialchars($old['age'] ?? '') ?>">
                    </div>
                    <div class="form-group full-width">
                        <label class="form-label">Gender *</label>
                        <div style="display: flex; gap: 16px;">
                            <label><input type="radio" name="gender" value="Male" <?= ($old['gender'] ?? '') === 'Male' ? 'checked' : '' ?> required> Male</label>
                            <label><input type="radio" name="gender" value="Female" <?= ($old['gender'] ?? '') === 'Female' ? 'checked' : '' ?>> Female</label>
                            <label><input type="radio" name="gender" value="Other" <?= ($old['gender'] ?? '') === 'Other' ? 'checked' : '' ?>> Other</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mobile *</label>
                        <input type="tel" name="mobile" class="form-input" required value="<?= htmlspecialchars($old['mobile'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-input" value="<?= htmlspecialchars($old['email'] ?? '') ?>">
                    </div>
                    <div class="form-group full-width">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-textarea"><?= htmlspecialchars($old['address'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="form-actions">
                    <a href="<?= BASE_URL ?>/patients/<?= $patient['id'] ?>" class="btn" style="background: #f5f5f5; color: #666; text-decoration: none;">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Patient</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Session Timeout Script -->
    <?php includeSessionTimeout(); ?>
    </div> <!-- /.main-wrapper -->
</body>
</html>