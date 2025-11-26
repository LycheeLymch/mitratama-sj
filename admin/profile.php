<?php
$currentPage = 'profile';
$pageTitle = 'Profil Saya';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/functions.php';

$conn = getDBConnection();
$message = '';
$messageType = '';

// Get current admin data
$adminId = $_SESSION['admin_id'];
$stmt = $conn->prepare("SELECT id, username, email, full_name, role, last_login, created_at FROM admins WHERE id = ?");
$stmt->bind_param("i", $adminId);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'update_profile') {
            $email = trim($_POST['email'] ?? '');
            $fullName = trim($_POST['full_name'] ?? '');
            
            if (!empty($email) && !empty($fullName)) {
                // Validate email
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $message = 'Format email tidak valid';
                    $messageType = 'danger';
                } else {
                    // Check if email already used by another admin
                    $checkStmt = $conn->prepare("SELECT id FROM admins WHERE email = ? AND id != ?");
                    $checkStmt->bind_param("si", $email, $adminId);
                    $checkStmt->execute();
                    $checkResult = $checkStmt->get_result();
                    
                    if ($checkResult->num_rows > 0) {
                        $message = 'Email sudah digunakan oleh admin lain';
                        $messageType = 'danger';
                    } else {
                        $updateStmt = $conn->prepare("UPDATE admins SET email = ?, full_name = ? WHERE id = ?");
                        $updateStmt->bind_param("ssi", $email, $fullName, $adminId);
                        
                        if ($updateStmt->execute()) {
                            logActivity($adminId, 'update', 'admins', $adminId, 'Updated own profile');
                            $message = 'Profil berhasil diperbarui';
                            $messageType = 'success';
                            
                            // Update session
                            $_SESSION['admin_name'] = $fullName;
                            
                            // Refresh admin data
                            $stmt = $conn->prepare("SELECT id, username, email, full_name, role, last_login, created_at FROM admins WHERE id = ?");
                            $stmt->bind_param("i", $adminId);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            $admin = $result->fetch_assoc();
                            $stmt->close();
                        } else {
                            $message = 'Gagal memperbarui profil';
                            $messageType = 'danger';
                        }
                        $updateStmt->close();
                    }
                    $checkStmt->close();
                }
            } else {
                $message = 'Email dan nama lengkap harus diisi';
                $messageType = 'danger';
            }
        } elseif ($_POST['action'] === 'change_password') {
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            
            if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
                $message = 'Semua field password harus diisi';
                $messageType = 'danger';
            } elseif ($newPassword !== $confirmPassword) {
                $message = 'Password baru dan konfirmasi password tidak cocok';
                $messageType = 'danger';
            } elseif (strlen($newPassword) < ADMIN_MIN_PASSWORD_LENGTH) {
                $message = 'Password minimal ' . ADMIN_MIN_PASSWORD_LENGTH . ' karakter';
                $messageType = 'danger';
            } else {
                // Verify current password
                $checkStmt = $conn->prepare("SELECT password FROM admins WHERE id = ?");
                $checkStmt->bind_param("i", $adminId);
                $checkStmt->execute();
                $checkResult = $checkStmt->get_result();
                $adminData = $checkResult->fetch_assoc();
                $checkStmt->close();
                
                if (password_verify($currentPassword, $adminData['password'])) {
                    // Update password
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                    $updateStmt = $conn->prepare("UPDATE admins SET password = ? WHERE id = ?");
                    $updateStmt->bind_param("si", $hashedPassword, $adminId);
                    
                    if ($updateStmt->execute()) {
                        logActivity($adminId, 'update', 'admins', $adminId, 'Changed password');
                        $message = 'Password berhasil diubah';
                        $messageType = 'success';
                    } else {
                        $message = 'Gagal mengubah password';
                        $messageType = 'danger';
                    }
                    $updateStmt->close();
                } else {
                    $message = 'Password saat ini salah';
                    $messageType = 'danger';
                }
            }
        }
    }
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
    <div class="col-lg-8">
        <!-- Profile Information -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-person me-2"></i>Informasi Profil</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="update_profile">
                    
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($admin['username']); ?>" disabled>
                        <small class="text-muted">Username tidak bisa diubah</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($admin['email']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($admin['full_name']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <input type="text" class="form-control" value="<?php echo $admin['role'] === 'super_admin' ? 'Super Admin' : 'Admin'; ?>" disabled>
                        <small class="text-muted">Role tidak bisa diubah</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Terdaftar</label>
                        <input type="text" class="form-control" value="<?php echo date('d M Y H:i', strtotime($admin['created_at'])); ?>" disabled>
                    </div>
                    
                    <?php if ($admin['last_login']): ?>
                    <div class="mb-3">
                        <label class="form-label">Login Terakhir</label>
                        <input type="text" class="form-control" value="<?php echo date('d M Y H:i', strtotime($admin['last_login'])); ?>" disabled>
                    </div>
                    <?php endif; ?>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Change Password -->
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-key me-2"></i>Ubah Password</h5>
            </div>
            <div class="card-body">
                <form method="POST" id="changePasswordForm">
                    <input type="hidden" name="action" value="change_password">
                    
                    <div class="mb-3">
                        <label class="form-label">Password Saat Ini <span class="text-danger">*</span></label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Password Baru <span class="text-danger">*</span></label>
                        <input type="password" name="new_password" class="form-control" required minlength="<?php echo ADMIN_MIN_PASSWORD_LENGTH; ?>">
                        <small class="text-muted">Minimal <?php echo ADMIN_MIN_PASSWORD_LENGTH; ?> karakter</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                        <input type="password" name="confirm_password" class="form-control" required minlength="<?php echo ADMIN_MIN_PASSWORD_LENGTH; ?>">
                    </div>
                    
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-key me-2"></i>Ubah Password
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Profile Summary -->
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Ringkasan</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <i class="bi bi-person-circle text-primary" style="font-size: 4rem;"></i>
                    <h5 class="mt-3 mb-1"><?php echo htmlspecialchars($admin['full_name']); ?></h5>
                    <p class="text-muted mb-0"><?php echo htmlspecialchars($admin['username']); ?></p>
                    <span class="badge bg-<?php echo $admin['role'] === 'super_admin' ? 'danger' : 'primary'; ?> mt-2">
                        <?php echo $admin['role'] === 'super_admin' ? 'Super Admin' : 'Admin'; ?>
                    </span>
                </div>
                
                <hr>
                
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Email</small>
                    <strong><?php echo htmlspecialchars($admin['email']); ?></strong>
                </div>
                
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Terdaftar</small>
                    <strong><?php echo date('d M Y', strtotime($admin['created_at'])); ?></strong>
                </div>
                
                <?php if ($admin['last_login']): ?>
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Login Terakhir</small>
                    <strong><?php echo date('d M Y H:i', strtotime($admin['last_login'])); ?></strong>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// Password confirmation validation
document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
    const newPassword = document.querySelector('input[name="new_password"]').value;
    const confirmPassword = document.querySelector('input[name="confirm_password"]').value;
    
    if (newPassword !== confirmPassword) {
        e.preventDefault();
        alert('Password baru dan konfirmasi password tidak cocok');
        return false;
    }
    
    if (newPassword.length < <?php echo ADMIN_MIN_PASSWORD_LENGTH; ?>) {
        e.preventDefault();
        alert('Password minimal <?php echo ADMIN_MIN_PASSWORD_LENGTH; ?> karakter');
        return false;
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

