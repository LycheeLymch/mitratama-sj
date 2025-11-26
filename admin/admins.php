<?php
$currentPage = 'admins';
$pageTitle = 'Manajemen Admin';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/functions.php';

// Hanya super admin yang bisa akses
requireSuperAdmin();

$conn = getDBConnection();
$message = '';
$messageType = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $fullName = trim($_POST['full_name'] ?? '');
            $role = $_POST['role'] ?? 'admin';
            
            if (!empty($username) && !empty($email) && !empty($password) && !empty($fullName)) {
                // Validate password length
                if (strlen($password) < ADMIN_MIN_PASSWORD_LENGTH) {
                    $message = 'Password minimal ' . ADMIN_MIN_PASSWORD_LENGTH . ' karakter';
                    $messageType = 'danger';
                } else {
                    // Check if username or email already exists
                    $checkStmt = $conn->prepare("SELECT id FROM admins WHERE username = ? OR email = ?");
                    $checkStmt->bind_param("ss", $username, $email);
                    $checkStmt->execute();
                    $result = $checkStmt->get_result();
                    
                    if ($result->num_rows > 0) {
                        $message = 'Username atau email sudah digunakan';
                        $messageType = 'danger';
                    } else {
                        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                        $stmt = $conn->prepare("INSERT INTO admins (username, email, password, full_name, role) VALUES (?, ?, ?, ?, ?)");
                        $stmt->bind_param("sssss", $username, $email, $hashedPassword, $fullName, $role);
                        
                        if ($stmt->execute()) {
                            logActivity($_SESSION['admin_id'], 'create', 'admins', $conn->insert_id, "Created admin: $username");
                            $message = 'Admin berhasil ditambahkan';
                            $messageType = 'success';
                        } else {
                            $message = 'Gagal menambahkan admin';
                            $messageType = 'danger';
                        }
                        $stmt->close();
                    }
                    $checkStmt->close();
                }
            } else {
                $message = 'Semua field wajib harus diisi';
                $messageType = 'danger';
            }
        } elseif ($_POST['action'] === 'edit') {
            $id = intval($_POST['id']);
            $email = trim($_POST['email'] ?? '');
            $fullName = trim($_POST['full_name'] ?? '');
            $role = $_POST['role'] ?? 'admin';
            $password = $_POST['password'] ?? '';
            
            // Prevent editing own role if only one super admin
            if ($id == $_SESSION['admin_id']) {
                $role = $_SESSION['admin_role']; // Keep current role
            }
            
            if (!empty($email) && !empty($fullName)) {
                // Check if email already used by another admin
                $checkStmt = $conn->prepare("SELECT id FROM admins WHERE email = ? AND id != ?");
                $checkStmt->bind_param("si", $email, $id);
                $checkStmt->execute();
                $result = $checkStmt->get_result();
                
                if ($result->num_rows > 0) {
                    $message = 'Email sudah digunakan oleh admin lain';
                    $messageType = 'danger';
                } else {
                    if (!empty($password)) {
                        if (strlen($password) < ADMIN_MIN_PASSWORD_LENGTH) {
                            $message = 'Password minimal ' . ADMIN_MIN_PASSWORD_LENGTH . ' karakter';
                            $messageType = 'danger';
                        } else {
                            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                            $stmt = $conn->prepare("UPDATE admins SET email = ?, password = ?, full_name = ?, role = ? WHERE id = ?");
                            $stmt->bind_param("ssssi", $email, $hashedPassword, $fullName, $role, $id);
                        }
                    } else {
                        $stmt = $conn->prepare("UPDATE admins SET email = ?, full_name = ?, role = ? WHERE id = ?");
                        $stmt->bind_param("sssi", $email, $fullName, $role, $id);
                    }
                    
                    if (isset($stmt) && $stmt->execute()) {
                        logActivity($_SESSION['admin_id'], 'update', 'admins', $id, "Updated admin");
                        $message = 'Admin berhasil diperbarui';
                        $messageType = 'success';
                        $stmt->close();
                    } else {
                        $message = 'Gagal memperbarui admin';
                        $messageType = 'danger';
                    }
                }
                $checkStmt->close();
            }
        } elseif ($_POST['action'] === 'delete') {
            $id = intval($_POST['id']);
            
            // Prevent deleting yourself
            if ($id == $_SESSION['admin_id']) {
                $message = 'Tidak bisa menghapus akun sendiri';
                $messageType = 'danger';
            } else {
                // Check if this is the last super admin
                $checkStmt = $conn->prepare("SELECT COUNT(*) as count FROM admins WHERE role = 'super_admin' AND id != ?");
                $checkStmt->bind_param("i", $id);
                $checkStmt->execute();
                $result = $checkStmt->get_result();
                $row = $result->fetch_assoc();
                $checkStmt->close();
                
                $targetStmt = $conn->prepare("SELECT role FROM admins WHERE id = ?");
                $targetStmt->bind_param("i", $id);
                $targetStmt->execute();
                $targetResult = $targetStmt->get_result();
                $targetAdmin = $targetResult->fetch_assoc();
                $targetStmt->close();
                
                if ($targetAdmin && $targetAdmin['role'] === 'super_admin' && $row['count'] == 0) {
                    $message = 'Tidak bisa menghapus super admin terakhir';
                    $messageType = 'danger';
                } else {
                    $stmt = $conn->prepare("DELETE FROM admins WHERE id = ?");
                    $stmt->bind_param("i", $id);
                    
                    if ($stmt->execute()) {
                        logActivity($_SESSION['admin_id'], 'delete', 'admins', $id, "Deleted admin");
                        $message = 'Admin berhasil dihapus';
                        $messageType = 'success';
                    } else {
                        $message = 'Gagal menghapus admin';
                        $messageType = 'danger';
                    }
                    $stmt->close();
                }
            }
        }
    }
}

// Get all admins
$result = $conn->query("SELECT id, username, email, full_name, role, last_login, created_at FROM admins ORDER BY created_at DESC");
$admins = $result->fetch_all(MYSQLI_ASSOC);

// Get admin for editing
$editAdmin = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT id, username, email, full_name, role FROM admins WHERE id = ?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $result = $stmt->get_result();
    $editAdmin = $result->fetch_assoc();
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
    <h4><i class="bi bi-people me-2"></i>Manajemen Admin</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#adminModal">
        <i class="bi bi-plus-circle me-2"></i>Tambah Admin
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Nama Lengkap</th>
                        <th>Role</th>
                        <th>Last Login</th>
                        <th>Dibuat</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($admins)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mt-2 mb-0">Belum ada admin</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($admins as $admin): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($admin['username']); ?></strong>
                                    <?php if ($admin['id'] == $_SESSION['admin_id']): ?>
                                        <span class="badge bg-info">Anda</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($admin['email']); ?></td>
                                <td><?php echo htmlspecialchars($admin['full_name']); ?></td>
                                <td>
                                    <?php if ($admin['role'] === 'super_admin'): ?>
                                        <span class="badge bg-danger">Super Admin</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary">Admin</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($admin['last_login']): ?>
                                        <?php echo date('d M Y H:i', strtotime($admin['last_login'])); ?>
                                    <?php else: ?>
                                        <span class="text-muted">Belum pernah login</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('d M Y', strtotime($admin['created_at'])); ?></td>
                                <td>
                                    <a href="?edit=<?php echo $admin['id']; ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <?php if ($admin['id'] != $_SESSION['admin_id']): ?>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus admin ini?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $admin['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Admin Modal -->
<div class="modal fade" id="adminModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-<?php echo $editAdmin ? 'pencil' : 'plus-circle'; ?> me-2"></i>
                    <?php echo $editAdmin ? 'Edit' : 'Tambah'; ?> Admin
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="<?php echo $editAdmin ? 'edit' : 'add'; ?>">
                    <?php if ($editAdmin): ?>
                        <input type="hidden" name="id" value="<?php echo $editAdmin['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Username <?php echo $editAdmin ? '' : '<span class="text-danger">*</span>'; ?></label>
                        <input type="text" name="username" class="form-control" 
                               value="<?php echo $editAdmin ? htmlspecialchars($editAdmin['username']) : ''; ?>" 
                               <?php echo $editAdmin ? 'readonly' : 'required'; ?>>
                        <?php if ($editAdmin): ?>
                            <small class="text-muted">Username tidak bisa diubah</small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" 
                               value="<?php echo $editAdmin ? htmlspecialchars($editAdmin['email']) : ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control" 
                               value="<?php echo $editAdmin ? htmlspecialchars($editAdmin['full_name']) : ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Password <?php echo $editAdmin ? '(kosongkan jika tidak diubah)' : '<span class="text-danger">*</span>'; ?></label>
                        <input type="password" name="password" class="form-control" 
                               <?php echo $editAdmin ? '' : 'required'; ?>
                               minlength="<?php echo ADMIN_MIN_PASSWORD_LENGTH; ?>">
                        <small class="text-muted">Minimal <?php echo ADMIN_MIN_PASSWORD_LENGTH; ?> karakter</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" <?php echo ($editAdmin && $editAdmin['id'] == $_SESSION['admin_id']) ? 'disabled' : ''; ?>>
                            <option value="admin" <?php echo ($editAdmin && $editAdmin['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                            <option value="super_admin" <?php echo ($editAdmin && $editAdmin['role'] === 'super_admin') ? 'selected' : ''; ?>>Super Admin</option>
                        </select>
                        <?php if ($editAdmin && $editAdmin['id'] == $_SESSION['admin_id']): ?>
                            <small class="text-muted">Tidak bisa mengubah role sendiri</small>
                        <?php endif; ?>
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

<?php if ($editAdmin): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modal = new bootstrap.Modal(document.getElementById('adminModal'));
        modal.show();
    });
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

