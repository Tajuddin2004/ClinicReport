<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['user'])) { header('Location: ' . BASE_URL . '/login'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Details - Clinic Report</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f8f9fa; }
        .container { max-width: 1000px; margin: 0 auto; padding: 32px; }
        .back-link { display: inline-flex; align-items: center; gap: 8px; color: #6366f1; text-decoration: none; margin-bottom: 24px; font-weight: 500; }
        .report-header { background: white; border-radius: 12px; padding: 32px; margin-bottom: 24px; }
        .report-header h1 { font-size: 24px; font-weight: 700; margin-bottom: 8px; }
        .report-id { color: #6366f1; font-weight: 600; font-size: 18px; margin-bottom: 16px; }
        .badge { display: inline-block; padding: 6px 16px; border-radius: 12px; font-size: 13px; font-weight: 500; margin-right: 8px; }
        .badge.draft { background: #fef3c7; color: #92400e; }
        .badge.approved { background: #dbeafe; color: #1e40af; }
        .badge.finalized { background: #d1fae5; color: #065f46; }
        .badge.paid { background: #d1fae5; color: #065f46; }
        .badge.unpaid { background: #fee2e2; color: #991b1b; }
        .info-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-top: 24px; }
        .info-item { display: flex; flex-direction: column; }
        .info-label { font-size: 13px; color: #6b7280; margin-bottom: 4px; }
        .info-value { font-weight: 600; color: #1f2937; }
        .card { background: white; border-radius: 12px; padding: 32px; margin-bottom: 24px; }
        .card h3 { font-size: 18px; font-weight: 700; margin-bottom: 20px; }
        .btn { padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; }
        .btn-primary { background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; }
        .btn-secondary { background: #f5f5f5; color: #666; border: 1px solid #e5e7eb; }
        .btn-success { background: #22c55e; color: white; }
        .btn-danger { background: #ef4444; color: white; }
        .actions { display: flex; gap: 12px; margin-top: 24px; flex-wrap: wrap; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #f3f4f6; }
        th { background: #f9fafb; font-weight: 600; color: #6b7280; font-size: 13px; }
        .amount-summary { background: #f9fafb; padding: 20px; border-radius: 8px; margin-top: 20px; }
        .amount-row { display: flex; justify-content: space-between; margin-bottom: 12px; }
        .amount-row.total { font-size: 20px; font-weight: 700; color: #6366f1; padding-top: 12px; border-top: 2px solid #e5e7eb; }
    </style>
</head>
<body>
    <div class="container">
        <a href="<?= BASE_URL ?>/reports" class="back-link">
            <i class="fas fa-arrow-left"></i> Back to Reports
        </a>

        <!-- Report Header -->
        <div class="report-header">
            <h1><i class="fas fa-file-medical"></i> Report Details</h1>
            <div class="report-id"><?= htmlspecialchars($report['report_number']) ?></div>
            <div>
                <span class="badge <?= $report['status'] ?>"><?= ucfirst($report['status']) ?></span>
                <span class="badge <?= $report['payment_status'] ?>"><?= ucfirst($report['payment_status']) ?></span>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Patient Name</div>
                    <div class="info-value"><?= htmlspecialchars($report['patient_name']) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Patient ID</div>
                    <div class="info-value"><?= htmlspecialchars($report['patient_id']) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Age / Gender</div>
                    <div class="info-value"><?= htmlspecialchars($report['age']) ?> years / <?= htmlspecialchars($report['gender']) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Test Name</div>
                    <div class="info-value"><?= htmlspecialchars($report['test_name']) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Referred By</div>
                    <div class="info-value"><?= htmlspecialchars($report['referred_by'] ?: '-') ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Report Date</div>
                    <div class="info-value"><?= date('M d, Y', strtotime($report['created_at'])) ?></div>
                </div>
            </div>
        </div>

        <!-- Test Results -->
        <?php if (!empty($parameters)): ?>
        <div class="card">
            <h3><i class="fas fa-vial"></i> Test Results</h3>
            <table>
                <thead>
                    <tr>
                        <th>Parameter</th>
                        <th>Result</th>
                        <th>Normal Range</th>
                        <th>Unit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($parameters as $param): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($param['parameter_name']) ?></strong></td>
                            <td><?= htmlspecialchars($param['result_value'] ?: '-') ?></td>
                            <td><?= htmlspecialchars($param['normal_range'] ?: '-') ?></td>
                            <td><?= htmlspecialchars($param['unit'] ?: '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <!-- Payment Information -->
        <div class="card">
            <h3><i class="fas fa-rupee-sign"></i> Payment Information</h3>
            <div class="amount-summary">
                <div class="amount-row">
                    <span>Test Amount:</span>
                    <strong>â‚¹<?= number_format($report['total_amount'], 2) ?></strong>
                </div>
                <div class="amount-row">
                    <span>Discount:</span>
                    <strong>â‚¹<?= number_format($report['discount'], 2) ?></strong>
                </div>
                <div class="amount-row total">
                    <span>Final Amount:</span>
                    <strong>â‚¹<?= number_format($report['final_amount'], 2) ?></strong>
                </div>
            </div>
            <?php if ($report['payment_status'] === 'paid'): ?>
                <p style="margin-top: 16px; color: #6b7280;">
                    <strong>Payment Method:</strong> <?= ucfirst($report['payment_method']) ?>
                </p>
            <?php endif; ?>
            <?php if ($report['remarks']): ?>
                <p style="margin-top: 16px; color: #6b7280;">
                    <strong>Remarks:</strong> <?= htmlspecialchars($report['remarks']) ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Actions -->
        <div class="actions">
            <a href="<?= BASE_URL ?>/reports/<?= $report['id'] ?>/edit" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit Report
            </a>
            
            <?php if ($report['status'] === 'draft'): ?>
                <form method="POST" action="<?= BASE_URL ?>/reports/<?= $report['id'] ?>/status" style="display: inline;">
                    <input type="hidden" name="status" value="approved">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i> Approve Report
                    </button>
                </form>
            <?php endif; ?>
            
            <?php if ($report['status'] === 'approved'): ?>
                <form method="POST" action="<?= BASE_URL ?>/reports/<?= $report['id'] ?>/status" style="display: inline;">
                    <input type="hidden" name="status" value="finalized">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check-double"></i> Finalize Report
                    </button>
                </form>
            <?php endif; ?>
            
            <button class="btn btn-secondary" onclick="window.print()">
                <i class="fas fa-print"></i> Print
            </button>
        </div>
    </div>

    <!-- Session Timeout Script -->
    <?php includeSessionTimeout(); ?>
</body>
</html>