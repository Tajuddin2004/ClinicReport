<?php
/**
 * Patient Controller
 * Handles patient registration, listing, viewing, editing, and deletion
 */

class PatientController
{
    /**
     * Display list of all patients with search functionality
     */
    public function index()
    {
        requireAuth();

        $user = auth();
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

        // Build query based on search and filter
        $query = "SELECT * FROM patients WHERE 1=1";
        $params = [];

        // Search functionality
        if (!empty($search)) {
            $query .= " AND (patient_id LIKE ? OR name LIKE ? OR mobile LIKE ? OR email LIKE ?)";
            $searchParam = "%{$search}%";
            $params = [$searchParam, $searchParam, $searchParam, $searchParam];
        }

        // Date filters
        if ($filter === 'today') {
            $query .= " AND DATE(created_at) = CURDATE()";
        }
        elseif ($filter === 'week') {
            $query .= " AND YEARWEEK(created_at) = YEARWEEK(NOW())";
        }
        elseif ($filter === 'month') {
            $query .= " AND MONTH(created_at) = MONTH(NOW()) AND YEAR(created_at) = YEAR(NOW())";
        }

        $query .= " ORDER BY created_at DESC";

        $patients = Database::fetchAll($query, $params);

        view('patients/index', compact('patients', 'search', 'filter'));
    }

    /**
     * Show patient registration form
     */
    public function create()
    {
        requireAuth();
        view('patients/create');
    }

    /**
     * Store new patient in database
     */
    public function store()
    {
        requireAuth();

        // Validate input
        $errors = [];

        $name = trim($_POST['name'] ?? '');
        $care_of = trim($_POST['care_of'] ?? '');
        $age = trim($_POST['age'] ?? '');
        $gender = $_POST['gender'] ?? '';
        $mobile = trim($_POST['mobile'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $address = trim($_POST['address'] ?? '');

        // Validation
        if (empty($name))
            $errors[] = 'Patient name is required';
        if (empty($age) || !is_numeric($age))
            $errors[] = 'Valid age is required';
        if (empty($gender))
            $errors[] = 'Gender is required';
        if (empty($mobile))
            $errors[] = 'Mobile number is required';

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            redirect('/patients/create');
        }

        // Generate Patient ID
        $date = date('Ymd');
        $lastPatient = Database::fetchOne(
            "SELECT patient_id FROM patients WHERE patient_id LIKE ? ORDER BY id DESC LIMIT 1",
        ["PAT-{$date}-%"]
        );

        if ($lastPatient) {
            // Extract sequence number and increment
            $lastSequence = (int)substr($lastPatient['patient_id'], -3);
            $newSequence = str_pad($lastSequence + 1, 3, '0', STR_PAD_LEFT);
        }
        else {
            $newSequence = '001';
        }

        $patient_id = "PAT-{$date}-{$newSequence}";

        // Insert patient
        Database::execute(
            "INSERT INTO patients (patient_id, name, care_of, age, gender, mobile, email, address) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
        [$patient_id, $name, $care_of, $age, $gender, $mobile, $email, $address]
        );

        $_SESSION['success'] = "Patient registered successfully with ID: {$patient_id}";
        redirect('/patients');
    }

    /**
     * Display patient details
     */
    public function show($id)
    {
        requireAuth();

        $patient = Database::fetchOne("SELECT * FROM patients WHERE id = ?", [$id]);

        if (!$patient) {
            $_SESSION['error'] = 'Patient not found';
            redirect('/patients');
        }

        // Get patient's reports
        $reports = Database::fetchAll(
            "SELECT r.*, t.test_name, u.name as created_by_name 
             FROM reports r 
             LEFT JOIN test_templates t ON r.test_template_id = t.id 
             LEFT JOIN users u ON r.created_by = u.id 
             WHERE r.patient_id = ? 
             ORDER BY r.created_at DESC",
        [$id]
        );

        view('patients/show', compact('patient', 'reports'));
    }

    /**
     * Show edit patient form
     */
    public function edit($id)
    {
        requireAuth();

        $patient = Database::fetchOne("SELECT * FROM patients WHERE id = ?", [$id]);

        if (!$patient) {
            $_SESSION['error'] = 'Patient not found';
            redirect('/patients');
        }

        view('patients/edit', compact('patient'));
    }

    /**
     * Update patient information
     */
    public function update($id)
    {
        requireAuth();

        $patient = Database::fetchOne("SELECT * FROM patients WHERE id = ?", [$id]);

        if (!$patient) {
            $_SESSION['error'] = 'Patient not found';
            redirect('/patients');
        }

        // Validate input
        $errors = [];

        $name = trim($_POST['name'] ?? '');
        $care_of = trim($_POST['care_of'] ?? '');
        $age = trim($_POST['age'] ?? '');
        $gender = $_POST['gender'] ?? '';
        $mobile = trim($_POST['mobile'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $address = trim($_POST['address'] ?? '');

        // Validation
        if (empty($name))
            $errors[] = 'Patient name is required';
        if (empty($age) || !is_numeric($age))
            $errors[] = 'Valid age is required';
        if (empty($gender))
            $errors[] = 'Gender is required';
        if (empty($mobile))
            $errors[] = 'Mobile number is required';

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            redirect("/patients/{$id}/edit");
        }

        // Update patient
        Database::execute(
            "UPDATE patients 
             SET name = ?, care_of = ?, age = ?, gender = ?, mobile = ?, email = ?, address = ?, updated_at = NOW() 
             WHERE id = ?",
        [$name, $care_of, $age, $gender, $mobile, $email, $address, $id]
        );

        $_SESSION['success'] = 'Patient information updated successfully';
        redirect("/patients/{$id}");
    }

    /**
     * Delete patient
     */
    public function destroy($id)
    {
        requireAuth();

        $patient = Database::fetchOne("SELECT * FROM patients WHERE id = ?", [$id]);

        if (!$patient) {
            $_SESSION['error'] = 'Patient not found';
            redirect('/patients');
        }

        // Check if patient has reports
        $reportCount = Database::fetchOne(
            "SELECT COUNT(*) as count FROM reports WHERE patient_id = ?",
        [$id]
        )['count'];

        if ($reportCount > 0) {
            $_SESSION['error'] = 'Cannot delete patient with existing reports';
            redirect('/patients');
        }

        Database::execute("DELETE FROM patients WHERE id = ?", [$id]);

        $_SESSION['success'] = 'Patient deleted successfully';
        redirect('/patients');
    }
}
