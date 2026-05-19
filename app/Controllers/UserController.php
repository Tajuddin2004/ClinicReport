<?php

class UserController
{
    public function index()
    {
        requireAuth();
        if (auth()['role'] !== 'admin') redirect('/clinic-report/dashboard');

        $users = Database::fetchAll(
            "SELECT id, name, email, role, is_active, created_at FROM users ORDER BY created_at DESC"
        );

        require_once BASE_PATH . '/resources/views/users/index.php';
    }

    public function create()
    {
        requireAuth();
        if (auth()['role'] !== 'admin') redirect('/clinic-report/dashboard');
        require_once BASE_PATH . '/resources/views/users/create.php';
    }

    public function store()
    {
        requireAuth();
        verifyCsrf();
        if (auth()['role'] !== 'admin') redirect('/dashboard');

        $name     = trim($_POST['name']     ?? '');
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');
        $role     = $_POST['role']          ?? '';

        $errors = [];
        if (!$name)                        $errors[] = 'Name is required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
        if (strlen($password) < 6)         $errors[] = 'Password must be at least 6 characters.';
        if (!in_array($role, ['admin','doctor','receptionist','technician'])) $errors[] = 'Invalid role selected.';

        // Check duplicate email
        if (!$errors) {
            $exists = Database::fetchOne("SELECT id FROM users WHERE email = ?", [$email]);
            if ($exists) $errors[] = 'Email already exists.';
        }

        if ($errors) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old']    = $_POST;
            redirect('/users/create');
        }

        $hashed = password_hash($password, PASSWORD_BCRYPT);
        Database::execute(
            "INSERT INTO users (name, email, password, role, is_active) VALUES (?, ?, ?, ?, 1)",
            [$name, $email, $hashed, $role]
        );

        $_SESSION['success'] = 'User "' . htmlspecialchars($name) . '" created successfully!';
        redirect('/users');
    }

    public function toggleStatus($id)
    {
        requireAuth();
        verifyCsrf();
        if (auth()['role'] !== 'admin') redirect('/dashboard');

        // Don't deactivate yourself
        if ($id == auth()['id']) {
            $_SESSION['error'] = 'You cannot deactivate your own account.';
            redirect('/users');
        }

        $user = Database::fetchOne("SELECT is_active FROM users WHERE id = ?", [$id]);
        if (!$user) redirect('/clinic-report/users');

        $newStatus = $user['is_active'] ? 0 : 1;
        Database::execute("UPDATE users SET is_active = ? WHERE id = ?", [$newStatus, intval($id)]);
        $_SESSION['success'] = 'User status updated.';
        redirect('/users');
    }

    public function destroy($id)
    {
        requireAuth();
        verifyCsrf();
        if (auth()['role'] !== 'admin') redirect('/dashboard');

        if ($id == auth()['id']) {
            $_SESSION['error'] = 'You cannot delete your own account.';
            redirect('/clinic-report/users');
        }

        Database::execute("DELETE FROM users WHERE id = ?", [intval($id)]);
        $_SESSION['success'] = 'User deleted.';
        redirect('/users');
    }
}
