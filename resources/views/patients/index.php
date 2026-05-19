<?php if (!isset($_SESSION)) session_start(); ?>
<?php if (!isset($_SESSION['user'])) { header('Location: ' . BASE_URL . '/login'); exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patients - Clinic Report System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/theme.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/sidebar.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/pages.css">
    <script src="<?= BASE_URL ?>/public/js/theme.js"></script>
    <style>
        .summary-row { grid-template-columns: repeat(3, 1fr); }
        .patients-table { overflow-x: auto; }
        .patient-id { font-family: monospace; font-size: 12px; color: var(--text-muted); background: var(--glass-bg); padding: 2px 8px; border-radius: 6px; border: 1px solid var(--border-light); }
        a.view-link { color: var(--brand); font-weight: 600; text-decoration: none; font-size: 13px; }
        a.view-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
<?php require_once BASE_PATH . '/resources/views/layouts/sidebar.php'; ?>
<div class="main-wrapper">

    <div class="page-header">
        <div>
            <h1><i class="fas fa-users" style="color:var(--brand);"></i> Patients</h1>
            <p>Manage and view all registered patients</p>
        </div>
        <a href="<?= BASE_URL ?>/patients/create" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Register New Patient
        </a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($_SESSION['success']) ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_SESSION['error']) ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (empty($patients)): ?>
    <div class="table-card" style="padding:0;">
        <div class="empty-state">
            <i class="fas fa-users"></i>
            <h3>No Patients Found</h3>
            <p>Start by registering your first patient</p>
            <a href="<?= BASE_URL ?>/patients/create" class="btn btn-primary" style="margin-top:20px;">
                <i class="fas fa-user-plus"></i> Register First Patient
            </a>
        </div>
    </div>
    <?php else: ?>
    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Patient ID</th>
                    <th>Name</th>
                    <th>Age / Gender</th>
                    <th>Mobile</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($patients as $patient): ?>
                <tr>
                    <td><span class="patient-id"><?= htmlspecialchars($patient['patient_id']) ?></span></td>
                    <td><strong><?= htmlspecialchars($patient['name']) ?></strong></td>
                    <td style="color:var(--text-muted);"><?= htmlspecialchars($patient['age']) ?><?= !empty($patient['gender']) ? ' / '.ucfirst($patient['gender']) : '' ?></td>
                    <td><?= htmlspecialchars($patient['mobile']) ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>/patients/<?= $patient['id'] ?>" class="btn btn-sm btn-secondary">
                            <i class="fas fa-eye"></i> View
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
<?php includeSessionTimeout(); ?>
</body>
</html>