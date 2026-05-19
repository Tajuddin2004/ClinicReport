<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['user'])) { header('Location: ' . BASE_URL . '/login'); exit; }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Patient Details</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f5f7fa; }
        .container { max-width: 1200px; margin: 0 auto; padding: 32px; }
        .back-link { display: inline-flex; align-items: center; gap: 8px; color: #666; text-decoration: none; margin-bottom: 24px; }
        .patient-header { background: white; border-radius: 12px; padding: 32px; margin-bottom: 24px; }
        .patient-info h1 { font-size: 28px; margin-bottom: 8px; }
        .patient-id { color: #6e40c9; font-weight: 600; }
        .details-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-top: 24px; }
        .detail-item { display: flex; flex-direction: column; }
        .detail-label { font-size: 13px; color: #666; margin-bottom: 4px; }
        .detail-value { font-weight: 600; }
        .btn { padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; }
    </style>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/theme.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/sidebar.css">
    <script src="<?= BASE_URL ?>/public/js/theme.js"></script>
</head>
<body>
    <?php require_once BASE_PATH . '/resources/views/layouts/sidebar.php'; ?>
    <div class="main-wrapper">
    <div class="container">
        <a href="<?= BASE_URL ?>/patients" class="back-link"><i class="fas fa-arrow-left"></i> Back to Patients</a>
        <div class="patient-header">
            <div class="patient-info">
                <h1><?= htmlspecialchars($patient['name']) ?></h1>
                <div class="patient-id"><i class="fas fa-id-card"></i> <?= htmlspecialchars($patient['patient_id']) ?></div>
            </div>
            <div style="margin-top: 16px;">
                <a href="<?= BASE_URL ?>/patients/<?= $patient['id'] ?>/edit" class="btn" style="background: #f5f5f5; color: #666;">
                    <i class="fas fa-edit"></i> Edit Patient
                </a>
            </div>
            <div class="details-grid">
                <div class="detail-item">
                    <div class="detail-label">Care Of (C/O)</div>
                    <div class="detail-value"><?= htmlspecialchars($patient['care_of'] ?: '-') ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Age</div>
                    <div class="detail-value"><?= htmlspecialchars($patient['age']) ?> years</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Gender</div>
                    <div class="detail-value"><?= htmlspecialchars($patient['gender']) ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Mobile</div>
                    <div class="detail-value"><?= htmlspecialchars($patient['mobile']) ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Email</div>
                    <div class="detail-value"><?= htmlspecialchars($patient['email'] ?: '-') ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Registered On</div>
                    <div class="detail-value"><?= date('M d, Y', strtotime($patient['created_at'])) ?></div>
                </div>
                <div class="detail-item" style="grid-column: 1 / -1;">
                    <div class="detail-label">Address</div>
                    <div class="detail-value"><?= htmlspecialchars($patient['address'] ?: '-') ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Session Timeout Script -->
    <?php includeSessionTimeout(); ?>
    </div> <!-- /.main-wrapper -->
</body>
</html>