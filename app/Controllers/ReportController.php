<?php
/**
 * Report Controller
 * Handles report creation, viewing, editing, and management
 */

class ReportController
{
    /**
     * Display list of all reports with search and filter
     */
    public function index()
    {
        requireAuth();

        $search  = trim($_GET['search'] ?? '');
        $status  = sanitize_enum($_GET['status']  ?? 'all', ['all','draft','finalized'], 'all');
        $payment = sanitize_enum($_GET['payment'] ?? 'all', ['all','unpaid','paid','partial'], 'all');

        // Build query
        $query = "SELECT r.*, p.name as patient_name, p.patient_id, t.test_name 
                  FROM reports r
                  JOIN patients p ON r.patient_id = p.id
                  JOIN test_templates t ON r.test_template_id = t.id
                  WHERE 1=1";
        $params = [];

        // Search filter
        if (!empty($search)) {
            $query .= " AND (r.report_number LIKE ? OR p.name LIKE ? OR p.patient_id LIKE ?)";
            $searchParam = "%{$search}%";
            $params = array_merge($params, [$searchParam, $searchParam, $searchParam]);
        }

        // Status filter
        if ($status !== 'all') {
            $query .= " AND r.status = ?";
            $params[] = $status;
        }

        // Payment filter
        if ($payment !== 'all') {
            $query .= " AND r.payment_status = ?";
            $params[] = $payment;
        }

        $query .= " ORDER BY r.created_at DESC";

        $reports = Database::fetchAll($query, $params);

        view('reports/index', compact('reports', 'search', 'status', 'payment'));
    }

    /**
     * Show report creation form
     */
    public function create()
    {
        requireAuth();

        // Get all patients for dropdown
        $patients = Database::fetchAll("SELECT id, patient_id, name FROM patients ORDER BY id DESC");

        // Get all active test templates
        $testTemplates = Database::fetchAll("SELECT id, test_name, price FROM test_templates WHERE is_active = 1 ORDER BY test_name ASC");

        view('reports/create', compact('patients', 'testTemplates'));
    }

    /**
     * Store new report
     */
    public function store()
    {
        requireAuth();

        verifyCsrf();

        $errors = [];

        // Get form data
        $patient_id       = intval($_POST['patient_id'] ?? 0);
        $test_template_id = intval($_POST['test_template_id'] ?? 0);
        $referred_by      = trim($_POST['referred_by'] ?? '');
        $remarks          = trim($_POST['remarks'] ?? '');
        $total_amount     = floatval($_POST['total_amount'] ?? 0);
        $discount         = floatval($_POST['discount'] ?? 0);
        $final_amount     = floatval($_POST['final_amount'] ?? 0);
        $payment_status   = sanitize_enum($_POST['payment_status'] ?? 'unpaid', ['unpaid','paid','partial'], 'unpaid');
        $payment_method   = sanitize_enum($_POST['payment_method'] ?? '', ['cash','card','upi','bank_transfer',''], '')  ?: null;
        $sample_collection_date = $_POST['sample_collection_date'] ?? null;
        $sample_type      = trim($_POST['sample_type'] ?? '');

        // Validation
        if (empty($patient_id)) {
            $errors[] = 'Please select a patient';
        }
        if (empty($test_template_id)) {
            $errors[] = 'Please select a test';
        }
        if (empty($total_amount) || $total_amount <= 0) {
            $errors[] = 'Valid amount is required';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            redirect('/reports/create');
        }

        // Generate Report Number
        $date = date('Ymd');
        $lastReport = Database::fetchOne(
            "SELECT report_number FROM reports WHERE report_number LIKE ? ORDER BY id DESC LIMIT 1",
        ["REP-{$date}-%"]
        );

        if ($lastReport) {
            $lastSequence = (int)substr($lastReport['report_number'], -3);
            $newSequence = str_pad($lastSequence + 1, 3, '0', STR_PAD_LEFT);
        }
        else {
            $newSequence = '001';
        }

        $report_number = "REP-{$date}-{$newSequence}";

        // Get active doctor ID from settings
        $activeDoc  = Database::fetchOne("SELECT setting_value FROM settings WHERE setting_key = 'active_doctor_id'");
        $doctor_id  = ($activeDoc && !empty($activeDoc['setting_value'])) ? intval($activeDoc['setting_value']) : null;

        // Insert report
        Database::execute(
            "INSERT INTO reports (report_number, patient_id, test_template_id, referred_by, remarks,
            total_amount, discount, final_amount, payment_status, payment_method,
            sample_collection_date, sample_type, doctor_id, status, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'draft', ?)",
        [$report_number, $patient_id, $test_template_id, $referred_by, $remarks,
            $total_amount, $discount, $final_amount, $payment_status, $payment_method,
            $sample_collection_date, $sample_type, $doctor_id, auth()['id']]
        );

        $report_id = Database::lastInsertId();

        $_SESSION['success'] = "Report created successfully with ID: {$report_number}";
        redirect("/reports/{$report_id}");
    }

    /**
     * Display report details
     */
    public function show($id)
    {
        requireAuth();

        $report = Database::fetchOne(
            "SELECT r.*,
             p.name as patient_name, p.patient_id, p.age, p.gender, p.mobile, p.email, p.address,
             t.test_name, t.price,
             u.name as created_by_name,
             d.name as doctor_name, d.qualification as doctor_qual, d.signature_filename as doctor_signature
             FROM reports r
             JOIN patients p ON r.patient_id = p.id
             JOIN test_templates t ON r.test_template_id = t.id
             LEFT JOIN users u ON r.created_by = u.id
             LEFT JOIN doctors d ON r.doctor_id = d.id
             WHERE r.id = ?",
        [$id]
        );

        if (!$report) {
            $_SESSION['error'] = 'Report not found';
            redirect('/reports');
        }

        // Get test parameters and results
        $testResults = Database::fetchAll(
            "SELECT tp.*, rr.result_value
             FROM test_parameters tp
             LEFT JOIN report_results rr ON tp.id = rr.test_parameter_id AND rr.report_id = ?
             WHERE tp.test_template_id = ?
             ORDER BY tp.display_order ASC",
        [$id, $report['test_template_id']]
        );

        $settingsRows = Database::fetchAll("SELECT setting_key, setting_value FROM settings");
        $settings = [];
        foreach ($settingsRows as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }

        view('reports/show', compact('report', 'testResults', 'settings'));
    }

    /**
     * Show edit report form
     */
    public function edit($id)
    {
        requireAuth();

        $report = Database::fetchOne(
            "SELECT r.*, p.name as patient_name, p.patient_id
             FROM reports r
             JOIN patients p ON r.patient_id = p.id
             WHERE r.id = ?",
        [$id]
        );

        if (!$report) {
            $_SESSION['error'] = 'Report not found';
            redirect('/reports');
        }

        // Get test parameters and results
        $parameters = Database::fetchAll(
            "SELECT tp.*, rr.result_value, rr.id as result_id
             FROM test_parameters tp
             LEFT JOIN report_results rr ON tp.id = rr.test_parameter_id AND rr.report_id = ?
             WHERE tp.test_template_id = ?
             ORDER BY tp.display_order ASC",
        [$id, $report['test_template_id']]
        );

        view('reports/edit', compact('report', 'parameters'));
    }

    /**
     * Update report
     */
    public function update($id)
    {
        requireAuth();

        $report = Database::fetchOne("SELECT * FROM reports WHERE id = ?", [$id]);

        if (!$report) {
            $_SESSION['error'] = 'Report not found';
            redirect('/reports');
        }

        // Get form data
        $referred_by = trim($_POST['referred_by'] ?? '');
        $remarks = trim($_POST['remarks'] ?? '');
        $discount               = max(0, min((float)($_POST['discount'] ?? 0), (float)$report['total_amount']));
        $payment_status         = $_POST['payment_status'] ?? 'unpaid';
        $payment_method         = $_POST['payment_method'] ?? null;
        $sample_collection_date = $_POST['sample_collection_date'] ?? null;
        $sample_type            = trim($_POST['sample_type'] ?? '');

        // Calculate final amount
        $final_amount = $report['total_amount'] - $discount;

        // Update report
        Database::execute(
            "UPDATE reports 
            SET referred_by = ?, remarks = ?, discount = ?, final_amount = ?, 
                payment_status = ?, payment_method = ?, sample_collection_date = ?, sample_type = ?, updated_at = NOW()
            WHERE id = ?",
        [$referred_by, $remarks, $discount, $final_amount, $payment_status, $payment_method, $sample_collection_date, $sample_type, $id]
        );

        // Update test results if provided
        if (isset($_POST['results']) && is_array($_POST['results'])) {
            foreach ($_POST['results'] as $parameter_id => $result_value) {
                // Check if result exists
                $existing = Database::fetchOne(
                    "SELECT id FROM report_results WHERE report_id = ? AND test_parameter_id = ?",
                [$id, $parameter_id]
                );

                if ($existing) {
                    // Update existing result
                    Database::execute(
                        "UPDATE report_results SET result_value = ? WHERE id = ?",
                    [$result_value, $existing['id']]
                    );
                }
                else {
                    // Insert new result
                    Database::execute(
                        "INSERT INTO report_results (report_id, test_parameter_id, result_value) VALUES (?, ?, ?)",
                    [$id, $parameter_id, $result_value]
                    );
                }
            }
        }

        $_SESSION['success'] = 'Report updated successfully';
        redirect("/reports/{$id}");
    }

    /**
     * Update report status
     */
    public function updateStatus($id)
    {
        requireAuth();

        $status = $_POST['status'] ?? '';
        $validStatuses = ['draft', 'approved', 'finalized'];

        if (!in_array($status, $validStatuses)) {
            $_SESSION['error'] = 'Invalid status';
            redirect("/reports/{$id}");
        }

        $updateData = ['status' => $status];

        if ($status === 'approved') {
            $updateData['approved_by'] = auth()['id'];
            $updateData['approved_at'] = date('Y-m-d H:i:s');
        }
        elseif ($status === 'finalized') {
            $updateData['finalized_at'] = date('Y-m-d H:i:s');

            // ─── PRE-FINALIZATION CHECKS ───────────────────────────────────
            $errors = [];

            // 1. Fetch the full report with patient/test info
            $report = Database::fetchOne(
                "SELECT r.*, p.email, p.mobile, p.age, p.name as patient_name, t.test_name
                 FROM reports r
                 JOIN patients p ON r.patient_id = p.id
                 JOIN test_templates t ON r.test_template_id = t.id
                 WHERE r.id = ?",
            [$id]
            );

            // 2. All test result fields must be filled
            $parameters = Database::fetchAll(
                "SELECT tp.id, tp.parameter_name, rr.result_value
                 FROM test_parameters tp
                 LEFT JOIN report_results rr ON tp.id = rr.test_parameter_id AND rr.report_id = ?
                 WHERE tp.test_template_id = ?",
            [$id, $report['test_template_id']]
            );

            $emptyFields = [];
            foreach ($parameters as $p) {
                if (trim($p['result_value'] ?? '') === '') {
                    $emptyFields[] = $p['parameter_name'];
                }
            }
            if (!empty($emptyFields)) {
                $errors[] = 'Missing results for: <strong>' . implode(', ', $emptyFields) . '</strong>';
            }

            // 3. Sample collection date must be set
            if (empty($report['sample_collection_date'])) {
                $errors[] = 'Sample collection date is required before finalizing.';
            }

            // 4. Payment must not be pending/unpaid
            if ($report['payment_status'] === 'unpaid') {
                $errors[] = 'Payment is still <strong>unpaid</strong>. Update payment status before finalizing.';
            }

            // 5. A signing doctor must be assigned
            if (empty($report['doctor_id'])) {
                $errors[] = 'No signing doctor assigned to this report. Set an active doctor in Settings → Report.';
            }

            if (!empty($errors)) {
                $_SESSION['error'] = 'Cannot finalize report:<br><ul style="margin:8px 0 0 18px;">' .
                    implode('', array_map(fn($e) => "<li>$e</li>", $errors)) . '</ul>';
                redirect("/reports/{$id}");
            }
            // ─── END CHECKS ────────────────────────────────────────────────

            // Load required classes
            require_once BASE_PATH . '/app/Services/EmailService.php';
            require_once BASE_PATH . '/app/Services/SmsService.php';

            // Generate verification token
            $token = bin2hex(random_bytes(32));
            $updateData['verification_token'] = $token;

            // Create view URL — use config app URL, never trust HTTP_HOST
            $appConfig = require CONFIG_PATH . '/app.php';
            $viewUrl = $appConfig['url'] . '/view-report/' . $token;

            // QR code is generated live by the email template — no need to store to disk
            $qrCodePath = null;

            // Send email if patient has email
            if (!empty($report['email'])) {
                $patient = [
                    'name' => $report['patient_name'],
                    'email' => $report['email']
                ];

                $reportData = [
                    'report_number' => $report['report_number'],
                    'test_name' => $report['test_name']
                ];

                $emailSent = EmailService::sendReportEmail($patient, $reportData, $viewUrl, $qrCodePath);

                if ($emailSent) {
                    $updateData['email_sent_at'] = date('Y-m-d H:i:s');
                    $_SESSION['success'] = 'Report finalized and email sent to patient successfully!';
                }
                else {
                    $_SESSION['success'] = 'Report finalized successfully. Email sending failed - please check email configuration.';
                }
            }
            else {
                $_SESSION['success'] = 'Report finalized successfully. No email sent (patient email not available).';
            }

            // ─── SEND SMS ─────────────────────────────────────────────────
            $smsSent = false;
            if (!empty($report['mobile'])) {
                $smsPatient = [
                    'name'   => $report['patient_name'],
                    'age'    => $report['age'] ?? '',
                    'mobile' => $report['mobile']
                ];

                $smsReport = [
                    'report_number' => $report['report_number'],
                    'test_name'     => $report['test_name']
                ];

                $smsSent = SmsService::sendReportSms($smsPatient, $smsReport, $viewUrl);

                if ($smsSent) {
                    $updateData['sms_sent_at'] = date('Y-m-d H:i:s');
                    // Append SMS status to existing success message
                    $_SESSION['success'] = ($_SESSION['success'] ?? 'Report finalized.') . ' SMS sent to patient!';
                } else {
                    $_SESSION['success'] = ($_SESSION['success'] ?? 'Report finalized.') . ' SMS sending failed.';
                }
            }
            // ─── END SMS ──────────────────────────────────────────────────
        }

        $setClause = [];
        $params = [];
        foreach ($updateData as $key => $value) {
            $setClause[] = "{$key} = ?";
            $params[] = $value;
        }
        $params[] = $id;

        Database::execute(
            "UPDATE reports SET " . implode(', ', $setClause) . " WHERE id = ?",
            $params
        );

        if ($status !== 'finalized') {
            $_SESSION['success'] = 'Report status updated successfully';
        }

        redirect("/reports/{$id}");
    }

    /**
     * Finalize report (wrapper for updateStatus with finalized status)
     */
    public function finalize($id)
    {
        requireAuth();

        // Check if report exists and is not already finalized
        $report = Database::fetchOne("SELECT * FROM reports WHERE id = ?", [$id]);

        if (!$report) {
            $_SESSION['error'] = 'Report not found';
            redirect('/reports');
        }

        if ($report['status'] === 'finalized') {
            $_SESSION['info'] = 'Report is already finalized';
            redirect("/reports/{$id}");
        }

        // Simulate POST request to updateStatus
        $_POST['status'] = 'finalized';
        return $this->updateStatus($id);
    }

    /**
     * Delete report
     */
    public function destroy($id)
    {
        requireAuth();

        $report = Database::fetchOne("SELECT * FROM reports WHERE id = ?", [$id]);

        if (!$report) {
            $_SESSION['error'] = 'Report not found';
            redirect('/reports');
        }

        // Only allow deletion of draft reports
        if ($report['status'] !== 'draft') {
            $_SESSION['error'] = 'Only draft reports can be deleted';
            redirect('/reports');
        }

        Database::execute("DELETE FROM reports WHERE id = ?", [$id]);

        $_SESSION['success'] = 'Report deleted successfully';
        redirect('/reports');
    }
}
