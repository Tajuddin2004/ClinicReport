<?php
/**
 * Application Configuration
 */

return [
    'name' => 'Pathology Clinic Management System',

    // Auto-detected — works on both localhost subfolder and live server root
    'url'  => (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http')
              . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost')
              . (defined('BASE_URL') ? BASE_URL : ''),

    'timezone' => 'Asia/Kolkata',
    'locale'   => 'en',

    // Paths
    'upload_path'  => PUBLIC_PATH . '/uploads',
    'reports_path' => PUBLIC_PATH . '/reports',
    'qrcodes_path' => PUBLIC_PATH . '/qrcodes',
];
