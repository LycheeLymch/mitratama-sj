<?php
/**
 * Konfigurasi Umum Website
 * Mitratama Servisindo Jaya
 */

// Support environment variables for cloud hosting
define('SITE_NAME', 'Mitratama Servisindo Jaya');
define('SITE_URL', 'http://localhost/mitratama');
define('ADMIN_EMAIL', 'admin@mitratama-sj.co.id');

// Path Configuration
define('BASE_PATH', __DIR__ . '/..');
define('UPLOAD_PATH', BASE_PATH . '/assets/images/gallery');
define('BACKUP_PATH', BASE_PATH . '/backups');

// Security
define('SESSION_NAME', 'msj_admin_session');
define('SESSION_LIFETIME', 3600 * 8); // 8 hours

// Admin Configuration
define('ADMIN_MIN_PASSWORD_LENGTH', 8);

// File Upload
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/jpg', 'image/png', 'image/gif']);

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

