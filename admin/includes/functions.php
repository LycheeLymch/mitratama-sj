<?php
/**
 * Helper Functions
 * Admin Panel - Mitratama Servisindo Jaya
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

// Get system settings
function getSetting($key, $default = null) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT setting_value, setting_type FROM system_settings WHERE setting_key = ?");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $value = $row['setting_value'];
        
        // Convert based on type
        if ($row['setting_type'] === 'boolean') {
            return (bool)$value;
        } elseif ($row['setting_type'] === 'number') {
            return (int)$value;
        } elseif ($row['setting_type'] === 'json') {
            return json_decode($value, true);
        }
        
        $stmt->close();
        $conn->close();
        return $value;
    }
    
    $stmt->close();
    $conn->close();
    return $default;
}

// Set system setting
function setSetting($key, $value, $type = 'text') {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("INSERT INTO system_settings (setting_key, setting_value, setting_type) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE setting_value = ?, setting_type = ?");
    $stmt->bind_param("sssss", $key, $value, $type, $value, $type);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

// Upload image
function uploadImage($file, $folder = 'gallery') {
    if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return ['success' => false, 'message' => 'No file uploaded'];
    }
    
    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File too large. Maximum size is ' . (MAX_FILE_SIZE / 1024 / 1024) . 'MB'];
    }
    
    // Check file type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, ALLOWED_IMAGE_TYPES)) {
        return ['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, and GIF are allowed'];
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $uploadPath = UPLOAD_PATH . '/' . $filename;
    
    // Create directory if not exists
    if (!is_dir(UPLOAD_PATH)) {
        mkdir(UPLOAD_PATH, 0755, true);
    }
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return [
            'success' => true,
            'filename' => $filename,
            'path' => 'assets/images/gallery/' . $filename
        ];
    }
    
    return ['success' => false, 'message' => 'Failed to upload file'];
}

// Delete image
function deleteImage($imagePath) {
    $fullPath = BASE_PATH . '/' . $imagePath;
    if (file_exists($fullPath) && is_file($fullPath)) {
        return unlink($fullPath);
    }
    return false;
}

// Get dashboard statistics
function getDashboardStats() {
    $conn = getDBConnection();
    $stats = [];
    
    // Total gallery images
    $result = $conn->query("SELECT COUNT(*) as total FROM gallery WHERE is_active = 1");
    $stats['gallery'] = $result->fetch_assoc()['total'];
    
    // Total schedules
    $result = $conn->query("SELECT COUNT(*) as total FROM training_schedules");
    $stats['schedules'] = $result->fetch_assoc()['total'];
    
    // Upcoming schedules
    $result = $conn->query("SELECT COUNT(*) as total FROM training_schedules WHERE start_date >= CURDATE() AND status = 'scheduled'");
    $stats['upcoming'] = $result->fetch_assoc()['total'];
    
    // Total registrations
    $result = $conn->query("SELECT COUNT(*) as total FROM training_registrations");
    $stats['registrations'] = $result->fetch_assoc()['total'];
    
    // Gallery by category
    $result = $conn->query("SELECT category, COUNT(*) as total FROM gallery WHERE is_active = 1 GROUP BY category");
    $stats['gallery_by_category'] = [];
    while ($row = $result->fetch_assoc()) {
        $stats['gallery_by_category'][$row['category']] = $row['total'];
    }
    
    // Schedules by status
    $result = $conn->query("SELECT status, COUNT(*) as total FROM training_schedules GROUP BY status");
    $stats['schedules_by_status'] = [];
    while ($row = $result->fetch_assoc()) {
        $stats['schedules_by_status'][$row['status']] = $row['total'];
    }
    
    // Schedules by program
    $result = $conn->query("SELECT program_type, COUNT(*) as total FROM training_schedules GROUP BY program_type ORDER BY total DESC LIMIT 5");
    $stats['schedules_by_program'] = [];
    while ($row = $result->fetch_assoc()) {
        $stats['schedules_by_program'][$row['program_type']] = $row['total'];
    }
    
    // Registrations by status
    $result = $conn->query("SELECT status, COUNT(*) as total FROM training_registrations GROUP BY status");
    $stats['registrations_by_status'] = [];
    while ($row = $result->fetch_assoc()) {
        $stats['registrations_by_status'][$row['status']] = $row['total'];
    }
    
    // Pending registrations
    $result = $conn->query("SELECT COUNT(*) as total FROM training_registrations WHERE status = 'pending'");
    $stats['pending_registrations'] = $result->fetch_assoc()['total'];
    
    // Confirmed registrations
    $result = $conn->query("SELECT COUNT(*) as total FROM training_registrations WHERE status = 'confirmed'");
    $stats['confirmed_registrations'] = $result->fetch_assoc()['total'];
    
    // Registrations this month
    $result = $conn->query("SELECT COUNT(*) as total FROM training_registrations WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())");
    $stats['registrations_this_month'] = $result->fetch_assoc()['total'];
    
    // Registrations this week
    $result = $conn->query("SELECT COUNT(*) as total FROM training_registrations WHERE YEARWEEK(created_at) = YEARWEEK(CURDATE())");
    $stats['registrations_this_week'] = $result->fetch_assoc()['total'];
    
    // Registrations today
    $result = $conn->query("SELECT COUNT(*) as total FROM training_registrations WHERE DATE(created_at) = CURDATE()");
    $stats['registrations_today'] = $result->fetch_assoc()['total'];
    
    // Total admins
    $result = $conn->query("SELECT COUNT(*) as total FROM admins");
    $stats['admins'] = $result->fetch_assoc()['total'];
    
    // Active schedules (ongoing)
    $result = $conn->query("SELECT COUNT(*) as total FROM training_schedules WHERE status = 'ongoing'");
    $stats['ongoing_schedules'] = $result->fetch_assoc()['total'];
    
    // Completed schedules
    $result = $conn->query("SELECT COUNT(*) as total FROM training_schedules WHERE status = 'completed'");
    $stats['completed_schedules'] = $result->fetch_assoc()['total'];
    
    // Total participants (all registrations)
    $result = $conn->query("SELECT COUNT(*) as total FROM training_registrations WHERE status != 'cancelled'");
    $stats['total_participants'] = $result->fetch_assoc()['total'];
    
    $conn->close();
    return $stats;
}

// Get system health
function getSystemHealth() {
    $health = [
        'database' => testConnection(),
        'disk_space' => disk_free_space(BASE_PATH),
        'disk_total' => disk_total_space(BASE_PATH),
        'php_version' => PHP_VERSION,
        'memory_limit' => ini_get('memory_limit'),
        'upload_max' => ini_get('upload_max_filesize'),
        'post_max' => ini_get('post_max_size'),
    ];
    
    return $health;
}

// Backup database
function backupDatabase() {
    $backupDir = BACKUP_PATH;
    if (!is_dir($backupDir)) {
        mkdir($backupDir, 0755, true);
    }
    
    $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
    $filepath = $backupDir . '/' . $filename;
    
    $command = sprintf(
        'mysqldump --user=%s --password=%s --host=%s %s > %s',
        escapeshellarg(DB_USER),
        escapeshellarg(DB_PASS),
        escapeshellarg(DB_HOST),
        escapeshellarg(DB_NAME),
        escapeshellarg($filepath)
    );
    
    exec($command, $output, $returnVar);
    
    if ($returnVar === 0 && file_exists($filepath)) {
        return ['success' => true, 'filename' => $filename, 'path' => $filepath];
    }
    
    return ['success' => false, 'message' => 'Backup failed'];
}

// Clear cache
function clearCache() {
    $cacheDir = BASE_PATH . '/cache';
    $cleared = 0;
    
    if (is_dir($cacheDir)) {
        $files = glob($cacheDir . '/*');
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
                $cleared++;
            }
        }
    }
    
    // Clear opcache if enabled
    if (function_exists('opcache_reset')) {
        opcache_reset();
    }
    
    return ['success' => true, 'cleared' => $cleared];
}

// Format bytes
function formatBytes($bytes, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    
    $bytes /= pow(1024, $pow);
    
    return round($bytes, $precision) . ' ' . $units[$pow];
}
?>

