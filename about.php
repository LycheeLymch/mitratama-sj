<?php
$currentPage = 'about';
$pageTitle   = 'Tentang Kami - Mitratama Servisindo Jaya';
include __DIR__ . '/partials/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-5">
                <span class="pill-badge mb-2">Tentang Kami</span>
                <h2 class="section-title mb-3">Profil Mitratama Servisindo Jaya</h2>
                <p class="section-subtitle">
                    Mitratama Servisindo Jaya berdiri pada bulan September tahun 2018. Dibangun dengan manajemen
                    yang terkelola dengan baik, dari segi kualitas kelembagaan dan sumber daya manusia.
                </p>
            </div>
            <div class="col-lg-7">
                <div class="feature-card">
                    <p class="small text-muted mb-3">
                        Kami mengutamakan kepuasan pelanggan dan selalu berusaha memberikan pelayanan terbaik bagi pelanggan
                        dalam meningkatkan pertumbuhan bisnis perusahaan. MSJ berkomitmen pada kepuasan pelanggan, sehingga
                        kami menjamin kelulusan sertifikasi dengan metode yang kami terapkan pada perusahaan Anda.
                    </p>
                    <h6 class="fw-semibold mb-2">Nilai-Nilai Perusahaan</h6>
                    <ul class="small text-muted mb-0 ps-3">
                        <li>Profesionalisme dalam setiap pelaksanaan pelatihan dan konsultasi.</li>
                        <li>Integritas dan kepatuhan pada standar keselamatan kerja.</li>
                        <li>Kolaborasi dengan mitra dan klien untuk solusi terbaik.</li>
                        <li>Inovasi berkelanjutan dalam metode pelatihan dan layanan.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <span class="pill-badge mb-2">Struktur Organisasi</span>
            <h2 class="section-title mb-2">Organization Chart</h2>
            <p class="text-muted">Tim profesional yang berdedikasi untuk memberikan pelayanan terbaik</p>
        </div>

        <?php
        // Helper function to get organization photo
        function getOrgPhoto($slug, $name) {
            $extensions = ['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'];
            foreach ($extensions as $ext) {
                $path = "assets/images/organization/{$slug}.{$ext}";
                if (file_exists($path)) {
                    return $path;
                }
            }
            return null;
        }

        // Helper function to get initials
        function getInitials($name) {
            $words = explode(' ', $name);
            $initials = '';
            foreach ($words as $word) {
                if (!empty($word)) {
                    $initials .= strtoupper(substr($word, 0, 1));
                }
            }
            return substr($initials, 0, 3);
        }

        // Organization structure
        $organization = [
            'ceo' => [
                'name' => 'FX Wibowo',
                'position' => 'Chief Executive Officer',
                'slug' => 'fx-wibowo',
                'level' => 1
            ],
            'manager' => [
                'name' => 'M. Ryandi Abigianza',
                'position' => 'Operational Manager & EHS Compliance Officer',
                'slug' => 'm-ryandi-abigianza',
                'level' => 2
            ],
            'instructor' => [
                'name' => 'Irwan Kurniawan',
                'position' => 'Instructor Specialist',
                'slug' => 'irwan-kurniawan',
                'level' => 2
            ],
            'document' => [
                'name' => 'Denisa Ratna Safira',
                'position' => 'Document Systems & Control',
                'slug' => 'denisa-ratna-safira',
                'level' => 3
            ],
            'finance' => [
                'name' => 'Sarah Novianti',
                'position' => 'Finance Staff',
                'slug' => 'sarah-novianti',
                'level' => 3
            ],
            'accounting' => [
                'name' => 'Desy Eka',
                'position' => 'Accounting Staff',
                'slug' => 'desy-eka',
                'level' => 3
            ]
        ];
        ?>

        <style>
            .org-chart {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 2rem;
            }

            .org-level {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 2rem;
                width: 100%;
            }

            .org-level-1 {
                margin-bottom: 2rem;
            }

            .org-level-2 {
                margin-bottom: 1.5rem;
            }

            .org-card {
                background: white;
                border-radius: 16px;
                padding: 1.5rem;
                text-align: center;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
                transition: all 0.3s ease;
                min-width: 200px;
                max-width: 250px;
                flex: 1 1 auto;
            }

            .org-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 15px rgba(0, 0, 0, 0.12);
            }

            .org-card.ceo {
                min-width: 250px;
                max-width: 280px;
            }

            .org-photo {
                width: 120px;
                height: 120px;
                border-radius: 50%;
                object-fit: cover;
                margin: 0 auto 1rem;
                border: 4px solid #e9ecef;
                display: block;
            }

            .org-photo-placeholder {
                width: 120px;
                height: 120px;
                border-radius: 50%;
                margin: 0 auto 1rem;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 2rem;
                font-weight: 600;
                border: 4px solid #e9ecef;
            }

            .org-name {
                font-size: 1.1rem;
                font-weight: 600;
                color: #212529;
                margin-bottom: 0.5rem;
            }

            .org-position {
                font-size: 0.875rem;
                color: #6c757d;
                line-height: 1.4;
            }

            .org-connector {
                width: 2px;
                height: 2rem;
                background: #dee2e6;
                margin: 0 auto;
            }

            @media (max-width: 768px) {
                .org-level {
                    gap: 1.5rem;
                }

                .org-card {
                    min-width: 180px;
                    max-width: 220px;
                    padding: 1.25rem;
                }

                .org-photo,
                .org-photo-placeholder {
                    width: 100px;
                    height: 100px;
                }

                .org-name {
                    font-size: 1rem;
                }

                .org-position {
                    font-size: 0.8rem;
                }
            }
        </style>

        <div class="org-chart">
            <!-- Level 1: CEO -->
            <div class="org-level org-level-1">
                <?php
                $ceo = $organization['ceo'];
                $photo = getOrgPhoto($ceo['slug'], $ceo['name']);
                ?>
                <div class="org-card ceo">
                    <?php if ($photo): ?>
                        <img src="<?php echo $photo; ?>" alt="<?php echo $ceo['name']; ?>" class="org-photo">
                    <?php else: ?>
                        <div class="org-photo-placeholder">
                            <?php echo getInitials($ceo['name']); ?>
                        </div>
                    <?php endif; ?>
                    <div class="org-name"><?php echo $ceo['name']; ?></div>
                    <div class="org-position"><?php echo $ceo['position']; ?></div>
                </div>
            </div>

            <!-- Connector -->
            <div class="org-connector"></div>

            <!-- Level 2: Manager & Instructor -->
            <div class="org-level org-level-2">
                <?php
                $level2 = [$organization['manager'], $organization['instructor']];
                foreach ($level2 as $person):
                    $photo = getOrgPhoto($person['slug'], $person['name']);
                ?>
                    <div class="org-card">
                        <?php if ($photo): ?>
                            <img src="<?php echo $photo; ?>" alt="<?php echo $person['name']; ?>" class="org-photo">
                        <?php else: ?>
                            <div class="org-photo-placeholder">
                                <?php echo getInitials($person['name']); ?>
                            </div>
                        <?php endif; ?>
                        <div class="org-name"><?php echo $person['name']; ?></div>
                        <div class="org-position"><?php echo $person['position']; ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Connector -->
            <div class="org-connector"></div>

            <!-- Level 3: Staff -->
            <div class="org-level org-level-3">
                <?php
                $level3 = [$organization['document'], $organization['finance'], $organization['accounting']];
                foreach ($level3 as $person):
                    $photo = getOrgPhoto($person['slug'], $person['name']);
                ?>
                    <div class="org-card">
                        <?php if ($photo): ?>
                            <img src="<?php echo $photo; ?>" alt="<?php echo $person['name']; ?>" class="org-photo">
                        <?php else: ?>
                            <div class="org-photo-placeholder">
                                <?php echo getInitials($person['name']); ?>
                            </div>
                        <?php endif; ?>
                        <div class="org-name"><?php echo $person['name']; ?></div>
                        <div class="org-position"><?php echo $person['position']; ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>


