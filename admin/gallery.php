<?php
$currentPage = 'gallery';
$pageTitle = 'Manajemen Galeri';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/functions.php';

$conn = getDBConnection();
$message = '';
$messageType = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $category = $_POST['category'] ?? 'training';
            $displayOrder = intval($_POST['display_order'] ?? 0);
            
            if (!empty($title) && isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $upload = uploadImage($_FILES['image']);
                
                if ($upload['success']) {
                    $stmt = $conn->prepare("INSERT INTO gallery (title, description, image_path, category, display_order) VALUES (?, ?, ?, ?, ?)");
                    $stmt->bind_param("ssssi", $title, $description, $upload['path'], $category, $displayOrder);
                    
                    if ($stmt->execute()) {
                        logActivity($_SESSION['admin_id'], 'create', 'gallery', $conn->insert_id, "Added gallery image: $title");
                        $message = 'Gambar berhasil ditambahkan';
                        $messageType = 'success';
                    } else {
                        $message = 'Gagal menyimpan data';
                        $messageType = 'danger';
                    }
                    $stmt->close();
                } else {
                    $message = $upload['message'];
                    $messageType = 'danger';
                }
            } else {
                $message = 'Semua field harus diisi';
                $messageType = 'danger';
            }
        } elseif ($_POST['action'] === 'edit') {
            $id = intval($_POST['id']);
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $category = $_POST['category'] ?? 'training';
            $displayOrder = intval($_POST['display_order'] ?? 0);
            $isActive = isset($_POST['is_active']) ? 1 : 0;
            
            if (!empty($title)) {
                $imagePath = null;
                
                // Handle image upload if new image provided
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $upload = uploadImage($_FILES['image']);
                    if ($upload['success']) {
                        // Delete old image
                        $oldStmt = $conn->prepare("SELECT image_path FROM gallery WHERE id = ?");
                        $oldStmt->bind_param("i", $id);
                        $oldStmt->execute();
                        $oldResult = $oldStmt->get_result();
                        if ($oldRow = $oldResult->fetch_assoc()) {
                            deleteImage($oldRow['image_path']);
                        }
                        $oldStmt->close();
                        
                        $imagePath = $upload['path'];
                    }
                }
                
                if ($imagePath) {
                    $stmt = $conn->prepare("UPDATE gallery SET title = ?, description = ?, image_path = ?, category = ?, display_order = ?, is_active = ? WHERE id = ?");
                    $stmt->bind_param("ssssiii", $title, $description, $imagePath, $category, $displayOrder, $isActive, $id);
                } else {
                    $stmt = $conn->prepare("UPDATE gallery SET title = ?, description = ?, category = ?, display_order = ?, is_active = ? WHERE id = ?");
                    $stmt->bind_param("sssiii", $title, $description, $category, $displayOrder, $isActive, $id);
                }
                
                if ($stmt->execute()) {
                    logActivity($_SESSION['admin_id'], 'update', 'gallery', $id, "Updated gallery image: $title");
                    $message = 'Gambar berhasil diperbarui';
                    $messageType = 'success';
                } else {
                    $message = 'Gagal memperbarui data';
                    $messageType = 'danger';
                }
                $stmt->close();
            }
        } elseif ($_POST['action'] === 'delete') {
            $id = intval($_POST['id']);
            
            // Get image path before deleting
            $stmt = $conn->prepare("SELECT image_path FROM gallery WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();
            
            // Delete from database
            $stmt = $conn->prepare("DELETE FROM gallery WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                // Delete image file
                if ($row && isset($row['image_path'])) {
                    deleteImage($row['image_path']);
                }
                
                logActivity($_SESSION['admin_id'], 'delete', 'gallery', $id, "Deleted gallery image");
                $message = 'Gambar berhasil dihapus';
                $messageType = 'success';
            } else {
                $message = 'Gagal menghapus data';
                $messageType = 'danger';
            }
            $stmt->close();
        }
    }
}

// Get all gallery items
$result = $conn->query("SELECT * FROM gallery ORDER BY display_order ASC, created_at DESC");
$galleryItems = $result->fetch_all(MYSQLI_ASSOC);

// Get item for editing
$editItem = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM gallery WHERE id = ?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $result = $stmt->get_result();
    $editItem = $result->fetch_assoc();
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
    <h4><i class="bi bi-images me-2"></i>Manajemen Galeri</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus-circle me-2"></i>Tambah Gambar
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th width="80">Gambar</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th width="100">Urutan</th>
                        <th width="80">Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($galleryItems)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mt-2 mb-0">Belum ada gambar</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($galleryItems as $item): ?>
                            <tr>
                                <td>
                                    <img src="../<?php echo htmlspecialchars($item['image_path']); ?>" 
                                         alt="<?php echo htmlspecialchars($item['title']); ?>"
                                         style="width: 60px; height: 60px; object-fit: cover; border-radius: 0.5rem;">
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($item['title']); ?></strong>
                                    <?php if ($item['description']): ?>
                                        <br><small class="text-muted"><?php echo htmlspecialchars(substr($item['description'], 0, 50)); ?>...</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        <?php 
                                        $categories = [
                                            'equipment' => 'Peralatan',
                                            'training' => 'Pelatihan',
                                            'facility' => 'Fasilitas',
                                            'structure' => 'Struktur'
                                        ];
                                        echo $categories[$item['category']] ?? $item['category'];
                                        ?>
                                    </span>
                                </td>
                                <td><?php echo $item['display_order']; ?></td>
                                <td>
                                    <?php if ($item['is_active']): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="?edit=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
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

<!-- Add/Edit Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-<?php echo $editItem ? 'pencil' : 'plus-circle'; ?> me-2"></i>
                    <?php echo $editItem ? 'Edit' : 'Tambah'; ?> Gambar
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" value="<?php echo $editItem ? 'edit' : 'add'; ?>">
                    <?php if ($editItem): ?>
                        <input type="hidden" name="id" value="<?php echo $editItem['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Judul <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" 
                               value="<?php echo $editItem ? htmlspecialchars($editItem['title']) : ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3"><?php echo $editItem ? htmlspecialchars($editItem['description']) : ''; ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="category" class="form-select" required>
                                    <option value="training" <?php echo ($editItem && $editItem['category'] === 'training') ? 'selected' : ''; ?>>Pelatihan</option>
                                    <option value="equipment" <?php echo ($editItem && $editItem['category'] === 'equipment') ? 'selected' : ''; ?>>Peralatan</option>
                                    <option value="facility" <?php echo ($editItem && $editItem['category'] === 'facility') ? 'selected' : ''; ?>>Fasilitas</option>
                                    <option value="structure" <?php echo ($editItem && $editItem['category'] === 'structure') ? 'selected' : ''; ?>>Struktur</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Urutan Tampil</label>
                                <input type="number" name="display_order" class="form-control" 
                                       value="<?php echo $editItem ? $editItem['display_order'] : '0'; ?>" min="0">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Gambar <?php echo $editItem ? '(kosongkan jika tidak diubah)' : ''; ?> <span class="text-danger">*</span></label>
                        <input type="file" name="image" class="form-control" accept="image/*" <?php echo $editItem ? '' : 'required'; ?>>
                        <?php if ($editItem): ?>
                            <small class="text-muted">Gambar saat ini:</small>
                            <div class="mt-2">
                                <img src="../<?php echo htmlspecialchars($editItem['image_path']); ?>" 
                                     alt="Current" style="max-width: 200px; border-radius: 0.5rem;">
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($editItem): ?>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" 
                                       <?php echo $editItem['is_active'] ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_active">
                                    Aktif
                                </label>
                            </div>
                        </div>
                    <?php endif; ?>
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

<?php if ($editItem): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modal = new bootstrap.Modal(document.getElementById('addModal'));
        modal.show();
    });
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

