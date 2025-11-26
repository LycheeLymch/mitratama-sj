<?php
$currentPage = 'dashboard';
$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/functions.php';

$stats = getDashboardStats();
$health = getSystemHealth();
?>
<!-- Main Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="bi bi-images"></i>
            </div>
            <h3 class="mb-1"><?php echo number_format($stats['gallery']); ?></h3>
            <p class="text-muted mb-0">Gambar Galeri</p>
            <small class="text-muted">Aktif</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon green">
                <i class="bi bi-calendar-event"></i>
            </div>
            <h3 class="mb-1"><?php echo number_format($stats['schedules']); ?></h3>
            <p class="text-muted mb-0">Total Jadwal</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="bi bi-person-check"></i>
            </div>
            <h3 class="mb-1"><?php echo number_format($stats['registrations']); ?></h3>
            <p class="text-muted mb-0">Total Pendaftaran</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon purple">
                <i class="bi bi-people"></i>
            </div>
            <h3 class="mb-1"><?php echo number_format($stats['total_participants']); ?></h3>
            <p class="text-muted mb-0">Total Peserta</p>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <!-- Pendaftaran Statistics -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Statistik Pendaftaran</h5>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                            <div>
                                <small class="text-muted">Terkonfirmasi</small>
                                <h4 class="mb-0 text-success"><?php echo number_format($stats['confirmed_registrations'] ?? 0); ?></h4>
                            </div>
                            <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                            <div>
                                <small class="text-muted">Pending</small>
                                <h4 class="mb-0 text-warning"><?php echo number_format($stats['pending_registrations']); ?></h4>
                            </div>
                            <i class="bi bi-clock-history text-warning" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                            <div>
                                <small class="text-muted">Dibatalkan</small>
                                <h4 class="mb-0 text-danger"><?php echo number_format($stats['registrations_by_status']['cancelled'] ?? 0); ?></h4>
                            </div>
                            <i class="bi bi-x-circle text-danger" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Activity -->
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 border rounded">
                            <small class="text-muted d-block mb-1">Hari Ini</small>
                            <h5 class="mb-0"><?php echo number_format($stats['registrations_today'] ?? 0); ?></h5>
                            <small class="text-muted">Pendaftaran baru</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded">
                            <small class="text-muted d-block mb-1">Minggu Ini</small>
                            <h5 class="mb-0"><?php echo number_format($stats['registrations_this_week'] ?? 0); ?></h5>
                            <small class="text-muted">Pendaftaran baru</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded">
                            <small class="text-muted d-block mb-1">Bulan Ini</small>
                            <h5 class="mb-0"><?php echo number_format($stats['registrations_this_month'] ?? 0); ?></h5>
                            <small class="text-muted">Pendaftaran baru</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Jadwal Statistics -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-calendar-event me-2"></i>Statistik Jadwal</h5>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <h6 class="mb-3">Status Jadwal</h6>
                        <?php 
                        $statusLabels = [
                            'scheduled' => 'Terjadwal',
                            'ongoing' => 'Berlangsung',
                            'completed' => 'Selesai',
                            'cancelled' => 'Dibatalkan'
                        ];
                        $statusColors = [
                            'scheduled' => 'primary',
                            'ongoing' => 'warning',
                            'completed' => 'success',
                            'cancelled' => 'danger'
                        ];
                        foreach ($stats['schedules_by_status'] ?? [] as $status => $count): 
                        ?>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><?php echo $statusLabels[$status] ?? $status; ?></span>
                            <span class="badge bg-<?php echo $statusColors[$status] ?? 'secondary'; ?>">
                                <?php echo number_format($count); ?>
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="col-md-6">
                        <h6 class="mb-3">Top Program</h6>
                        <?php if (!empty($stats['schedules_by_program'])): ?>
                            <?php foreach ($stats['schedules_by_program'] as $program => $count): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small"><?php echo htmlspecialchars($program); ?></span>
                                <span class="badge bg-info"><?php echo number_format($count); ?></span>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted small">Belum ada data</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Galeri Statistics -->
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-images me-2"></i>Statistik Galeri</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <?php 
                    $categoryLabels = [
                        'training' => 'Pelatihan',
                        'equipment' => 'Peralatan',
                        'facility' => 'Fasilitas',
                        'structure' => 'Struktur'
                    ];
                    foreach ($stats['gallery_by_category'] ?? [] as $category => $count): 
                    ?>
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <i class="bi bi-image text-primary" style="font-size: 1.5rem;"></i>
                            <h5 class="mt-2 mb-0"><?php echo number_format($count); ?></h5>
                            <small class="text-muted"><?php echo $categoryLabels[$category] ?? $category; ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($stats['gallery_by_category'])): ?>
                        <div class="col-12">
                            <p class="text-muted text-center mb-0">Belum ada data kategori</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Admin Info -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-people me-2"></i>Informasi Admin</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <i class="bi bi-person-circle text-primary" style="font-size: 3rem;"></i>
                    <h5 class="mt-2 mb-0"><?php echo htmlspecialchars($currentAdmin['full_name']); ?></h5>
                    <small class="text-muted"><?php echo htmlspecialchars($currentAdmin['username']); ?></small>
                </div>
                <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded mb-2">
                    <small class="text-muted">Total Admin</small>
                    <strong><?php echo number_format($stats['admins']); ?></strong>
                </div>
                <?php if (isSuperAdmin()): ?>
                <a href="admins.php" class="btn btn-sm btn-outline-primary w-100">
                    <i class="bi bi-people me-2"></i>Kelola Admin
                </a>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- System Health -->
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-heart-pulse me-2"></i>Kesehatan Sistem</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small>Database</small>
                        <small class="<?php echo $health['database'] ? 'text-success' : 'text-danger'; ?>">
                            <i class="bi bi-<?php echo $health['database'] ? 'check-circle' : 'x-circle'; ?>"></i>
                            <?php echo $health['database'] ? 'Terhubung' : 'Tidak Terhubung'; ?>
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
                        <small>Disk Space</small>
                        <small class="text-muted">
                            <?php 
                            $freePercent = ($health['disk_space'] / $health['disk_total']) * 100;
                            echo number_format($freePercent, 1); ?>% Free
                        </small>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar <?php echo $freePercent > 20 ? 'bg-success' : 'bg-warning'; ?>" 
                             style="width: <?php echo $freePercent; ?>%"></div>
                    </div>
                </div>
                <?php if (isSuperAdmin()): ?>
                <a href="settings.php" class="btn btn-sm btn-outline-primary w-100">
                    <i class="bi bi-gear me-2"></i>Pengaturan Sistem
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

