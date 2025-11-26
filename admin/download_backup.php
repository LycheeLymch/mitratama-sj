<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$file = $_GET['file'] ?? '';
if (empty($file)) {
    die('File not specified');
}

$filepath = BACKUP_PATH . '/' . basename($file);

// Security check
if (!file_exists($filepath) || !is_file($filepath)) {
    die('File not found');
}

// Check if file is in backup directory
$realPath = realpath($filepath);
$backupRealPath = realpath(BACKUP_PATH);
if (strpos($realPath, $backupRealPath) !== 0) {
    die('Invalid file path');
}

// Log download
logActivity($_SESSION['admin_id'], 'download', 'backup', null, "Downloaded backup: $file");

// Send file
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($file) . '"');
header('Content-Length: ' . filesize($filepath));
readfile($filepath);
exit;
?>

