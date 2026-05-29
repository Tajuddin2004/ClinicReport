<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report - <?= htmlspecialchars($report['report_number']) ?> (B&W Data Only)</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 15px;
            color: #000;
        }

        /* ── A4 page wrapper — EXACT same as color report ── */
        .report-container {
            max-width: 210mm;
            margin: 20px auto;
            background: white;
            padding: 12mm 12mm 0 12mm;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            position: relative;
            display: flex;
            flex-direction: column;
            min-height: 297mm;
        }

        .content-wrapper {
            position: relative;
            z-index: 1;
            flex: 1;
        }

        /* ── Clinic Header placeholder — same height as color version, no content ── */
        .clinic-header-spacer {
            padding-bottom: 12px;
            margin-bottom: 15px;
            /* Matches the color report header height:
               clinic-name 26px + margin 3px + subtitle 14px + margin 5px + contact 12px*1.4lh + border + paddingBottom */
            min-height: 88px;
        }

        /* ── Patient Info — NO border, same padding/margin as color ── */
        .patient-info {
            background: transparent;
            padding: 12px;
            border-radius: 0;
            margin-bottom: 12px;
        }

        .section-header {
            font-size: 15px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
            padding-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .emoji-space {
            display: inline-block;
            visibility: hidden;
            font-style: normal;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 10px 15px;
        }

        .info-item {
            margin-bottom: 4px;
        }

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

        /* ── Test Info Bar — NO border/bg, same grid ── */
        .test-info {
            padding: 10px 12px;
            margin-bottom: 12px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 12px;
        }

        /* ── Results Table — same column widths, no row borders ── */
        .results-section {
            margin-bottom: 15px;
        }

        .results-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .results-table thead {
            background: transparent;
        }

        .results-table th {
            padding: 7px 8px;
            text-align: left;
            font-size: 11px;
            color: #000;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .results-table td {
            padding: 8px;
            font-size: 13px;
            color: #2c3e50;
            border-bottom: 1px solid #999;
            line-height: 1.3;
        }

        .result-value {
            color: #2c3e50;
            font-weight: 600;
            font-size: 14px;
        }

        /* ── Remarks ── */
        .remarks-section {
            margin-bottom: 15px;
            padding: 0 12px;
        }

        /* ── Footer — same layout, no top border ── */
        .report-footer {
            position: relative;
            z-index: 1;
            margin-top: auto;
        }

        .footer-main {
            display: grid;
            grid-template-columns: auto 1fr auto;
            align-items: flex-end;
            gap: 12px;
            padding: 10px 0 8px;
        }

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
            filter: grayscale(100%);
        }

        .footer-signature .doc-name {
            font-family: 'Georgia', serif;
            font-size: 13px;
            font-weight: 700;
            color: #000;
        }

        .footer-signature .doc-qual {
            font-size: 10px;
            color: #2c3e50;
            font-weight: 500;
        }

        .footer-disclaimer {
            font-size: 10px;
            color: #6c757d;
            line-height: 1.6;
            padding: 0 8px;
            text-align: center;
            align-self: center;
        }

        .footer-qr {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
        }

        .footer-qr img {
            width: 80px;
            height: 80px;
        }

        .footer-qr span {
            font-size: 9px;
            color: #6c757d;
            font-weight: 600;
        }

        .footer-sysinfo {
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
            color: #555;
        }

        .footer-sysinfo .sys-right {
            font-size: 10px;
            color: #64748b;
            text-align: right;
            line-height: 1.7;
            font-weight: 500;
        }

        /* ── Action bar ── */
        .action-bar {
            position: fixed;
            top: 15px;
            right: 15px;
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

        .btn-primary {
            background: #333;
            color: white;
        }

        .btn-secondary {
            background: white;
            color: #333;
            border: 2px solid #333;
        }

        /* ════════════════════════════════════════
           PRINT
           ════════════════════════════════════════ */
        @media print {
            .no-print {
                display: none !important;
            }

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
            }

            .content-wrapper {
                flex: 1 !important;
            }

            .report-footer {
                margin-top: auto !important;
                page-break-inside: avoid !important;
            }

            .results-table {
                page-break-inside: auto;
            }

            .results-table tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            .results-table thead {
                display: table-header-group;
            }
        }

        @page {
            size: A4 portrait;
            margin: 0;
        }
    </style>
</head>

<body>

    <div class="action-bar no-print">
        <button onclick="window.print()" class="btn btn-primary">🖨️ Print B&W</button>
        <button onclick="window.close()" class="btn btn-secondary">✕ Close</button>
    </div>

    <div class="report-container">
        <div class="content-wrapper">

            <!-- Clinic Header SPACER — same height as colored header, no text -->
            <div class="clinic-header-spacer"></div>

            <!-- Patient Information -->
            <div class="patient-info">
                <div class="section-header"><span class="emoji-space">👤</span> Patient Information</div>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Patient Name</div>
                        <div class="info-value"><?= htmlspecialchars($report['patient_name']) ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Patient ID</div>
                        <div class="info-value"><?= htmlspecialchars($report['patient_id'] ?? '') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Age / Gender</div>
                        <div class="info-value"><?= htmlspecialchars($report['age']) ?> yrs /
                            <?= ucfirst(htmlspecialchars($report['gender'])) ?></div>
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
                    <div class="info-value" style="min-height:28px;display:inline-flex;align-items:center;">&nbsp;</div>
                </div>
            </div>

            <!-- Test Results Table -->
            <?php if (!empty($testResults)): ?>
                <div class="results-section">
                    <div class="section-header"><span class="emoji-space">📋</span> Test Results</div>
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

            <!-- Remarks -->
            <?php if (!empty($report['remarks'])): ?>
                <div class="remarks-section">
                    <div class="section-header">Remarks</div>
                    <p style="font-size:12px;color:#333;line-height:1.5;"><?= nl2br(htmlspecialchars($report['remarks'])) ?>
                    </p>
                </div>
            <?php endif; ?>

        </div><!-- /.content-wrapper -->

        <!-- FOOTER -->
        <div class="report-footer">
            <div class="footer-main">

                <!-- Doctor Signature -->
                <div class="footer-signature">
                    <?php
                    $docSigFile = !empty($report['doctor_signature']) ? $report['doctor_signature'] : '';
                    $sigUrl = '';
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
                        <div
                            style="font-size:9px;color:#6b7280;font-weight:600;text-transform:uppercase;letter-spacing:.4px;margin-bottom:4px;">
                            Signing Doctor</div>
                        <?php if ($sigUrl): ?>
                            <img src="<?= $sigUrl ?>" alt="Doctor Signature">
                        <?php endif; ?>
                        <?php if ($docName): ?>
                            <div class="doc-name"><?= htmlspecialchars($docName) ?></div>
                        <?php endif; ?>
                        <?php if ($docQual): ?>
                            <div class="doc-qual"><?= htmlspecialchars($docQual) ?></div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <!-- Disclaimer -->
                <div class="footer-disclaimer">
                    This report is generated electronically and is valid without a physical signature.<br>
                    Results are confidential and intended solely for the named patient. For medical advice, consult your
                    physician.<br>
                    Generated on <?= date('d M Y, h:i A') ?>
                </div>

                <!-- QR Code -->
                <div class="footer-qr">
                    <?php if (!empty($report['verification_token'])): ?>
                        <?php
                        // Use full app URL from config for QR code
                        $appConfig = require CONFIG_PATH . '/app.php';
                        $publicUrl = $appConfig['url'] . '/view-report/' . $report['verification_token'];
                        $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=' . urlencode($publicUrl);
                        ?>
                        <img src="<?= $qrCodeUrl ?>" alt="Verification QR">
                    <?php endif; ?>
                    <span>Scan to verify</span>
                </div>

            </div>

            <!-- System info row -->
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

    <script>
        window.addEventListener('load', function () {
            setTimeout(function () { window.print(); }, 500);
        });
    </script>

</body>

</html>