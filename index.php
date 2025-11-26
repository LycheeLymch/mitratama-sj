<?php
// Beranda Mitratama Servisindo Jaya
$currentPage = 'home';
$pageTitle   = 'Beranda - Mitratama Servisindo Jaya';
include __DIR__ . '/partials/header.php';
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

<section class="hero-section">
    <div class="container position-relative">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6">
                <span class="hero-badge mb-3">
                    Pelatihan TKPK & Keselamatan Kerja • Sertifikasi Resmi
                </span>
                <h1 class="fw-bold mb-3" style="color: var(--msj-dark);">
                    Tingkatkan Kompetensi <span style="color: var(--msj-blue);">Tenaga Kerja Pada Ketinggian</span> Bersama MSJ
                </h1>
                <p class="text-muted mb-4">
                    Mitratama Servisindo Jaya adalah perusahaan penyedia jasa keselamatan dan kesehatan kerja
                    yang berkomitmen menjaga kualitas dan kepercayaan pelanggan melalui program pelatihan TKPK
                    dan konsultasi K3 yang profesional.
                </p>
                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="contact.php#form-daftar" class="btn hero-cta-primary text-white">
                        Jadwalkan Pelatihan
                    </a>
                    <a href="programs.php" class="btn btn-outline-secondary hero-cta-outline">
                        Lihat Program TKPK
                    </a>
                </div>
                <div class="d-flex flex-wrap gap-4">
                    <div>
                        <div class="fw-bold text-dark">Klien Korporasi</div>
                        <div class="text-muted small">Mitra perusahaan nasional & multinasional</div>
                    </div>
                    <div>
                        <div class="fw-bold text-dark">Instruktur Berpengalaman</div>
                        <div class="text-muted small">Spesialis pekerjaan di ketinggian</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 offset-lg-1">
                <div class="hero-floating-card">
                    <div class="mb-3" style="position: relative; overflow: hidden; border-radius: 0.75rem; height: 200px; background: linear-gradient(135deg, #e3f2fd 0%, #f5f5f5 100%);">
                        <img src="assets/images/gallery/training-outdoor-14.jpg" alt="Pelatihan TKPK" class="w-100 h-100" style="object-fit: cover;" onerror="this.style.display='none'; this.parentElement.innerHTML='<div class=\'d-flex align-items-center justify-content-center h-100 text-muted\'><i class=\'bi bi-image me-2\'></i>Gambar Pelatihan TKPK</div>';">
                    </div>
                    <p class="program-tag mb-1">Program Unggulan</p>
                    <h5 class="mb-2">Pelatihan Tenaga Kerja Pada Ketinggian (TKPK TK 1 & TK 2)</h5>
                    <p class="text-muted small mb-3">
                        Pelatihan dirancang bagi siapa pun yang terlibat dalam pekerjaan di ketinggian seperti
                        bekerja di tower, gedung, pemasangan reklame, dan lain-lain, untuk memenuhi cara kerja aman.
                    </p>
                    <ul class="text-muted small mb-3">
                        <li>Materi sesuai standar K3 dan regulasi terkait</li>
                        <li>Praktik lapangan dengan peralatan lengkap</li>
                        <li>Sertifikat kompetensi bagi peserta lulus</li>
                    </ul>
                    <a href="programs.php#tkpk-tk1" class="btn btn-sm btn-primary btn-pill me-2">Jadwal TKPK TK 1</a>
                    <a href="programs.php#tkpk-tk2" class="btn btn-sm btn-outline-primary btn-pill">Jadwal TKPK TK 2</a>
                </div>
            </div>
        </div>
        <div class="hero-overlay-circle"></div>
    </div>
</section>
 
<section class="py-5" id="visi-misi">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-5">
                <span class="pill-badge mb-2">Visi & Misi</span>
                <h2 class="section-title mb-3">Menjadi Penyedia Jasa K3 Terpercaya di Berbagai Sektor Industri</h2>
                <p class="section-subtitle">
                    Kami memiliki komitmen untuk menjaga kualitas dan kepercayaan bagi para pelanggan
                    melalui pelayanan profesional, inovatif, dan berkelanjutan.
                </p>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="feature-card h-100">
                            <h6 class="fw-bold mb-2 text-primary">Visi</h6>
                            <p class="small text-muted mb-0">
                                Menjadi perusahaan terbaik dan profesional di bidang penyedia jasa keselamatan dan kesehatan
                                terkemuka di berbagai sektor industri, dengan komitmen menjaga kualitas dan kepercayaan pelanggan.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-card h-100">
                            <h6 class="fw-bold mb-2 text-primary">Misi</h6>
                            <ul class="small text-muted mb-0 ps-3">
                                <li>Kepuasan pelanggan adalah prioritas.</li>
                                <li>Memberikan pelayanan cepat dan maksimal dengan harga terjangkau.</li>
                                <li>Menciptakan solusi dan karya yang sesuai kebutuhan pelanggan.</li>
                                <li>Menggunakan prosedur standar yang inovatif, efisien, dan efektif.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>

