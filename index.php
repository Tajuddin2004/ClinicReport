<?php
/**
 * Pathology Clinic Management System
 * Main Entry Point
 */

// Display errors for development
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session
session_start();

// ── Security headers ──
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Define paths
define('BASE_PATH', __DIR__);
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('CONFIG_PATH', BASE_PATH . '/config');

// Auto-detect the subfolder prefix for both localhost and live server deployment.
// XAMPP subfolder: BASE_URL = '/clinic-report'   |   Live domain root: BASE_URL = ''
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
define('BASE_URL', rtrim($scriptDir === '/' ? '' : $scriptDir, '/'));

// Load configuration
require_once CONFIG_PATH . '/database.php';
require_once CONFIG_PATH . '/app.php';

// Load router
require_once BASE_PATH . '/routes/web.php';

// Initialize application
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Remove query string
$requestUri = strtok($requestUri, '?');

// Route the request
route($requestUri, $requestMethod);