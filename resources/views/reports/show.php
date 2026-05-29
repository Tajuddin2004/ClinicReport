<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['user'])) { header('Location: ' . BASE_URL . '/login'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Report - <?= htmlspecialchars($report['report_number']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 15px;
        }

        /* ── A4 page wrapper ── */
        .report-container {
            max-width: 210mm;
            margin: 20px auto;
            background: white;
            padding: 12mm 12mm 0 12mm;   /* no bottom padding — footer handles it */
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;

            /* Flex column so footer is pushed to bottom */
            display: flex;
            flex-direction: column;
            min-height: 297mm;           /* A4 height on screen */
        }

        /* ── Decorative background blobs ── */
        .report-container::before {
            content: '';
            position: absolute;
            top: -50px; right: -80px;
            width: 250px; height: 250px;
            background: linear-gradient(135deg, rgba(99,102,241,.12), rgba(139,92,246,.18));
            border-radius: 50%;
            z-index: 0;
        }
        .report-container::after {
            content: '';
            position: absolute;
            bottom: 60px; right: -100px;
            width: 250px; height: 250px;
            background: linear-gradient(135deg, rgba(236,72,153,.12), rgba(219,39,119,.18));
            border-radius: 50%;
            z-index: 0;
        }
        .gradient-circle-1 {
            position: absolute;
            top: 60px; left: -80px;
            width: 220px; height: 220px;
            background: linear-gradient(135deg, rgba(16,185,129,.25), rgba(5,150,105,.35));
            border-radius: 50%;
            z-index: 0;
        }
        .gradient-circle-2 {
            position: absolute;
            top: 150px; right: -90px;
            width: 200px; height: 200px;
            background: linear-gradient(135deg, rgba(59,130,246,.25), rgba(37,99,235,.35));
            border-radius: 50%;
            z-index: 0;
        }

        /* ── Main content area ── */
        .content-wrapper {
            position: relative;
            z-index: 1;
            flex: 1;                     /* grows to push footer down */
        }

        /* ── Clinic Header ── */
        .clinic-header {
            text-align: center;
            border-bottom: 2px solid #4a5d7c;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }
        .clinic-name {
            font-size: 26px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 3px;
        }
        .clinic-subtitle {
            font-size: 14px;
            color: #5a6c7d;
            margin-bottom: 5px;
        }
        .clinic-contact {
            font-size: 12px;
            color: #7f8c8d;
            line-height: 1.4;
        }

        /* ── Patient Info ── */
        .patient-info {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 12px;
        }
        .section-header {
            font-size: 15px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
            padding-bottom: 5px;
            border-bottom: 1px solid #e0e0e0;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 10px 15px;
        }
        .info-item { margin-bottom: 4px; }
        .info-label {
            font-size: 10px;
            color: #6c757d;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 2px;
            letter-spacing: 0.3px;
        }
        .info-value {
            font-size: 13px;
            color: #2c3e50;
            font-weight: 600;
        }

        /* ── Test Info Bar ── */
        .test-info {
            background: #f0f4f8;
            padding: 10px 12px;
            border-radius: 6px;
            margin-bottom: 12px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 12px;
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            background: #d4edda;
            color: #155724;
        }
        .status-badge.draft    { background: #fef3c7; color: #92400e; }
        .status-badge.approved { background: #dbeafe; color: #1e40af; }
        .status-badge.finalized{ background: #d4edda; color: #155724; }

        /* ── Results Table ── */
        .results-section { margin-bottom: 15px; }
        .results-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        .results-table thead { background: #f8f9fa; }
        .results-table th {
            padding: 7px 8px;
            text-align: left;
            font-size: 11px;
            color: #6c757d;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.3px;
            border-bottom: 2px solid #dee2e6;
        }
        .results-table td {
            padding: 8px;
            font-size: 13px;
            color: #2c3e50;
            border-bottom: 1px solid #e9ecef;
            line-height: 1.3;
        }
        .result-value {
            color: #5b7cb8;
            font-weight: 600;
            font-size: 14px;
        }

        /* ════════════════════════════════════════
           FOOTER — stuck to bottom, minimal height
           ════════════════════════════════════════ */
        .report-footer {
            position: relative;
            z-index: 1;
            margin-top: auto;            /* pushes to bottom inside flex */
            border-top: 2px solid #4a5d7c;
            background: white;
        }

        /* Row 1: Signature + Disclaimer + QR (reordered) */
        .footer-main {
            display: grid;
            grid-template-columns: auto 1fr auto;
            align-items: flex-end;
            gap: 12px;
            padding: 10px 0 8px;
        }

        /* Signature block - now on LEFT */
        .footer-signature {
            text-align: left;
            min-width: 130px;
        }
        .footer-signature img {
            width: auto;
            max-width: 110px;
            max-height: 55px;
            object-fit: contain;
            display: block;
            margin-bottom: 6px;
        }
        .footer-signature .doc-name {
            font-family: 'Georgia', serif;
            font-size: 13px;
            font-weight: 700;
            color: #d32f2f;
        }
        .footer-signature .doc-qual {
            font-size: 10px;
            color: #2c3e50;
            font-weight: 500;
        }

        /* Middle disclaimer */
        .footer-disclaimer {
            font-size: 10px;
            color: #6c757d;
            line-height: 1.6;
            padding: 0 8px;
            text-align: center;
            align-self: center;
        }

        /* QR block - now on RIGHT */
        .footer-qr {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
        }
        .footer-qr img,
        .footer-qr .qr-placeholder {
            width: 80px;
            height: 80px;
            border: 2px solid #6366f1;
            border-radius: 6px;
        }
        .footer-qr .qr-placeholder {
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            color: #999;
        }
        .footer-qr span {
            font-size: 9px;
            color: #6c757d;
            font-weight: 600;
        }

        /* Row 2: System info — bold, 2-line highlight with border-top */
        .footer-sysinfo {
            border-top: 1.5px solid #e0e0e0;
            padding: 6px 0 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .footer-sysinfo .sys-left {
            font-size: 11px;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.7;
        }
        .footer-sysinfo .sys-left span {
            display: block;
            font-size: 10px;
            font-weight: 600;
            color: #6366f1;
        }
        .footer-sysinfo .sys-right {
            font-size: 10px;
            color: #64748b;
            text-align: right;
            line-height: 1.7;
            font-weight: 500;
        }
        .footer-sysinfo .sys-right strong {
            color: #1e293b;
        }

        /* ── Action buttons (screen only) ── */
        .action-bar {
            position: fixed;
            top: 15px; right: 15px;
            z-index: 1000;
            display: flex;
            gap: 8px;
        }
        .btn {
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: none;
            cursor: pointer;
            font-size: 12px;
        }
        .btn-primary  { background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; }
        .btn-secondary{ background: white; color: #6366f1; border: 2px solid #6366f1; }

        /* ════════════════════════════════════════
           PRINT STYLES — force ALL CSS to print
           ════════════════════════════════════════ */
        @media print {
            /* ★ Master switch: force ALL colors, backgrounds, gradients to print */
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

            .no-print { display: none !important; }

            body {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .report-container {
                box-shadow: none !important;
                margin: 0 !important;
                width: 210mm !important;
                max-width: 210mm !important;
                min-height: 297mm !important;
                padding: 10mm 12mm 0 12mm !important;
                display: flex !important;
                flex-direction: column !important;
                overflow: hidden !important;
                position: relative !important;
            }

            .content-wrapper { flex: 1 !important; }

            .report-footer {
                margin-top: auto !important;
                page-break-inside: avoid !important;
            }

            .results-table               { page-break-inside: auto; }
            .results-table tr            { page-break-inside: avoid; page-break-after: auto; }
            .results-table thead         { display: table-header-group; }

            /* ★ Force decorative gradient blobs to print */
            .gradient-circle-1,
            .gradient-circle-2,
            .report-container::before,
            .report-container::after {
                display: block !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            /* ★ Force ALL section backgrounds to print */
            .patient-info {
                background: #f8f9fa !important;
            }
            .test-info {
                background: #f0f4f8 !important;
            }
            .results-table thead {
                background: #f8f9fa !important;
            }
            .results-table th {
                color: #6c757d !important;
                border-bottom: 2px solid #dee2e6 !important;
            }
            .results-table td {
                border-bottom: 1px solid #e9ecef !important;
            }

            /* ★ Force status badge colors to print */
            .status-badge {
                background: #d4edda !important;
                color: #155724 !important;
            }
            .status-badge.draft {
                background: #fef3c7 !important;
                color: #92400e !important;
            }
            .status-badge.approved {
                background: #dbeafe !important;
                color: #1e40af !important;
            }
            .status-badge.finalized {
                background: #d4edda !important;
                color: #155724 !important;
            }

            /* ★ Force result value color */
            .result-value {
                color: #5b7cb8 !important;
            }

            /* ★ Force section header borders */
            .section-header {
                color: #2c3e50 !important;
                border-bottom: 1px solid #e0e0e0 !important;
            }

            /* ★ Force clinic header border */
            .clinic-header {
                border-bottom: 2px solid #4a5d7c !important;
            }

            /* ★ Force footer borders and backgrounds */
            .report-footer {
                border-top: 2px solid #4a5d7c !important;
                background: white !important;
            }
            .footer-sysinfo {
                border-top: 1.5px solid #e0e0e0 !important;
            }
            .footer-sysinfo .sys-left span {
                color: #6366f1 !important;
            }
            .footer-signature .doc-name {
                color: #d32f2f !important;
            }
            .footer-qr img,
            .footer-qr .qr-placeholder {
                border: 2px solid #6366f1 !important;
            }
        }

        @page {
            size: A4 portrait;
            margin: 0;
        }
    </style>
</head>
<body>

    <!-- Action buttons (screen only) -->
    <div class="action-bar no-print">
        <?php if ($report['status'] !== 'finalized'): ?>
        <a href="<?= BASE_URL ?>/reports/<?= $report['id'] ?>/edit" class="btn btn-secondary">✏️ Edit</a>
        <?php endif; ?>
        <button onclick="window.print()" class="btn btn-primary">🖨️ Print Color</button>
        <?php if ($report['status'] === 'finalized' && !empty($report['verification_token'])): ?>
        <a href="<?= BASE_URL ?>/view-report/<?= htmlspecialchars($report['verification_token']) ?>/print-bw" class="btn btn-secondary" target="_blank">🖨️ Print B&W</a>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/reports" class="btn btn-secondary">← Back</a>
    </div>

    <?php
    /* ── Flash messages & pre-finalize checklist ── */
    if (isset($_SESSION['error']) || isset($_SESSION['success']) || $report['status'] !== 'finalized'): ?>
    <div class="no-print">
    <?php if (isset($_SESSION['error'])): ?>
    <div style="margin:0 0 12px;padding:14px 18px;background:#fee2e2;border:1px solid #fca5a5;border-radius:10px;color:#991b1b;font-size:14px;font-weight:500;line-height:1.6;">
        <strong><i class="fas fa-exclamation-circle"></i> Error:</strong><br>
        <?= htmlspecialchars($_SESSION['error']) ?>
    </div>
    <?php unset($_SESSION['error']); endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
    <div style="margin:0 0 12px;padding:14px 18px;background:#d1fae5;border:1px solid #6ee7b7;border-radius:10px;color:#065f46;font-size:14px;font-weight:500;">
        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($_SESSION['success']) ?>
    </div>
    <?php unset($_SESSION['success']); endif; ?>

    <?php if ($report['status'] !== 'finalized'):
        $checks = [];
        $missingResults = array_filter($testResults, fn($r) => trim($r['result_value'] ?? '') === '');
        if (!empty($missingResults)) {
            $names = array_column(array_values($missingResults), 'parameter_name');
            $checks[] = ['ok' => false, 'msg' => 'Results missing: <strong>' . implode(', ', $names) . '</strong>'];
        } else {
            $checks[] = ['ok' => true, 'msg' => 'All test results filled'];
        }
        if (empty($report['sample_collection_date'])) {
            $checks[] = ['ok' => false, 'msg' => 'Sample collection date not set'];
        } else {
            $checks[] = ['ok' => true, 'msg' => 'Sample collection date set'];
        }
        if ($report['payment_status'] === 'unpaid') {
            $checks[] = ['ok' => false, 'msg' => 'Payment is still <strong>unpaid</strong>'];
        } else {
            $checks[] = ['ok' => true, 'msg' => 'Payment: ' . ucfirst($report['payment_status'])];
        }
        if (empty($report['doctor_id'])) {
            $checks[] = ['ok' => false, 'msg' => 'No signing doctor assigned — <a href="<?= BASE_URL ?>/settings?tab=report" style="color:#b45309;">set one in Settings</a>'];
        } else {
            $checks[] = ['ok' => true, 'msg' => 'Signing doctor: <strong>' . htmlspecialchars($report['doctor_name'] ?? '') . '</strong>'];
        }
        $allOk = !in_array(false, array_column($checks, 'ok'));
    ?>
    <div style="margin:0 0 12px;padding:14px 18px;border:1px solid <?= $allOk ? '#6ee7b7' : '#fde68a' ?>;border-radius:10px;background:<?= $allOk ? '#f0fdf4' : '#fffbeb' ?>;font-size:13px;">
        <div style="font-weight:700;margin-bottom:8px;color:<?= $allOk ? '#065f46' : '#92400e' ?>;">
            <i class="fas fa-<?= $allOk ? 'check-circle' : 'clipboard-list' ?>"></i>
            <?= $allOk ? '✅ Ready to finalize!' : 'Complete before finalizing:' ?>
        </div>
        <ul style="margin:0;padding-left:20px;line-height:2;">
        <?php foreach ($checks as $c): ?>
            <li style="color:<?= $c['ok'] ? '#16a34a' : '#b45309' ?>;"><?= $c['ok'] ? '✔' : '✘' ?> <?= $c['msg'] ?></li>
        <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
    </div><!-- /.no-print -->
    <?php endif; ?>


    <!-- ═══════════════════════════════════════ -->
    <!--              A4 PAGE                    -->
    <!-- ═══════════════════════════════════════ -->
    <div class="report-container">
        <div class="gradient-circle-1"></div>
        <div class="gradient-circle-2"></div>

        <!-- ── CONTENT WRAPPER (grows, pushes footer down) ── -->
        <div class="content-wrapper">

            <!-- Clinic Header -->
            <div class="clinic-header">
                <div class="clinic-name"><?= htmlspecialchars($settings['clinic_name'] ?? 'MEDILAB DIAGNOSTIC CENTER') ?></div>
                <div class="clinic-subtitle"><?= htmlspecialchars($settings['clinic_tagline'] ?? 'Advanced Clinical Laboratory & Diagnostic Services') ?></div>
                <div class="clinic-contact">
                    <?= htmlspecialchars($settings['clinic_address'] ?? '123 Medical Plaza, Healthcare District') ?>
                    &nbsp;|&nbsp; Phone: <?= htmlspecialchars($settings['clinic_phone'] ?? '+91 9876543210') ?>
                    &nbsp;|&nbsp; Email: <?= htmlspecialchars($settings['clinic_email'] ?? 'info@medilab.com') ?>
                </div>
            </div>

            <!-- Patient Information -->
            <div class="patient-info">
                <div class="section-header">👤 Patient Information</div>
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
                        <div class="info-value"><?= htmlspecialchars($report['age']) ?> yrs / <?= ucfirst(htmlspecialchars($report['gender'])) ?></div>
                    </div>
                    <?php if (!empty($report['mobile'])): ?>
                    <div class="info-item">
                        <div class="info-label">Mobile</div>
                        <div class="info-value"><?= htmlspecialchars($report['mobile']) ?></div>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($report['email'])): ?>
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div class="info-value"><?= htmlspecialchars($report['email']) ?></div>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($report['address'])): ?>
                    <div class="info-item">
                        <div class="info-label">Address</div>
                        <div class="info-value"><?= htmlspecialchars($report['address']) ?></div>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($report['referred_by'])): ?>
                    <div class="info-item">
                        <div class="info-label">Referred By</div>
                        <div class="info-value"><?= htmlspecialchars($report['referred_by']) ?></div>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($report['sample_collection_date'])): ?>
                    <div class="info-item">
                        <div class="info-label">Sample Collection Date</div>
                        <div class="info-value"><?= date('d M Y', strtotime($report['sample_collection_date'])) ?></div>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($report['sample_type'])): ?>
                    <div class="info-item">
                        <div class="info-label">Sample Type</div>
                        <div class="info-value"><?= htmlspecialchars($report['sample_type']) ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Test Information -->
            <div class="test-info">
                <div class="info-item">
                    <div class="info-label">Test Name</div>
                    <div class="info-value"><?= htmlspecialchars($report['test_name']) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Report ID</div>
                    <div class="info-value"><?= htmlspecialchars($report['report_number']) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Report Date</div>
                    <div class="info-value"><?= date('d M Y', strtotime($report['created_at'])) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Status</div>
                    <div class="status-badge <?= $report['status'] ?>">✓ <?= ucfirst($report['status']) ?></div>
                </div>
            </div>

            <!-- Test Results Table -->
            <?php if (!empty($testResults)): ?>
            <div class="results-section">
                <div class="section-header">📋 Test Results</div>
                <table class="results-table">
                    <thead>
                        <tr>
                            <th>Parameter</th>
                            <th>Result</th>
                            <th>Normal Range</th>
                            <th>Unit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($testResults as $result): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($result['parameter_name']) ?></strong></td>
                            <td class="result-value"><?= htmlspecialchars($result['result_value'] ?: '-') ?></td>
                            <td><?= htmlspecialchars($result['normal_range'] ?: '-') ?></td>
                            <td><?= htmlspecialchars($result['unit'] ?: '-') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

        </div><!-- /.content-wrapper -->


        <!-- ════════════════════════════════════════
             FOOTER — minimal, stuck to page bottom
             ════════════════════════════════════════ -->
        <div class="report-footer">

            <!-- Row 1: Signature | Disclaimer | QR (REORDERED) -->
            <div class="footer-main">

                <!-- Doctor Signature (NOW ON LEFT) -->
                <div class="footer-signature">
                    <?php
                    // Only use signature from the linked doctor — no random fallback
                    $docSigFile = !empty($report['doctor_signature']) ? $report['doctor_signature'] : '';
                    $sigUrl     = '';
                    if ($docSigFile) {
                        $sigPath = BASE_PATH . '/public/images/' . $docSigFile;
                        if (file_exists($sigPath)) {
                            $sigUrl = BASE_URL . '/public/images/' . htmlspecialchars($docSigFile);
                        }
                    }
                    $docName = trim($report['doctor_name'] ?? '');
                    $docQual = trim($report['doctor_qual'] ?? '');
                    ?>
                    <?php if ($docName || $sigUrl): ?>
                        <div style="font-size:9px;color:#6b7280;font-weight:600;text-transform:uppercase;letter-spacing:.4px;margin-bottom:4px;">Signing Doctor</div>
                        <?php if ($sigUrl): ?>
                            <img src="<?= $sigUrl ?>" alt="Doctor Signature">
                        <?php endif; ?>
                        <?php if ($docName): ?>
                            <div class="doc-name"><?= htmlspecialchars($docName) ?></div>
                        <?php endif; ?>
                        <?php if ($docQual): ?>
                            <div class="doc-qual"><?= htmlspecialchars($docQual) ?></div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div style="font-size:10px;color:#9ca3af;font-style:italic;">No doctor assigned</div>
                    <?php endif; ?>
                </div>

                <!-- Disclaimer (MIDDLE) -->
                <div class="footer-disclaimer">
                    This report is generated electronically and is valid without a physical signature.<br>
                    Results are confidential and intended solely for the named patient. For medical advice, consult your physician.<br>
                    Generated on <?= date('d M Y, h:i A') ?>
                </div>

                <!-- QR Code (NOW ON RIGHT) -->
                <div class="footer-qr">
                    <?php if ($report['status'] === 'finalized' && !empty($report['verification_token'])): ?>
                        <?php
                        // Use full app URL from config for QR code
                        $appConfig  = require CONFIG_PATH . '/app.php';
                        $publicUrl  = $appConfig['url'] . '/view-report/' . $report['verification_token'];
                        $qrCodeUrl  = 'https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=' . urlencode($publicUrl);
                        ?>
                        <img src="<?= $qrCodeUrl ?>" alt="Verification QR">
                    <?php else: ?>
                        <div class="qr-placeholder">QR Code</div>
                    <?php endif; ?>
                    <span>Scan to verify</span>
                </div>

            </div><!-- /.footer-main -->

            <!-- Row 2: System info — bold, 2-line, border-top highlight -->
            <div class="footer-sysinfo">
                <div class="sys-left">
                    <?= htmlspecialchars($settings['system_name'] ?? 'Clinic-Report Management System') ?>
                    <span>Developed by <?= htmlspecialchars($settings['developer_name'] ?? 'SK TAUDDIN') ?></span>
                </div>
                <div class="sys-right">
                    <strong><?= htmlspecialchars($settings['developer_email'] ?? '') ?></strong>
                    <?php if (!empty($settings['developer_phone'])): ?>
                    &nbsp;|&nbsp; <?= htmlspecialchars($settings['developer_phone']) ?>
                    <?php endif; ?>
                    <?php if (!empty($settings['developer_website'])): ?>
                    <br><?= htmlspecialchars($settings['developer_website']) ?>
                    <?php endif; ?>
                </div>
            </div>

        </div><!-- /.report-footer -->

    </div><!-- /.report-container -->

    <?php includeSessionTimeout(); ?>
</body>
</html>