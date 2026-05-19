<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colour Print Template - <?= htmlspecialchars($settings['clinic_name'] ?? 'Clinic Report') ?></title>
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
        }

        /* ── A4 page wrapper — EXACT same as color/bw report ── */
        .report-container {
            max-width: 210mm;
            margin: 20px auto;
            background: white;
            padding: 12mm 12mm 0 12mm;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            min-height: 297mm;
        }

        /* ── Decorative background blobs (NOT on B&W) ── */
        .report-container::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -80px;
            width: 250px;
            height: 250px;
            background: linear-gradient(135deg, rgba(99, 102, 241, .12), rgba(139, 92, 246, .18));
            border-radius: 50%;
            z-index: 0;
        }

        .report-container::after {
            content: '';
            position: absolute;
            bottom: 60px;
            right: -100px;
            width: 250px;
            height: 250px;
            background: linear-gradient(135deg, rgba(236, 72, 153, .12), rgba(219, 39, 119, .18));
            border-radius: 50%;
            z-index: 0;
        }

        .gradient-circle-1 {
            position: absolute;
            top: 60px;
            left: -80px;
            width: 220px;
            height: 220px;
            background: linear-gradient(135deg, rgba(16, 185, 129, .25), rgba(5, 150, 105, .35));
            border-radius: 50%;
            z-index: 0;
        }

        .gradient-circle-2 {
            position: absolute;
            top: 150px;
            right: -90px;
            width: 200px;
            height: 200px;
            background: linear-gradient(135deg, rgba(59, 130, 246, .25), rgba(37, 99, 235, .35));
            border-radius: 50%;
            z-index: 0;
        }

        .content-wrapper {
            position: relative;
            z-index: 1;
            flex: 1;
        }

        /* ── CLINIC HEADER — full text, NOT on B&W ── */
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

        /* ── PATIENT INFO SECTION ──
           B&W prints: section-header text, labels, data
           Template prints: gray background, 👤 emoji, bottom-border under header ── */
        .patient-info {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 12px;
            border: 1.5px solid #6366f1;
        }

        .section-header {
            font-size: 15px;
            font-weight: 600;
            color: transparent;
            /* hide text — B&W prints it */
            margin-bottom: 8px;
            padding-bottom: 5px;
            border-bottom: 1px solid #e0e0e0;
            /* border NOT on B&W */
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .section-header .emoji {
            color: initial;
            /* only the emoji is visible */
            font-style: normal;
        }

        /* Same grid layout as B&W so backgrounds align */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 10px 15px;
        }

        /* Each cell matches the height of a label+value pair in B&W */
        .info-cell {
            height: 34px;
            /* matches: info-label(~14px) + info-value(~22px) */
        }

        /* ── TEST INFO BAR ──
           B&W prints: labels + values
           Template prints: blue-gray background, status badge shape ── */
        .test-info {
            background: #f0f4f8;
            padding: 10px 12px;
            border-radius: 6px;
            margin-bottom: 12px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 12px;
            align-items: end;
            border: 1.5px solid #6366f1;
        }

        /* Spacer cells: same height as label+value (B&W prints those) */
        .test-cell {
            height: 42px;
        }

        /* Status badge — visible on template (B&W leaves this space blank) */
        .status-badge-shape {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            background: #d4edda;
            color: #155724;
            min-height: 28px;
            width: 70%;
        }

        /* ── RESULTS TABLE ──
           B&W prints: section-header text, th labels, td data
           Template prints: 📋 emoji, thead background, row separator lines ── */
        .results-section {
            margin-bottom: 15px;
        }

        .results-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .results-table thead {
            background: #f8f9fa;
        }

        .results-table th {
            padding: 7px 8px;
            border-bottom: 2px solid #6366f1;
            /* No text — B&W prints PARAMETER / RESULT / NORMAL RANGE / UNIT */
            color: transparent;
            font-size: 11px;
        }

        .results-table td {
            padding: 8px;
            height: 34px;
            /* same row height as B&W */
        }

        /* ── FOOTER ──
           B&W prints: signature, disclaimer, QR image, sysinfo
           Template prints: only the top-border line ── */
        .report-footer {
            position: relative;
            z-index: 1;
            margin-top: auto;
            border-top: 2px solid #4a5d7c;
            /* NOT on B&W */
        }

        /* The rest of footer is transparent spacers matching B&W heights */
        .footer-main {
            display: grid;
            grid-template-columns: auto 1fr auto;
            align-items: flex-end;
            gap: 12px;
            padding: 10px 0 8px;
        }

        /* B&W sig area spacer */
        .footer-sig-spacer {
            min-width: 130px;
            height: 94px;
        }

        .footer-disc-spacer {
            height: 60px;
        }

        /* B&W QR spacer */
        .footer-qr-spacer {
            width: 80px;
            height: 98px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
        }

        .footer-qr-box {
            width: 82px;
            height: 82px;
            border: 3px solid #6366f1;
            border-radius: 6px;
            background: #f0f0f0;

        }

        /* B&W sysinfo: 2 text lines at ~36px + padding 14px = 50px total (border-box) */
        .footer-sysinfo-spacer {
            border-top: 1.5px solid #e0e0e0;
            /* NOT on B&W */
            padding: 6px 0 8px;
            min-height: 50px;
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
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
        }

        .btn-secondary {
            background: white;
            color: #6366f1;
            border: 2px solid #6366f1;
        }

        /* ════════════════════════════════════════
           PRINT
           ════════════════════════════════════════ */
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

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
                overflow: hidden !important;
                position: relative !important;
            }

            .content-wrapper {
                flex: 1 !important;
            }

            .report-footer {
                margin-top: auto !important;
                page-break-inside: avoid !important;
            }

            .results-table tbody tr {
                page-break-inside: avoid;
            }

            .results-table thead {
                display: table-header-group;
            }

            /* Force blobs and backgrounds to print */
            .gradient-circle-1,
            .gradient-circle-2,
            .report-container::before,
            .report-container::after {
                display: block !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .patient-info {
                background: #f8f9fa !important;
                -webkit-print-color-adjust: exact !important;
            }

            .test-info {
                background: #f0f4f8 !important;
                -webkit-print-color-adjust: exact !important;
            }

            .results-table thead {
                background: #f8f9fa !important;
                -webkit-print-color-adjust: exact !important;
            }

            .status-badge-shape {
                background: #d4edda !important;
                -webkit-print-color-adjust: exact !important;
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
        <button onclick="window.print()" class="btn btn-primary">🖨️ Print Template</button>
        <button onclick="window.close()" class="btn btn-secondary">✕ Close</button>
    </div>

    <div class="report-container">
        <div class="gradient-circle-1"></div>
        <div class="gradient-circle-2"></div>

        <div class="content-wrapper">

            <!-- ① CLINIC HEADER — full, NOT on B&W -->
            <div class="clinic-header">
                <div class="clinic-name">


                    <?= htmlspecialchars($settings['clinic_name'] ?? 'MEDILAB DIAGNOSTIC CENTER') ?>
                </div>
                <div class="clinic-subtitle">
                    <?= htmlspecialchars($settings['clinic_tagline'] ?? 'Advanced Clinical Laboratory & Diagnostic Services') ?>
                </div>
                <div class="clinic-contact">
                    <?= htmlspecialchars($settings['clinic_address'] ?? '123 Medical Plaza, Healthcare District, City - 123456') ?>
                    &nbsp;|&nbsp; Phone: <?= htmlspecialchars($settings['clinic_phone'] ?? '+91 9876543210') ?>
                    &nbsp;|&nbsp; Email: <?= htmlspecialchars($settings['clinic_email'] ?? 'info@medilab.com') ?>
                </div>
            </div>

            <!-- ② PATIENT INFO — gray bg + 👤 emoji + section underline; B&W prints the text/labels/data -->
            <div class="patient-info">
                <div class="section-header">
                    <span class="emoji">👤</span>
                    <!-- "Patient Information" text is transparent here; B&W prints it -->
                    Patient Information
                </div>
                <!-- Grid spacers matching the height of label+value cells in B&W -->
                <div class="info-grid">
                    <div class="info-cell"></div>
                    <div class="info-cell"></div>
                    <div class="info-cell"></div>
                    <div class="info-cell"></div>
                    <div class="info-cell"></div>
                    <div class="info-cell"></div>
                    <div class="info-cell"></div>
                    <div class="info-cell"></div>
                </div>
            </div>

            <!-- ③ TEST INFO BAR — blue-gray bg + status badge colour; B&W prints labels/values -->
            <div class="test-info">
                <div class="test-cell"></div>
                <div class="test-cell"></div>
                <div class="test-cell"></div>
                <div class="test-cell" style="display:flex;align-items:center;padding-top:8px;">
                    <div class="status-badge-shape">&#10003; Finalized</div>
                </div>
            </div>

            <!-- ④ RESULTS SECTION — 📋 emoji + thead bg + row separator lines; B&W prints all text -->
            <div class="results-section">
                <div class="section-header">
                    <span class="emoji">📋</span>
                    <!-- "Test Results" text is transparent; B&W prints it -->
                    Test Results
                </div>
                <table class="results-table">
                    <thead>
                        <tr>
                            <!-- Column headers transparent; B&W prints PARAMETER / RESULT / NORMAL RANGE / UNIT -->
                            <th>&nbsp;</th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <!-- No blank rows — footer uses margin-top:auto to sit at page bottom,
                         matching exactly where B&W footer lands regardless of row count -->
                </table>
            </div>

        </div><!-- /.content-wrapper -->
        <!-- ⑤ FOOTER — only the top border; B&W prints all footer content -->
        <div class="report-footer">
            <div class="footer-main">
                <div class="footer-sig-spacer"></div>
                <div class="footer-disc-spacer"></div>
                <div class="footer-qr-spacer">
                    <div class="footer-qr-box"></div>
                </div>
            </div>
            <div class="footer-sysinfo-spacer"></div>
        </div>

    </div><!-- /.report-container -->

    <script>
        window.addEventListener('load', function () {
            setTimeout(function () { window.print(); }, 600);
        });
    </script>

</body>

</html>