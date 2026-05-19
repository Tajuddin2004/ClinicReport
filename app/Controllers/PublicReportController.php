<?php
require_once BASE_PATH . '/app/Database.php';

class PublicReportController
{
    /**
     * View report by verification token
     * Public access - no authentication required
     */
    public function view($token)
    {
        // Validate token format
        if (empty($token) || !ctype_alnum($token) || strlen($token) < 32) {
            $this->showError('Invalid verification token');
            return;
        }

        // Fetch report by token
        $report = Database::fetchOne(
            "SELECT r.*, p.name as patient_name, p.age, p.gender, p.mobile, p.email, p.address, p.care_of,
                    t.test_name, u.name as created_by_name,
                    d.name as doctor_name, d.qualification as doctor_qual, d.signature_filename as doctor_signature
             FROM reports r
             JOIN patients p ON r.patient_id = p.id
             JOIN test_templates t ON r.test_template_id = t.id
             LEFT JOIN users u ON r.created_by = u.id
             LEFT JOIN doctors d ON r.doctor_id = d.id
             WHERE r.verification_token = ? AND r.status = 'finalized'",
        [$token]
        );

        if (!$report) {
            $this->showError('Report not found or not yet finalized');
            return;
        }

        // Fetch test parameters and results
        $testResults = Database::fetchAll(
            "SELECT tp.parameter_name, tp.normal_range, tp.unit, rr.result_value
             FROM test_parameters tp
             LEFT JOIN report_results rr ON tp.id = rr.test_parameter_id AND rr.report_id = ?
             WHERE tp.test_template_id = ?
             ORDER BY tp.id",
        [$report['id'], $report['test_template_id']]
        );

        $settingsRows = Database::fetchAll("SELECT setting_key, setting_value FROM settings");
        $settings = [];
        foreach ($settingsRows as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }

        // Load public report view
        view('public.report', [
            'report'      => $report,
            'testResults' => $testResults,
            'settings'    => $settings,
        ]);
    }

    /**
     * Print B&W version of report
     * Public access - no authentication required
     */
    public function printBw($token)
    {
        if (empty($token) || !ctype_alnum($token) || strlen($token) < 32) {
            $this->showError('Invalid verification token');
            return;
        }

        $report = Database::fetchOne(
            "SELECT r.*, p.name as patient_name, p.patient_id, p.age, p.gender, p.mobile, p.email, p.address, p.care_of,
                    t.test_name, u.name as created_by_name,
                    d.name as doctor_name, d.qualification as doctor_qual, d.signature_filename as doctor_signature
             FROM reports r
             JOIN patients p ON r.patient_id = p.id
             JOIN test_templates t ON r.test_template_id = t.id
             LEFT JOIN users u ON r.created_by = u.id
             LEFT JOIN doctors d ON r.doctor_id = d.id
             WHERE r.verification_token = ? AND r.status = 'finalized'",
        [$token]
        );

        if (!$report) {
            $this->showError('Report not found or not yet finalized');
            return;
        }

        $testResults = Database::fetchAll(
            "SELECT tp.parameter_name, tp.normal_range, tp.unit, rr.result_value
             FROM test_parameters tp
             LEFT JOIN report_results rr ON tp.id = rr.test_parameter_id AND rr.report_id = ?
             WHERE tp.test_template_id = ?
             ORDER BY tp.id",
        [$report['id'], $report['test_template_id']]
        );

        $settingsRows = Database::fetchAll("SELECT setting_key, setting_value FROM settings");
        $settings = [];
        foreach ($settingsRows as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }

        view('public.report-bw', [
            'report'      => $report,
            'testResults' => $testResults,
            'settings'    => $settings,
        ]);
    }

    /**
     * Show error page
     */
    private function showError($message)
    {
        view('public.error', ['message' => $message]);
    }
}
