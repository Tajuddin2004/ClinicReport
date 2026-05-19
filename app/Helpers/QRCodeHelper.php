<?php
/**
 * QR Code Helper
 * Generates QR codes for report viewing links
 */

class QRCodeHelper
{
    /**
     * Generate QR code for a given URL
     * Uses QR Server API (no dependencies required)
     * 
     * @param string $url The URL to encode in QR code
     * @param string $reportNumber The report number for filename
     * @return string|false Path to saved QR code image or false on failure
     */
    public static function generateQRCode($url, $reportNumber)
    {
        try {
            // QR Server API endpoint
            $apiUrl = 'https://api.qrserver.com/v1/create-qr-code/';

            // QR code parameters
            $params = http_build_query([
                'size' => '300x300',
                'data' => $url,
                'format' => 'png',
                'margin' => 10
            ]);

            // Full API URL
            $qrApiUrl = $apiUrl . '?' . $params;

            // Download QR code image
            $imageData = @file_get_contents($qrApiUrl);

            if ($imageData === false) {
                error_log("Failed to generate QR code for report: $reportNumber");
                return false;
            }

            // Create filename
            $filename = 'qr_' . $reportNumber . '.png';
            $filepath = BASE_PATH . '/public/qr-codes/' . $filename;

            // Save QR code image
            $saved = file_put_contents($filepath, $imageData);

            if ($saved === false) {
                error_log("Failed to save QR code for report: $reportNumber");
                return false;
            }

            // Return relative path for database storage
            return BASE_URL . '/public/qr-codes/' . $filename;

        }
        catch (Exception $e) {
            error_log("QR Code generation error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete QR code file
     * 
     * @param string $qrCodePath Path to QR code file
     * @return bool Success status
     */
    public static function deleteQRCode($qrCodePath)
    {
        if (empty($qrCodePath)) {
            return false;
        }

        // Convert relative path to absolute
        $absolutePath = str_replace(BASE_URL . '/public/', BASE_PATH . '/public/', $qrCodePath);

        if (file_exists($absolutePath)) {
            return unlink($absolutePath);
        }

        return false;
    }

    /**
     * Check if QR code exists
     * 
     * @param string $qrCodePath Path to QR code file
     * @return bool
     */
    public static function qrCodeExists($qrCodePath)
    {
        if (empty($qrCodePath)) {
            return false;
        }

        $absolutePath = str_replace(BASE_URL . '/public/', BASE_PATH . '/public/', $qrCodePath);
        return file_exists($absolutePath);
    }
}
