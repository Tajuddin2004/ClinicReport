<?php
/**
 * Helper Functions
 */

function view($viewName, $data = [])
{
    extract($data);
    $viewFile = BASE_PATH . '/resources/views/' . str_replace('.', '/', $viewName) . '.php';

    if (file_exists($viewFile)) {
        require_once $viewFile;
    }
    else {
        die("View not found: $viewName");
    }
}

function redirect($url)
{
    if (strpos($url, 'http') !== 0) {
        // Strip any legacy hardcoded /clinic-report prefix so BASE_URL controls it
        $url = preg_replace('#^/clinic-report(?=/)#', '', $url);
        $url = BASE_URL . $url;
    }
    header("Location: $url");
    exit;
}

function session($key, $value = null)
{
    if ($value === null) {
        return $_SESSION[$key] ?? null;
    }
    $_SESSION[$key] = $value;
}

function auth()
{
    return session('user');
}

function isLoggedIn()
{
    return session('user') !== null;
}

function requireAuth()
{
    if (!isset($_SESSION))
        session_start();

    // Read timeout from DB settings (fallback: 30 min)
    if (isset($_SESSION['user'])) {
        $setting = Database::fetchOne("SELECT setting_value FROM settings WHERE setting_key = 'session_timeout'");
        $timeout = max(5, (int)($setting['setting_value'] ?? 30)) * 60; // minutes → seconds

        if (isset($_SESSION['last_activity'])) {
            $elapsed = time() - $_SESSION['last_activity'];

            if ($elapsed > $timeout) {
                session_unset();
                session_destroy();
                session_start();
                $_SESSION['timeout_message'] = 'Your session has expired due to inactivity. Please login again.';
                redirect('/');
                exit;
            }
        }

        // Update last activity time
        $_SESSION['last_activity'] = time();
    }

    if (!isLoggedIn()) {
        redirect('/login');
    }
}

function old($key, $default = '')
{
    return $_SESSION['old'][$key] ?? $default;
}

/**
 * Include session timeout script for authenticated pages
 */
function includeSessionTimeout()
{
    // Read timeout from DB and inject into JS as milliseconds
    $setting = Database::fetchOne("SELECT setting_value FROM settings WHERE setting_key = 'session_timeout'");
    $timeoutMs = max(5, (int)($setting['setting_value'] ?? 30)) * 60 * 1000;
    echo '<script>window.APP_BASE_URL = ' . json_encode(BASE_URL) . '; window.SESSION_TIMEOUT_MS = ' . $timeoutMs . ';</script>';
    echo '<script src="' . BASE_URL . '/public/js/session-timeout.js?v=4"></script>';
}

function csrf_token()
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

/**
 * Validate CSRF token on POST requests.
 * Call at the top of every POST handler. Dies with 403 on failure.
 */
function verifyCsrf()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

    $token  = $_POST['csrf_token'] ?? '';
    $stored = $_SESSION['csrf_token'] ?? '';

    if (!$stored || !hash_equals($stored, $token)) {
        http_response_code(403);
        die('403 Forbidden — Invalid or missing CSRF token. Please go back and try again.');
    }
    // Rotate the token after successful validation
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/**
 * Sanitize a value against a whitelist of allowed values.
 * Returns the default if the value is not in the allowed list.
 */
function sanitize_enum($value, array $allowed, $default = '')
{
    return in_array($value, $allowed, true) ? $value : $default;
}

function asset($path)
{
    $config = require CONFIG_PATH . '/app.php';
    return $config['url'] . '/public/' . ltrim($path, '/');
}

function url($path = '')
{
    $config = require CONFIG_PATH . '/app.php';
    return $config['url'] . '/' . ltrim($path, '/');
}

function generatePatientId()
{
    $year = date('Y');
    $lastPatient = Database::fetchOne("SELECT patient_id FROM patients ORDER BY id DESC LIMIT 1");

    if ($lastPatient) {
        $lastNumber = (int)substr($lastPatient['patient_id'], -4);
        $newNumber = $lastNumber + 1;
    }
    else {
        $newNumber = 1;
    }

    return 'PAT-' . $year . '-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
}

function generateReportNumber()
{
    $year = date('Y');
    $lastReport = Database::fetchOne("SELECT report_number FROM reports ORDER BY id DESC LIMIT 1");

    if ($lastReport) {
        $lastNumber = (int)substr($lastReport['report_number'], -4);
        $newNumber = $lastNumber + 1;
    }
    else {
        $newNumber = 1;
    }

    return 'RPT-' . $year . '-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
}

function generateReceiptNumber()
{
    $year = date('Y');
    $lastReceipt = Database::fetchOne("SELECT receipt_number FROM reports WHERE receipt_number IS NOT NULL ORDER BY id DESC LIMIT 1");

    if ($lastReceipt) {
        $lastNumber = (int)substr($lastReceipt['receipt_number'], -4);
        $newNumber = $lastNumber + 1;
    }
    else {
        $newNumber = 1;
    }

    return 'RCP-' . $year . '-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
}
