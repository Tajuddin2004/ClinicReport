<?php if (!isset($_SESSION)) session_start(); ?>
<?php if (!isset($_SESSION['user'])) { header('Location: ' . BASE_URL . '/login'); exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expenses - Clinic Report System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/theme.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/sidebar.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/pages.css">
    <script src="<?= BASE_URL ?>/public/js/theme.js"></script>
    <style>
        .summary-row { grid-template-columns: repeat(3, 1fr); }
        .amount-cell { font-weight: 700; color: #f97316; }
    </style>
</head>
<body>
<?php require_once BASE_PATH . '/resources/views/layouts/sidebar.php'; ?>
<div class="main-wrapper">

    <div class="page-header">
        <div>
            <h1><i class="fas fa-receipt" style="color:#f97316;"></i> Expenses</h1>
            <p>Track and manage all clinic expenses</p>
        </div>
        <a href="<?= BASE_URL ?>/expenses/create" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Expense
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

    <!-- Summary -->
    <div class="summary-row">
        <div class="summary-card">
            <div class="summary-icon si-orange"><i class="fas fa-rupee-sign"></i></div>
            <div><div class="summary-val">₹<?= number_format($totalAmount, 2) ?></div><div class="summary-label">Total (filtered)</div></div>
        </div>
        <div class="summary-card">
            <div class="summary-icon si-purple"><i class="fas fa-list"></i></div>
            <div><div class="summary-val"><?= count($expenses) ?></div><div class="summary-label">Entries (filtered)</div></div>
        </div>
        <div class="summary-card">
            <div class="summary-icon si-green"><i class="fas fa-calendar-alt"></i></div>
            <div><div class="summary-val"><?= date('M Y', strtotime($month . '-01')) ?></div><div class="summary-label">Viewing Month</div></div>
        </div>
    </div>

    <!-- Filters -->
    <form class="filters-card" method="GET" action="<?= BASE_URL ?>/expenses">
        <div class="filter-group">
            <label>Month</label>
            <input type="month" name="month" value="<?= htmlspecialchars($month) ?>">
        </div>
        <div class="filter-group">
            <label>Category</label>
            <select name="category">
                <option value="all">All Categories</option>
                <?php foreach (['Rent','Supplies','Utilities','Salaries','Equipment','Other'] as $c): ?>
                <option value="<?= $c ?>" <?= ($cat === $c) ? 'selected' : '' ?>><?= $c ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
    </form>

    <!-- Table -->
    <div class="table-card">
        <?php if (!empty($expenses)): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Expense Name</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Notes</th>
                    <th>Amount</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($expenses as $i => $expense): ?>
                <tr>
                    <td style="color:var(--text-muted);"><?= $i + 1 ?></td>
                    <td><strong><?= htmlspecialchars($expense['expense_name']) ?></strong></td>
                    <td>
                        <?php $catClass = 'cat-' . strtolower($expense['category'] ?? 'other'); ?>
                        <span class="badge <?= $catClass ?>"><?= htmlspecialchars($expense['category'] ?? 'Other') ?></span>
                    </td>
                    <td style="color:var(--text-muted);"><?= date('d M Y', strtotime($expense['expense_date'])) ?></td>
                    <td style="color:var(--text-muted);max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                        <?= htmlspecialchars($expense['notes'] ?? '-') ?>
                    </td>
                    <td class="amount-cell">₹<?= number_format($expense['amount'], 2) ?></td>
                    <td>
                        <form method="POST" action="<?= BASE_URL ?>/expenses/<?= $expense['id'] ?>/delete"
                              onsubmit="return confirm('Delete this expense?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-receipt"></i>
            <h3>No Expenses Found</h3>
            <p>No expenses recorded for this period.</p>
            <a href="<?= BASE_URL ?>/expenses/create" class="btn btn-primary" style="margin-top:20px;">
                <i class="fas fa-plus"></i> Add First Expense
            </a>
        </div>
        <?php endif; ?>
    </div>

</div>
<?php includeSessionTimeout(); ?>
</body>
</html>
