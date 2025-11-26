<?php
require_once __DIR__ . '/includes/auth.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi';
    } else {
        if (login($username, $password)) {
            // Redirect to the page user was trying to access, or dashboard
            $redirect = $_SESSION['redirect_after_login'] ?? 'dashboard.php';
            unset($_SESSION['redirect_after_login']);
            header('Location: ' . $redirect);
            exit;
        } else {
            $error = 'Username atau password salah';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Mitratama Servisindo Jaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 1rem;
        }
        .login-container {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 1200px;
            width: 100%;
            display: flex;
            min-height: 600px;
        }
        .login-left {
            flex: 1;
            background: linear-gradient(135deg, #276fd1 0%, #1e5aa8 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }
        .login-left::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.3);
            z-index: 1;
        }
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            width: 100%;
            max-width: 500px;
            position: relative;
            z-index: 2;
        }
        .gallery-item {
            border-radius: 0.75rem;
            overflow: hidden;
            aspect-ratio: 1;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: transform 0.3s ease;
        }
        .gallery-item:hover {
            transform: scale(1.05);
        }
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .login-logo {
            position: relative;
            z-index: 2;
            margin-bottom: 2rem;
            text-align: center;
        }
        .login-logo img {
            max-width: 200px;
            height: auto;
            filter: brightness(0) invert(1);
        }
        .login-logo h3 {
            color: white;
            margin-top: 1rem;
            font-weight: 700;
            font-size: 1.5rem;
        }
        .login-right {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem;
        }
        .login-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        .login-header h2 {
            color: #276fd1;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .login-header p {
            color: #6c757d;
            margin: 0;
        }
        .form-control:focus {
            border-color: #276fd1;
            box-shadow: 0 0 0 0.2rem rgba(39,111,209,0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, #276fd1 0%, #1e5aa8 100%);
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(39,111,209,0.4);
        }
        .alert {
            border-radius: 0.5rem;
        }
        .input-group-text {
            background: #f8f9fa;
            border-right: none;
        }
        .form-control {
            border-left: none;
        }
        .form-control:focus {
            border-left: 1px solid #ced4da;
        }
        .form-control:focus + .input-group-text,
        .form-control:focus ~ .input-group-text {
            border-color: #276fd1;
        }
        @media (max-width: 992px) {
            .login-container {
                flex-direction: column;
                max-width: 500px;
            }
            .login-left {
                min-height: 300px;
            }
            .gallery-grid {
                max-width: 300px;
            }
        }
        @media (max-width: 576px) {
            .login-right {
                padding: 2rem 1.5rem;
            }
            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="login-container">
            <!-- Left Side: Gallery -->
            <div class="login-left">
                <div class="login-logo">
                    <?php 
                    $logoPath = __DIR__ . '/../assets/images/logo/logo.png';
                    if (file_exists($logoPath)): 
                    ?>
                        <img src="../assets/images/logo/logo.png" alt="MSJ Logo">
                    <?php else: ?>
                        <i class="bi bi-building" style="font-size: 4rem; color: white;"></i>
                    <?php endif; ?>
                    <h3>MSJ Panel Admin</h3>
                </div>
                <div class="gallery-grid">
                    <?php
                    $galleryImages = [
                        'training-outdoor-1.jpg',
                        'training-outdoor-2.jpg',
                        'training-outdoor-3.jpg',
                        'training-outdoor-4.jpg'
                    ];
                    foreach ($galleryImages as $img): 
                        $imgPath = __DIR__ . '/../assets/images/gallery/' . $img;
                        if (file_exists($imgPath)):
                    ?>
                        <div class="gallery-item">
                            <img src="../assets/images/gallery/<?php echo htmlspecialchars($img); ?>" alt="TKPK Training">
                        </div>
                    <?php 
                        endif;
                    endforeach; 
                    ?>
                </div>
            </div>
            
            <!-- Right Side: Login Form -->
            <div class="login-right">
                <div class="login-header">
                    <h2>Selamat Datang</h2>
                    <p>Masuk ke Panel Admin</p>
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                            <input type="text" name="username" class="form-control" required autofocus placeholder="Masukkan username">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-login w-100">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                    </button>
                </form>
                
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

