<?php
/**
 * Email Service with Gmail SMTP Support
 * Uses MIME multipart with CID attachments for QR codes
 */

class EmailService
{
    // Gmail SMTP Configuration
    private static $smtpHost = 'smtp.gmail.com';
    private static $smtpPort = 587;
    private static $smtpUsername = 'yourbuddytazx@gmail.com';
    private static $smtpPassword = 'evxtwnlkytlqcqdf';
    private static $fromEmail = 'yourbuddytazx@gmail.com';
    private static $fromName = 'Pathology Clinic';

    /**
     * Send report ready email to patient
     * $viewUrl is the public verification link — QR is generated live from the API
     */
    public static function sendReportEmail($patient, $report, $viewUrl, $qrCodePath = null)
    {
        try {
            if (empty(self::$smtpPassword)) {
                throw new Exception("⚠️ Gmail App Password is not configured!");
            }

            $to = $patient['email'];
            $subject = 'Your Medical Report is Ready - ' . $report['report_number'];

            // QR code image served live — no file needed
            $qrImageUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($viewUrl);

            $htmlBody = self::generateEmailTemplate($patient, $report, $viewUrl, $qrImageUrl);

            $sent = self::sendViaSMTP($to, $subject, $htmlBody);

            if ($sent) {
                error_log("✅ Report email sent successfully to: {$to}");
                return true;
            } else {
                throw new Exception("Failed to send email");
            }
        } catch (Exception $e) {
            error_log("❌ Email sending error: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Send email via Gmail SMTP (simple HTML — no file attachments)
     */
    private static function sendViaSMTP($to, $subject, $htmlBody)
    {
        $smtp = null;

        try {
            $context = stream_context_create([
                'ssl' => [
                    'verify_peer'       => false,
                    'verify_peer_name'  => false,
                    'allow_self_signed' => true
                ]
            ]);

            error_log("📡 Connecting to Gmail SMTP...");
            $smtp = stream_socket_client(
                'tcp://' . self::$smtpHost . ':' . self::$smtpPort,
                $errno, $errstr, 30,
                STREAM_CLIENT_CONNECT, $context
            );

            if (!$smtp) throw new Exception("SMTP Connection failed: $errstr ($errno)");

            $response = fgets($smtp, 515);
            if (strpos($response, '220') === false)
                throw new Exception("Invalid SMTP greeting: " . trim($response));

            fputs($smtp, "EHLO localhost\r\n");
            while ($line = fgets($smtp, 515)) { if (substr($line, 3, 1) === ' ') break; }

            fputs($smtp, "STARTTLS\r\n");
            $response = fgets($smtp, 515);
            if (strpos($response, '220') === false)
                throw new Exception("STARTTLS failed: " . trim($response));

            stream_socket_enable_crypto($smtp, true,
                STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT);

            fputs($smtp, "EHLO localhost\r\n");
            while ($line = fgets($smtp, 515)) { if (substr($line, 3, 1) === ' ') break; }

            fputs($smtp, "AUTH LOGIN\r\n"); fgets($smtp, 515);
            fputs($smtp, base64_encode(self::$smtpUsername) . "\r\n"); fgets($smtp, 515);
            fputs($smtp, base64_encode(self::$smtpPassword) . "\r\n");
            $response = fgets($smtp, 515);
            if (strpos($response, '235') === false)
                throw new Exception("SMTP Authentication failed: " . trim($response));

            fputs($smtp, "MAIL FROM: <" . self::$fromEmail . ">\r\n"); fgets($smtp, 515);
            fputs($smtp, "RCPT TO: <{$to}>\r\n"); fgets($smtp, 515);
            fputs($smtp, "DATA\r\n"); fgets($smtp, 515);

            // Simple HTML email — no attachments
            $message  = "From: " . self::$fromName . " <" . self::$fromEmail . ">\r\n";
            $message .= "To: {$to}\r\n";
            $message .= "Subject: {$subject}\r\n";
            $message .= "MIME-Version: 1.0\r\n";
            $message .= "Content-Type: text/html; charset=UTF-8\r\n";
            $message .= "Content-Transfer-Encoding: 7bit\r\n";
            $message .= "\r\n";
            $message .= $htmlBody . "\r\n.\r\n";

            fputs($smtp, $message);
            $response = fgets($smtp, 515);

            fputs($smtp, "QUIT\r\n");
            fclose($smtp);

            return strpos($response, '250') !== false;

        } catch (Exception $e) {
            if ($smtp) fclose($smtp);
            throw $e;
        }
    }

    /**
     * Generate HTML email template — QR image is loaded live from qrserver.com
     */
    private static function generateEmailTemplate($patient, $report, $viewUrl, $qrImageUrl)
    {
        $patientName  = htmlspecialchars($patient['name']);
        $reportNumber = htmlspecialchars($report['report_number']);
        $testName     = htmlspecialchars($report['test_name'] ?? 'Medical Test');

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background: #f4f4f4; }
        .container { max-width: 600px; margin: 20px auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .header  { background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; padding: 30px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { padding: 30px; }
        .report-info { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .info-row { display: flex; justify-content: space-between; margin: 10px 0; }
        .info-label { font-weight: 600; color: #666; }
        .btn { display: inline-block; background: #6366f1; color: white; padding: 15px 40px; text-decoration: none; border-radius: 8px; font-weight: 600; margin: 20px 0; }
        .qr-section { text-align: center; margin: 30px 0; padding: 20px; background: #f8f9fa; border-radius: 8px; }
        .qr-section img { width: 180px; height: 180px; border: 3px solid #6366f1; border-radius: 8px; }
        .footer { background: #f8f9fa; padding: 20px; text-align: center; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header"><h1>🏥 Your Medical Report is Ready</h1></div>
        <div class="content">
            <p>Dear <strong>{$patientName}</strong>,</p>
            <p>Your medical test report has been finalized and is now available for viewing online.</p>
            <div class="report-info">
                <div class="info-row"><span class="info-label">Report Number:</span><span>{$reportNumber}</span></div>
                <div class="info-row"><span class="info-label">Test Name:</span><span>{$testName}</span></div>
                <div class="info-row"><span class="info-label">Status:</span><span style="color:#10b981;font-weight:600;">✓ Finalized</span></div>
            </div>
            <p style="text-align:center;"><a href="{$viewUrl}" class="btn">📄 View Your Report</a></p>
            <div class="qr-section">
                <p style="margin-bottom:15px;font-weight:600;">Scan QR Code to View Report</p>
                <img src="{$qrImageUrl}" alt="QR Code">
                <p style="margin-top:15px;font-size:12px;color:#666;">Scan this QR code with your phone camera to view your report instantly</p>
            </div>
            <p style="background:#fef3c7;padding:15px;border-left:4px solid #f59e0b;border-radius:4px;font-size:14px;">
                <strong>Note:</strong> This link is secure and unique to your report. You can access it anytime without logging in.
            </p>
            <p>If you have any questions, contact the clinic with your report number.</p>
            <p>Best regards,<br><strong>Pathology Clinic Team</strong></p>
        </div>
        <div class="footer">
            <p>This is an automated email. Please do not reply.</p>
            <p>&copy; 2026 Pathology Clinic. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
HTML;
    }
}
