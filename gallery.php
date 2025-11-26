<?php
$currentPage = 'gallery';
$pageTitle   = 'Galeri - Mitratama Servisindo Jaya';
include __DIR__ . '/partials/header.php';

// Array gambar galeri dengan kategori
$galleryImages = [
    // Kategori: Peralatan Keselamatan
    [
        'image' => 'assets/images/gallery/equipment-safety-gear.jpg',
        'title' => 'Peralatan Keselamatan Lengkap',
        'category' => 'equipment',
        'description' => 'Koleksi peralatan keselamatan kerja di ketinggian: harness, helmet, rope, carabiner, dan peralatan pendukung lainnya yang digunakan dalam pelatihan TKPK.'
    ],
    [
        'image' => 'assets/images/gallery/equipment-harness-ropes.jpg',
        'title' => 'Harness dan Rope Display',
        'category' => 'equipment',
        'description' => 'Display peralatan harness dan rope yang terorganisir dengan baik untuk pelatihan.'
    ],
    [
        'image' => 'assets/images/gallery/equipment-storage.jpg',
        'title' => 'Gudang Peralatan',
        'category' => 'equipment',
        'description' => 'Ruang penyimpanan peralatan pelatihan yang terorganisir dan mudah diakses.'
    ],
    
    // Kategori: Pelatihan Outdoor
    [
        'image' => 'assets/images/gallery/training-outdoor-1.jpg',
        'title' => 'Pelatihan TKPK TK 1 - PT. MKU',
        'category' => 'training',
        'description' => 'Sesi praktik pelatihan TKPK TK 1 di lokasi outdoor dengan struktur metal scaffolding. Peserta belajar teknik rappelling dan rope access.'
    ],
    [
        'image' => 'assets/images/gallery/training-outdoor-2.jpg',
        'title' => 'Pelatihan TKPK - Kecamatan Sukaraja',
        'category' => 'training',
        'description' => 'Pelatihan praktik bekerja di ketinggian dengan peserta menggunakan harness dan peralatan keselamatan lengkap.'
    ],
    [
        'image' => 'assets/images/gallery/training-outdoor-3.jpg',
        'title' => 'Pelatihan TKPK 1 - MKU Batch 8-9',
        'category' => 'training',
        'description' => 'Aktivitas pelatihan dengan peserta yang sedang melakukan praktik rope access dan teknik keselamatan di ketinggian.'
    ],
    [
        'image' => 'assets/images/gallery/training-outdoor-4.jpg',
        'title' => 'Pelatihan TKPK - Struktur Metal',
        'category' => 'training',
        'description' => 'Peserta pelatihan melakukan praktik pada struktur metal scaffolding dengan sistem rope yang kompleks.'
    ],
    [
        'image' => 'assets/images/gallery/training-outdoor-5.jpg',
        'title' => 'Pelatihan TKPK 1 - PT. MPJ',
        'category' => 'training',
        'description' => 'Sesi pelatihan outdoor dengan peserta yang sedang melakukan manuver pada struktur tinggi.'
    ],
    [
        'image' => 'assets/images/gallery/training-outdoor-6.jpg',
        'title' => 'Pelatihan TKPK - Rope Access',
        'category' => 'training',
        'description' => 'Praktik rope access dengan peserta yang tergantung menggunakan harness dan peralatan keselamatan.'
    ],
    [
        'image' => 'assets/images/gallery/training-outdoor-7.jpg',
        'title' => 'Pelatihan TKPK - Demonstrasi Teknik',
        'category' => 'training',
        'description' => 'Instruktur mendemonstrasikan teknik keselamatan dengan peserta yang mengamati dari bawah.'
    ],
    [
        'image' => 'assets/images/gallery/training-outdoor-8.jpg',
        'title' => 'Pelatihan TKPK - Multi Participant',
        'category' => 'training',
        'description' => 'Beberapa peserta melakukan praktik secara bersamaan pada struktur pelatihan yang sama.'
    ],
    [
        'image' => 'assets/images/gallery/training-outdoor-9.jpg',
        'title' => 'Pelatihan TKPK - Observasi',
        'category' => 'training',
        'description' => 'Peserta yang sedang mengamati dan belajar dari demonstrasi instruktur di lapangan.'
    ],
    [
        'image' => 'assets/images/gallery/training-outdoor-10.jpg',
        'title' => 'Pelatihan TKPK - Struktur Bambu',
        'category' => 'training',
        'description' => 'Pelatihan di lingkungan alam dengan struktur pelatihan dan latar belakang hutan bambu.'
    ],
    [
        'image' => 'assets/images/gallery/training-outdoor-11.jpg',
        'title' => 'Pelatihan TKPK - River Training',
        'category' => 'training',
        'description' => 'Sesi pelatihan di dekat sungai dengan peserta yang sedang melakukan praktik rope access.'
    ],
    [
        'image' => 'assets/images/gallery/training-outdoor-12.jpg',
        'title' => 'Pelatihan TKPK - Ground Support',
        'category' => 'training',
        'description' => 'Tim ground support yang mengelola rope dan memberikan dukungan kepada peserta yang sedang praktik.'
    ],
    [
        'image' => 'assets/images/gallery/training-outdoor-13.jpg',
        'title' => 'Pelatihan TKPK - Climbing Practice',
        'category' => 'training',
        'description' => 'Peserta melakukan praktik climbing pada struktur metal dengan sistem keamanan yang lengkap.'
    ],
    [
        'image' => 'assets/images/gallery/training-outdoor-14.jpg',
        'title' => 'Pelatihan TKPK - Group Training',
        'category' => 'training',
        'description' => 'Pelatihan kelompok dengan banyak peserta yang terlibat dalam sesi praktik bersama.'
    ],
    [
        'image' => 'assets/images/gallery/training-outdoor-15.jpg',
        'title' => 'Pelatihan TKPK - Equipment Setup',
        'category' => 'training',
        'description' => 'Peserta sedang menyiapkan peralatan sebelum memulai sesi praktik pelatihan.'
    ],
    [
        'image' => 'assets/images/gallery/training-outdoor-16.jpg',
        'title' => 'Pelatihan TKPK - High Angle Rescue',
        'category' => 'training',
        'description' => 'Pelatihan teknik high angle rescue dengan peserta yang sedang melakukan manuver kompleks.'
    ],
    [
        'image' => 'assets/images/gallery/training-outdoor-17.jpg',
        'title' => 'Pelatihan TKPK - Suspended Training',
        'category' => 'training',
        'description' => 'Peserta yang sedang tergantung dalam harness melakukan praktik teknik keselamatan.'
    ],
    [
        'image' => 'assets/images/gallery/training-outdoor-18.jpg',
        'title' => 'Pelatihan TKPK - Multi Level Structure',
        'category' => 'training',
        'description' => 'Pelatihan pada struktur multi-level dengan berbagai tingkat kesulitan untuk peserta.'
    ],
    [
        'image' => 'assets/images/gallery/training-outdoor-19.jpg',
        'title' => 'Pelatihan TKPK - Team Coordination',
        'category' => 'training',
        'description' => 'Pelatihan koordinasi tim dengan peserta yang bekerja sama dalam praktik keselamatan.'
    ],
    [
        'image' => 'assets/images/gallery/training-outdoor-20.jpg',
        'title' => 'Pelatihan TKPK - Metal Truss Structure',
        'category' => 'training',
        'description' => 'Pelatihan pada struktur metal truss yang kompleks dengan berbagai anchor point.'
    ],
    
    // Kategori: Ruang Pelatihan
    [
        'image' => 'assets/images/gallery/room-training-1 (1).png',
        'title' => 'Ruang Pelatihan Indoor',
        'category' => 'facility',
        'description' => 'Ruang pelatihan indoor yang dilengkapi dengan kursi, whiteboard, dan peralatan presentasi untuk sesi teori.'
    ],
    [
        'image' => 'assets/images/gallery/room-training-2.png',
        'title' => 'Ruang Meeting & Training',
        'category' => 'facility',
        'description' => 'Ruang meeting yang digunakan untuk sesi teori pelatihan dengan kapasitas peserta yang cukup besar.'
    ],
    [
        'image' => 'assets/images/gallery/room-training-3.png',
        'title' => 'Ruang Pelatihan dengan TV',
        'category' => 'facility',
        'description' => 'Ruang pelatihan modern dilengkapi dengan TV besar dan whiteboard untuk presentasi materi.'
    ],
    
    // Kategori: Struktur Pelatihan
    [
        'image' => 'assets/images/gallery/structure-training-1.png',
        'title' => 'Struktur Pelatihan Metal Truss',
        'category' => 'structure',
        'description' => 'Struktur metal truss yang digunakan untuk pelatihan praktik bekerja di ketinggian.'
    ],
    [
        'image' => 'assets/images/gallery/structure-training-2.png',
        'title' => 'Struktur Pelatihan Outdoor',
        'category' => 'structure',
        'description' => 'Struktur pelatihan outdoor dengan berbagai level dan anchor point untuk praktik.'
    ],
    
    // Kategori: Pelatihan Khusus
    [
        'image' => 'assets/images/gallery/iso.png',
        'title' => 'Pelatihan & Konsultasi ISO',
        'category' => 'training',
        'description' => 'Pelatihan dan konsultasi ISO untuk meningkatkan kredibilitas perusahaan dan memperkuat daya saing global melalui standar internasional sistem manajemen.'
    ],
    [
        'image' => 'assets/images/gallery/perancangan-bisnis-jaringan.png',
        'title' => 'Perencanaan Bisnis Jaringan',
        'category' => 'training',
        'description' => 'Program pelatihan yang membahas dasar bisnis, perencanaan, dan analisis implementasi di bidang rekayasa jaringan komputer dan telekomunikasi, termasuk konfigurasi instalasi dan kepuasan pelanggan.'
    ]
];
?>

<style>
    .gallery-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        justify-content: center;
        margin-bottom: 2.5rem;
    }
    .filter-btn {
        padding: 0.5rem 1.25rem;
        border: 2px solid #e5e7eb;
        background: #ffffff;
        color: #6b7280;
        border-radius: 999px;
        font-weight: 500;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .filter-btn:hover, .filter-btn.active {
        border-color: var(--msj-blue);
        background: var(--msj-blue);
        color: #ffffff;
    }
    .gallery-item {
        position: relative;
        overflow: hidden;
        border-radius: 1rem;
        aspect-ratio: 4/3;
        cursor: pointer;
        transition: transform 0.3s ease;
        background: #f5f5f5;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .gallery-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
        display: block;
    }
    .gallery-item:hover img {
        transform: scale(1.1);
    }
    .gallery-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
        padding: 1.5rem 1rem 1rem;
        color: #ffffff;
        transform: translateY(100%);
        transition: transform 0.3s ease;
    }
    .gallery-item:hover .gallery-overlay {
        transform: translateY(0);
    }
    .gallery-overlay h6 {
        font-size: 0.95rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }
    .gallery-overlay p {
        font-size: 0.8rem;
        opacity: 0.9;
        margin: 0;
    }
    .lightbox {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.95);
        overflow: auto;
    }
    .lightbox-content {
        position: relative;
        margin: 2% auto;
        width: 90%;
        max-width: 1200px;
    }
    .lightbox-image {
        width: 100%;
        height: auto;
        border-radius: 0.5rem;
    }
    .lightbox-close {
        position: absolute;
        top: 20px;
        right: 35px;
        color: #ffffff;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
        z-index: 10000;
    }
    .lightbox-close:hover {
        opacity: 0.7;
    }
    .lightbox-info {
        color: #ffffff;
        padding: 1.5rem;
        text-align: center;
    }
    .lightbox-info h4 {
        margin-bottom: 0.5rem;
        font-weight: 600;
    }
    .lightbox-info p {
        opacity: 0.9;
        margin: 0;
    }
    .gallery-placeholder {
        background: linear-gradient(135deg, #e3f2fd 0%, #f5f5f5 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6b7280;
        font-size: 0.9rem;
        text-align: center;
        padding: 2rem;
    }
    .gallery-placeholder i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
</style>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="pill-badge mb-2">Galeri</span>
            <h2 class="section-title mb-2">Kegiatan Pelatihan &amp; Dokumentasi</h2>
            <p class="section-subtitle">
                Dokumentasi lengkap aktivitas pelatihan bekerja di ketinggian, peralatan keselamatan, 
                fasilitas pelatihan, dan kegiatan lainnya.
            </p>
        </div>

        <!-- Filter Kategori -->
        <div class="gallery-filter">
            <button class="filter-btn active" data-filter="all">Semua</button>
            <button class="filter-btn" data-filter="training">Pelatihan Outdoor</button>
            <button class="filter-btn" data-filter="equipment">Peralatan</button>
            <button class="filter-btn" data-filter="facility">Fasilitas</button>
            <button class="filter-btn" data-filter="structure">Struktur</button>
        </div>

        <!-- Grid Galeri -->
        <div class="row g-4" id="gallery-grid">
            <?php 
            foreach ($galleryImages as $index => $item): 
                // Cek apakah file gambar ada
                $imagePath = $item['image'];
                $imageExists = file_exists($imagePath);
                
                // Jika file tidak ditemukan, coba cari alternatif
                if (!$imageExists) {
                    $pathInfo = pathinfo($imagePath);
                    $basePath = $pathInfo['dirname'] . '/' . $pathInfo['filename'];
                    
                    // Coba berbagai ekstensi
                    $extensions = ['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'];
                    foreach ($extensions as $ext) {
                        $testPath = $basePath . '.' . $ext;
                        if (file_exists($testPath)) {
                            $imagePath = $testPath;
                            $imageExists = true;
                            break;
                        }
                    }
                    
                    // Coba dengan nama file yang mungkin berbeda (untuk room-training-1)
                    if (!$imageExists && strpos($basePath, 'room-training-1') !== false) {
                        $altPaths = [
                            $pathInfo['dirname'] . '/room-training-1 (1).png',
                            $pathInfo['dirname'] . '/room-training-1.png'
                        ];
                        foreach ($altPaths as $altPath) {
                            if (file_exists($altPath)) {
                                $imagePath = $altPath;
                                $imageExists = true;
                                break;
                            }
                        }
                    }
                }
            ?>
            <div class="col-md-6 col-lg-4 gallery-col" data-category="<?php echo $item['category']; ?>">
                <div class="gallery-item" onclick="openLightbox(<?php echo $index; ?>)">
                    <?php if ($imageExists): ?>
                        <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" loading="lazy">
                    <?php else: ?>
                        <div class="gallery-placeholder">
                            <div>
                                <i class="bi bi-image"></i>
                                <div class="fw-semibold"><?php echo htmlspecialchars($item['title']); ?></div>
                                <div class="small mt-2">Gambar belum tersedia</div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="gallery-overlay">
                        <h6><?php echo htmlspecialchars($item['title']); ?></h6>
                        <p><?php echo htmlspecialchars($item['description']); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" class="lightbox">
    <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
    <div class="lightbox-content">
        <div id="lightbox-image-container" class="gallery-placeholder" style="min-height: 400px;">
            <div>
                <i class="bi bi-image"></i>
                <div class="text-white">Gambar akan ditampilkan di sini</div>
            </div>
        </div>
        <div class="lightbox-info">
            <h4 id="lightbox-title"></h4>
            <p id="lightbox-description"></p>
        </div>
    </div>
</div>

<script>
    // Filter Gallery
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            
            // Update active button
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Filter items
            document.querySelectorAll('.gallery-col').forEach(item => {
                if (filter === 'all' || item.getAttribute('data-category') === filter) {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    }, 10);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.8)';
                    setTimeout(() => {
                        item.style.display = 'none';
                    }, 300);
                }
            });
        });
    });

    // Lightbox Functions - Update gallery data with actual image paths
    const galleryData = <?php 
        $updatedGalleryData = [];
        foreach ($galleryImages as $item) {
            $imagePath = $item['image'];
            $imageExists = file_exists($imagePath);
            
            if (!$imageExists) {
                $pathInfo = pathinfo($imagePath);
                $basePath = $pathInfo['dirname'] . '/' . $pathInfo['filename'];
                $extensions = ['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'];
                foreach ($extensions as $ext) {
                    $testPath = $basePath . '.' . $ext;
                    if (file_exists($testPath)) {
                        $imagePath = $testPath;
                        break;
                    }
                }
                
                if (strpos($basePath, 'room-training-1') !== false) {
                    $altPaths = [
                        $pathInfo['dirname'] . '/room-training-1 (1).png',
                        $pathInfo['dirname'] . '/room-training-1.png'
                    ];
                    foreach ($altPaths as $altPath) {
                        if (file_exists($altPath)) {
                            $imagePath = $altPath;
                            break;
                        }
                    }
                }
            }
            
            $item['image'] = $imagePath;
            $updatedGalleryData[] = $item;
        }
        echo json_encode($updatedGalleryData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    ?>;
    
    function openLightbox(index) {
        const item = galleryData[index];
        const lightbox = document.getElementById('lightbox');
        const imageContainer = document.getElementById('lightbox-image-container');
        const titleEl = document.getElementById('lightbox-title');
        const descEl = document.getElementById('lightbox-description');
        
        // Set title and description first
        titleEl.textContent = item.title;
        descEl.textContent = item.description;
        
        // Check if image exists and load it
        const img = new Image();
        img.onload = function() {
            imageContainer.innerHTML = `<img src="${item.image}" alt="${item.title}" class="lightbox-image">`;
        };
        img.onerror = function() {
            imageContainer.innerHTML = `
                <div>
                    <i class="bi bi-image text-white"></i>
                    <div class="text-white mt-3">Gambar belum tersedia</div>
                    <div class="text-white-50 small mt-2">${item.title}</div>
                </div>
            `;
        };
        img.src = item.image;
        
        lightbox.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
    
    function closeLightbox() {
        document.getElementById('lightbox').style.display = 'none';
        document.body.style.overflow = 'auto';
    }
    
    // Close lightbox on outside click
    document.getElementById('lightbox').addEventListener('click', function(e) {
        if (e.target === this) {
            closeLightbox();
        }
    });
    
    // Close lightbox on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeLightbox();
        }
    });
</script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

<?php include __DIR__ . '/partials/footer.php'; ?>
