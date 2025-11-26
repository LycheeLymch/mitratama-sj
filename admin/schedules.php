<?php
$currentPage = 'schedules';
$pageTitle = 'Jadwal Pelatihan';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/functions.php';

$conn = getDBConnection();
$message = '';
$messageType = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add' || $_POST['action'] === 'edit') {
            $id = $_POST['action'] === 'edit' ? intval($_POST['id']) : null;
            $programType = $_POST['program_type'] ?? '';
            $startDate = $_POST['start_date'] ?? '';
            $endDate = $_POST['end_date'] ?? '';
            $location = $_POST['location'] ?? '';
            $instructor = $_POST['instructor'] ?? '';
            $maxParticipants = intval($_POST['max_participants'] ?? 20);
            $status = $_POST['status'] ?? 'scheduled';
            $notes = $_POST['notes'] ?? '';
            
            if (!empty($programType) && !empty($startDate) && !empty($endDate)) {
                if ($id) {
                    $stmt = $conn->prepare("UPDATE training_schedules SET program_type = ?, start_date = ?, end_date = ?, location = ?, instructor = ?, max_participants = ?, status = ?, notes = ? WHERE id = ?");
                    $stmt->bind_param("sssssissi", $programType, $startDate, $endDate, $location, $instructor, $maxParticipants, $status, $notes, $id);
                } else {
                    $stmt = $conn->prepare("INSERT INTO training_schedules (program_type, start_date, end_date, location, instructor, max_participants, status, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("sssssiss", $programType, $startDate, $endDate, $location, $instructor, $maxParticipants, $status, $notes);
                }
                
                if ($stmt->execute()) {
                    $scheduleId = $id ? $id : $conn->insert_id;
                    logActivity($_SESSION['admin_id'], $id ? 'update' : 'create', 'training_schedules', $scheduleId, "Schedule: $programType");
                    $message = 'Jadwal berhasil ' . ($id ? 'diperbarui' : 'ditambahkan');
                    $messageType = 'success';
                } else {
                    $message = 'Gagal menyimpan data';
                    $messageType = 'danger';
                }
                $stmt->close();
            } else {
                $message = 'Semua field wajib harus diisi';
                $messageType = 'danger';
            }
        } elseif ($_POST['action'] === 'delete') {
            $id = intval($_POST['id']);
            
            $stmt = $conn->prepare("DELETE FROM training_schedules WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                logActivity($_SESSION['admin_id'], 'delete', 'training_schedules', $id, "Deleted schedule");
                $message = 'Jadwal berhasil dihapus';
                $messageType = 'success';
            } else {
                $message = 'Gagal menghapus data';
                $messageType = 'danger';
            }
            $stmt->close();
        }
    }
}

// Get all schedules
$result = $conn->query("SELECT s.*, 
    (SELECT COUNT(*) FROM training_registrations WHERE schedule_id = s.id AND status != 'cancelled') as registered_count
    FROM training_schedules s 
    ORDER BY start_date DESC, created_at DESC");
$schedules = $result->fetch_all(MYSQLI_ASSOC);

// Get schedule for editing
$editSchedule = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM training_schedules WHERE id = ?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $result = $stmt->get_result();
    $editSchedule = $result->fetch_assoc();
    $stmt->close();
}

$conn->close();
?>
<?php if ($message): ?>
    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show">
        <?php echo htmlspecialchars($message); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="bi bi-calendar-event me-2"></i>Manajemen Jadwal Pelatihan</h4>
    <div class="d-flex gap-2">
        <a href="../export_schedules_pdf.php" class="btn btn-outline-primary" target="_blank">
            <i class="bi bi-file-earmark-pdf me-2"></i>Export PDF
        </a>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#scheduleModal">
            <i class="bi bi-plus-circle me-2"></i>Tambah Jadwal
        </button>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Program</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Instruktur</th>
                        <th>Peserta</th>
                        <th>Status</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($schedules)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-calendar-x" style="font-size: 2rem;"></i>
                                <p class="mt-2 mb-0">Belum ada jadwal</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($schedules as $schedule): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($schedule['program_type']); ?></strong></td>
                                <td>
                                    <?php 
                                    $start = date('d M Y', strtotime($schedule['start_date']));
                                    $end = date('d M Y', strtotime($schedule['end_date']));
                                    echo $start . ($start !== $end ? ' - ' . $end : '');
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($schedule['location'] ?: '-'); ?></td>
                                <td><?php echo htmlspecialchars($schedule['instructor'] ?: '-'); ?></td>
                                <td>
                                    <span class="badge bg-info">
                                        <?php echo $schedule['registered_count']; ?>/<?php echo $schedule['max_participants']; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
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
                                    $color = $statusColors[$schedule['status']] ?? 'secondary';
                                    $label = $statusLabels[$schedule['status']] ?? $schedule['status'];
                                    ?>
                                    <span class="badge bg-<?php echo $color; ?>"><?php echo $label; ?></span>
                                </td>
                                <td>
                                    <a href="?edit=<?php echo $schedule['id']; ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $schedule['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Schedule Modal -->
<div class="modal fade" id="scheduleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-<?php echo $editSchedule ? 'pencil' : 'plus-circle'; ?> me-2"></i>
                    <?php echo $editSchedule ? 'Edit' : 'Tambah'; ?> Jadwal
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="<?php echo $editSchedule ? 'edit' : 'add'; ?>">
                    <?php if ($editSchedule): ?>
                        <input type="hidden" name="id" value="<?php echo $editSchedule['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Program Pelatihan <span class="text-danger">*</span></label>
                                <select name="program_type" class="form-select" required>
                                    <option value="">Pilih Program</option>
                                    <option value="TKPK TK 1" <?php echo ($editSchedule && $editSchedule['program_type'] === 'TKPK TK 1') ? 'selected' : ''; ?>>TKPK TK 1</option>
                                    <option value="TKBT TK 2" <?php echo ($editSchedule && $editSchedule['program_type'] === 'TKBT TK 2') ? 'selected' : ''; ?>>TKBT TK 2</option>
                                    <option value="Pelatihan WAH" <?php echo ($editSchedule && $editSchedule['program_type'] === 'Pelatihan WAH') ? 'selected' : ''; ?>>Pelatihan WAH</option>
                                    <option value="Konsultasi ISO" <?php echo ($editSchedule && $editSchedule['program_type'] === 'Konsultasi ISO') ? 'selected' : ''; ?>>Konsultasi ISO</option>
                                    <option value="Perencanaan Bisnis Jaringan" <?php echo ($editSchedule && $editSchedule['program_type'] === 'Perencanaan Bisnis Jaringan') ? 'selected' : ''; ?>>Perencanaan Bisnis Jaringan</option>
                                    <option value="Tes Alat" <?php echo ($editSchedule && $editSchedule['program_type'] === 'Tes Alat') ? 'selected' : ''; ?>>Tes Alat</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="scheduled" <?php echo ($editSchedule && $editSchedule['status'] === 'scheduled') ? 'selected' : ''; ?>>Terjadwal</option>
                                    <option value="ongoing" <?php echo ($editSchedule && $editSchedule['status'] === 'ongoing') ? 'selected' : ''; ?>>Berlangsung</option>
                                    <option value="completed" <?php echo ($editSchedule && $editSchedule['status'] === 'completed') ? 'selected' : ''; ?>>Selesai</option>
                                    <option value="cancelled" <?php echo ($editSchedule && $editSchedule['status'] === 'cancelled') ? 'selected' : ''; ?>>Dibatalkan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" name="start_date" class="form-control" 
                                       value="<?php echo $editSchedule ? $editSchedule['start_date'] : ''; ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                                <input type="date" name="end_date" class="form-control" 
                                       value="<?php echo $editSchedule ? $editSchedule['end_date'] : ''; ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Lokasi</label>
                                <input type="text" name="location" class="form-control" 
                                       value="<?php echo $editSchedule ? htmlspecialchars($editSchedule['location']) : ''; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Instruktur</label>
                                <input type="text" name="instructor" class="form-control" 
                                       value="<?php echo $editSchedule ? htmlspecialchars($editSchedule['instructor']) : ''; ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Maksimal Peserta</label>
                                <input type="number" name="max_participants" class="form-control" 
                                       value="<?php echo $editSchedule ? $editSchedule['max_participants'] : '20'; ?>" min="1">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control" rows="3"><?php echo $editSchedule ? htmlspecialchars($editSchedule['notes']) : ''; ?></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($editSchedule): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modal = new bootstrap.Modal(document.getElementById('scheduleModal'));
        modal.show();
    });
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

