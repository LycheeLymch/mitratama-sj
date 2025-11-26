<?php
$currentPage = 'registrations';
$pageTitle = 'Pendaftaran Pelatihan';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/functions.php';

$conn = getDBConnection();
$message = '';
$messageType = '';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $id = intval($_POST['id']);
    $status = $_POST['status'] ?? 'pending';
    
    $stmt = $conn->prepare("UPDATE training_registrations SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    
    if ($stmt->execute()) {
        logActivity($_SESSION['admin_id'], 'update', 'training_registrations', $id, "Updated registration status to: $status");
        $message = 'Status pendaftaran berhasil diperbarui';
        $messageType = 'success';
    } else {
        $message = 'Gagal memperbarui status';
        $messageType = 'danger';
    }
    $stmt->close();
}

// Get all registrations
$result = $conn->query("SELECT r.*, s.program_type, s.start_date, s.end_date 
    FROM training_registrations r 
    LEFT JOIN training_schedules s ON r.schedule_id = s.id 
    ORDER BY r.created_at DESC");
$registrations = $result->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>
<?php if ($message): ?>
    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show">
        <?php echo htmlspecialchars($message); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="bi bi-person-check me-2"></i>Pendaftaran Pelatihan</h4>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Perusahaan</th>
                        <th>Program</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($registrations)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mt-2 mb-0">Belum ada pendaftaran</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($registrations as $reg): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($reg['full_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($reg['email']); ?></td>
                                <td><?php echo htmlspecialchars($reg['phone']); ?></td>
                                <td><?php echo htmlspecialchars($reg['company'] ?: '-'); ?></td>
                                <td><?php echo htmlspecialchars($reg['program_type']); ?></td>
                                <td>
                                    <?php if ($reg['preferred_date']): ?>
                                        <?php echo date('d M Y', strtotime($reg['preferred_date'])); ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'confirmed' => 'success',
                                        'cancelled' => 'danger'
                                    ];
                                    $statusLabels = [
                                        'pending' => 'Pending',
                                        'confirmed' => 'Dikonfirmasi',
                                        'cancelled' => 'Dibatalkan'
                                    ];
                                    $color = $statusColors[$reg['status']] ?? 'secondary';
                                    $label = $statusLabels[$reg['status']] ?? $reg['status'];
                                    ?>
                                    <span class="badge bg-<?php echo $color; ?>"><?php echo $label; ?></span>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                            <i class="bi bi-gear"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="update_status">
                                                    <input type="hidden" name="id" value="<?php echo $reg['id']; ?>">
                                                    <input type="hidden" name="status" value="confirmed">
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="bi bi-check-circle me-2"></i>Konfirmasi
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="update_status">
                                                    <input type="hidden" name="id" value="<?php echo $reg['id']; ?>">
                                                    <input type="hidden" name="status" value="cancelled">
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="bi bi-x-circle me-2"></i>Batalkan
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

