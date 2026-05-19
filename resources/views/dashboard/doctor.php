<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - Clinic Report</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f8f9fa;
            color: #1a1a1a;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        /* Sidebar */
        .sidebar-logo h1 {
            font-size: 20px;
            font-weight: 700;
            color: #6366f1;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .sidebar-logo h1 i {
            font-size: 24px;
        }
        
        .nav-item:hover {
            background: #f3f4f6;
            color: #6366f1;
        }
        
        .nav-item.active {
            background: #eef2ff;
            color: #6366f1;
        }
        
        .nav-item i {
            width: 20px;
            text-align: center;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: #f9fafb;
            border-radius: 8px;
        }
        
        .user-info h4 {
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
        }
        
        .user-info p {
            font-size: 12px;
            color: #6b7280;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 32px;
        }
        
        .header {
            margin-bottom: 32px;
        }
        
        .header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 8px;
        }
        
        .header p {
            color: #6b7280;
            font-size: 15px;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }
        
        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            transition: all 0.2s ease;
        }
        
        .stat-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transform: translateY(-2px);
        }
        
        .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        
        .stat-icon.blue {
            background: #eff6ff;
            color: #3b82f6;
        }
        
        .stat-icon.green {
            background: #f0fdf4;
            color: #22c55e;
        }
        
        .stat-icon.purple {
            background: #faf5ff;
            color: #a855f7;
        }
        
        .stat-icon.orange {
            background: #fff7ed;
            color: #f97316;
        }
        
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 4px;
        }
        
        .stat-label {
            color: #6b7280;
            font-size: 14px;
            font-weight: 500;
        }
        
        .stat-change {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 13px;
            font-weight: 500;
            margin-top: 8px;
        }
        
        .stat-change.positive {
            color: #22c55e;
        }
        
        .stat-change.negative {
            color: #ef4444;
        }
        
        /* Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
            margin-bottom: 32px;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            padding: 24px;
        }
        
        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        
        .card-header h3 {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
        }
        
        .view-all {
            color: #6366f1;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
        
        .view-all:hover {
            text-decoration: underline;
        }
        
        /* Table */
        .table-container {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: #f9fafb;
        }
        
        th {
            padding: 12px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        td {
            padding: 16px 12px;
            border-top: 1px solid #f3f4f6;
            font-size: 14px;
            color: #1f2937;
        }
        
        tbody tr:hover {
            background: #f9fafb;
        }
        
        .patient-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .patient-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }
        
        .patient-details h4 {
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
        }
        
        .patient-details p {
            font-size: 12px;
            color: #6b7280;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .badge.pending {
            background: #fef3c7;
            color: #92400e;
        }
        
        .badge.completed {
            background: #d1fae5;
            color: #065f46;
        }
        
        .badge.verified {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .action-btn {
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid #e5e7eb;
            background: white;
            color: #6366f1;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .action-btn:hover {
            background: #eef2ff;
            border-color: #6366f1;
        }
        
        /* Quick Actions */
        .quick-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .quick-action-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            background: white;
            color: #1f2937;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        
        .quick-action-btn:hover {
            background: #f9fafb;
            border-color: #6366f1;
        }
        
        .quick-action-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }
        
        .quick-action-icon.blue {
            background: #eff6ff;
            color: #3b82f6;
        }
        
        .quick-action-icon.green {
            background: #f0fdf4;
            color: #22c55e;
        }
        
        .quick-action-icon.purple {
            background: #faf5ff;
            color: #a855f7;
        }
        
        .quick-action-content h4 {
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
        }
        
        .quick-action-content p {
            font-size: 12px;
            color: #6b7280;
        }
        
        .logout-btn:hover {
            background: #fef2f2;
            border-color: #ef4444;
        }
    </style>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/theme.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/sidebar.css">
    <script src="<?= BASE_URL ?>/public/js/theme.js"></script>
</head>
<body>
    <?php require_once BASE_PATH . '/resources/views/layouts/sidebar.php'; ?>
    <!-- Sidebar -->
    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1>Welcome back, Dr. <?= htmlspecialchars(explode(' ', $user['name'])[0]) ?>!</h1>
            <p>Here's what's happening with your patients today</p>
        </div>
        
        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon blue">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="stat-value"><?= $stats['total_patients'] ?? 0 ?></div>
                <div class="stat-label">Total Patients</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <?= $stats['new_patients_this_month'] ?? 0 ?> this month
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon green">
                        <i class="fas fa-file-medical"></i>
                    </div>
                </div>
                <div class="stat-value"><?= $stats['total_reports'] ?? 0 ?></div>
                <div class="stat-label">Total Reports</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <?= $stats['reports_today'] ?? 0 ?> today
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon purple">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <div class="stat-value"><?= $stats['pending_reports'] ?? 0 ?></div>
                <div class="stat-label">Pending Reports</div>
                <div class="stat-change">
                    <i class="fas fa-circle"></i>
                    Needs review
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon orange">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                </div>
                <div class="stat-value"><?= $stats['appointments_today'] ?? 0 ?></div>
                <div class="stat-label">Today's Appointments</div>
                <div class="stat-change">
                    <i class="fas fa-calendar"></i>
                    <?= date('M d, Y') ?>
                </div>
            </div>
        </div>
        
        <!-- Content Grid -->
        <div class="content-grid">
            <!-- Recent Patients -->
            <div class="card">
                <div class="card-header">
                    <h3>Recent Patients</h3>
                    <a href="<?= BASE_URL ?>/patients" class="view-all">View All <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Patient ID</th>
                                <th>Age</th>
                                <th>Last Visit</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recent_patients)): ?>
                                <?php foreach ($recent_patients as $patient): ?>
                                    <tr>
                                        <td>
                                            <div class="patient-info">
                                                <div class="patient-avatar">
                                                    <?= strtoupper(substr($patient['name'], 0, 1)) ?>
                                                </div>
                                                <div class="patient-details">
                                                    <h4><?= htmlspecialchars($patient['name']) ?></h4>
                                                    <p><?= htmlspecialchars($patient['mobile']) ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?= htmlspecialchars($patient['patient_id']) ?></td>
                                        <td><?= htmlspecialchars($patient['age']) ?> years</td>
                                        <td><?= date('M d, Y', strtotime($patient['created_at'])) ?></td>
                                        <td>
                                            <a href="<?= BASE_URL ?>/patients/<?= $patient['id'] ?>" class="action-btn">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; color: #6b7280; padding: 32px;">
                                        No patients registered yet
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h3>Quick Actions</h3>
                </div>
                <div class="quick-actions">
                    <a href="<?= BASE_URL ?>/patients/create" class="quick-action-btn">
                        <div class="quick-action-icon blue">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="quick-action-content">
                            <h4>Register Patient</h4>
                            <p>Add new patient record</p>
                        </div>
                    </a>
                    
                    <a href="<?= BASE_URL ?>/reports/create" class="quick-action-btn">
                        <div class="quick-action-icon green">
                            <i class="fas fa-file-medical"></i>
                        </div>
                        <div class="quick-action-content">
                            <h4>Create Report</h4>
                            <p>Generate new test report</p>
                        </div>
                    </a>
                    
                    <a href="<?= BASE_URL ?>/reports?status=pending" class="quick-action-btn">
                        <div class="quick-action-icon purple">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <div class="quick-action-content">
                            <h4>Review Reports</h4>
                            <p><?= $stats['pending_reports'] ?? 0 ?> pending review</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Pending Reports -->
        <div class="card">
            <div class="card-header">
                <h3>Pending Reports</h3>
                <a href="<?= BASE_URL ?>/reports?status=pending" class="view-all">View All <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Report ID</th>
                            <th>Patient</th>
                            <th>Test Name</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($pending_reports)): ?>
                            <?php foreach ($pending_reports as $report): ?>
                                <tr>
                                    <td><?= htmlspecialchars($report['report_number']) ?></td>
                                    <td>
                                        <div class="patient-info">
                                            <div class="patient-avatar">
                                                <?= strtoupper(substr($report['patient_name'], 0, 1)) ?>
                                            </div>
                                            <div class="patient-details">
                                                <h4><?= htmlspecialchars($report['patient_name']) ?></h4>
                                                <p><?= htmlspecialchars($report['patient_id']) ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars($report['test_name']) ?></td>
                                    <td><?= date('M d, Y', strtotime($report['created_at'])) ?></td>
                                    <td><span class="badge pending">Pending</span></td>
                                    <td>
                                        <a href="<?= BASE_URL ?>/reports/<?= $report['id'] ?>" class="action-btn">
                                            Review
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; color: #6b7280; padding: 32px;">
                                    No pending reports
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script>
        // Prevent back button after logout
        if (window.history && window.history.pushState) {
            window.history.pushState('forward', null, '');
            window.addEventListener('popstate', function() {
                window.history.pushState('forward', null, '');
            });
        }
    </script>

    <!-- Session Timeout Script -->
    <?php includeSessionTimeout(); ?>
</body>
</html>