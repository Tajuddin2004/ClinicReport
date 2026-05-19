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
    <title>Create Report - Clinic Report System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/theme.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/sidebar.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/pages.css">
    <script src="<?= BASE_URL ?>/public/js/theme.js"></script>
    <style>
        .panel { max-width: 900px; }
        .panel h1 { font-size: 22px; font-weight: 800; color: var(--text-primary); display: flex; align-items: center; gap: 10px; margin-bottom: 6px; }
        .panel .subtitle { font-size: 13px; color: var(--text-muted); margin-bottom: 28px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { display: flex; flex-direction: column; }
        .form-group.full { grid-column: 1 / -1; }
        .required { color: #ef4444; }

        /* Amount summary box */
        .amount-summary {
            background: var(--glass-bg);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px 24px;
            margin-top: 8px;
            backdrop-filter: blur(8px);
        }
        .amount-row { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; font-size: 14px; color: var(--text-secondary); border-bottom: 1px solid var(--border-light); }
        .amount-row:last-child { border-bottom: none; }
        .amount-row.total { font-size: 18px; font-weight: 800; color: var(--brand); padding-top: 12px; margin-top: 4px; }
        .amount-row.total span:last-child { font-size: 22px; }

        .errors-box { background: rgba(239,68,68,.08); border: 1px solid rgba(239,68,68,.3); border-radius: 12px; padding: 16px 20px; margin-bottom: 24px; }
        .errors-box p { color: #ef4444; font-size: 13px; margin-bottom: 4px; display: flex; align-items: center; gap: 8px; }
        [data-theme="dark"] .errors-box p { color: #f87171; }

        .form-actions { display: flex; gap: 12px; justify-content: flex-end; margin-top: 28px; padding-top: 20px; border-top: 1px solid var(--border-light); }
        @media(max-width:768px){ .form-grid{grid-template-columns:1fr;} }
    </style>
</head>
<body>
<?php require_once BASE_PATH . '/resources/views/layouts/sidebar.php'; ?>
<div class="main-wrapper">

    <div style="margin-bottom:16px;">
        <a href="<?= BASE_URL ?>/reports" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Reports
        </a>
    </div>

    <div class="panel">
        <h1><i class="fas fa-file-medical" style="color:var(--brand);"></i> Create New Report</h1>
        <div class="subtitle">Report ID will be auto-generated: REP-<?= date('Ymd') ?>-XXX</div>

        <?php if (!empty($_SESSION['errors'])): ?>
        <div class="errors-box">
            <?php foreach ($_SESSION['errors'] as $error): ?>
            <p><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></p>
            <?php endforeach; unset($_SESSION['errors']); ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/reports/store" id="reportForm">
            <?= csrf_field() ?>
            <div class="form-grid">

                <!-- Patient -->
                <div class="form-group full">
                    <label>Select Patient <span class="required">*</span></label>
                    <select name="patient_id" required id="patientSelect">
                        <option value="">-- Select Patient --</option>
                        <?php foreach ($patients as $patient): ?>
                        <option value="<?= $patient['id'] ?>" <?= ($old['patient_id'] ?? '') == $patient['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($patient['patient_id']) ?> — <?= htmlspecialchars($patient['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Test -->
                <div class="form-group full">
                    <label>Select Test <span class="required">*</span></label>
                    <select name="test_template_id" required id="testSelect" onchange="prefillAmount()">
                        <option value="">-- Select Test --</option>
                        <?php foreach ($testTemplates as $test): ?>
                        <option value="<?= $test['id'] ?>"
                                data-price="<?= $test['price'] ?? 0 ?>"
                                <?= ($old['test_template_id'] ?? '') == $test['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($test['test_name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Referred By -->
                <div class="form-group full">
                    <label>Referred By Doctor</label>
                    <input type="text" name="referred_by" placeholder="Dr. Name"
                           value="<?= htmlspecialchars($old['referred_by'] ?? '') ?>">
                </div>

                <!-- Sample Collection Date -->
                <div class="form-group">
                    <label>Sample Collection Date</label>
                    <input type="date" name="sample_collection_date"
                           value="<?= htmlspecialchars($old['sample_collection_date'] ?? '') ?>">
                </div>

                <!-- Sample Type -->
                <div class="form-group">
                    <label>Sample Type</label>
                    <select name="sample_type">
                        <option value="">Select Sample Type</option>
                        <?php foreach (['Blood','Urine','Stool','Saliva','Swab','Tissue','Other'] as $s): ?>
                        <option value="<?= $s ?>" <?= ($old['sample_type'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Amounts -->
                <div class="form-group">
                    <label>Test Amount <span class="required">*</span></label>
                    <input type="number" name="total_amount" id="totalAmount" step="0.01" required
                           placeholder="Enter amount" oninput="calculateFinal()"
                           value="<?= htmlspecialchars($old['total_amount'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Discount</label>
                    <input type="number" name="discount" id="discount" step="0.01"
                           value="<?= htmlspecialchars($old['discount'] ?? '0') ?>" oninput="calculateFinal()">
                </div>
                <div class="form-group">
                    <label>Final Amount <span class="required">*</span></label>
                    <input type="number" name="final_amount" id="finalAmount" step="0.01" required readonly
                           value="<?= htmlspecialchars($old['final_amount'] ?? '0') ?>">
                </div>

                <!-- Payment -->
                <div class="form-group">
                    <label>Payment Status <span class="required">*</span></label>
                    <select name="payment_status" id="paymentStatus" required onchange="togglePaymentMethod()">
                        <option value="unpaid" <?= ($old['payment_status'] ?? 'unpaid') === 'unpaid' ? 'selected' : '' ?>>Unpaid</option>
                        <option value="paid"   <?= ($old['payment_status'] ?? '') === 'paid'   ? 'selected' : '' ?>>Paid</option>
                    </select>
                </div>
                <div class="form-group" id="paymentMethodGroup" style="display:none;">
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

            <!-- Amount Summary -->
            <div class="amount-summary">
                <div class="amount-row">
                    <span>Test Amount</span>
                    <strong id="displayTotal">₹0.00</strong>
                </div>
                <div class="amount-row">
                    <span>Discount</span>
                    <strong id="displayDiscount" style="color:#ef4444;">-₹0.00</strong>
                </div>
                <div class="amount-row total">
                    <span>Final Amount</span>
                    <span id="displayFinal">₹0.00</span>
                </div>
            </div>

            <div class="form-actions">
                <a href="<?= BASE_URL ?>/reports" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Create Report</button>
            </div>
        </form>
    </div>

</div>
<script>
function calculateFinal() {
    const total    = parseFloat(document.getElementById('totalAmount').value) || 0;
    const discount = parseFloat(document.getElementById('discount').value) || 0;
    const final    = Math.max(0, total - discount);
    document.getElementById('finalAmount').value       = final.toFixed(2);
    document.getElementById('displayTotal').textContent    = '₹' + total.toFixed(2);
    document.getElementById('displayDiscount').textContent = '-₹' + discount.toFixed(2);
    document.getElementById('displayFinal').textContent    = '₹' + final.toFixed(2);
}

function prefillAmount() {
    const sel   = document.getElementById('testSelect');
    const price = sel.options[sel.selectedIndex]?.dataset?.price;
    if (price && !document.getElementById('totalAmount').value) {
        document.getElementById('totalAmount').value = parseFloat(price).toFixed(2);
        calculateFinal();
    }
}

function togglePaymentMethod() {
    const paid = document.getElementById('paymentStatus').value === 'paid';
    const grp  = document.getElementById('paymentMethodGroup');
    grp.style.display = paid ? 'block' : 'none';
    document.getElementById('paymentMethod').required = paid;
}

window.addEventListener('load', () => { togglePaymentMethod(); calculateFinal(); });
</script>
<?php includeSessionTimeout(); ?>
</body>
</html>