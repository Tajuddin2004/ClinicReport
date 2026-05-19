<?php
/**
 * Dashboard Controller
 */

class DashboardController
{

    public function index()
    {
        // Prevent caching - this prevents forward button access after logout
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

        requireAuth();

        $user = auth();
        $today = date('Y-m-d');

        // Get statistics
        $stats = [
            'today_patients' => Database::fetchOne("SELECT COUNT(*) as count FROM patients WHERE DATE(created_at) = ?", [$today])['count'],
            'pending_reports' => Database::fetchOne("SELECT COUNT(*) as count FROM reports WHERE status IN ('draft', 'approved')")['count'],
            'completed_tests' => Database::fetchOne("SELECT COUNT(*) as count FROM reports WHERE status = 'finalized' AND DATE(finalized_at) = ?", [$today])['count'],
            'daily_income' => Database::fetchOne("SELECT COALESCE(SUM(final_amount), 0) as total FROM reports WHERE payment_status = 'paid' AND DATE(created_at) = ?", [$today])['total'],
            'monthly_income' => Database::fetchOne("SELECT COALESCE(SUM(final_amount), 0) as total FROM reports WHERE payment_status = 'paid' AND MONTH(created_at) = MONTH(CURRENT_DATE) AND YEAR(created_at) = YEAR(CURRENT_DATE)")['total'],
            'monthly_expenses' => Database::fetchOne("SELECT COALESCE(SUM(amount), 0) as total FROM expenses WHERE MONTH(expense_date) = MONTH(CURRENT_DATE) AND YEAR(expense_date) = YEAR(CURRENT_DATE)")['total'],
            // Additional stats for doctor dashboard
            'total_patients' => Database::fetchOne("SELECT COUNT(*) as count FROM patients")['count'],
            'total_reports' => Database::fetchOne("SELECT COUNT(*) as count FROM reports")['count'],
            'reports_today' => Database::fetchOne("SELECT COUNT(*) as count FROM reports WHERE DATE(created_at) = ?", [$today])['count'],
            'new_patients_this_month' => Database::fetchOne("SELECT COUNT(*) as count FROM patients WHERE MONTH(created_at) = MONTH(CURRENT_DATE) AND YEAR(created_at) = YEAR(CURRENT_DATE)")['count'],
            'appointments_today' => 0, // Placeholder for future appointments module
        ];

        // Recent patients
        $recentPatients = Database::fetchAll("SELECT * FROM patients ORDER BY created_at DESC LIMIT 5");

        // Pending reports (for doctors and technicians)
        $pendingReports = [];
        if (in_array($user['role'], ['doctor', 'technician'])) {
            $pendingReports = Database::fetchAll("
                SELECT r.*, p.name as patient_name, p.patient_id, t.test_name 
                FROM reports r
                JOIN patients p ON r.patient_id = p.id
                JOIN test_templates t ON r.test_template_id = t.id
                WHERE r.status IN ('draft', 'approved')
                ORDER BY r.created_at DESC
                LIMIT 10
            ");
        }

        view('dashboard.' . $user['role'], compact('stats', 'recentPatients', 'pendingReports'));
    }
}
