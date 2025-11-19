<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bengkel_reminder');
define('DB_PORT', 3306);

// Konfigurasi Aplikasi
define('APP_NAME', 'BengkelReminder');
define('APP_URL', 'http://localhost/BengkelReminder');
define('APP_DEBUG', true);

// Konfigurasi API Keys (Placeholder)
define('WHATSAPP_API_KEY', 'your-whatsapp-api-key');
define('WHATSAPP_API_URL', 'https://api.whatsapp.com/send');

// Konfigurasi Email (PHPMailer)
define('MAIL_DRIVER', 'smtp');
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'your-email@gmail.com');
define('MAIL_PASSWORD', 'your-app-password');
define('MAIL_FROM', 'noreply@bengkelreminder.com');
define('MAIL_FROM_NAME', 'Bengkel Reminder');

// Error reporting
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Set timezone
date_default_timezone_set('Asia/Jakarta');

// Session configuration
session_start();

// CORS Headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=UTF-8');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
?>
