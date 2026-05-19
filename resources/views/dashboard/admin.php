<?php
requireAuth();
if (auth()['role'] !== 'admin') {
    redirect('/dashboard');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Clinic Report</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/theme.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/sidebar.css">
    <script src="<?= BASE_URL ?>/public/js/theme.js"></script>
    <style>

        /* Page-specific overrides — theme vars come from sidebar.php */
        .header        { margin-bottom: 32px; }
        .header h2     { font-size: 30px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.03em; }
        .header p      { color: var(--text-secondary); font-size: 15px; margin-top: 6px; }

        /* Stat grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--card-bg);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 24px;
            box-shadow: var(--glass-shadow);
            transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
            position: relative;
            overflow: hidden;
        }
        .stat-card::after {
            content: '';
            position: absolute;
            top: 0; right: 0;
            width: 80px; height: 80px;
            border-radius: 0 16px 0 80px;
            opacity: 0.07;
        }
        .stat-card.blue::after   { background: #3b82f6; }
        .stat-card.purple::after { background: #8b5cf6; }
        .stat-card.green::after  { background: #10b981; }
        .stat-card.orange::after { background: #f97316; }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 48px rgba(99,102,241,0.15);
            background: var(--card-hover-bg);
        }
        .stat-header { display: flex; justify-content: space-between; align-items: flex-start; }
        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
        }
        .stat-icon.blue   { background: rgba(59,130,246,0.15); color: #3b82f6; }
        .stat-icon.purple { background: rgba(139,92,246,0.15);  color: #8b5cf6; }
        .stat-icon.green  { background: rgba(16,185,129,0.15);  color: #10b981; }
        .stat-icon.orange { background: rgba(249,115,22,0.15);  color: #f97316; }
        .stat-value  { font-size: 34px; font-weight: 800; color: var(--text-primary); margin: 12px 0 4px; letter-spacing: -0.03em; }
        .stat-label  { color: var(--text-secondary); font-size: 13px; font-weight: 500; }
        .stat-change { display: inline-flex; align-items: center; gap: 4px; font-size: 12px; font-weight: 600; margin-top: 10px; }
        .stat-change.up   { color: #10b981; }
        .stat-change.down { color: #ef4444; }

        /* Finance bar */
        .finance-bar {
            background: var(--card-bg);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 18px 24px;
            margin-bottom: 24px;
            display: flex;
            gap: 32px;
            align-items: center;
            flex-wrap: wrap;
            box-shadow: var(--glass-shadow);
        }
        .finance-item {}
        .finance-item .fi-label { font-size: 10px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px; }
        .finance-item .fi-value { font-size: 22px; font-weight: 800; letter-spacing: -0.02em; }
        .fi-income  { color: #10b981; }
        .fi-expense { color: #ef4444; }
        .fi-profit  { color: var(--brand); }
        .fi-sep     { color: var(--text-muted); font-size: 22px; }

        /* Content grid */
        .content-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; }

        .panel {
            background: var(--card-bg);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 24px;
            box-shadow: var(--glass-shadow);
        }
        .panel-header {
            display: flex; justify-content: space-between;
            align-items: center; margin-bottom: 20px;
        }
        .panel-title { font-size: 16px; font-weight: 700; color: var(--text-primary); }
        .panel-link  { color: var(--brand); font-size: 13px; font-weight: 600; text-decoration: none; }
        .panel-link:hover { text-decoration: underline; }

        /* Activity list */
        .activity-item {
            display: flex; align-items: center; gap: 14px;
            padding: 13px 0;
            border-bottom: 1px solid var(--border-light);
        }
        .activity-item:last-child { border-bottom: none; }
        .activity-avatar {
            width: 38px; height: 38px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; flex-shrink: 0;
            background: rgba(99,102,241,0.12); color: var(--brand);
        }
        .activity-content { flex: 1; min-width: 0; }
        .activity-title { font-weight: 600; color: var(--text-primary); font-size: 13px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .activity-meta  { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
        .activity-link  { color: var(--brand); font-size: 12px; font-weight: 600; text-decoration: none; white-space: nowrap; }
        .activity-link:hover { text-decoration: underline; }

        /* Quick actions */
        .quick-actions { display: grid; gap: 10px; }
        .action-btn {
            display: flex; align-items: center; gap: 12px; padding: 13px 16px;
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 600;
            font-size: 13px;
            transition: all 0.2s ease;
            backdrop-filter: blur(8px);
        }
        .action-btn i { width: 18px; text-align: center; color: var(--brand); font-size: 14px; transition: transform 0.2s; }
        .action-btn:hover {
            background: linear-gradient(135deg, var(--brand), #8b5cf6);
            color: white;
            border-color: transparent;
            transform: translateX(4px);
            box-shadow: 0 6px 20px rgba(99,102,241,0.35);
        }
        .action-btn:hover i { color: white; transform: scale(1.2); }

        @media (max-width: 1024px) { .content-grid { grid-template-columns: 1fr; } }
        @media (max-width: 768px)  { .stats-grid { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 480px)  { .stats-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<?php require_once BASE_PATH . '/resources/views/layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="header">
        <h2>👋 Welcome back, <?= htmlspecialchars(auth()['name']) ?>!</h2>
        <p>Here's what's happening with your clinic today.</p>
    </div>

    <!-- Stat Cards -->
    <div class="stats-grid">
        <div class="stat-card blue">
            <div class="stat-header">
                <div>
                    <div class="stat-value"><?= number_format($stats['total_patients']) ?></div>
                    <div class="stat-label">Total Patients</div>
                    <div class="stat-change up"><i class="fas fa-arrow-up"></i> <?= number_format($stats['new_patients_this_month']) ?> this month</div>
                </div>
                <div class="stat-icon blue"><i class="fas fa-users"></i></div>
            </div>
        </div>

        <div class="stat-card purple">
            <div class="stat-header">
                <div>
                    <div class="stat-value"><?= number_format($stats['total_reports']) ?></div>
                    <div class="stat-label">Reports Generated</div>
                    <div class="stat-change up"><i class="fas fa-arrow-up"></i> <?= number_format($stats['reports_today']) ?> today</div>
                </div>
                <div class="stat-icon purple"><i class="fas fa-file-medical"></i></div>
            </div>
        </div>

        <div class="stat-card green">
            <div class="stat-header">
                <div>
                    <div class="stat-value">₹<?= number_format($stats['monthly_income'], 2) ?></div>
                    <div class="stat-label">Monthly Revenue</div>
                    <div class="stat-change up"><i class="fas fa-arrow-up"></i> ₹<?= number_format($stats['daily_income'], 2) ?> today</div>
                </div>
                <div class="stat-icon green"><i class="fas fa-rupee-sign"></i></div>
            </div>
        </div>

        <div class="stat-card orange">
            <div class="stat-header">
                <div>
                    <div class="stat-value"><?= number_format($stats['pending_reports']) ?></div>
                    <div class="stat-label">Pending Reports</div>
                    <div class="stat-change <?= $stats['pending_reports'] > 0 ? 'down' : 'up' ?>">
                        <i class="fas fa-<?= $stats['pending_reports'] > 0 ? 'exclamation-circle' : 'check-circle' ?>"></i>
                        <?= $stats['pending_reports'] > 0 ? 'Needs attention' : 'All clear' ?>
                    </div>
                </div>
                <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
            </div>
        </div>
    </div>

    <!-- Finance Bar -->
    <?php $net = $stats['monthly_income'] - $stats['monthly_expenses']; ?>
    <div class="finance-bar">
        <div class="finance-item">
            <div class="fi-label">Monthly Income</div>
            <div class="fi-value fi-income">₹<?= number_format($stats['monthly_income'], 2) ?></div>
        </div>
        <div class="fi-sep">−</div>
        <div class="finance-item">
            <div class="fi-label">Monthly Expenses</div>
            <div class="fi-value fi-expense">₹<?= number_format($stats['monthly_expenses'], 2) ?></div>
        </div>
        <div class="fi-sep">=</div>
        <div class="finance-item">
            <div class="fi-label">Net Profit</div>
            <div class="fi-value fi-profit" style="color: <?= $net >= 0 ? 'var(--brand)' : '#ef4444' ?>">
                ₹<?= number_format(abs($net), 2) ?><?= $net < 0 ? ' (loss)' : '' ?>
            </div>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="content-grid">
        <!-- Recent Patients -->
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><i class="fas fa-user-clock" style="color:var(--brand);margin-right:8px;"></i> Recent Patients</div>
                <a href="<?= BASE_URL ?>/patients" class="panel-link">View All →</a>
            </div>
            <?php if (empty($recentPatients)): ?>
                <div class="activity-item">
                    <div class="activity-avatar"><i class="fas fa-user-plus"></i></div>
                    <div class="activity-content">
                        <div class="activity-title">No patients yet</div>
                        <div class="activity-meta">Register your first patient to get started</div>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($recentPatients as $p): ?>
                <div class="activity-item">
                    <div class="activity-avatar"><i class="fas fa-user"></i></div>
                    <div class="activity-content">
                        <div class="activity-title">
                            <?= htmlspecialchars($p['name']) ?>
                            <span style="font-size:11px;color:var(--text-muted);font-weight:400;margin-left:6px;">#<?= htmlspecialchars($p['patient_id']) ?></span>
                        </div>
                        <div class="activity-meta">
                            <?= htmlspecialchars($p['phone'] ?? $p['mobile'] ?? '—') ?> &nbsp;·&nbsp;
                            <?= date('d M Y, h:i A', strtotime($p['created_at'])) ?>
                        </div>
                    </div>
                    <a href="<?= BASE_URL ?>/patients/<?= $p['id'] ?>" class="activity-link">View →</a>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><i class="fas fa-bolt" style="color:var(--brand);margin-right:8px;"></i> Quick Actions</div>
            </div>
            <div class="quick-actions">
                <a href="<?= BASE_URL ?>/patients/create" class="action-btn"><i class="fas fa-user-plus"></i> Register Patient</a>
                <a href="<?= BASE_URL ?>/reports/create"  class="action-btn"><i class="fas fa-file-medical"></i> Create Report</a>
                <a href="<?= BASE_URL ?>/test-templates"  class="action-btn"><i class="fas fa-vial"></i> Manage Tests</a>
                <a href="<?= BASE_URL ?>/expenses/create" class="action-btn"><i class="fas fa-receipt"></i> Add Expense</a>
                <a href="<?= BASE_URL ?>/users"           class="action-btn"><i class="fas fa-users-cog"></i> Manage Users</a>
                <a href="<?= BASE_URL ?>/settings"        class="action-btn"><i class="fas fa-cog"></i> Settings</a>
            </div>
        </div>
    </div>
</div>

<script>
    // Prevent back button after logout
    window.history.pushState(null, '', window.location.href);
    window.addEventListener('popstate', () => window.history.pushState(null, '', window.location.href));

    // Inactivity auto-logout (30 min)
    let inactivityTimer;
    const resetTimer = () => {
        clearTimeout(inactivityTimer);
        inactivityTimer = setTimeout(() => { window.location.href = BASE_URL . '/logout?timeout=1'; }, 1800000);
    };
    ['mousemove','keypress','click','scroll','touchstart'].forEach(e => document.addEventListener(e, resetTimer));
    resetTimer();
</script>
</body>
</html>
