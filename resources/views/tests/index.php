<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['user'])) { header('Location: ' . BASE_URL . '/login'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Templates - Clinic Report System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/theme.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/sidebar.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/pages.css">
    <script src="<?= BASE_URL ?>/public/js/theme.js"></script>
    <style>
        /* ── Page-specific extras only ── */
        .status-badge {
            display: inline-flex; align-items: center;
            padding: 3px 10px; border-radius: 20px;
            font-size: 11px; font-weight: 700;
        }
        .status-active   { background: rgba(16,185,129,.15); color: #10b981; border: 1px solid rgba(16,185,129,.3); }
        .status-inactive { background: rgba(239,68,68,.12);  color: #ef4444; border: 1px solid rgba(239,68,68,.3); }

        .actions { display: flex; gap: 8px; flex-wrap: nowrap; }

        /* Filters row */
        .filters {
            display: flex; gap: 12px;
            margin-bottom: 20px; flex-wrap: wrap;
        }
        .search-box { flex: 1; min-width: 0; }
        .filter-select { min-width: 130px; }
        .search-box input, .filter-select {
            padding: 10px 14px; border: 1.5px solid var(--input-border);
            border-radius: 10px; font-size: 14px;
            background: var(--input-bg); color: var(--text-primary);
            width: 100%; font-family: inherit; transition: all 0.2s;
        }
        .search-box input:focus, .filter-select:focus {
            outline: none; border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(99,102,241,.15);
        }

        /* Mobile overrides */
        @media (max-width: 768px) {
            .filters         { flex-direction: column; gap: 10px; }
            .search-box,
            .filter-select,
            .filters .btn    { width: 100%; min-width: 0; }
            .filters .btn    { justify-content: center; }
            .actions         { gap: 6px; }
            .page-header .btn-group { flex-direction: column; }
            .page-header .btn-group .btn { width: 100%; justify-content: center; }
        }

        /* ── Table styles (panel context, since pages.css scopes to .table-card) ── */
        .panel table    { width: 100%; border-collapse: collapse; }
        .panel thead    { background: var(--table-header-bg); }
        .panel th {
            padding: 12px 16px; text-align: left; font-size: 11px;
            font-weight: 700; color: var(--text-muted); text-transform: uppercase;
            letter-spacing: .06em; border-bottom: 1px solid var(--table-border);
            white-space: nowrap;
        }
        .panel td {
            padding: 13px 16px; border-bottom: 1px solid var(--table-border);
            color: var(--text-primary); font-size: 14px; vertical-align: middle;
        }
        .panel tbody tr:last-child td { border-bottom: none; }
        .panel tbody tr:hover td { background: var(--table-row-hover); }

    </style>
</head>
<body>

<?php require_once BASE_PATH . '/resources/views/layouts/sidebar.php'; ?>

<div class="main-wrapper">
    <div class="page-header">
        <div>
            <h1><i class="fas fa-flask"></i> Test Templates</h1>
            <p>Manage lab test templates and parameters</p>
        </div>
        <div class="btn-group">
            <a href="<?= BASE_URL ?>/test-templates/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Test
            </a>
            <a href="<?= BASE_URL ?>/dashboard" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Dashboard
            </a>
        </div>
    </div>

    <div class="panel">
        <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($_SESSION['success']) ?></div>
        <?php unset($_SESSION['success']); endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_SESSION['error']) ?></div>
        <?php unset($_SESSION['error']); endif; ?>

        <!-- Filters -->
        <form method="GET" action="<?= BASE_URL ?>/test-templates">
            <div class="filters">
                <div class="search-box">
                    <input type="text" name="search" placeholder="🔍  Search test templates…"
                           value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                </div>
                <select name="status" class="filter-select" onchange="this.form.submit()">
                    <option value="all"     <?= ($_GET['status'] ?? 'all') === 'all'     ? 'selected' : '' ?>>All Status</option>
                    <option value="active"  <?= ($_GET['status'] ?? '') === 'active'     ? 'selected' : '' ?>>Active</option>
                    <option value="inactive"<?= ($_GET['status'] ?? '') === 'inactive'   ? 'selected' : '' ?>>Inactive</option>
                </select>
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
            </div>
        </form>

        <?php if (empty($testTemplates)): ?>
        <div class="empty-state">
            <i class="fas fa-flask"></i>
            <h3>No test templates found</h3>
            <p>Create your first test template to get started</p>
        </div>
        <?php else: ?>

        <!-- Scrollable table wrapper -->
        <div style="overflow-x: auto; -webkit-overflow-scrolling: touch; margin: 0 -28px -28px; padding: 0;">
            <table style="min-width:580px;">
                <thead>
                    <tr>
                        <th>Test Name</th>
                        <th>Price</th>
                        <th>Parameters</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($testTemplates as $template): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($template['test_name']) ?></strong></td>
                        <td>₹<?= number_format($template['price'], 2) ?></td>
                        <td><?= $template['parameter_count'] ?> params</td>
                        <td>
                            <span class="status-badge <?= $template['is_active'] ? 'status-active' : 'status-inactive' ?>">
                                <?= $template['is_active'] ? '● Active' : '● Inactive' ?>
                            </span>
                        </td>
                        <td style="white-space:nowrap;"><?= date('d M Y', strtotime($template['created_at'])) ?></td>
                        <td>
                            <div class="actions">
                                <a href="<?= BASE_URL ?>/test-templates/<?= $template['id'] ?>/edit"
                                   class="btn btn-sm btn-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="<?= BASE_URL ?>/test-templates/<?= $template['id'] ?>/toggle-status"
                                      style="display:inline;" onsubmit="return confirm('Toggle status for this test template?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-warning"
                                            title="<?= $template['is_active'] ? 'Deactivate' : 'Activate' ?>">
                                        <i class="fas fa-power-off"></i>
                                    </button>
                                </form>
                                <?php if (!$template['is_active']): ?>
                                <form method="POST" action="<?= BASE_URL ?>/test-templates/<?= $template['id'] ?>/delete"
                                      style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this test template?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div><!-- /scroll wrapper -->

        <?php endif; ?>
    </div><!-- /.panel -->
</div><!-- /.main-wrapper -->

<?php includeSessionTimeout(); ?>
</body>
</html>
