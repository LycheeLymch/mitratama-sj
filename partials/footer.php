<footer class="footer mt-5">
    <div class="container">
        <div class="row g-4 mb-4">
            <!-- Company Info -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand mb-3">
                    <?php
                    // Cek apakah logo ada untuk footer
                    $logoPath = 'assets/images/logo/logo.png';
                    $logoSvgPath = 'assets/images/logo/logo.svg';
                    $logoExists = file_exists($logoPath) || file_exists($logoSvgPath);
                    $logoFile = file_exists($logoSvgPath) ? $logoSvgPath : $logoPath;
                    ?>
                    <?php if ($logoExists): ?>
                        <img src="<?php echo $logoFile; ?>" alt="Mitratama Servisindo Jaya" class="footer-logo mb-3" onerror="this.style.display='none';">
                    <?php else: ?>
                        <div class="footer-logo-placeholder mb-3">MSJ</div>
                    <?php endif; ?>
                </div>
                <p class="footer-description">
                    Mitratama Servisindo Jaya adalah perusahaan penyedia jasa keselamatan dan kesehatan kerja 
                    yang berkomitmen menjaga kualitas dan kepercayaan pelanggan melalui program pelatihan TKPK 
                    dan konsultasi K3 yang profesional.
                </p>
                <div class="social-links mt-3">
                    <?php
                    // Get social media links from settings or use defaults
                    $socialLinks = [
                        'facebook' => 'https://www.facebook.com/mitratamaservisindojaya',
                        'instagram' => 'https://www.instagram.com/mitratamaservisindojaya',
                        'linkedin' => 'https://www.linkedin.com/company/mitratama-servisindo-jaya',
                        'whatsapp' => 'https://wa.me/6281234567890', // Update with actual WhatsApp number - format: 6281234567890 (tanpa +)
                        'youtube' => 'https://www.youtube.com/@mitratamaservisindojaya'
                    ];
                    
                    // Try to get from database settings
                    try {
                        require_once __DIR__ . '/../config/database.php';
                        $conn = getDBConnection();
                        $result = $conn->query("SELECT setting_key, setting_value FROM system_settings WHERE setting_key LIKE 'social_%'");
                        if ($result) {
                            while ($row = $result->fetch_assoc()) {
                                $key = str_replace('social_', '', $row['setting_key']);
                                if (isset($socialLinks[$key])) {
                                    $socialLinks[$key] = $row['setting_value'];
                                }
                            }
                        }
                        $conn->close();
                    } catch (Exception $e) {
                        // Use default links if database error
                    }
                    ?>
                    <a href="<?php echo htmlspecialchars($socialLinks['facebook']); ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Facebook" title="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="<?php echo htmlspecialchars($socialLinks['instagram']); ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Instagram" title="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="<?php echo htmlspecialchars($socialLinks['linkedin']); ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="LinkedIn" title="LinkedIn">
                        <i class="bi bi-linkedin"></i>
                    </a>
                    <a href="<?php echo htmlspecialchars($socialLinks['whatsapp']); ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="WhatsApp" title="WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                    <a href="<?php echo htmlspecialchars($socialLinks['youtube']); ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="YouTube" title="YouTube">
                        <i class="bi bi-youtube"></i>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h6 class="footer-heading mb-3">Tautan Cepat</h6>
                <ul class="footer-links">
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="about.php">Tentang Kami</a></li>
                    <li><a href="programs.php">Program Pelatihan</a></li>
                    <li><a href="gallery.php">Galeri</a></li>
                    <li><a href="contact.php">Kontak</a></li>
                </ul>
            </div>
            
            <!-- Programs -->
            <div class="col-lg-3 col-md-6">
                <h6 class="footer-heading mb-3">Program Pelatihan</h6>
                <ul class="footer-links">
                    <li><a href="programs.php#tkpk-tk1">TKPK TK 1</a></li>
                    <li><a href="programs.php#tkpk-tk2">TKBT TK 2</a></li>
                    <li><a href="programs.php">Pelatihan WAH</a></li>
                    <li><a href="programs.php">Konsultasi ISO</a></li>
                    <li><a href="programs.php">Perencanaan Bisnis Jaringan</a></li>
                    <li><a href="programs.php">Tes Alat</a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div class="col-lg-3 col-md-6">
                <h6 class="footer-heading mb-3">Kontak Kami</h6>
                <ul class="footer-contact">
                    <li>
                        <i class="bi bi-geo-alt-fill"></i>
                        <span>Crown Palace Blok B-17, Jl. Prof. Dr. Supomo No. 231<br>Tebet, Jakarta Selatan, 12870</span>
                    </li>
                    <li>
                        <i class="bi bi-telephone-fill"></i>
                        <a href="tel:+622183796668">(021) 83796668</a>
                    </li>
                    <li>
                        <i class="bi bi-envelope-fill"></i>
                        <a href="mailto:info@mitratama-sj.co.id">info@mitratama-sj.co.id</a>
                    </li>
                    <li>
                        <i class="bi bi-globe"></i>
                        <a href="http://www.mitratama-sj.com" target="_blank" rel="noopener">www.mitratama-sj.com</a>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="footer-bottom">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 small">
                        &copy; <?php echo date('Y'); ?> <strong>Mitratama Servisindo Jaya</strong>. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0 small">
                        Made with <i class="bi bi-heart-fill text-danger"></i> for Safety Excellence
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
    .footer {
        background: linear-gradient(135deg, #0b1020 0%, #1a1f35 100%);
        color: #e5e7eb;
        padding: 4rem 0 1.5rem;
        position: relative;
        overflow: hidden;
    }
    
    .footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(39,111,209,0.5), transparent);
    }
    
    .footer-logo {
        height: 45px;
        width: auto;
        filter: brightness(0) invert(1);
        transition: transform 0.3s ease;
    }
    
    .footer-logo:hover {
        transform: scale(1.05);
    }
    
    .footer-logo-placeholder {
        height: 45px;
        width: 160px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #276fd1 0%, #1e5aa8 100%);
        border-radius: 0.75rem;
        color: #ffffff;
        font-weight: 700;
        font-size: 1.15rem;
        box-shadow: 0 4px 15px rgba(39,111,209,0.3);
    }
    
    .footer-description {
        color: #9ca3af;
        font-size: 0.9rem;
        line-height: 1.7;
        margin-bottom: 1.5rem;
    }
    
    .footer-heading {
        color: #ffffff;
        font-weight: 600;
        font-size: 1rem;
        margin-bottom: 1.25rem;
        position: relative;
        padding-bottom: 0.5rem;
    }
    
    .footer-heading::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 40px;
        height: 2px;
        background: linear-gradient(90deg, #276fd1, transparent);
    }
    
    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .footer-links li {
        margin-bottom: 0.75rem;
    }
    
    .footer-links a {
        color: #9ca3af;
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        display: inline-block;
        position: relative;
    }
    
    .footer-links a::before {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 1px;
        background: #276fd1;
        transition: width 0.3s ease;
    }
    
    .footer-links a:hover {
        color: #ffffff;
        padding-left: 8px;
    }
    
    .footer-links a:hover::before {
        width: 100%;
    }
    
    .footer-contact {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .footer-contact li {
        margin-bottom: 1rem;
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
    }
    
    .footer-contact i {
        color: #276fd1;
        font-size: 1.1rem;
        margin-top: 0.2rem;
        flex-shrink: 0;
    }
    
    .footer-contact span,
    .footer-contact a {
        color: #9ca3af;
        font-size: 0.9rem;
        line-height: 1.6;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .footer-contact a:hover {
        color: #ffffff;
    }
    
    .social-links {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    
    .social-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(39,111,209,0.1);
        color: #9ca3af;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        border: 1px solid rgba(39,111,209,0.2);
    }
    
    .social-link:hover {
        background: linear-gradient(135deg, #276fd1 0%, #1e5aa8 100%);
        color: #ffffff;
        transform: translateY(-3px);
        box-shadow: 0 4px 15px rgba(39,111,209,0.4);
        border-color: transparent;
    }
    
    .footer-bottom {
        margin-top: 3rem;
        padding-top: 2rem;
        border-top: 1px solid rgba(255,255,255,0.1);
    }
    
    .footer-bottom p {
        color: #6b7280;
    }
    
    .footer-bottom strong {
        color: #ffffff;
    }
    
    /* Responsive */
    @media (max-width: 991.98px) {
        .footer {
            padding: 3rem 0 1.5rem;
        }
        
        .footer-heading {
            margin-top: 2rem;
        }
        
        .footer-heading:first-of-type {
            margin-top: 0;
        }
    }
    
    @media (max-width: 575.98px) {
        .footer-logo {
            height: 40px;
        }
        
        .footer-logo-placeholder {
            height: 40px;
            width: 140px;
            font-size: 1rem;
        }
        
        .social-link {
            width: 36px;
            height: 36px;
            font-size: 1rem;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
