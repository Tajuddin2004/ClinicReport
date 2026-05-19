<?php
/**
 * SMS Service using SMS Gate Cloud API
 * 
 * Uses JWT Bearer Token authentication:
 *   1. Gets a short-lived JWT token via Basic Auth
 *   2. Sends SMS using Bearer token
 * 
 * SMS Gate app: https://sms-gate.app
 */

class SmsService
{
    // ── SMS Gate Cloud Configuration ─────────────────────────────────────
    private static $baseUrl  = 'https://api.sms-gate.app';
    private static $login    = 'Y2ADQ-';
    private static $password = '3yzuccdtu1gnpc';
    
    /**
     * Send report notification SMS to patient
     */
    public static function sendReportSms($patient, $report, $viewUrl)
    {
        $mobile = $patient['mobile'] ?? '';
        
        if (empty($mobile)) {
            error_log("SMS skipped – no mobile number for patient: {$patient['name']}");
            return false;
        }
        
        $mobile  = self::formatMobile($mobile);
        $message = self::buildMessage($patient, $report, $viewUrl);
        
        return self::sendViaSmsGate($mobile, $message);
    }
    
    /**
     * Format mobile number — adds +91 (India) if needed
     */
    private static function formatMobile($mobile)
    {
        $mobile = preg_replace('/[\s\-\.\(\)]/', '', $mobile);
        
        if (strpos($mobile, '0') === 0) {
            $mobile = substr($mobile, 1);
        }
        
        if (strlen($mobile) === 10 && is_numeric($mobile)) {
            $mobile = '+91' . $mobile;
        }
        
        if (strpos($mobile, '91') === 0 && strlen($mobile) === 12) {
            $mobile = '+' . $mobile;
        }
        
        return $mobile;
    }
    
    /**
     * Build SMS message body
     */
    private static function buildMessage($patient, $report, $viewUrl)
    {
        $name     = $patient['name'];
        $age      = $patient['age'] ?? '';
        $testName = $report['test_name'] ?? 'Medical Test';
        $reportNo = $report['report_number'] ?? '';
        
        $msg  = "Dear {$name},\n\n";
        $msg .= "Greetings from Pathology Clinic!\n\n";
        $msg .= "Your medical report is ready.\n\n";
        $msg .= "Patient: {$name}";
        if (!empty($age)) {
            $msg .= ", Age: {$age}";
        }
        $msg .= "\n";
        $msg .= "Test: {$testName}\n";
        $msg .= "Report No: {$reportNo}\n\n";
        $msg .= "View your report online:\n{$viewUrl}\n\n";
        $msg .= "Thank you for choosing our clinic.\n";
        $msg .= "- Pathology Clinic";
        
        return $msg;
    }
    
    /**
     * Get JWT token from SMS Gate Cloud
     */
    private static function getJwtToken()
    {
        $url = self::$baseUrl . '/3rdparty/v1/auth/token';
        $auth = base64_encode(self::$login . ':' . self::$password);
        
        $payload = json_encode([
            'ttl'    => 300,
            'scopes' => ['messages:send']
        ]);
        
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Authorization: Basic ' . $auth,
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error    = curl_error($ch);
        curl_close($ch);
        
        if ($httpCode < 200 || $httpCode >= 300 || !empty($error)) {
            error_log("SMS Gate auth failed (HTTP {$httpCode}): {$response} {$error}");
            return null;
        }
        
        $data = json_decode($response, true);
        return $data['token'] ?? $data['access_token'] ?? null;
    }
    
    /**
     * Send SMS via SMS Gate Cloud API using JWT Bearer token
     */
    private static function sendViaSmsGate($phoneNumber, $message)
    {
        try {
            // Step 1: Get JWT token
            $token = self::getJwtToken();
            
            if (empty($token)) {
                error_log("SMS Gate: Failed to obtain JWT token");
                return false;
            }
            
            // Step 2: Send SMS
            $url = self::$baseUrl . '/3rdparty/v1/message';
            
            $payload = json_encode([
                'message'      => $message,
                'phoneNumbers' => [$phoneNumber],
            ]);
            
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $payload,
                CURLOPT_HTTPHEADER     => [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $token,
                ],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 15,
                CURLOPT_SSL_VERIFYPEER => false,
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error    = curl_error($ch);
            curl_close($ch);
            
            if (!empty($error)) {
                error_log("SMS Gate connection error: {$error}");
                return false;
            }
            
            if ($httpCode >= 200 && $httpCode < 300) {
                error_log("SMS sent successfully to {$phoneNumber}");
                return true;
            }
            
            error_log("SMS Gate returned HTTP {$httpCode}: {$response}");
            return false;
            
        } catch (Exception $e) {
            error_log("SMS sending error: " . $e->getMessage());
            return false;
        }
    }
}
