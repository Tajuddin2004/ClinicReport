<?php

class DoctorController
{
    public function store()
    {
        requireAuth();
        verifyCsrf();
        if (auth()['role'] !== 'admin') redirect('/settings?tab=report');

        $name = trim($_POST['name'] ?? '');
        $qual = trim($_POST['qualification'] ?? '');

        if (!$name) {
            $_SESSION['error'] = 'Doctor name is required.';
            redirect('/settings?tab=report');
        }

        Database::execute(
            "INSERT INTO doctors (name, qualification) VALUES (?, ?)",
            [$name, $qual ?: null]
        );
        $_SESSION['success'] = 'Doctor "' . htmlspecialchars($name) . '" added!';
        redirect('/settings?tab=report');
    }

    public function update($id)
    {
        requireAuth();
        verifyCsrf();
        if (auth()['role'] !== 'admin') redirect('/settings?tab=report');

        $name = trim($_POST['name'] ?? '');
        $qual = trim($_POST['qualification'] ?? '');

        if (!$name) {
            $_SESSION['error'] = 'Doctor name is required.';
            redirect('/settings?tab=report');
        }

        Database::execute(
            "UPDATE doctors SET name = ?, qualification = ? WHERE id = ?",
            [$name, $qual ?: null, intval($id)]
        );
        $_SESSION['success'] = 'Doctor updated!';
        redirect('/settings?tab=report');
    }

    public function uploadSignature($id)
    {
        requireAuth();
        verifyCsrf();
        if (auth()['role'] !== 'admin') redirect('/settings?tab=report');

        if (!isset($_FILES['signature']) || $_FILES['signature']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = 'No file uploaded or upload error.';
            redirect('/settings?tab=report');
        }

        $file    = $_FILES['signature'];
        $allowed = [IMAGETYPE_PNG, IMAGETYPE_JPEG];

        $imageInfo = @getimagesize($file['tmp_name']);
        if ($imageInfo === false || !in_array($imageInfo[2], $allowed)) {
            $_SESSION['error'] = 'Only real PNG or JPG image files are allowed.';
            redirect('/settings?tab=report');
        }
        if ($file['size'] > 2 * 1024 * 1024) {
            $_SESSION['error'] = 'File too large. Max 2MB.';
            redirect('/settings?tab=report');
        }

        $ext      = ($imageInfo[2] === IMAGETYPE_PNG) ? 'png' : 'jpg';
        $filename = 'doctor_sig_' . intval($id) . '_' . date('Ymd_His') . '.' . $ext;
        $dest     = BASE_PATH . '/public/images/' . $filename;

        $old = Database::fetchOne("SELECT signature_filename FROM doctors WHERE id = ?", [intval($id)]);
        if ($old && !empty($old['signature_filename'])) {
            $oldPath = BASE_PATH . '/public/images/' . basename($old['signature_filename']);
            if (file_exists($oldPath)) @unlink($oldPath);
        }

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            Database::execute(
                "UPDATE doctors SET signature_filename = ? WHERE id = ?",
                [$filename, intval($id)]
            );
            $_SESSION['success'] = 'Signature uploaded!';
        } else {
            $_SESSION['error'] = 'Upload failed. Check permissions on public/images/.';
        }
        redirect('/settings?tab=report');
    }

    public function setActive($id)
    {
        requireAuth();
        verifyCsrf();
        if (auth()['role'] !== 'admin') redirect('/settings?tab=report');

        $doc = Database::fetchOne("SELECT id, name FROM doctors WHERE id = ?", [intval($id)]);
        if (!$doc) redirect('/settings?tab=report');

        Database::execute(
            "INSERT INTO settings (setting_key, setting_value) VALUES ('active_doctor_id', ?)
             ON DUPLICATE KEY UPDATE setting_value = ?",
            [$id, $id]
        );
        $_SESSION['success'] = '"' . htmlspecialchars($doc['name']) . '" is now the active signing doctor.';
        redirect('/settings?tab=report');
    }

    public function destroy($id)
    {
        requireAuth();
        verifyCsrf();
        if (auth()['role'] !== 'admin') redirect('/settings?tab=report');

        $reportCount = Database::fetchOne(
            "SELECT COUNT(*) as cnt FROM reports WHERE doctor_id = ?", [intval($id)]
        )['cnt'] ?? 0;

        if ($reportCount > 0) {
            $_SESSION['error'] = "Cannot delete — this doctor is linked to {$reportCount} report(s).";
            redirect('/settings?tab=report');
        }

        $doc = Database::fetchOne("SELECT signature_filename FROM doctors WHERE id = ?", [intval($id)]);
        if ($doc && !empty($doc['signature_filename'])) {
            $oldPath = BASE_PATH . '/public/images/' . basename($doc['signature_filename']);
            if (file_exists($oldPath)) @unlink($oldPath);
        }

        Database::execute("DELETE FROM doctors WHERE id = ?", [intval($id)]);
        $_SESSION['success'] = 'Doctor removed.';
        redirect('/settings?tab=report');
    }
}
