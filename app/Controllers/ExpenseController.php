<?php

class ExpenseController
{
    public function index()
    {
        requireAuth();
        if (auth()['role'] !== 'admin') redirect('/clinic-report/dashboard');

        $month = $_GET['month']    ?? date('Y-m');
        $cat   = $_GET['category'] ?? 'all';

        $sql    = "SELECT * FROM expenses WHERE DATE_FORMAT(expense_date, '%Y-%m') = ?";
        $params = [$month];
        if ($cat !== 'all') { $sql .= " AND category = ?"; $params[] = $cat; }
        $sql .= " ORDER BY expense_date DESC, id DESC";
        $expenses = Database::fetchAll($sql, $params);

        $tSql    = "SELECT COALESCE(SUM(amount),0) FROM expenses WHERE DATE_FORMAT(expense_date, '%Y-%m') = ?";
        $tParams = [$month];
        if ($cat !== 'all') { $tSql .= " AND category = ?"; $tParams[] = $cat; }
        $totalAmount = Database::fetchOne($tSql, $tParams)[0] ?? 0;

        $categories = ['Rent','Supplies','Utilities','Salaries','Equipment','Other'];

        require_once BASE_PATH . '/resources/views/expenses/index.php';
    }

    public function create()
    {
        requireAuth();
        if (auth()['role'] !== 'admin') redirect('/clinic-report/dashboard');
        require_once BASE_PATH . '/resources/views/expenses/create.php';
    }

    public function store()
    {
        requireAuth();
        verifyCsrf();
        if (auth()['role'] !== 'admin') redirect('/dashboard');

        $name     = trim($_POST['expense_name'] ?? '');
        $category = sanitize_enum(trim($_POST['category'] ?? ''), ['Rent','Supplies','Utilities','Salaries','Equipment','Other'], 'Other');
        $amount   = floatval($_POST['amount'] ?? 0);
        $date     = $_POST['expense_date'] ?? date('Y-m-d');
        $notes    = trim($_POST['notes'] ?? '');
        $userId   = auth()['id'];

        if (!$name || $amount <= 0) {
            $_SESSION['error'] = 'Expense name and a valid amount are required.';
            redirect('/expenses/create');
        }

        Database::execute(
            "INSERT INTO expenses (expense_name, category, amount, expense_date, notes, created_by) VALUES (?, ?, ?, ?, ?, ?)",
            [$name, $category ?: null, $amount, $date, $notes ?: null, $userId]
        );

        $_SESSION['success'] = 'Expense added successfully!';
        redirect('/expenses');
    }

    public function destroy($id)
    {
        requireAuth();
        verifyCsrf();
        if (auth()['role'] !== 'admin') redirect('/dashboard');

        Database::execute("DELETE FROM expenses WHERE id = ?", [intval($id)]);
        $_SESSION['success'] = 'Expense deleted.';
        redirect('/expenses');
    }
}
