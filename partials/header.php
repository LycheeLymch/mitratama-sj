<?php
if (!isset($currentPage)) {
    $currentPage = 'home';
}
if (!isset($pageTitle)) {
    $pageTitle = 'Mitratama Servisindo Jaya - Pelatihan TKPK';
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/logo/favicon.ico">
    <link rel="icon" type="image/png" href="assets/images/logo/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --msj-blue: #276fd1;
            --msj-blue-dark: #1e5aa8;
            --msj-blue-light: #4a8ae8;
            --msj-red: #e53333;
            --msj-dark: #1b2234;
            --msj-light: #f7f9fc;
            --msj-gradient: linear-gradient(135deg, #276fd1 0%, #1e5aa8 100%);
            --msj-gradient-light: linear-gradient(135deg, rgba(39,111,209,0.1) 0%, rgba(30,90,168,0.05) 100%);
        }
        
        * { 
            font-family: 'Poppins', sans-serif; 
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body { 
            background-color: #ffffff; 
            color: #333;
            overflow-x: hidden;
        }
        
        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }
        
        /* Premium Navbar */
        .navbar { 
            box-shadow: 0 2px 20px rgba(0,0,0,.08);
            background: rgba(255,255,255,0.98) !important;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 0.75rem 0;
            transition: all 0.3s ease;
        }
        
        .navbar.scrolled {
            box-shadow: 0 4px 30px rgba(0,0,0,.12);
            padding: 0.5rem 0;
        }
        
        .navbar-brand { 
            text-decoration: none;
            padding: 0.5rem 0;
            transition: transform 0.3s ease;
        }
        
        .navbar-brand:hover {
            transform: translateY(-2px);
        }
        
        .navbar-brand img.logo-img {
            height: 48px;
            width: auto;
            max-width: 220px;
            object-fit: contain;
            transition: all 0.3s ease;
        }
        
        .navbar-brand .logo-placeholder {
            height: 48px;
            width: auto;
            min-width: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--msj-gradient);
            border-radius: 0.75rem;
            color: #ffffff;
            font-weight: 700;
            font-size: 1.15rem;
            padding: 0 1.25rem;
            box-shadow: 0 4px 15px rgba(39,111,209,0.3);
        }
        
        .navbar-brand .company-info {
            margin-left: 0.75rem;
        }
        
        .navbar-brand .company-info .company-name {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--msj-dark);
            line-height: 1.3;
            margin-bottom: 0.1rem;
        }
        
        .navbar-brand .company-info .company-tagline {
            font-size: 0.75rem;
            color: #6b7280;
            line-height: 1.2;
        }
        
        /* Premium Navigation Links */
        .navbar-nav {
            gap: 0.25rem;
        }
        
        .nav-link { 
            font-weight: 500; 
            color: #4b5563 !important;
            padding: 0.5rem 1rem !important;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
            position: relative;
            font-size: 0.95rem;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0.25rem;
            left: 50%;
            transform: translateX(-50%) scaleX(0);
            width: 60%;
            height: 2px;
            background: var(--msj-gradient);
            border-radius: 2px;
            transition: transform 0.3s ease;
        }
        
        .nav-link:hover::before,
        .nav-link.active::before {
            transform: translateX(-50%) scaleX(1);
        }
        
        .nav-link.active, 
        .nav-link:hover { 
            color: var(--msj-blue) !important;
            background: var(--msj-gradient-light);
        }
        
        /* Premium CTA Button */
        .btn-cta-nav {
            background: var(--msj-gradient);
            border: none;
            border-radius: 999px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            font-size: 0.9rem;
            color: #ffffff;
            box-shadow: 0 4px 15px rgba(39,111,209,0.4);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-cta-nav::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .btn-cta-nav:hover::before {
            width: 300px;
            height: 300px;
        }
        
        .btn-cta-nav:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(39,111,209,0.5);
            color: #ffffff;
        }
        
        .btn-cta-nav span {
            position: relative;
            z-index: 1;
        }
        
        /* Navbar Toggler */
        .navbar-toggler {
            border: none;
            padding: 0.25rem 0.5rem;
        }
        
        .navbar-toggler:focus {
            box-shadow: none;
        }
        
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%2839, 111, 209, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        
        /* Hero Section */
        .hero-section {
            min-height: 85vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #f0f7ff 0%, #ffffff 50%, #f8fafc 100%);
        }
        
        .hero-badge {
            display: inline-flex;
            align-items: center;
            padding: .4rem 1rem;
            border-radius: 999px;
            background: var(--msj-gradient-light);
            color: var(--msj-blue);
            font-size: .8rem;
            font-weight: 600;
            box-shadow: 0 2px 10px rgba(39,111,209,0.1);
            animation: fadeInUp 0.6s ease;
        }
        
        .hero-cta-primary {
            background: var(--msj-gradient);
            border: none;
            border-radius: 999px;
            padding: .9rem 2rem;
            font-weight: 600;
            box-shadow: 0 12px 30px rgba(39,111,209,.35);
            transition: all 0.3s ease;
        }
        
        .hero-cta-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 40px rgba(39,111,209,.45);
        }
        
        .hero-cta-outline { 
            border-radius: 999px; 
            padding: .9rem 1.8rem; 
            font-weight: 500;
            border: 2px solid var(--msj-blue);
            color: var(--msj-blue);
            transition: all 0.3s ease;
        }
        
        .hero-cta-outline:hover {
            background: var(--msj-blue);
            color: #ffffff;
            transform: translateY(-2px);
        }
        
        .hero-floating-card {
            background: #ffffff;
            border-radius: 1.5rem;
            box-shadow: 0 20px 60px rgba(15,23,42,.15);
            padding: 2rem;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(39,111,209,0.1);
        }
        
        .hero-floating-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--msj-gradient);
        }
        
        .section-title { 
            font-weight: 700; 
            color: var(--msj-dark);
            line-height: 1.2;
        }
        
        .section-subtitle { 
            color: #6b7280; 
            font-size: 1rem;
            line-height: 1.6;
        }
        
        .pill-badge {
            display: inline-flex;
            align-items: center;
            padding: .3rem 1rem;
            border-radius: 999px;
            font-size: .8rem;
            font-weight: 600;
            letter-spacing: .05em;
            text-transform: uppercase;
            background: var(--msj-gradient-light);
            color: var(--msj-blue);
            box-shadow: 0 2px 8px rgba(39,111,209,0.1);
        }
        
        .feature-card {
            border-radius: 1.25rem;
            padding: 2rem;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
            height: 100%;
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }
        
        .feature-card:hover {
            border-color: rgba(39,111,209,.3);
            box-shadow: 0 20px 50px rgba(15,23,42,.12);
            transform: translateY(-5px);
        }
        
        .program-card {
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 16px 40px rgba(15,23,42,.12);
            border: none;
            transition: all 0.3s ease;
        }
        
        .program-card:hover {
            box-shadow: 0 20px 50px rgba(15,23,42,.18);
            transform: translateY(-3px);
        }
        
        .program-tag {
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--msj-blue);
        }
        
        .btn-pill { 
            border-radius: 999px;
            transition: all 0.3s ease;
        }
        
        .timeline-table th {
            background: var(--msj-gradient);
            color: #fff;
            text-align: center !important;
            font-weight: 600;
        }
        
        .timeline-table td, .timeline-table th {
            font-size: .9rem;
            vertical-align: middle;
            text-align: center !important;
        }
        
        .timeline-table td {
            text-align: center !important;
        }
        
        .timeline-table td strong {
            display: block;
            text-align: center;
            width: 100%;
        }
        
        .timeline-table td .badge {
            display: inline-block;
            margin: 0 auto;
        }
        
        .timeline-table td .btn {
            display: inline-block;
            margin: 0 auto;
        }
        
        .timeline-table td .text-muted {
            display: inline-block;
        }
        
        .hero-overlay-circle {
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 999px;
            background: radial-gradient(circle at 20% 0%, rgba(39,111,209,.25), transparent 70%);
            right: -100px;
            top: -150px;
            opacity: .6;
            animation: float 20s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Premium Animations */
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        
        /* Smooth transitions for all interactive elements */
        a, button, .btn {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Premium card hover effects */
        .card, .program-card, .feature-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Loading animation */
        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }
            100% {
                background-position: 1000px 0;
            }
        }
        
        /* Premium scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #276fd1, #1e5aa8);
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #1e5aa8, #276fd1);
        }
        
        /* Responsive Design */
        @media (max-width: 991.98px) {
            .hero-section { 
                padding-top: 6rem; 
                padding-bottom: 4rem; 
                min-height: auto;
            }
            .hero-overlay-circle { 
                display: none; 
            }
            .navbar-brand .company-info {
                margin-left: 0.5rem;
            }
            .navbar-brand .company-info .company-name {
                font-size: 0.85rem;
            }
            .navbar-brand .company-info .company-tagline {
                font-size: 0.7rem;
            }
            .nav-link {
                padding: 0.75rem 1rem !important;
            }
        }
        
        @media (max-width: 575.98px) {
            .navbar-brand img.logo-img {
                height: 40px;
            }
            .navbar-brand .logo-placeholder {
                height: 40px;
                min-width: 120px;
                font-size: 1rem;
                padding: 0 1rem;
            }
            .navbar-brand .company-info {
                display: none;
            }
            .btn-cta-nav {
                padding: 0.5rem 1.2rem;
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white sticky-top" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <?php
            // Cek apakah logo ada
            $logoPath = 'assets/images/logo/logo.png';
            $logoSvgPath = 'assets/images/logo/logo.svg';
            $logoExists = file_exists($logoPath) || file_exists($logoSvgPath);
            $logoFile = file_exists($logoSvgPath) ? $logoSvgPath : $logoPath;
            ?>
            <?php if ($logoExists): ?>
                <img src="<?php echo $logoFile; ?>" alt="Mitratama Servisindo Jaya" class="logo-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="logo-placeholder" style="display: none;">
                    <span>MSJ</span>
                </div>
            <?php else: ?>
                <div class="logo-placeholder">
                    <span>MSJ</span>
                </div>
            <?php endif; ?>
            <div class="company-info d-none d-sm-block">
                <div class="company-name">Mitratama Servisindo Jaya</div>
                <div class="company-tagline">Pelatihan TKPK & Konsultasi K3</div>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage==='home'?'active':''; ?>" href="index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage==='about'?'active':''; ?>" href="about.php">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage==='programs'?'active':''; ?>" href="programs.php">Program Pelatihan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage==='gallery'?'active':''; ?>" href="gallery.php">Galeri</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage==='contact'?'active':''; ?>" href="contact.php">Kontak</a>
                </li>
                <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                    <a href="contact.php#form-daftar" class="btn btn-cta-nav">
                        <span><i class="bi bi-calendar-check me-1"></i> Daftar Pelatihan</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
