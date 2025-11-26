<?php
/**
 * Form Submission Handler
 * Menangani pendaftaran pelatihan dari form di contact.php
 */

session_start();
require_once __DIR__ . '/config/database.php';

// Set response header
header('Content-Type: text/html; charset=utf-8');

// Initialize variables
$errors = [];
$success = false;
$message = '';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate input
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $program_type = trim($_POST['program_type'] ?? '');
    $schedule_id = intval($_POST['schedule_id'] ?? 0);
    $preferred_date = !empty($_POST['preferred_date']) ? $_POST['preferred_date'] : null;
    $message_text = trim($_POST['message'] ?? '');

    // Validation
    if (empty($full_name)) {
        $errors[] = 'Nama lengkap harus diisi';
    } elseif (strlen($full_name) > 100) {
        $errors[] = 'Nama lengkap maksimal 100 karakter';
    }

    if (empty($email)) {
        $errors[] = 'Email harus diisi';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid';
    } elseif (strlen($email) > 100) {
        $errors[] = 'Email maksimal 100 karakter';
    }

    if (empty($phone)) {
        $errors[] = 'Nomor telepon harus diisi';
    } elseif (strlen($phone) > 20) {
        $errors[] = 'Nomor telepon maksimal 20 karakter';
    }

    if (empty($program_type)) {
        $errors[] = 'Program pelatihan harus dipilih';
    }

    if (empty($schedule_id) || $schedule_id <= 0) {
        $errors[] = 'Jadwal pelatihan harus dipilih';
    }

    // Validate preferred_date if provided
    if ($preferred_date) {
        $date = DateTime::createFromFormat('Y-m-d', $preferred_date);
        if (!$date || $date->format('Y-m-d') !== $preferred_date) {
            $errors[] = 'Format tanggal alternatif tidak valid';
        } elseif ($date < new DateTime('today')) {
            $errors[] = 'Tanggal alternatif tidak boleh di masa lalu';
        }
    }

    // If no errors, proceed to save
    if (empty($errors)) {
        $conn = getDBConnection();

        // Check if schedule exists and is available
        $scheduleCheck = $conn->prepare("SELECT s.*, 
            (SELECT COUNT(*) FROM training_registrations WHERE schedule_id = s.id AND status != 'cancelled') as registered_count
            FROM training_schedules s 
            WHERE s.id = ? AND s.status IN ('scheduled', 'ongoing')");
        $scheduleCheck->bind_param("i", $schedule_id);
        $scheduleCheck->execute();
        $scheduleResult = $scheduleCheck->get_result();
        
        if ($scheduleResult->num_rows === 0) {
            $errors[] = 'Jadwal yang dipilih tidak tersedia atau tidak valid';
        } else {
            $schedule = $scheduleResult->fetch_assoc();
            $available = $schedule['max_participants'] - $schedule['registered_count'];
            
            if ($available <= 0) {
                $errors[] = 'Maaf, jadwal yang dipilih sudah penuh';
            } else {
                // Verify program_type matches schedule
                if ($schedule['program_type'] !== $program_type) {
                    $errors[] = 'Program yang dipilih tidak sesuai dengan jadwal';
                }
            }
        }
        $scheduleCheck->close();

        // If still no errors, insert registration
        if (empty($errors)) {
            // Convert preferred_date to null if empty
            $preferred_date_db = $preferred_date ?: null;

            $stmt = $conn->prepare("INSERT INTO training_registrations 
                (schedule_id, full_name, email, phone, company, program_type, preferred_date, message, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
            
            $stmt->bind_param("isssssss", 
                $schedule_id,
                $full_name,
                $email,
                $phone,
                $company,
                $program_type,
                $preferred_date_db,
                $message_text
            );

            if ($stmt->execute()) {
                $success = true;
                $message = 'Pendaftaran berhasil dikirim! Tim kami akan menghubungi Anda segera.';
                
                // Store success message in session for display on contact page
                $_SESSION['registration_success'] = true;
                $_SESSION['registration_message'] = $message;
            } else {
                $errors[] = 'Terjadi kesalahan saat menyimpan pendaftaran. Silakan coba lagi.';
                error_log("Registration insert error: " . $stmt->error);
            }
            
            $stmt->close();
        }
        
        $conn->close();
    }

    // If there are errors, store them in session
    if (!empty($errors)) {
        $_SESSION['registration_errors'] = $errors;
        $_SESSION['registration_data'] = $_POST; // Store form data for repopulation
    }
}

// Redirect back to contact page
$redirect_url = 'contact.php' . (isset($_GET['form']) ? '#form-daftar' : '');
header('Location: ' . $redirect_url);
exit;
?>

