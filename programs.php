<?php
$currentPage = 'programs';
$pageTitle   = 'Program Pelatihan - Mitratama Servisindo Jaya';
include __DIR__ . '/partials/header.php';

// Connect to database
require_once __DIR__ . '/config/database.php';
$conn = getDBConnection();

// Get schedules grouped by program type
// Get all schedules (not just scheduled/ongoing) to show all available dates
$schedulesQuery = "SELECT * FROM training_schedules WHERE status != 'cancelled' ORDER BY start_date ASC";
$result = $conn->query($schedulesQuery);

// Check for query errors
$allSchedules = [];
if (!$result) {
    // If query fails, log error but don't break the page
    error_log("Database query error in programs.php: " . $conn->error);
} else {
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Group by program_type - ensure exact match
            $programType = trim($row['program_type']);
            if (!isset($allSchedules[$programType])) {
                $allSchedules[$programType] = [];
            }
            $allSchedules[$programType][] = $row;
        }
    }
}

// Debug: Uncomment to see what's loaded
// echo "<!-- DEBUG: allSchedules = " . print_r($allSchedules, true) . " -->";

// Program descriptions
$programDescriptions = [
    'TKPK TK 1' => [
        'title' => 'Tenaga Kerja Pada Ketinggian Tingkat 1 (TKPK TK 1)',
        'description' => 'Pelatihan dirancang bagi siapa pun yang terlibat dalam melakukan pekerjaan ketinggian seperti bekerja di tower, di atas gedung, pemasangan reklame, dan lain-lain. Peserta akan mempelajari konsep keselamatan, penggunaan APD, dan prosedur kerja aman pada ketinggian.',
        'features' => [
            'Pengenalan bahaya dan risiko kerja di ketinggian.',
            'Penggunaan dan inspeksi peralatan fall protection.',
            'Teknik akses dan posisi kerja aman.',
            'Simulasi dan praktik lapangan.'
        ],
        'image' => 'assets/images/gallery/training-outdoor-1.jpg'
    ],
    'TKBT TK 2' => [
        'title' => 'Tenaga Kerja Bangunan Tinggi Tingkat 2 (TKBT TK 2)',
        'description' => 'Program lanjutan bagi tenaga kerja yang melakukan pekerjaan pada bangunan tinggi, dengan fokus pada perencanaan pekerjaan, teknik akses yang kompleks, dan tanggung jawab koordinatif.',
        'features' => [
            'Perencanaan pekerjaan bangunan tinggi.',
            'Koordinasi tim dan komunikasi keselamatan.',
            'Penanganan kondisi darurat.',
            'Evaluasi risiko lanjutan.'
        ],
        'image' => 'assets/images/gallery/training-outdoor-5.jpg'
    ],
    'Pelatihan WAH' => [
        'title' => 'Pelatihan Working at Height (WAH)',
        'description' => 'Pelatihan bekerja di ketinggian yang dirancang untuk siapa pun yang terlibat dalam pekerjaan di ketinggian seperti bekerja di tower, gedung, pemasangan reklame, dan lain-lain.',
        'features' => [
            'Pemahaman risiko kerja di ketinggian.',
            'Penggunaan peralatan keselamatan.',
            'Teknik kerja aman di ketinggian.',
            'Praktik lapangan.'
        ],
        'image' => 'assets/images/gallery/training-outdoor-14.jpg'
    ],
    'Konsultasi ISO' => [
        'title' => 'Pelatihan & Konsultasi ISO',
        'description' => 'International Standardization for Organization (ISO) merupakan standar internasional sistem manajemen untuk mengukur mutu organisasi, meningkatkan kredibilitas perusahaan, dan memperkuat daya saing global.',
        'features' => [
            'Pemahaman standar ISO.',
            'Implementasi sistem manajemen.',
            'Konsultasi sertifikasi.',
            'Audit dan evaluasi.'
        ],
        'image' => 'assets/images/gallery/iso.png'
    ],
    'Perencanaan Bisnis Jaringan' => [
        'title' => 'Perencanaan Bisnis Jaringan',
        'description' => 'Program yang membahas dasar bisnis, perencanaan, dan analisis implementasi di bidang rekayasa jaringan komputer dan telekomunikasi, termasuk konfigurasi instalasi dan kepuasan pelanggan.',
        'features' => [
            'Dasar bisnis jaringan.',
            'Perencanaan implementasi.',
            'Analisis strategi.',
            'Konfigurasi dan instalasi.'
        ],
        'image' => 'assets/images/gallery/perancangan-bisnis-jaringan.png'
    ],
    'Tes Alat' => [
        'title' => 'Tes Alat',
        'description' => 'Layanan pengujian untuk produk perlindungan jatuh sesuai dengan ANSI Z359. Pengujian dilakukan oleh laboratorium mitra berpengalaman yang telah memenuhi standar pengujian produk.',
        'features' => [
            'Pengujian produk fall protection.',
            'Sesuai standar ANSI Z359.',
            'Laboratorium terakreditasi.',
            'Sertifikat pengujian.'
        ],
        'image' => 'assets/images/gallery/equipment-safety-gear.jpg'
    ]
];

// Helper function to format date range
function formatDateRange($startDate, $endDate) {
    $start = new DateTime($startDate);
    $end = new DateTime($endDate);
    
    if ($start->format('Y-m-d') === $end->format('Y-m-d')) {
        return $start->format('d M Y');
    } elseif ($start->format('Y-m') === $end->format('Y-m')) {
        return $start->format('d') . '–' . $end->format('d M Y');
    } else {
        return $start->format('d M') . ' – ' . $end->format('d M Y');
    }
}

// Helper function to group schedules by month
function groupSchedulesByMonth($schedules) {
    $grouped = [];
    foreach ($schedules as $schedule) {
        $month = date('Y-m', strtotime($schedule['start_date']));
        $monthName = date('F Y', strtotime($schedule['start_date']));
        
        if (!isset($grouped[$month])) {
            $grouped[$month] = [
                'month_name' => $monthName,
                'schedules' => []
            ];
        }
        
        $grouped[$month]['schedules'][] = $schedule;
    }
    return $grouped;
}

$conn->close();
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="pill-badge mb-2">Program Pelatihan</span>
            <h2 class="section-title mb-2">Program Pelatihan &amp; Konsultasi MSJ</h2>
            <p class="section-subtitle">
                Program dirancang untuk menjawab kebutuhan peningkatan kompetensi tenaga kerja,
                khususnya dalam pekerjaan di ketinggian dan penguatan sistem manajemen.
            </p>
            <div class="mt-3">
                <a href="export_schedules_pdf.php" class="btn btn-outline-primary btn-pill" target="_blank">
                    <i class="bi bi-file-earmark-pdf me-2"></i>Export Semua Jadwal ke PDF
                </a>
            </div>
        </div>

        <?php 
        // Display programs that have schedules or are main programs
        $mainPrograms = ['TKPK TK 1', 'TKBT TK 2'];
        $otherPrograms = ['Pelatihan WAH', 'Konsultasi ISO', 'Perencanaan Bisnis Jaringan', 'Tes Alat'];
        
        // Display TKPK TK 1
        if (isset($allSchedules['TKPK TK 1']) || in_array('TKPK TK 1', $mainPrograms)):
            $program = 'TKPK TK 1';
            $desc = $programDescriptions[$program];
            $schedules = $allSchedules[$program] ?? [];
            $groupedSchedules = !empty($schedules) ? groupSchedulesByMonth($schedules) : [];
        ?>
        <div class="row g-4 mb-4" id="tkpk-tk1">
            <div class="col-lg-6">
                <div class="program-card card">
                    <div class="card-img-wrapper" style="position: relative; overflow: hidden; height: 200px; background: linear-gradient(135deg, #e3f2fd 0%, #f5f5f5 100%);">
                        <img src="<?php echo $desc['image']; ?>" alt="<?php echo $desc['title']; ?>" class="w-100 h-100" style="object-fit: cover;" onerror="this.style.display='none'; this.parentElement.innerHTML='<div class=\'d-flex align-items-center justify-content-center h-100 text-muted\'><i class=\'bi bi-image me-2\'></i>Gambar pelatihan</div>';">
                    </div>
                    <div class="card-body p-4">
                        <span class="program-tag">Pelatihan TKPK TK 1</span>
                        <h4 class="mt-2 mb-3"><?php echo $desc['title']; ?></h4>
                        <p class="text-muted small"><?php echo $desc['description']; ?></p>
                        <ul class="small text-muted ps-3 mb-3">
                            <?php foreach ($desc['features'] as $feature): ?>
                                <li><?php echo htmlspecialchars($feature); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="contact.php#form-daftar" class="btn btn-primary btn-pill btn-sm">
                            Daftar TKPK TK 1
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-semibold mb-0">Jadwal Pelatihan TKPK TK 1</h6>
                    <a href="export_schedules_pdf.php?program=<?php echo urlencode('TKPK TK 1'); ?>" 
                       class="btn btn-sm btn-outline-primary" target="_blank" title="Export ke PDF">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </a>
                </div>
                <?php if (empty($schedules)): ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>Belum ada jadwal yang tersedia. Silakan hubungi kami untuk informasi lebih lanjut.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered timeline-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Lokasi</th>
                                    <th>Status</th>
                                    <th>Daftar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                foreach ($schedules as $schedule): 
                                    $statusColors = [
                                        'scheduled' => 'primary',
                                        'ongoing' => 'warning',
                                        'completed' => 'success',
                                        'cancelled' => 'danger'
                                    ];
                                    $statusLabels = [
                                        'scheduled' => 'Terjadwal',
                                        'ongoing' => 'Berlangsung',
                                        'completed' => 'Selesai',
                                        'cancelled' => 'Dibatalkan'
                                    ];
                                    // Check if schedule is available for registration
                                    $canRegister = in_array($schedule['status'], ['scheduled', 'ongoing']);
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <strong><?php echo formatDateRange($schedule['start_date'], $schedule['end_date']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($schedule['location'] ?: '-'); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $statusColors[$schedule['status']] ?? 'secondary'; ?>">
                                            <?php echo $statusLabels[$schedule['status']] ?? $schedule['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($canRegister): ?>
                                            <a href="contact.php?program=<?php echo urlencode($program); ?>&schedule_id=<?php echo $schedule['id']; ?>#form-daftar" 
                                               class="btn btn-sm btn-primary btn-pill">
                                                <i class="bi bi-person-plus me-1"></i>Daftar
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <hr class="my-5">

        <?php 
        // Display TKBT TK 2
        if (isset($allSchedules['TKBT TK 2']) || in_array('TKBT TK 2', $mainPrograms)):
            $program = 'TKBT TK 2';
            $desc = $programDescriptions[$program];
            $schedules = isset($allSchedules['TKBT TK 2']) ? $allSchedules['TKBT TK 2'] : [];
        ?>
        <div class="row g-4 mb-4" id="tkpk-tk2">
            <div class="col-lg-6">
                <div class="program-card card">
                    <div class="card-img-wrapper" style="position: relative; overflow: hidden; height: 200px; background: linear-gradient(135deg, #e3f2fd 0%, #f5f5f5 100%);">
                        <img src="<?php echo $desc['image']; ?>" alt="<?php echo $desc['title']; ?>" class="w-100 h-100" style="object-fit: cover;" onerror="this.style.display='none'; this.parentElement.innerHTML='<div class=\'d-flex align-items-center justify-content-center h-100 text-muted\'><i class=\'bi bi-image me-2\'></i>Gambar pelatihan</div>';">
                    </div>
                    <div class="card-body p-4">
                        <span class="program-tag">Pelatihan TKBT TK 2</span>
                        <h4 class="mt-2 mb-3"><?php echo $desc['title']; ?></h4>
                        <p class="text-muted small"><?php echo $desc['description']; ?></p>
                        <ul class="small text-muted ps-3 mb-3">
                            <?php foreach ($desc['features'] as $feature): ?>
                                <li><?php echo htmlspecialchars($feature); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="contact.php#form-daftar" class="btn btn-primary btn-pill btn-sm">
                            Daftar TKBT TK 2
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-semibold mb-0">Jadwal Pelatihan TKBT TK 2</h6>
                    <a href="export_schedules_pdf.php?program=<?php echo urlencode('TKBT TK 2'); ?>" 
                       class="btn btn-sm btn-outline-primary" target="_blank" title="Export ke PDF">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </a>
                </div>
                <?php if (empty($schedules)): ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>Belum ada jadwal yang tersedia. Silakan hubungi kami untuk informasi lebih lanjut.
                    </div>
                <?php else: ?>
                    <p class="text-muted small mb-2">Total: <?php echo count($schedules); ?> jadwal tersedia</p>
                    <div class="table-responsive">
                        <table class="table table-bordered timeline-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Lokasi</th>
                                    <th>Status</th>
                                    <th>Daftar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                foreach ($schedules as $schedule): 
                                    $canRegister = in_array($schedule['status'], ['scheduled', 'ongoing']);
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <strong><?php echo formatDateRange($schedule['start_date'], $schedule['end_date']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($schedule['location'] ?: '-'); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $statusColors[$schedule['status']] ?? 'secondary'; ?>">
                                            <?php echo $statusLabels[$schedule['status']] ?? $schedule['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($canRegister): ?>
                                            <a href="contact.php?program=<?php echo urlencode($program); ?>&schedule_id=<?php echo $schedule['id']; ?>#form-daftar" 
                                               class="btn btn-sm btn-primary btn-pill">
                                                <i class="bi bi-person-plus me-1"></i>Daftar
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <hr class="my-5">
        <?php endif; endif; ?>

        <!-- Other Programs -->
        <?php 
        $rowStarted = false; // Initialize variable for programs without schedules
        foreach ($otherPrograms as $program): 
            if (isset($programDescriptions[$program])):
                $desc = $programDescriptions[$program];
                $schedules = isset($allSchedules[$program]) ? $allSchedules[$program] : [];
                
                // If program has schedules, show full layout like main programs
                if (!empty($schedules)):
        ?>
        <div class="row g-4 mb-4" id="<?php echo strtolower(str_replace(' ', '-', $program)); ?>">
            <div class="col-lg-6">
                <div class="program-card card">
                    <div class="card-img-wrapper" style="position: relative; overflow: hidden; height: 200px; background: linear-gradient(135deg, #e3f2fd 0%, #f5f5f5 100%);">
                        <img src="<?php echo $desc['image']; ?>" alt="<?php echo $desc['title']; ?>" class="w-100 h-100" style="object-fit: cover;" onerror="this.style.display='none'; this.parentElement.innerHTML='<div class=\'d-flex align-items-center justify-content-center h-100 text-muted\'><i class=\'bi bi-image me-2\'></i><?php echo htmlspecialchars($desc['title']); ?></div>';">
                    </div>
                    <div class="card-body p-4">
                        <span class="program-tag"><?php echo $program; ?></span>
                        <h4 class="mt-2 mb-3"><?php echo $desc['title']; ?></h4>
                        <p class="text-muted small"><?php echo $desc['description']; ?></p>
                        <?php if (isset($desc['features'])): ?>
                            <ul class="small text-muted ps-3 mb-3">
                                <?php foreach ($desc['features'] as $feature): ?>
                                    <li><?php echo htmlspecialchars($feature); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <a href="contact.php#form-daftar" class="btn btn-primary btn-pill btn-sm">
                            Daftar Sekarang
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-semibold mb-0">Jadwal Pelatihan <?php echo $program; ?></h6>
                    <a href="export_schedules_pdf.php?program=<?php echo urlencode($program); ?>" 
                       class="btn btn-sm btn-outline-primary" target="_blank" title="Export ke PDF">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </a>
                </div>
                <p class="text-muted small mb-2">Total: <?php echo count($schedules); ?> jadwal tersedia</p>
                <div class="table-responsive">
                    <table class="table table-bordered timeline-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th>Daftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            $statusColors = [
                                'scheduled' => 'primary',
                                'ongoing' => 'warning',
                                'completed' => 'success',
                                'cancelled' => 'danger'
                            ];
                            $statusLabels = [
                                'scheduled' => 'Terjadwal',
                                'ongoing' => 'Berlangsung',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan'
                            ];
                            foreach ($schedules as $schedule): 
                                $canRegister = in_array($schedule['status'], ['scheduled', 'ongoing']);
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <strong><?php echo formatDateRange($schedule['start_date'], $schedule['end_date']); ?></strong>
                                </td>
                                <td><?php echo htmlspecialchars($schedule['location'] ?: '-'); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $statusColors[$schedule['status']] ?? 'secondary'; ?>">
                                        <?php echo $statusLabels[$schedule['status']] ?? $schedule['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($canRegister): ?>
                                        <a href="contact.php?program=<?php echo urlencode($program); ?>&schedule_id=<?php echo $schedule['id']; ?>#form-daftar" 
                                           class="btn btn-sm btn-primary btn-pill">
                                            <i class="bi bi-person-plus me-1"></i>Daftar
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <hr class="my-5">
        
        <?php else: ?>
        <!-- Program without schedules - show compact card -->
        <?php 
        // Initialize row for programs without schedules
        if (!$rowStarted) {
            echo '<div class="row g-4">';
            $rowStarted = true;
        }
        ?>
        <div class="col-lg-6">
            <div class="program-card card">
                <div class="card-img-wrapper" style="position: relative; overflow: hidden; height: 180px; background: linear-gradient(135deg, #e3f2fd 0%, #f5f5f5 100%);">
                    <img src="<?php echo $desc['image']; ?>" alt="<?php echo $desc['title']; ?>" class="w-100 h-100" style="object-fit: cover;" onerror="this.style.display='none'; this.parentElement.innerHTML='<div class=\'d-flex align-items-center justify-content-center h-100 text-muted\'><i class=\'bi bi-image me-2\'></i><?php echo htmlspecialchars($desc['title']); ?></div>';">
                </div>
                <div class="card-body p-4">
                    <h5 class="fw-semibold mb-3"><?php echo $desc['title']; ?></h5>
                    <p class="small text-muted"><?php echo $desc['description']; ?></p>
                    <a href="contact.php#form-daftar" class="btn btn-sm btn-outline-primary mt-3">
                        Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>
        <?php 
                endif;
            endif;
        endforeach; 
        
        // Close row if it was started
        if ($rowStarted) {
            echo '</div>';
        }
        ?>
    </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
