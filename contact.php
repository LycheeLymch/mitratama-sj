<?php
session_start();
$currentPage = 'contact';
$pageTitle   = 'Kontak - Mitratama Servisindo Jaya';
include __DIR__ . '/partials/header.php';

// Get messages from session
$success_message = '';
$error_messages = [];
$form_data = [];

if (isset($_SESSION['registration_success']) && $_SESSION['registration_success']) {
    $success_message = $_SESSION['registration_message'] ?? 'Pendaftaran berhasil dikirim!';
    unset($_SESSION['registration_success']);
    unset($_SESSION['registration_message']);
}

if (isset($_SESSION['registration_errors'])) {
    $error_messages = $_SESSION['registration_errors'];
    unset($_SESSION['registration_errors']);
}

if (isset($_SESSION['registration_data'])) {
    $form_data = $_SESSION['registration_data'];
    unset($_SESSION['registration_data']);
}

// Get parameters from URL for auto-selection
if (isset($_GET['program']) && !isset($form_data['program_type'])) {
    $form_data['program_type'] = urldecode($_GET['program']);
}
if (isset($_GET['schedule_id']) && !isset($form_data['schedule_id'])) {
    $form_data['schedule_id'] = intval($_GET['schedule_id']);
}
?>

<section class="py-5">
    <div class="container">
        <?php if ($success_message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <?php echo htmlspecialchars($success_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_messages)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    <?php foreach ($error_messages as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row gy-4">
            <div class="col-lg-5">
                <span class="pill-badge mb-2">Kontak</span>
                <h2 class="section-title mb-3">Hubungi Mitratama Servisindo Jaya</h2>
                <p class="section-subtitle">
                    Diskusikan kebutuhan pelatihan TKPK atau konsultasi K3 Anda bersama tim kami.
                </p>
                <ul class="list-unstyled small text-muted mb-4">
                    <li><strong>Telepon:</strong> (021) 83796668</li>
                    <li><strong>Email:</strong> info@mitratama-sj.co.id</li>
                    <li><strong>Website:</strong> www.mitratama-sj.com</li>
                    <li class="mb-3"><strong>Alamat:</strong> Crown Palace Blok B-17, Jl. Prof. Dr. Supomo No. 231, Tebet, Jakarta Selatan, 12870</li>
                </ul>
                
                <!-- Google Maps Embed -->
                <div class="map-container mb-3" style="border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); height: 300px;">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.1234567890123!2d106.8561234!3d-6.2345678!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMTQnMDQuNSJTIDEwNsKwNTEnMjIuMCJF!5e0!3m2!1sid!2sid!4v1234567890123!5m2!1sid!2sid" 
                        width="100%" 
                        height="100%" 
                        style="border:0; display: block;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Lokasi Mitratama Servisindo Jaya">
                    </iframe>
                </div>
                
                <div class="text-center">
                    <a href="https://www.google.com/maps/search/?api=1&query=Crown+Palace+Blok+B-17,+Jl.+Prof.+Dr.+Supomo+No.+231,+Tebet,+Jakarta+Selatan,+12870" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="btn btn-sm btn-outline-primary btn-pill">
                        <i class="bi bi-geo-alt me-2"></i>Buka di Google Maps
                    </a>
                </div>
            </div>
            <div class="col-lg-7" id="form-daftar">
                <div class="feature-card">
                    <h5 class="fw-semibold mb-3">Formulir Pendaftaran Pelatihan</h5>
                    <?php
                    // Connect to database to get schedules
                    require_once __DIR__ . '/config/database.php';
                    $conn = getDBConnection();
                    
                    // Get available schedules
                    $schedulesQuery = "SELECT s.*, 
                        (SELECT COUNT(*) FROM training_registrations WHERE schedule_id = s.id AND status != 'cancelled') as registered_count
                        FROM training_schedules s 
                        WHERE s.status IN ('scheduled', 'ongoing') 
                        AND s.start_date >= CURDATE()
                        ORDER BY s.start_date ASC, s.program_type ASC";
                    $schedulesResult = $conn->query($schedulesQuery);
                    $availableSchedules = [];
                    if ($schedulesResult && $schedulesResult->num_rows > 0) {
                        while ($row = $schedulesResult->fetch_assoc()) {
                            $availableSchedules[] = $row;
                        }
                    }
                    $conn->close();
                    ?>
                    <form method="post" action="submit.php" id="registrationForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control" required 
                                    value="<?php echo isset($form_data['full_name']) ? htmlspecialchars($form_data['full_name']) : ''; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Perusahaan</label>
                                <input type="text" name="company" class="form-control"
                                    value="<?php echo isset($form_data['company']) ? htmlspecialchars($form_data['company']) : ''; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" required
                                    value="<?php echo isset($form_data['email']) ? htmlspecialchars($form_data['email']) : ''; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">No. Telepon <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control" required placeholder="08xxxxxxxxxx"
                                    value="<?php echo isset($form_data['phone']) ? htmlspecialchars($form_data['phone']) : ''; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Program Pelatihan <span class="text-danger">*</span></label>
                                <select name="program_type" id="program_type" class="form-select" required>
                                    <option value="">Pilih Program</option>
                                    <?php 
                                    $selectedProgram = isset($form_data['program_type']) ? $form_data['program_type'] : '';
                                    ?>
                                    <option value="TKPK TK 1" <?php echo ($selectedProgram === 'TKPK TK 1') ? 'selected' : ''; ?>>TKPK TK 1</option>
                                    <option value="TKBT TK 2" <?php echo ($selectedProgram === 'TKBT TK 2') ? 'selected' : ''; ?>>TKBT TK 2</option>
                                    <option value="Pelatihan WAH" <?php echo ($selectedProgram === 'Pelatihan WAH') ? 'selected' : ''; ?>>Pelatihan WAH</option>
                                    <option value="Konsultasi ISO" <?php echo ($selectedProgram === 'Konsultasi ISO') ? 'selected' : ''; ?>>Pelatihan & Konsultasi ISO</option>
                                    <option value="Perencanaan Bisnis Jaringan" <?php echo ($selectedProgram === 'Perencanaan Bisnis Jaringan') ? 'selected' : ''; ?>>Perencanaan Bisnis Jaringan</option>
                                    <option value="Tes Alat" <?php echo ($selectedProgram === 'Tes Alat') ? 'selected' : ''; ?>>Tes Alat</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Jadwal Pelatihan <span class="text-danger">*</span></label>
                                <select name="schedule_id" id="schedule_id" class="form-select" required>
                                    <option value="">Pilih Program Terlebih Dahulu</option>
                                </select>
                                <small class="text-muted">Pilih program untuk melihat jadwal yang tersedia</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Tanggal Alternatif (Opsional)</label>
                                <input type="date" name="preferred_date" class="form-control" min="<?php echo date('Y-m-d'); ?>"
                                    value="<?php echo isset($form_data['preferred_date']) ? htmlspecialchars($form_data['preferred_date']) : ''; ?>">
                                <small class="text-muted">Jika jadwal yang diinginkan tidak tersedia</small>
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Catatan Tambahan</label>
                                <textarea name="message" rows="3" class="form-control" placeholder="Isi catatan tambahan jika ada..."><?php echo isset($form_data['message']) ? htmlspecialchars($form_data['message']) : ''; ?></textarea>
                            </div>
                            <div class="col-12 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary btn-pill">
                                    <i class="bi bi-send me-2"></i>Kirim Pendaftaran
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <script>
            // JavaScript to populate schedule dropdown based on selected program
            const programSelect = document.getElementById('program_type');
            const scheduleSelect = document.getElementById('schedule_id');
            const availableSchedules = <?php echo json_encode($availableSchedules); ?>;

            // Function to populate schedules
            function populateSchedules() {
                const selectedProgram = programSelect.value;
                scheduleSelect.innerHTML = '<option value="">Pilih Jadwal</option>';
                
                if (!selectedProgram) {
                    scheduleSelect.innerHTML = '<option value="">Pilih Program Terlebih Dahulu</option>';
                    return;
                }
                
                // Get schedule_id from URL if available
                const urlParams = new URLSearchParams(window.location.search);
                const urlScheduleId = urlParams.get('schedule_id');

                // Filter schedules by selected program
                const filteredSchedules = availableSchedules.filter(schedule => {
                    return schedule.program_type === selectedProgram;
                });

                if (filteredSchedules.length === 0) {
                    scheduleSelect.innerHTML = '<option value="">Tidak ada jadwal tersedia untuk program ini</option>';
                    return;
                }

                // Populate schedule options
                filteredSchedules.forEach(schedule => {
                    const startDate = new Date(schedule.start_date);
                    const endDate = new Date(schedule.end_date);
                    const formattedStart = startDate.toLocaleDateString('id-ID', { 
                        day: 'numeric', 
                        month: 'long', 
                        year: 'numeric' 
                    });
                    const formattedEnd = endDate.toLocaleDateString('id-ID', { 
                        day: 'numeric', 
                        month: 'long', 
                        year: 'numeric' 
                    });
                    
                    const dateRange = startDate.getTime() === endDate.getTime() 
                        ? formattedStart 
                        : `${formattedStart} - ${formattedEnd}`;
                    
                    const location = schedule.location ? ` (${schedule.location})` : '';
                    const available = schedule.max_participants - schedule.registered_count;
                    const availability = available > 0 ? ` - Tersedia: ${available} kursi` : ' - PENUH';
                    
                    const option = document.createElement('option');
                    option.value = schedule.id;
                    option.textContent = `${dateRange}${location}${availability}`;
                    if (available <= 0) {
                        option.disabled = true;
                        option.style.color = '#dc3545';
                    }
                    scheduleSelect.appendChild(option);
                });
                
                // Auto-select schedule from URL or form data
                let scheduleToSelect = null;
                if (urlScheduleId) {
                    scheduleToSelect = urlScheduleId;
                } else if (selectedProgram === '<?php echo isset($form_data['program_type']) ? htmlspecialchars($form_data['program_type']) : ''; ?>') {
                    scheduleToSelect = '<?php echo isset($form_data['schedule_id']) ? intval($form_data['schedule_id']) : ''; ?>';
                }
                
                if (scheduleToSelect) {
                    const optionToSelect = scheduleSelect.querySelector(`option[value="${scheduleToSelect}"]`);
                    if (optionToSelect && !optionToSelect.disabled) {
                        scheduleSelect.value = scheduleToSelect;
                    }
                }
            }

            programSelect.addEventListener('change', populateSchedules);
            
            // Populate schedules on page load if program is already selected
            <?php if (isset($form_data['program_type'])): ?>
            if (programSelect.value) {
                // Small delay to ensure DOM is ready
                setTimeout(populateSchedules, 100);
            }
            <?php endif; ?>
            
            // Also check URL parameters on page load
            const urlParams = new URLSearchParams(window.location.search);
            const urlProgram = urlParams.get('program');
            const urlScheduleId = urlParams.get('schedule_id');
            
            if (urlProgram && programSelect.value === urlProgram) {
                setTimeout(populateSchedules, 100);
            }
            
            // Scroll to form if URL has parameters
            if (urlProgram || urlScheduleId) {
                setTimeout(() => {
                    const formElement = document.getElementById('form-daftar');
                    if (formElement) {
                        formElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }, 300);
            }
            </script>
        </div>
    </div>
</section>

<style>
    .map-container {
        position: relative;
        width: 100%;
        height: 300px;
        background: #f5f5f5;
    }
    
    .map-container iframe {
        width: 100%;
        height: 100%;
        min-height: 300px;
    }
    
    @media (max-width: 768px) {
        .map-container {
            height: 250px;
        }
        
        .map-container iframe {
            min-height: 250px;
        }
    }
</style>

<?php include __DIR__ . '/partials/footer.php'; ?>



