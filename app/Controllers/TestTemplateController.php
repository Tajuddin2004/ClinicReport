<?php
/**
 * Test Template Controller
 * Handles test template creation, viewing, editing, and management
 */

class TestTemplateController
{
    /**
     * Display list of all test templates
     */
    public function index()
    {
        requireAuth();

        // Only admin can manage test templates
        if (auth()['role'] !== 'admin') {
            $_SESSION['error'] = 'Access denied. Admin privileges required.';
            redirect('/dashboard');
        }

        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $status = isset($_GET['status']) ? $_GET['status'] : 'all';

        // Build query
        $query = "SELECT tt.*, 
                         COUNT(tp.id) as parameter_count
                  FROM test_templates tt
                  LEFT JOIN test_parameters tp ON tt.id = tp.test_template_id
                  WHERE 1=1";
        $params = [];

        // Search filter
        if (!empty($search)) {
            $query .= " AND tt.test_name LIKE ?";
            $params[] = "%{$search}%";
        }

        // Status filter
        if ($status !== 'all') {
            $query .= " AND tt.is_active = ?";
            $params[] = ($status === 'active') ? 1 : 0;
        }

        $query .= " GROUP BY tt.id ORDER BY tt.test_name ASC";

        $testTemplates = Database::fetchAll($query, $params);

        require_once BASE_PATH . '/resources/views/tests/index.php';
    }

    /**
     * Show form to create new test template
     */
    public function create()
    {
        requireAuth();

        if (auth()['role'] !== 'admin') {
            $_SESSION['error'] = 'Access denied. Admin privileges required.';
            redirect('/dashboard');
        }

        require_once BASE_PATH . '/resources/views/tests/create.php';
    }

    /**
     * Store new test template
     */
    public function store()
    {
        requireAuth();

        if (auth()['role'] !== 'admin') {
            $_SESSION['error'] = 'Access denied. Admin privileges required.';
            redirect('/dashboard');
        }

        // Validate input
        $testName = trim($_POST['test_name'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $parameters = $_POST['parameters'] ?? [];

        if (empty($testName)) {
            $_SESSION['error'] = 'Test name is required';
            redirect('/test-templates/create');
        }

        if ($price <= 0) {
            $_SESSION['error'] = 'Price must be greater than 0';
            redirect('/test-templates/create');
        }

        if (empty($parameters)) {
            $_SESSION['error'] = 'At least one parameter is required';
            redirect('/test-templates/create');
        }

        try {
            // Insert test template
            Database::execute(
                "INSERT INTO test_templates (test_name, price, is_active) VALUES (?, ?, 1)",
            [$testName, $price]
            );

            $testTemplateId = Database::lastInsertId();

            // Insert parameters
            $displayOrder = 0;
            foreach ($parameters as $param) {
                $paramName = trim($param['name'] ?? '');
                $normalRange = trim($param['normal_range'] ?? '');
                $unit = trim($param['unit'] ?? '');

                if (!empty($paramName)) {
                    Database::execute(
                        "INSERT INTO test_parameters (test_template_id, parameter_name, normal_range, unit, display_order) 
                         VALUES (?, ?, ?, ?, ?)",
                    [$testTemplateId, $paramName, $normalRange, $unit, $displayOrder]
                    );
                    $displayOrder++;
                }
            }

            $_SESSION['success'] = 'Test template created successfully!';
            redirect('/test-templates');

        }
        catch (Exception $e) {
            $_SESSION['error'] = 'Failed to create test template: ' . $e->getMessage();
            redirect('/test-templates/create');
        }
    }

    /**
     * Show form to edit test template
     */
    public function edit($id)
    {
        requireAuth();

        if (auth()['role'] !== 'admin') {
            $_SESSION['error'] = 'Access denied. Admin privileges required.';
            redirect('/dashboard');
        }

        // Get test template
        $testTemplate = Database::fetchOne(
            "SELECT * FROM test_templates WHERE id = ?",
        [$id]
        );

        if (!$testTemplate) {
            $_SESSION['error'] = 'Test template not found';
            redirect('/test-templates');
        }

        // Get parameters
        $parameters = Database::fetchAll(
            "SELECT * FROM test_parameters WHERE test_template_id = ? ORDER BY display_order ASC",
        [$id]
        );

        require_once BASE_PATH . '/resources/views/tests/edit.php';
    }

    /**
     * Update test template
     */
    public function update($id)
    {
        requireAuth();

        if (auth()['role'] !== 'admin') {
            $_SESSION['error'] = 'Access denied. Admin privileges required.';
            redirect('/dashboard');
        }

        // Validate input
        $testName = trim($_POST['test_name'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $parameters = $_POST['parameters'] ?? [];

        if (empty($testName)) {
            $_SESSION['error'] = 'Test name is required';
            redirect("/test-templates/{$id}/edit");
        }

        if ($price <= 0) {
            $_SESSION['error'] = 'Price must be greater than 0';
            redirect("/test-templates/{$id}/edit");
        }

        if (empty($parameters)) {
            $_SESSION['error'] = 'At least one parameter is required';
            redirect("/test-templates/{$id}/edit");
        }

        try {
            // Update test template
            Database::execute(
                "UPDATE test_templates SET test_name = ?, price = ? WHERE id = ?",
            [$testName, $price, $id]
            );

            // Delete existing parameters
            Database::execute(
                "DELETE FROM test_parameters WHERE test_template_id = ?",
            [$id]
            );

            // Insert new parameters
            $displayOrder = 0;
            foreach ($parameters as $param) {
                $paramName = trim($param['name'] ?? '');
                $normalRange = trim($param['normal_range'] ?? '');
                $unit = trim($param['unit'] ?? '');

                if (!empty($paramName)) {
                    Database::execute(
                        "INSERT INTO test_parameters (test_template_id, parameter_name, normal_range, unit, display_order) 
                         VALUES (?, ?, ?, ?, ?)",
                    [$id, $paramName, $normalRange, $unit, $displayOrder]
                    );
                    $displayOrder++;
                }
            }

            $_SESSION['success'] = 'Test template updated successfully!';
            redirect('/test-templates');

        }
        catch (Exception $e) {
            $_SESSION['error'] = 'Failed to update test template: ' . $e->getMessage();
            redirect("/test-templates/{$id}/edit");
        }
    }

    /**
     * Delete test template (soft delete)
     */
    public function delete($id)
    {
        requireAuth();
        verifyCsrf();

        if (auth()['role'] !== 'admin') {
            $_SESSION['error'] = 'Access denied. Admin privileges required.';
            redirect('/dashboard');
        }

        try {
            // Soft delete - set is_active to 0
            Database::execute(
                "UPDATE test_templates SET is_active = 0 WHERE id = ?",
            [$id]
            );

            $_SESSION['success'] = 'Test template deleted successfully!';
        }
        catch (Exception $e) {
            $_SESSION['error'] = 'Failed to delete test template: ' . $e->getMessage();
        }

        redirect('/test-templates');
    }

    /**
     * Toggle test template status
     */
    public function toggleStatus($id)
    {
        requireAuth();
        verifyCsrf();

        if (auth()['role'] !== 'admin') {
            $_SESSION['error'] = 'Access denied. Admin privileges required.';
            redirect('/dashboard');
        }

        try {
            // Toggle status
            Database::execute(
                "UPDATE test_templates SET is_active = NOT is_active WHERE id = ?",
            [$id]
            );

            $_SESSION['success'] = 'Test template status updated successfully!';
        }
        catch (Exception $e) {
            $_SESSION['error'] = 'Failed to update status: ' . $e->getMessage();
        }

        redirect('/test-templates');
    }
}
