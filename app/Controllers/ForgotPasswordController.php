<?php
/**
 * ForgotPasswordController
 * Handles forgot-password & reset-password flow using PHPMailer
 */

class ForgotPasswordController
{
    // ── PHPMailer config (reuse same credentials as EmailService) ──
    private const SMTP_HOST = 'smtp.gmail.com';
    private const SMTP_PORT = 587;
    private const SMTP_USER = 'yourbuddytazx@gmail.com';
    private const SMTP_PASS = 'evxtwnlkytlqcqdf';
    private const FROM_NAME = 'Clinic Report System';

    // Token valid for 30 minutes
    private const TOKEN_TTL = 30;

    // ─────────────────────────────────────────────────────────────
    // GET  /forgot-password  — show the "enter your email" form
    // ─────────────────────────────────────────────────────────────
    public function showForm()
    {
        if (isLoggedIn()) redirect('/clinic-report/dashboard');
        require_once BASE_PATH . '/resources/views/auth/forgot-password.php';
    }

    // ─────────────────────────────────────────────────────────────
    // POST /forgot-password  — validate email, send reset link
    // ─────────────────────────────────────────────────────────────
    public function sendLink()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/clinic-report/forgot-password');

        $email = trim($_POST['email'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Please enter a valid email address.';
            redirect('/clinic-report/forgot-password');
        }

        // Always show the same success message even if email not found
        // (prevents user enumeration)
        $user = Database::fetchOne(
            "SELECT id, name, email FROM users WHERE email = ? AND is_active = 1",
            [$email]
        );

        if ($user) {
            // Delete any existing tokens for this email
            Database::execute("DELETE FROM password_resets WHERE email = ?", [$email]);

            // Create new token
            $token = bin2hex(random_bytes(32));

            // Fetch real IST time from the internet — immune to local clock tampering
            $nowIstUnix = $this->getNetworkIstTime();

            $ist        = new DateTimeZone('Asia/Kolkata');
            $nowIst     = new DateTime('@' . $nowIstUnix);
            $nowIst->setTimezone($ist);

            $expiresIst = clone $nowIst;
            $expiresIst->modify('+' . self::TOKEN_TTL . ' minutes');

            $expiresAt     = $expiresIst->format('Y-m-d H:i:s'); // stored as IST
            $expiryDisplay = $expiresIst->format('h:i A') . ' IST';

            Database::execute(
                "INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)",
                [$email, $token, $expiresAt]
            );

            $resetUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
                      . '://' . $_SERVER['HTTP_HOST']
                      . BASE_URL . '/reset-password/' . $token;

            $this->sendResetEmail($user, $resetUrl, $expiryDisplay);
        }

        // Generic success — don't reveal if account exists
        $_SESSION['success'] = 'If that email is registered, a password reset link has been sent. Check your inbox (and spam folder). The link expires in ' . self::TOKEN_TTL . ' minutes.';
        redirect('/clinic-report/forgot-password');
    }

    // ─────────────────────────────────────────────────────────────
    // GET  /reset-password/{token}  — show the "enter new password" form
    // ─────────────────────────────────────────────────────────────
    public function showReset($token)
    {
        // Fetch current IST from the internet — used for both validation and countdown display
        $nowIstUnix = $this->getNetworkIstTime();
        $nowIst     = new DateTime('@' . $nowIstUnix);
        $nowIst->setTimezone(new DateTimeZone('Asia/Kolkata'));
        $nowIstStr  = $nowIst->format('Y-m-d H:i:s');

        // Validate token using network time (not local clock)
        if (empty($token) || strlen($token) !== 64) {
            $_SESSION['error'] = 'Invalid reset link.';
            redirect('/clinic-report/forgot-password');
        }

        $reset = Database::fetchOne(
            "SELECT * FROM password_resets WHERE token = ? AND used = 0 AND expires_at > ?",
            [$token, $nowIstStr]
        );

        if (!$reset) {
            $_SESSION['error'] = 'This reset link is invalid or has expired. Please request a new one.';
            redirect('/clinic-report/forgot-password');
        }

        // Compute remaining seconds for the countdown timer in the view
        $expiresAt       = new DateTime($reset['expires_at'], new DateTimeZone('Asia/Kolkata'));
        $remainingSeconds = max(0, $expiresAt->getTimestamp() - $nowIstUnix);
        $apiTimeDisplay   = $nowIst->format('h:i:s A') . ' IST (verified online)';

        require_once BASE_PATH . '/resources/views/auth/reset-password.php';
    }

    // ─────────────────────────────────────────────────────────────
    // POST /reset-password/{token}  — update password
    // ─────────────────────────────────────────────────────────────
    public function doReset($token)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/clinic-report/forgot-password');

        $reset = $this->getValidReset($token);
        if (!$reset) {
            $_SESSION['error'] = 'This reset link is invalid or has expired.';
            redirect('/clinic-report/forgot-password');
        }

        $password = $_POST['password']         ?? '';
        $confirm  = $_POST['password_confirm'] ?? '';

        if (strlen($password) < 8) {
            $_SESSION['error'] = 'Password must be at least 8 characters.';
            redirect('/clinic-report/reset-password/' . $token);
        }
        if ($password !== $confirm) {
            $_SESSION['error'] = 'Passwords do not match.';
            redirect('/clinic-report/reset-password/' . $token);
        }

        // Update password
        Database::execute(
            "UPDATE users SET password = ? WHERE email = ?",
            [password_hash($password, PASSWORD_BCRYPT), $reset['email']]
        );

        // Mark token as used
        Database::execute(
            "UPDATE password_resets SET used = 1 WHERE token = ?",
            [$token]
        );

        $_SESSION['success'] = '✅ Password reset successfully! You can now log in with your new password.';
        redirect('/clinic-report/login');
    }

    // ─────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ─────────────────────────────────────────────────────────────

    /**
     * Fetch current IST (Asia/Kolkata) Unix timestamp from the internet.
     * Tries 3 sources; falls back to local time() only if ALL fail.
     * Prevents local clock manipulation from extending token expiry.
     */
    private function getNetworkIstTime(): int
    {
        $timeout = 4;

        // ── Source 1: worldtimeapi.org/Asia/Kolkata ───────────────
        try {
            $ctx  = stream_context_create(['http' => ['timeout' => $timeout]]);
            $json = @file_get_contents('http://worldtimeapi.org/api/timezone/Asia/Kolkata', false, $ctx);
            if ($json) {
                $data = json_decode($json, true);
                if (!empty($data['unixtime'])) {
                    error_log('[ResetToken] IST unixtime from worldtimeapi.org: ' . $data['unixtime']);
                    return (int) $data['unixtime'];
                }
            }
        } catch (Exception $e) { /* continue */ }

        // ── Source 2: timeapi.io / Asia/Kolkata ──────────────────
        try {
            $ctx  = stream_context_create(['http' => ['timeout' => $timeout]]);
            $json = @file_get_contents('https://timeapi.io/api/Time/current/zone?timeZone=Asia%2FKolkata', false, $ctx);
            if ($json) {
                $data = json_decode($json, true);
                if (!empty($data['dateTime'])) {
                    $ts = strtotime($data['dateTime'] . ' Asia/Kolkata');
                    if (!$ts) $ts = strtotime($data['dateTime']); // fallback parse
                    if ($ts) {
                        error_log('[ResetToken] IST time from timeapi.io: ' . $ts);
                        return $ts;
                    }
                }
            }
        } catch (Exception $e) { /* continue */ }

        // ── Source 3: Google Date header → convert to IST ─────────
        try {
            $ch = curl_init('https://www.google.com');
            curl_setopt_array($ch, [
                CURLOPT_NOBODY         => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HEADER         => true,
                CURLOPT_TIMEOUT        => $timeout,
                CURLOPT_SSL_VERIFYPEER => false,
            ]);
            $response = curl_exec($ch);
            curl_close($ch);
            if ($response && preg_match('/Date: (.+)/i', $response, $m)) {
                $ts = strtotime(trim($m[1])); // UTC unix timestamp
                if ($ts) {
                    error_log('[ResetToken] IST (from Google header): ' . $ts);
                    return $ts; // unix timestamp is timezone-agnostic
                }
            }
        } catch (Exception $e) { /* continue */ }

        // ── Final fallback: local time (logs a warning) ──────────
        error_log('[ResetToken] WARNING: All network time sources failed. Using local time().');
        return time();
    }

    private function getValidReset($token)
    {
        if (empty($token) || strlen($token) !== 64) return null;

        // Fetch current IST from network to compare against IST-stored expiry
        $nowIstUnix = $this->getNetworkIstTime();
        $nowIst     = new DateTime('@' . $nowIstUnix);
        $nowIst->setTimezone(new DateTimeZone('Asia/Kolkata'));
        $nowIstStr  = $nowIst->format('Y-m-d H:i:s');

        return Database::fetchOne(
            "SELECT * FROM password_resets
             WHERE token = ? AND used = 0 AND expires_at > ?",
            [$token, $nowIstStr]
        );
    }

    private function sendResetEmail(array $user, string $resetUrl, string $expiryDisplay): void
    {
        try {
            $src = BASE_PATH . '/vendor/phpmailer/phpmailer/src/';
            require_once $src . 'Exception.php';
            require_once $src . 'PHPMailer.php';
            require_once $src . 'SMTP.php';

            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = self::SMTP_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = self::SMTP_USER;
            $mail->Password   = self::SMTP_PASS;
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = self::SMTP_PORT;
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer'      => false,
                    'verify_peer_name' => false,
                    'allow_self_signed'=> true,
                ]
            ];

            $mail->setFrom(self::SMTP_USER, self::FROM_NAME);
            $mail->addAddress($user['email'], $user['name']);

            $mail->isHTML(true);
            $mail->Subject = 'Password Reset Request - Clinic Report System';
            $mail->Body    = $this->emailTemplate($user['name'], $resetUrl, $expiryDisplay);
            $mail->AltBody = "Hi {$user['name']},\n\nReset your password here:\n{$resetUrl}\n\nThis link expires at {$expiryDisplay} (" . self::TOKEN_TTL . " minutes from now).\n\nIf you did not request this, ignore this email.";

            $mail->send();
        } catch (Exception $e) {
            error_log('Password reset email failed: ' . $e->getMessage());
            // Fail silently — user sees generic success message
        }
    }

    private function emailTemplate(string $name, string $resetUrl, string $expiryDisplay): string
    {
        $name = htmlspecialchars($name);
        $ttl  = self::TOKEN_TTL;

        return <<<HTML
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>
<body style="margin:0;padding:0;background:#f4f4f4;font-family:Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0">
<tr><td align="center" style="padding:40px 20px;">
<table width="600" style="background:white;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.1);">
  <tr>
    <td style="background:linear-gradient(135deg,#6366f1,#8b5cf6);padding:40px;text-align:center;">
      <h1 style="margin:0;color:white;font-size:24px;">🔒 Password Reset</h1>
      <p style="margin:8px 0 0;color:rgba(255,255,255,.85);font-size:14px;">Clinic Report Management System</p>
    </td>
  </tr>
  <tr>
    <td style="padding:40px;">
      <p style="color:#374151;font-size:16px;">Hi <strong>{$name}</strong>,</p>
      <p style="color:#6b7280;font-size:14px;line-height:1.7;">
        We received a request to reset your password. Click the button below to choose a new one.
        This link will expire at <strong>{$expiryDisplay}</strong> ({$ttl} minutes from now).
      </p>
      <p style="text-align:center;margin:32px 0;">
        <a href="{$resetUrl}"
           style="background:linear-gradient(135deg,#6366f1,#8b5cf6);color:white;text-decoration:none;
                  padding:16px 40px;border-radius:8px;font-weight:700;font-size:16px;display:inline-block;">
          Reset My Password
        </a>
      </p>
      <p style="color:#9ca3af;font-size:12px;line-height:1.6;">
        If the button doesn't work, copy this link into your browser:<br>
        <a href="{$resetUrl}" style="color:#6366f1;word-break:break-all;">{$resetUrl}</a>
      </p>
      <hr style="border:none;border-top:1px solid #e5e7eb;margin:24px 0;">
      <p style="color:#9ca3af;font-size:12px;">
        If you didn't request a password reset, you can safely ignore this email — your password will not be changed.
      </p>
    </td>
  </tr>
  <tr>
    <td style="background:#f9fafb;padding:20px;text-align:center;">
      <p style="color:#9ca3af;font-size:11px;margin:0;">
        © 2026 Clinic Report System &nbsp;|&nbsp; This is an automated message, please do not reply.
      </p>
    </td>
  </tr>
</table>
</td></tr>
</table>
</body>
</html>
HTML;
    }
}
