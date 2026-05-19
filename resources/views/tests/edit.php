<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['user'])) { header('Location: ' . BASE_URL . '/login'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Test Template - Clinic Report System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/theme.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/sidebar.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/pages.css">
    <script src="<?= BASE_URL ?>/public/js/theme.js"></script>
    <style>
        /* main-wrapper layout handled by sidebar.css + pages.css */
        .panel {
            max-width: 900px; margin: 0 auto;
            background: var(--card-bg); backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px); border: 1px solid var(--card-border);
            border-radius: 16px; padding: 32px; box-shadow: var(--glass-shadow);
        }
        .panel h1 { font-size: 24px; font-weight: 800; color: var(--text-primary); margin-bottom: 24px; display: flex; align-items: center; gap: 10px; }
        .panel h1 i { color: var(--brand); }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 12px; font-weight: 700; color: var(--text-secondary); text-transform: uppercase; letter-spacing: .05em; margin-bottom: 8px; }
        input[type="text"], input[type="number"] {
            width: 100%; padding: 11px 14px; border: 1.5px solid var(--input-border);
            border-radius: 10px; font-size: 14px; font-family: inherit;
            background: var(--input-bg); color: var(--text-primary); transition: all .2s;
        }
        input:focus { outline: none; border-color: var(--brand); box-shadow: 0 0 0 3px rgba(99,102,241,.15); background: var(--glass-bg-heavy); }
        .section-title {
            font-size: 15px; font-weight: 700; color: var(--text-primary);
            margin: 28px 0 14px; padding-bottom: 10px; border-bottom: 1px solid var(--border-light);
            display: flex; align-items: center; gap: 8px;
        }
        .parameters-container {
            background: var(--glass-bg); border: 1px solid var(--border-light);
            padding: 16px; border-radius: 12px; margin-bottom: 16px;
            backdrop-filter: blur(8px);
        }
        .parameter-row { display: grid; grid-template-columns: 2fr 2fr 1fr 40px; gap: 12px; margin-bottom: 12px; align-items: end; }
        .btn {
            padding: 10px 20px; border-radius: 10px; text-decoration: none;
            font-weight: 600; display: inline-flex; align-items: center; gap: 8px;
            border: none; cursor: pointer; font-size: 14px; transition: all .2s;
        }
        .btn-primary { background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(99,102,241,.35); color: white; }
        .btn-secondary { background: var(--glass-bg); color: var(--text-secondary); border: 1px solid var(--border); }
        .btn-secondary:hover { background: var(--card-hover-bg); color: var(--text-primary); }
        .btn-success { background: linear-gradient(135deg, #10b981, #059669); color: white; }
        .btn-success:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(16,185,129,.35); color: white; }
        .btn-danger  { background: linear-gradient(135deg, #ef4444, #dc2626); color: white; }
        .btn-danger:hover  { transform: translateY(-1px); color: white; }
        .btn-sm { padding: 8px 12px; font-size: 12px; border-radius: 8px; }
        .actions { display: flex; gap: 12px; margin-top: 28px; }
        .alert { padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 13px; font-weight: 500; display:flex; align-items:center; gap:8px; }
        .alert-error { background: rgba(239,68,68,.1); border: 1px solid rgba(239,68,68,.3); color: #dc2626; }
        [data-theme="dark"] .alert-error { color: #f87171; }
    </style>
</head>
<body>
<?php require_once BASE_PATH . '/resources/views/layouts/sidebar.php'; ?>
<div class="main-wrapper">
<div class="panel">
    <h1><i class="fas fa-edit"></i> Edit Test Template</h1>

    <?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_SESSION['error']) ?></div>
    <?php unset($_SESSION['error']); endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/test-templates/<?= (int)$testTemplate['id'] ?>/update" id="testForm">
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="test_name">Test Name *</label>
            <input type="text" id="test_name" name="test_name" required
                   value="<?= htmlspecialchars($testTemplate['test_name']) ?>"
                   placeholder="e.g., Complete Blood Count (CBC)">
        </div>
        <div class="form-group">
            <label for="price">Price (₹) *</label>
            <input type="number" id="price" name="price" step="0.01" min="0" required
                   value="<?= htmlspecialchars($testTemplate['price']) ?>"
                   placeholder="e.g., 500.00">
        </div>

        <div class="section-title"><i class="fas fa-list"></i> Test Parameters</div>

        <div class="parameters-container" id="parametersContainer">
            <?php foreach ($parameters as $index => $param): ?>
            <div class="parameter-row" id="param-<?= $index ?>">
                <div class="form-group" style="margin-bottom:0;">
                    <label>Parameter Name *</label>
                    <input type="text" name="parameters[<?= $index ?>][name]" required
                           value="<?= htmlspecialchars($param['parameter_name']) ?>" placeholder="e.g., Hemoglobin">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>Normal Range</label>
                    <input type="text" name="parameters[<?= $index ?>][normal_range]"
                           value="<?= htmlspecialchars($param['normal_range'] ?? '') ?>" placeholder="e.g., 12-16">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>Unit</label>
                    <input type="text" name="parameters[<?= $index ?>][unit]"
                           value="<?= htmlspecialchars($param['unit'] ?? '') ?>" placeholder="e.g., g/dL">
                </div>
                <button type="button" class="btn btn-danger btn-sm" onclick="removeParameter(<?= $index ?>)" title="Remove">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            <?php endforeach; ?>
        </div>

        <button type="button" class="btn btn-success btn-sm" onclick="addParameter()">
            <i class="fas fa-plus"></i> Add Parameter
        </button>

        <div class="actions">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Test Template</button>
            <a href="<?= BASE_URL ?>/test-templates" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
        </div>
    </form>
</div>
</div>

<script>
let parameterIndex = <?= count($parameters) ?>;
function addParameter() {
    const container = document.getElementById('parametersContainer');
    const row = document.createElement('div');
    row.className = 'parameter-row';
    row.id = `param-${parameterIndex}`;
    row.innerHTML = `
        <div class="form-group" style="margin-bottom:0;">
            <label>Parameter Name *</label>
            <input type="text" name="parameters[${parameterIndex}][name]" required placeholder="e.g., Hemoglobin">
        </div>
        <div class="form-group" style="margin-bottom:0;">
            <label>Normal Range</label>
            <input type="text" name="parameters[${parameterIndex}][normal_range]" placeholder="e.g., 12-16">
        </div>
        <div class="form-group" style="margin-bottom:0;">
            <label>Unit</label>
            <input type="text" name="parameters[${parameterIndex}][unit]" placeholder="e.g., g/dL">
        </div>
        <button type="button" class="btn btn-danger btn-sm" onclick="removeParameter(${parameterIndex})" title="Remove">
            <i class="fas fa-trash"></i>
        </button>`;
    container.appendChild(row);
    parameterIndex++;
}
function removeParameter(index) {
    const row = document.getElementById(`param-${index}`);
    if (row) row.remove();
}
</script>
<?php includeSessionTimeout(); ?>
</body>
</html>
