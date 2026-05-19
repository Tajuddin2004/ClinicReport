<?php
/**
 * Authentication Controller
 */

class AuthController
{

    public function showLogin()
    {
        if (isLoggedIn()) {
            redirect('/dashboard');
            return;
        }
        view('auth/login');
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/login');
        }

        $email    = trim($_POST['email']    ?? '');
        $password = $_POST['password']      ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = 'Email and password are required';
            redirect('/login');
        }

        $user = Database::fetchOne("SELECT * FROM users WHERE email = ? AND is_active = 1", [$email]);

        if (!$user || !password_verify($password, $user['password'])) {
            // Generic message — don't reveal whether email or password was wrong
            $_SESSION['error'] = 'Invalid credentials';
            redirect('/login');
        }

        // Regenerate session ID to prevent session fixation
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'    => $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role']
        ];
        $_SESSION['last_activity'] = time();

        Database::execute(
            "INSERT INTO audit_logs (user_id, action, ip_address) VALUES (?, ?, ?)",
            [$user['id'], 'login', $_SERVER['REMOTE_ADDR']]
        );

        // Redirect to dashboard using BASE_URL
        redirect('/dashboard');
        exit;
    }


    public function logout()
    {
        // Check if logout is due to timeout
        $isTimeout = isset($_GET['timeout']) && $_GET['timeout'] == '1';

        if (isLoggedIn()) {
            $user = auth();
            Database::execute(
                "INSERT INTO audit_logs (user_id, action, ip_address) VALUES (?, ?, ?)",
            [$user['id'], 'logout', $_SERVER['REMOTE_ADDR']]
            );
        }

        // Set timeout message cookie before destroying session
        if ($isTimeout) {
            setcookie('timeout_message', 'Your session has expired due to inactivity. Please login again.', time() + 60, '/');
        }

        session_unset();
        session_destroy();

        // Clear all session cookies
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }

        // Redirect to landing page
        $redirectUrl = BASE_URL . '/';
        if ($isTimeout) {
            $redirectUrl .= '?msg=inactivity';
        }
        header('Location: ' . $redirectUrl);
        exit;
    }
}
