<?php

class SettingsController
{
    private function getSettings(): array
    {
        $rows = Database::fetchAll("SELECT setting_key, setting_value FROM settings");
        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    }

    private function saveSetting(string $key, string $value): void
    {
        Database::execute(
            "INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE setting_value = ?",
            [$key, $value, $value]
        );
    }

    public function index()
    {
        requireAuth();
        if (auth()['role'] !== 'admin') redirect('/clinic-report/dashboard');

        $settings = $this->getSettings();
        $tab = $_GET['tab'] ?? 'clinic';
        require_once BASE_PATH . '/resources/views/settings/index.php';
    }

    public function updateClinic()
    {
        requireAuth();
        verifyCsrf();
        if (auth()['role'] !== 'admin') redirect('/dashboard');

        $fields = ['clinic_name','clinic_tagline','clinic_address',
                   'clinic_phone','clinic_email','clinic_website'];
        foreach ($fields as $f) {
            $this->saveSetting($f, trim($_POST[$f] ?? ''));
        }

        $_SESSION['success'] = 'Clinic information updated!';
        redirect('/settings?tab=clinic');
    }

    public function updateReport()
    {
        requireAuth();
        verifyCsrf();
        if (auth()['role'] !== 'admin') redirect('/dashboard');

        $fields = ['report_header','report_footer','report_doctor_name',
                   'report_doctor_qual','currency_symbol'];
        foreach ($fields as $f) {
            $this->saveSetting($f, trim($_POST[$f] ?? ''));
        }

        $_SESSION['success'] = 'Report settings updated!';
        redirect('/settings?tab=report');
    }

    public function uploadSignature()
    {
        requireAuth();
        if (auth()['role'] !== 'admin') redirect('/clinic-report/dashboard');

        if (!isset($_FILES['doctor_signature']) || $_FILES['doctor_signature']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = 'No file uploaded or upload error.';
            redirect('/clinic-report/settings?tab=report');
        }

        $file    = $_FILES['doctor_signature'];
        $allowed = ['image/png','image/jpeg','image/jpg','image/gif'];
        $maxSize = 2 * 1024 * 1024; // 2MB

        if (!in_array($file['type'], $allowed)) {
            $_SESSION['error'] = 'Only PNG, JPG, or GIF images allowed.';
            redirect('/clinic-report/settings?tab=report');
        }
        if ($file['size'] > $maxSize) {
            $_SESSION['error'] = 'File too large. Maximum 2MB.';
            redirect('/clinic-report/settings?tab=report');
        }

        // Save with a unique versioned name so old reports keep their old signature
        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) ?: 'png';
        $filename = 'signature_' . date('Ymd_His') . '.' . $ext;
        $dest     = BASE_PATH . '/public/images/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            // Store the current active signature filename in settings
            $this->saveSetting('report_doctor_signature', $filename);
            $_SESSION['success'] = 'Doctor signature uploaded successfully!';
        } else {
            $_SESSION['error'] = 'Failed to save signature. Check folder permissions on public/images/.';
        }
        redirect('/clinic-report/settings?tab=report');
    }

    public function updateSystem()
    {
        requireAuth();
        verifyCsrf();
        if (auth()['role'] !== 'admin') redirect('/dashboard');

        $timeout = intval($_POST['session_timeout'] ?? 30);
        if ($timeout < 5)  $timeout = 5;
        if ($timeout > 120) $timeout = 120;
        $this->saveSetting('session_timeout', $timeout);

        $_SESSION['success'] = 'System settings updated!';
        redirect('/settings?tab=system');
    }

    public function changePassword()
    {
        requireAuth();
        verifyCsrf();

        $current = $_POST['current_password'] ?? '';
        $new     = $_POST['new_password']     ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $user = Database::fetchOne("SELECT * FROM users WHERE id = ?", [auth()['id']]);

        if (!password_verify($current, $user['password'])) {
            $_SESSION['error'] = 'Current password is incorrect.';
        redirect('/settings?tab=password');
        }
        if (strlen($new) < 6) {
            $_SESSION['error'] = 'New password must be at least 6 characters.';
        redirect('/settings?tab=password');
        }
        if ($new !== $confirm) {
            $_SESSION['error'] = 'New passwords do not match.';
        redirect('/settings?tab=password');
        }

        $hashed = password_hash($new, PASSWORD_BCRYPT);
        Database::execute("UPDATE users SET password = ? WHERE id = ?", [$hashed, auth()['id']]);

        $_SESSION['success'] = 'Password changed successfully!';
        redirect('/clinic-report/settings?tab=password');
    }
    public function printTemplate()
    {
        requireAuth();
        $settings = $this->getSettings();
        require_once BASE_PATH . '/resources/views/settings/print-template.php';
    }
}
