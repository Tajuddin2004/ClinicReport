<?php if (!isset($_SESSION)) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Expense - Clinic Report System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/theme.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/sidebar.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/pages.css">
    <script src="<?= BASE_URL ?>/public/js/theme.js"></script>
    <style>
        .panel { max-width: 700px; }
        .panel h1 { font-size: 22px; font-weight: 800; color: var(--text-primary); display: flex; align-items: center; gap: 10px; margin-bottom: 24px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 20px; }
        .required { color: #ef4444; }
        .form-actions { display: flex; gap: 12px; margin-top: 8px; }
        @media(max-width:768px){ .form-row{grid-template-columns:1fr;} }
    </style>
</head>
<body>
<?php require_once BASE_PATH . '/resources/views/layouts/sidebar.php'; ?>
<div class="main-wrapper">

    <div style="margin-bottom:16px;">
        <a href="<?= BASE_URL ?>/expenses" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Expenses
        </a>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error" style="max-width:700px;"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_SESSION['error']) ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="panel">
        <h1><i class="fas fa-receipt" style="color:#f97316;"></i> Add New Expense</h1>

        <form method="POST" action="<?= BASE_URL ?>/expenses/store">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group">
                    <label>Expense Name <span class="required">*</span></label>
                    <input type="text" name="expense_name"
                           placeholder="e.g. Lab Supplies, Electricity Bill"
                           value="<?= htmlspecialchars($_POST['expense_name'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="category">
                        <option value="">-- Select Category --</option>
                        <?php foreach (['Rent','Supplies','Utilities','Salaries','Equipment','Other'] as $c): ?>
                        <option value="<?= $c ?>" <?= (($_POST['category'] ?? '') === $c) ? 'selected' : '' ?>><?= $c ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Amount (₹) <span class="required">*</span></label>
                    <input type="number" name="amount" step="0.01" min="0.01"
                           placeholder="0.00"
                           value="<?= htmlspecialchars($_POST['amount'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Date <span class="required">*</span></label>
                    <input type="date" name="expense_date"
                           value="<?= htmlspecialchars($_POST['expense_date'] ?? date('Y-m-d')) ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label>Notes</label>
                <textarea name="notes" rows="3" placeholder="Optional notes..."><?= htmlspecialchars($_POST['notes'] ?? '') ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Expense</button>
                <a href="<?= BASE_URL ?>/expenses" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
            </div>
        </form>
    </div>

</div>
<?php includeSessionTimeout(); ?>
</body>
</html>
