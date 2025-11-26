<?php
require_once __DIR__ . '/auth.php';
requireLogin();

$currentAdmin = getCurrentAdmin();
$currentPage = $currentPage ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? 'MSJ Panel Admin'); ?> - MSJ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --header-height: 70px;
        }
        
        body {
            background: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #1b2234 0%, #2a3450 100%);
            color: white;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease;
        }
        
        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header h4 {
            margin: 0;
            font-weight: 700;
            color: white;
            display: flex;
            align-items: center;
        }
        
        .sidebar-logo {
            width: 32px;
            height: 32px;
            margin-right: 0.75rem;
            object-fit: contain;
            display: inline-block;
            vertical-align: middle;
        }
        
        .sidebar-menu {
            padding: 1rem 0;
        }
        
        .menu-item {
            display: block;
            padding: 0.85rem 1.5rem;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .menu-item:hover, .menu-item.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: #276fd1;
        }
        
        .menu-item i {
            width: 20px;
            margin-right: 0.75rem;
        }
        
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }
        
        .top-header {
            background: white;
            height: var(--header-height);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .content-wrapper {
            padding: 2rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .stat-icon.blue { background: rgba(39,111,209,0.1); color: #276fd1; }
        .stat-icon.green { background: rgba(34,197,94,0.1); color: #22c55e; }
        .stat-icon.orange { background: rgba(249,115,22,0.1); color: #f97316; }
        .stat-icon.purple { background: rgba(168,85,247,0.1); color: #a855f7; }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h4>
                <?php
                // Path untuk file_exists (dari admin/includes/)
                $logoPathCheck = __DIR__ . '/../../assets/images/logo/logo.png';
                $logoSvgPathCheck = __DIR__ . '/../../assets/images/logo/logo.svg';
                
                // Path untuk HTML src (relatif dari admin/ folder)
                $logoPath = '../assets/images/logo/logo.png';
                $logoSvgPath = '../assets/images/logo/logo.svg';
                
                // Check if logo exists
                $logoExists = file_exists($logoPathCheck) || file_exists($logoSvgPathCheck);
                
                // Determine which logo file to use
                if (file_exists($logoSvgPathCheck)) {
                    $logoFile = $logoSvgPath;
                } elseif (file_exists($logoPathCheck)) {
                    $logoFile = $logoPath;
                } else {
                    $logoFile = '';
                }
                ?>
                <?php if ($logoExists && !empty($logoFile)): ?>
                    <img src="<?php echo htmlspecialchars($logoFile); ?>" alt="MSJ Logo" class="sidebar-logo" 
                         onerror="this.onerror=null; this.style.display='none'; const icon = this.nextElementSibling; if(icon) icon.style.display='inline-block';">
                    <i class="bi bi-shield-check me-2" style="display: none;"></i>
                <?php else: ?>
                    <i class="bi bi-shield-check me-2"></i>
                <?php endif; ?>
                MSJ Panel Admin
            </h4>
            <small class="text-muted">MSJ Management</small>
        </div>
        <nav class="sidebar-menu">
            <a href="dashboard.php" class="menu-item <?php echo $currentPage === 'dashboard' ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2"></i>Dashboard
            </a>
            <a href="gallery.php" class="menu-item <?php echo $currentPage === 'gallery' ? 'active' : ''; ?>">
                <i class="bi bi-images"></i>Galeri
            </a>
            <a href="schedules.php" class="menu-item <?php echo $currentPage === 'schedules' ? 'active' : ''; ?>">
                <i class="bi bi-calendar-event"></i>Jadwal Pelatihan
            </a>
            <a href="registrations.php" class="menu-item <?php echo $currentPage === 'registrations' ? 'active' : ''; ?>">
                <i class="bi bi-person-check"></i>Pendaftaran
            </a>
            <?php if (isSuperAdmin()): ?>
            <a href="settings.php" class="menu-item <?php echo $currentPage === 'settings' ? 'active' : ''; ?>">
                <i class="bi bi-gear"></i>Pengaturan
            </a>
            <a href="admins.php" class="menu-item <?php echo $currentPage === 'admins' ? 'active' : ''; ?>">
                <i class="bi bi-people"></i>Manajemen Admin
            </a>
            <?php endif; ?>
            <hr style="border-color: rgba(255,255,255,0.1); margin: 1rem 0;">
            <a href="logout.php" class="menu-item">
                <i class="bi bi-box-arrow-right"></i>Keluar
            </a>
        </nav>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Header -->
        <div class="top-header">
            <div>
                <button class="btn btn-link d-md-none" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mb-0 d-none d-md-inline"><?php echo htmlspecialchars($pageTitle ?? 'Dashboard'); ?></h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="d-none d-md-flex align-items-center gap-2">
                    <span class="text-muted small"><?php echo htmlspecialchars($currentAdmin['full_name']); ?></span>
                    <span class="badge bg-<?php echo $currentAdmin['role'] === 'super_admin' ? 'danger' : 'primary'; ?>">
                        <?php echo $currentAdmin['role'] === 'super_admin' ? 'Super Admin' : 'Admin'; ?>
                    </span>
                </div>
                <div class="dropdown">
                    <button class="btn btn-link dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle" style="font-size: 1.5rem;"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="px-3 py-2">
                            <small class="text-muted"><?php echo htmlspecialchars($currentAdmin['full_name']); ?></small><br>
                            <small class="badge bg-<?php echo $currentAdmin['role'] === 'super_admin' ? 'danger' : 'primary'; ?>">
                                <?php echo $currentAdmin['role'] === 'super_admin' ? 'Super Admin' : 'Admin'; ?>
                            </small>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person me-2"></i>Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Content Wrapper -->
        <div class="content-wrapper">

