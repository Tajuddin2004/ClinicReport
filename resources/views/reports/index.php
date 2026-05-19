<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['user'])) { header('Location: ' . BASE_URL . '/login'); exit; }
$user = auth();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Clinic Report System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/theme.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/sidebar.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/pages.css">
    <script src="<?= BASE_URL ?>/public/js/theme.js"></script>
    <style>
        /* Report-specific badges */
        .badge.draft     { background: rgba(245,158,11,.15); color: #f59e0b; border: 1px solid rgba(245,158,11,.3); }
        .badge.approved  { background: rgba(59,130,246,.15); color: #3b82f6; border: 1px solid rgba(59,130,246,.3); }
        .badge.finalized { background: rgba(16,185,129,.15); color: #10b981; border: 1px solid rgba(16,185,129,.3); }
        .badge.paid      { background: rgba(16,185,129,.15); color: #10b981; border: 1px solid rgba(16,185,129,.3); }
        .badge.unpaid    { background: rgba(239,68,68,.12);  color: #ef4444; border: 1px solid rgba(239,68,68,.3); }
        .report-id { font-family: monospace; font-size: 12px; color: var(--brand); }
        .patient-sub { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
    </style>
</head>
<body>
<?php require_once BASE_PATH . '/resources/views/layouts/sidebar.php'; ?>
<div class="main-wrapper">

    <div class="page-header">
        <div>
            <h1><i class="fas fa-file-medical" style="color:var(--brand);"></i> Reports</h1>
            <p>View and manage all diagnostic reports</p>
        </div>
        <a href="<?= BASE_URL ?>/reports/create" class="btn btn-primary">
            <i class="fas fa-plus"></i> Create New Report
        </a>
    </div>

    <!-- Filters -->
    <form class="filters-card" style="margin-bottom:24px;">
        <div class="filter-group">
            <label>Search</label>
            <input type="text" id="searchInput" placeholder="Report ID, Patient name..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="filter-group">
            <label>Status</label>
            <select id="statusFilter">
                <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>All Status</option>
                <option value="draft"     <?= $status === 'draft'     ? 'selected' : '' ?>>Draft</option>
                <option value="approved"  <?= $status === 'approved'  ? 'selected' : '' ?>>Approved</option>
                <option value="finalized" <?= $status === 'finalized' ? 'selected' : '' ?>>Finalized</option>
            </select>
        </div>
        <div class="filter-group">
            <label>Payment</label>
            <select id="paymentFilter">
                <option value="all"    <?= $payment === 'all'    ? 'selected' : '' ?>>All Payments</option>
                <option value="paid"   <?= $payment === 'paid'   ? 'selected' : '' ?>>Paid</option>
                <option value="unpaid" <?= $payment === 'unpaid' ? 'selected' : '' ?>>Unpaid</option>
            </select>
        </div>
        <div class="filter-group" style="display:flex;align-items:flex-end;">
            <button type="button" class="btn btn-primary" onclick="applyFilters()" style="width:100%;">
                <i class="fas fa-filter"></i> Apply Filters
            </button>
        </div>
    </form>

    <!-- Table -->
    <div class="table-card">
        <?php if (!empty($reports)): ?>
        <table>
            <thead>
                <tr>
                    <th>Report ID</th>
                    <th>Patient</th>
                    <th>Test Name</th>
                    <th>Referred By</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $report): ?>
                <tr>
                    <td><span class="report-id"><?= htmlspecialchars($report['report_number']) ?></span></td>
                    <td>
                        <strong><?= htmlspecialchars($report['patient_name']) ?></strong>
                        <div class="patient-sub"><?= htmlspecialchars($report['patient_id']) ?></div>
                    </td>
                    <td><?= htmlspecialchars($report['test_name']) ?></td>
                    <td style="color:var(--text-muted);"><?= htmlspecialchars($report['referred_by'] ?: '—') ?></td>
                    <td style="color:var(--text-muted);white-space:nowrap;"><?= date('d M Y', strtotime($report['created_at'])) ?></td>
                    <td><strong style="color:var(--brand);">₹<?= number_format($report['final_amount'], 2) ?></strong></td>
                    <td><span class="badge <?= $report['status'] ?>"><?= ucfirst($report['status']) ?></span></td>
                    <td><span class="badge <?= $report['payment_status'] ?>"><?= ucfirst($report['payment_status']) ?></span></td>
                    <td>
                        <a href="<?= BASE_URL ?>/reports/<?= $report['id'] ?>" class="btn btn-sm btn-secondary">
                            <i class="fas fa-eye"></i> View
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-file-medical"></i>
            <h3>No Reports Found</h3>
            <p>Create your first report to get started</p>
        </div>
        <?php endif; ?>
    </div>

</div>
<script>
function applyFilters() {
    const search  = document.getElementById('searchInput').value;
    const status  = document.getElementById('statusFilter').value;
    const payment = document.getElementById('paymentFilter').value;
    let url = BASE_URL . '/reports?';
    if (search)          url += 'search=' + encodeURIComponent(search) + '&';
    if (status  !== 'all') url += 'status=' + status + '&';
    if (payment !== 'all') url += 'payment=' + payment + '&';
    window.location.href = url;
}
document.getElementById('searchInput').addEventListener('keypress', e => { if (e.key === 'Enter') applyFilters(); });
</script>
<?php includeSessionTimeout(); ?>
</body>
</html>