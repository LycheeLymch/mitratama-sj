<?php
$currentPage = 'settings';
$pageTitle = 'Pengaturan Sistem';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/functions.php';

// Hanya super admin yang bisa akses pengaturan sistem
requireSuperAdmin();

$conn = getDBConnection();
$message = '';
$messageType = '';

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'update_settings') {
            $settings = $_POST['settings'] ?? [];
            
            foreach ($settings as $key => $value) {
                $type = 'text';
                if (in_array($key, ['maintenance_mode', 'cache_enabled'])) {
                    $type = 'boolean';
                }
                setSetting($key, $value, $type);
            }
            
            logActivity($_SESSION['admin_id'], 'update', 'system_settings', null, 'Updated system settings');
            $message = 'Pengaturan berhasil diperbarui';
            $messageType = 'success';
        } elseif ($_POST['action'] === 'backup_database') {
            $backup = backupDatabase();
            if ($backup['success']) {
                $message = 'Backup database berhasil dibuat: ' . $backup['filename'];
                $messageType = 'success';
            } else {
                $message = 'Gagal membuat backup: ' . ($backup['message'] ?? 'Unknown error');
                $messageType = 'danger';
            }
        } elseif ($_POST['action'] === 'clear_cache') {
            $result = clearCache();
            if ($result['success']) {
                $message = 'Cache berhasil dibersihkan (' . $result['cleared'] . ' file)';
                $messageType = 'success';
            } else {
                $message = 'Gagal membersihkan cache';
                $messageType = 'danger';
            }
        }
    }
}

// Get all settings
$result = $conn->query("SELECT * FROM system_settings ORDER BY setting_key");
$settings = [];
while ($row = $result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row;
}

// Get system health
$health = getSystemHealth();

// Get backup files
$backupFiles = [];
if (is_dir(BACKUP_PATH)) {
    $files = glob(BACKUP_PATH . '/*.sql');
    foreach ($files as $file) {
        $backupFiles[] = [
            'name' => basename($file),
            'size' => filesize($file),
            'date' => filemtime($file)
        ];
    }
    usort($backupFiles, function($a, $b) {
        return $b['date'] - $a['date'];
    });
}

$conn->close();
?>
<?php if ($message): ?>
    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show">
        <?php echo htmlspecialchars($message); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- System Settings -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-gear me-2"></i>Pengaturan Website</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="update_settings">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Website</label>
                        <input type="text" name="settings[site_name]" class="form-control" 
                               value="<?php echo htmlspecialchars($settings['site_name']['setting_value'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email Kontak</label>
                        <input type="email" name="settings[site_email]" class="form-control" 
                               value="<?php echo htmlspecialchars($settings['site_email']['setting_value'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="settings[site_phone]" class="form-control" 
                               value="<?php echo htmlspecialchars($settings['site_phone']['setting_value'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="settings[site_address]" class="form-control" rows="3"><?php echo htmlspecialchars($settings['site_address']['setting_value'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="settings[maintenance_mode]" id="maintenance_mode" 
                                   value="1" <?php echo ($settings['maintenance_mode']['setting_value'] ?? '0') == '1' ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="maintenance_mode">
                                Mode Maintenance
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="settings[cache_enabled]" id="cache_enabled" 
                                   value="1" <?php echo ($settings['cache_enabled']['setting_value'] ?? '1') == '1' ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="cache_enabled">
                                Enable Cache
                            </label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Simpan Pengaturan
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- System Health -->
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-heart-pulse me-2"></i>Kesehatan Sistem</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small>Database</small>
                        <small class="<?php echo $health['database'] ? 'text-success' : 'text-danger'; ?>">
                            <i class="bi bi-<?php echo $health['database'] ? 'check-circle' : 'x-circle'; ?>"></i>
                            <?php echo $health['database'] ? 'OK' : 'Error'; ?>
                        </small>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small>PHP Version</small>
                        <small class="text-muted"><?php echo $health['php_version']; ?></small>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small>Memory Limit</small>
                        <small class="text-muted"><?php echo $health['memory_limit']; ?></small>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small>Upload Max</small>
                        <small class="text-muted"><?php echo $health['upload_max']; ?></small>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small>Disk Space</small>
                        <small class="text-muted">
                            <?php 
                            $freePercent = ($health['disk_space'] / $health['disk_total']) * 100;
                            echo formatBytes($health['disk_space']) . ' / ' . formatBytes($health['disk_total']);
                            ?>
                        </small>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar <?php echo $freePercent > 20 ? 'bg-success' : ($freePercent > 10 ? 'bg-warning' : 'bg-danger'); ?>" 
                             style="width: <?php echo $freePercent; ?>%"></div>
                    </div>
                    <small class="text-muted"><?php echo number_format($freePercent, 1); ?>% tersedia</small>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-lightning me-2"></i>Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <form method="POST" class="mb-2">
                    <input type="hidden" name="action" value="clear_cache">
                    <button type="submit" class="btn btn-warning w-100" onclick="return confirm('Yakin ingin membersihkan cache?');">
                        <i class="bi bi-trash me-2"></i>Clear Cache
                    </button>
                </form>
                
                <form method="POST">
                    <input type="hidden" name="action" value="backup_database">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-download me-2"></i>Backup Database
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Backup Files -->
<div class="card mt-4">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-database me-2"></i>File Backup</h5>
    </div>
    <div class="card-body">
        <?php if (empty($backupFiles)): ?>
            <p class="text-muted mb-0">Belum ada file backup</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Nama File</th>
                            <th>Ukuran</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($backupFiles as $file): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($file['name']); ?></td>
                                <td><?php echo formatBytes($file['size']); ?></td>
                                <td><?php echo date('d M Y H:i', $file['date']); ?></td>
                                <td>
                                    <a href="download_backup.php?file=<?php echo urlencode($file['name']); ?>" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-download"></i> Download
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

