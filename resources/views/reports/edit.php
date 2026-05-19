<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['user'])) { header('Location: ' . BASE_URL . '/login'); exit; }
$old = $_SESSION['old'] ?? $report;
unset($_SESSION['old']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Report - Clinic Report System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/theme.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/sidebar.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/pages.css">
    <script src="<?= BASE_URL ?>/public/js/theme.js"></script>
    <style>
        .panel { max-width: 900px; }

        /* Page title */
        .panel-title { font-size: 22px; font-weight: 800; color: var(--text-primary); display: flex; align-items: center; gap: 10px; margin-bottom: 4px; }
        .report-id-tag { font-size: 13px; font-weight: 700; color: var(--brand); font-family: monospace; margin-bottom: 6px; }
        .patient-meta { font-size: 13px; color: var(--text-muted); margin-bottom: 24px; }
        .patient-meta strong { color: var(--text-primary); }

        /* Form grid */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { display: flex; flex-direction: column; }
        .form-group.full { grid-column: 1 / -1; }

        /* Test results section */
        .results-section { margin-top: 28px; }
        .results-title {
            font-size: 16px; font-weight: 700; color: var(--text-primary);
            display: flex; align-items: center; gap: 8px;
            margin-bottom: 16px; padding-bottom: 12px;
            border-bottom: 1px solid var(--border-light);
        }
        .results-table { width: 100%; border-collapse: collapse; }
        .results-table thead { background: var(--table-header-bg); }
        .results-table th {
            padding: 11px 16px; text-align: left; font-size: 11px;
            font-weight: 700; color: var(--text-muted); text-transform: uppercase;
            letter-spacing: .05em; border-bottom: 1px solid var(--table-border);
        }
        .results-table td {
            padding: 12px 16px; border-bottom: 1px solid var(--table-border);
            font-size: 14px; color: var(--text-primary);
        }
        .results-table tbody tr:hover td { background: var(--table-row-hover); }
        .results-table td input[type="text"] { width: 100%; }

        .form-actions {
            display: flex; gap: 12px; justify-content: flex-end;
            margin-top: 28px; padding-top: 20px;
            border-top: 1px solid var(--border-light);
        }
        @media(max-width:768px){ .form-grid{grid-template-columns:1fr;} }
    </style>
</head>
<body>
<?php require_once BASE_PATH . '/resources/views/layouts/sidebar.php'; ?>
<div class="main-wrapper">

    <div style="margin-bottom:16px;">
        <a href="<?= BASE_URL ?>/reports/<?= $report['id'] ?>" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Report
        </a>
    </div>

    <div class="panel">
        <div class="panel-title"><i class="fas fa-edit" style="color:var(--brand);"></i> Edit Report</div>
        <div class="report-id-tag"><?= htmlspecialchars($report['report_number']) ?></div>
        <div class="patient-meta">
            Patient: <strong><?= htmlspecialchars($report['patient_name']) ?></strong>
            &nbsp;(<?= htmlspecialchars($report['patient_id']) ?>)
        </div>

        <form method="POST" action="<?= BASE_URL ?>/reports/<?= $report['id'] ?>/update">
            <?= csrf_field() ?>
            <div class="form-grid">

                <!-- Referred By -->
                <div class="form-group full">
                    <label>Referred By Doctor</label>
                    <input type="text" name="referred_by"
                           value="<?= htmlspecialchars($report['referred_by'] ?? '') ?>"
                           placeholder="Dr. Name">
                </div>

                <!-- Sample Collection Date -->
                <div class="form-group">
                    <label>Sample Collection Date</label>
                    <input type="date" name="sample_collection_date"
                           value="<?= htmlspecialchars($report['sample_collection_date'] ?? '') ?>">
                </div>

                <!-- Sample Type -->
                <div class="form-group">
                    <label>Sample Type</label>
                    <select name="sample_type">
                        <option value="">Select Sample Type</option>
                        <?php foreach (['Blood','Urine','Stool','Saliva','Swab','Tissue','Other'] as $s): ?>
                        <option value="<?= $s ?>" <?= ($report['sample_type'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Discount -->
                <div class="form-group">
                    <label>Discount</label>
                    <input type="number" name="discount" id="discount" step="0.01"
                           value="<?= htmlspecialchars($old['discount'] ?? '0') ?>"
                           onchange="calculateFinal()">
                </div>

                <!-- Payment Status -->
                <div class="form-group">
                    <label>Payment Status</label>
                    <select name="payment_status" id="paymentStatus" onchange="togglePaymentMethod()">
                        <option value="unpaid" <?= ($old['payment_status'] ?? '') === 'unpaid' ? 'selected' : '' ?>>Unpaid</option>
                        <option value="paid"   <?= ($old['payment_status'] ?? '') === 'paid'   ? 'selected' : '' ?>>Paid</option>
                    </select>
                </div>

                <!-- Payment Method -->
                <div class="form-group" id="paymentMethodGroup">
                    <label>Payment Method</label>
                    <select name="payment_method" id="paymentMethod">
                        <option value="">-- Select Method --</option>
                        <option value="cash" <?= ($old['payment_method'] ?? '') === 'cash' ? 'selected' : '' ?>>Cash</option>
                        <option value="upi"  <?= ($old['payment_method'] ?? '') === 'upi'  ? 'selected' : '' ?>>UPI</option>
                        <option value="card" <?= ($old['payment_method'] ?? '') === 'card' ? 'selected' : '' ?>>Card</option>
                    </select>
                </div>

                <!-- Remarks -->
                <div class="form-group full">
                    <label>Remarks / Notes</label>
                    <textarea name="remarks" rows="3" placeholder="Additional notes..."><?= htmlspecialchars($old['remarks'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Test Results -->
            <?php if (!empty($parameters)): ?>
            <div class="results-section">
                <div class="results-title">
                    <i class="fas fa-vial" style="color:var(--brand);"></i> Test Results
                </div>
                <table class="results-table">
                    <thead>
                        <tr>
                            <th>Parameter</th>
                            <th>Normal Range</th>
                            <th>Unit</th>
                            <th>Result Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($parameters as $param): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($param['parameter_name']) ?></strong></td>
                            <td style="color:var(--text-muted);"><?= htmlspecialchars($param['normal_range'] ?: '—') ?></td>
                            <td style="color:var(--text-muted);"><?= htmlspecialchars($param['unit'] ?: '—') ?></td>
                            <td>
                                <input type="text"
                                       name="results[<?= $param['id'] ?>]"
                                       value="<?= htmlspecialchars($param['result_value'] ?? '') ?>"
                                       placeholder="Enter result">
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

            <div class="form-actions">
                <a href="<?= BASE_URL ?>/reports/<?= $report['id'] ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Report
                </button>
                <?php if ($report['status'] !== 'finalized'): ?>
                <a href="<?= BASE_URL ?>/reports/<?= $report['id'] ?>/finalize"
                   class="btn btn-success"
                   onclick="return confirm('Finalize this report? This cannot be undone.')">
                    <i class="fas fa-check-circle"></i> Finalize Report
                </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

</div>
<script>
function calculateFinal() {
    const total    = parseFloat('<?= $report['total_amount'] ?? 0 ?>') || 0;
    const discount = parseFloat(document.getElementById('discount').value) || 0;
    // (final amount display could be added here if needed)
}

function togglePaymentMethod() {
    const paid = document.getElementById('paymentStatus').value === 'paid';
    const grp  = document.getElementById('paymentMethodGroup');
    grp.style.display = paid ? 'flex' : 'none';
    grp.style.flexDirection = 'column';
    document.getElementById('paymentMethod').required = paid;
}

window.addEventListener('load', () => { togglePaymentMethod(); });
</script>
<?php includeSessionTimeout(); ?>
</body>
</html>