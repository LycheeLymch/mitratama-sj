<?php
/**
 * Export Jadwal Pelatihan ke PDF
 * Mitratama Servisindo Jaya
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/config.php';

// Function to format date range
function formatDateRange($startDate, $endDate) {
    $start = new DateTime($startDate);
    $end = new DateTime($endDate);
    
    if ($start->format('Y-m-d') === $end->format('Y-m-d')) {
        return $start->format('d M Y');
    } elseif ($start->format('Y-m') === $end->format('Y-m')) {
        return $start->format('d') . '–' . $end->format('d M Y');
    } else {
        return $start->format('d M') . ' – ' . $end->format('d M Y');
    }
}

// Get schedules from database
$conn = getDBConnection();
$programFilter = $_GET['program'] ?? '';

if ($programFilter) {
    $query = "SELECT s.*, 
        (SELECT COUNT(*) FROM training_registrations WHERE schedule_id = s.id AND status != 'cancelled') as registered_count
        FROM training_schedules s 
        WHERE s.program_type = ? AND s.status != 'cancelled'
        ORDER BY s.start_date ASC";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $programFilter);
    $stmt->execute();
    $result = $stmt->get_result();
    $schedules = [];
    while ($row = $result->fetch_assoc()) {
        $schedules[] = $row;
    }
    $stmt->close();
    $title = "Jadwal Pelatihan - " . $programFilter;
    $filename = "Jadwal_" . str_replace(' ', '_', $programFilter) . "_" . date('Y-m-d') . ".pdf";
} else {
    $query = "SELECT s.*, 
        (SELECT COUNT(*) FROM training_registrations WHERE schedule_id = s.id AND status != 'cancelled') as registered_count
        FROM training_schedules s 
        WHERE s.status != 'cancelled'
        ORDER BY s.program_type ASC, s.start_date ASC";
    $result = $conn->query($query);
    $schedules = [];
    while ($row = $result->fetch_assoc()) {
        $schedules[] = $row;
    }
    $title = "Jadwal Pelatihan - Semua Program";
    $filename = "Jadwal_Pelatihan_Semua_" . date('Y-m-d') . ".pdf";
}

$conn->close();

// Status labels
$statusLabels = [
    'scheduled' => 'Terjadwal',
    'ongoing' => 'Berlangsung',
    'completed' => 'Selesai',
    'cancelled' => 'Dibatalkan'
];

// Try to use available PDF libraries
$pdfGenerated = false;

// Try TCPDF first
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
    if (class_exists('TCPDF')) {
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        $pdf->SetCreator('Mitratama Servisindo Jaya');
        $pdf->SetAuthor('MSJ Admin');
        $pdf->SetTitle($title);
        $pdf->SetSubject('Jadwal Pelatihan');
        
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(15, 15, 15);
        $pdf->SetAutoPageBreak(TRUE, 15);
        $pdf->AddPage();
        
        // Header
        $pdf->SetFont('helvetica', 'B', 16);
        $pdf->Cell(0, 10, 'MITRATAMA SERVISINDO JAYA', 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 12);
        $pdf->Cell(0, 5, 'Pelatihan TKPK & Konsultasi K3', 0, 1, 'C');
        $pdf->Ln(5);
        
        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->Cell(0, 8, $title, 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 10);
        $pdf->Cell(0, 5, 'Dicetak pada: ' . date('d F Y H:i'), 0, 1, 'C');
        $pdf->Ln(5);
        
        if (!empty($schedules)) {
            // Table header
            $pdf->SetFont('helvetica', 'B', 10);
            $pdf->SetFillColor(39, 111, 209);
            $pdf->SetTextColor(255, 255, 255);
            $pdf->SetDrawColor(200, 200, 200);
            $pdf->SetLineWidth(0.3);
            
            $w = array(15, 60, 50, 40, 25);
            $header = array('No', 'Tanggal', 'Lokasi', 'Status', 'Peserta');
            
            for($i = 0; $i < count($header); $i++) {
                $pdf->Cell($w[$i], 8, $header[$i], 1, 0, 'C', true);
            }
            $pdf->Ln();
            
            // Table data
            $pdf->SetFont('helvetica', '', 9);
            $pdf->SetTextColor(0, 0, 0);
            $pdf->SetFillColor(245, 245, 245);
            
            $no = 1;
            $fill = false;
            foreach ($schedules as $schedule) {
                $dateRange = formatDateRange($schedule['start_date'], $schedule['end_date']);
                $location = $schedule['location'] ?: '-';
                $status = $statusLabels[$schedule['status']] ?? $schedule['status'];
                $participants = ($schedule['registered_count'] ?? 0) . '/' . $schedule['max_participants'];
                
                $pdf->Cell($w[0], 7, $no++, 1, 0, 'C', $fill);
                $pdf->Cell($w[1], 7, $dateRange, 1, 0, 'C', $fill);
                $pdf->Cell($w[2], 7, $location, 1, 0, 'C', $fill);
                $pdf->Cell($w[3], 7, $status, 1, 0, 'C', $fill);
                $pdf->Cell($w[4], 7, $participants, 1, 0, 'C', $fill);
                $pdf->Ln();
                
                $fill = !$fill;
            }
        } else {
            $pdf->SetFont('helvetica', '', 12);
            $pdf->Cell(0, 10, 'Tidak ada jadwal tersedia', 0, 1, 'C');
        }
        
        $pdf->Output($filename, 'D');
        $pdfGenerated = true;
    }
}

// Try mPDF
if (!$pdfGenerated && class_exists('Mpdf\Mpdf')) {
    try {
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 15,
            'margin_bottom' => 15,
        ]);
        
        $html = '<style>
            body { font-family: Arial, sans-serif; }
            h1 { text-align: center; font-size: 16pt; font-weight: bold; margin: 10px 0; }
            h2 { text-align: center; font-size: 12pt; margin: 5px 0; }
            h3 { text-align: center; font-size: 14pt; font-weight: bold; margin: 10px 0; }
            p { text-align: center; font-size: 10pt; margin: 5px 0; }
            table { width: 100%; border-collapse: collapse; margin-top: 15px; }
            th { background-color: #276fd1; color: white; padding: 8px; text-align: center; border: 1px solid #ddd; font-weight: bold; }
            td { padding: 7px; text-align: center; border: 1px solid #ddd; }
            tr:nth-child(even) { background-color: #f5f5f5; }
        </style>';
        
        $html .= '<h1>MITRATAMA SERVISINDO JAYA</h1>';
        $html .= '<h2>Pelatihan TKPK & Konsultasi K3</h2>';
        $html .= '<h3>' . htmlspecialchars($title) . '</h3>';
        $html .= '<p>Dicetak pada: ' . date('d F Y H:i') . '</p>';
        
        if (!empty($schedules)) {
            $html .= '<table>';
            $html .= '<thead><tr><th>No</th><th>Tanggal</th><th>Lokasi</th><th>Status</th><th>Peserta</th></tr></thead>';
            $html .= '<tbody>';
            $no = 1;
            foreach ($schedules as $schedule) {
                $dateRange = formatDateRange($schedule['start_date'], $schedule['end_date']);
                $location = htmlspecialchars($schedule['location'] ?: '-');
                $status = $statusLabels[$schedule['status']] ?? $schedule['status'];
                $participants = ($schedule['registered_count'] ?? 0) . '/' . $schedule['max_participants'];
                
                $html .= '<tr>';
                $html .= '<td>' . $no++ . '</td>';
                $html .= '<td>' . $dateRange . '</td>';
                $html .= '<td>' . $location . '</td>';
                $html .= '<td>' . $status . '</td>';
                $html .= '<td>' . $participants . '</td>';
                $html .= '</tr>';
            }
            $html .= '</tbody></table>';
        } else {
            $html .= '<p style="text-align: center; margin-top: 20px;">Tidak ada jadwal tersedia</p>';
        }
        
        $mpdf->WriteHTML($html);
        $mpdf->Output($filename, 'D');
        $pdfGenerated = true;
    } catch (Exception $e) {
        // Continue to fallback
    }
}

// Fallback: Show error message and installation instructions
if (!$pdfGenerated) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>PDF Library Required</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                max-width: 800px;
                margin: 50px auto;
                padding: 20px;
                background: #f5f5f5;
            }
            .container {
                background: white;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            h1 {
                color: #276fd1;
                margin-bottom: 20px;
            }
            .alert {
                background: #fff3cd;
                border: 1px solid #ffc107;
                padding: 15px;
                border-radius: 5px;
                margin: 20px 0;
            }
            .btn {
                display: inline-block;
                padding: 10px 20px;
                background: #276fd1;
                color: white;
                text-decoration: none;
                border-radius: 5px;
                margin: 10px 5px 10px 0;
            }
            .btn:hover {
                background: #1e5aa8;
            }
            code {
                background: #f4f4f4;
                padding: 2px 6px;
                border-radius: 3px;
                font-family: monospace;
            }
            pre {
                background: #f4f4f4;
                padding: 15px;
                border-radius: 5px;
                overflow-x: auto;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>⚠️ Library PDF Diperlukan</h1>
            <div class="alert">
                <strong>Perhatian:</strong> Untuk mengunduh file PDF, Anda perlu menginstall library PDF terlebih dahulu.
            </div>
            
            <h2>Cara Install Library PDF:</h2>
            
            <h3>Opsi 1: Menggunakan Installer Otomatis</h3>
            <p>Klik tombol di bawah untuk menginstall library secara otomatis:</p>
            <a href="install_pdf_library.php" class="btn">Install Library PDF</a>
            
            <h3>Opsi 2: Install Manual dengan Composer</h3>
            <p>Jika Anda sudah memiliki Composer, jalankan perintah berikut di terminal:</p>
            <pre>composer require mpdf/mpdf</pre>
            
            <h3>Opsi 3: Download Manual</h3>
            <p>Download mPDF dari: <a href="https://github.com/mpdf/mpdf/releases" target="_blank">https://github.com/mpdf/mpdf/releases</a></p>
            <p>Extract ke folder <code>vendor/mpdf/mpdf</code> di root website Anda.</p>
            
            <hr>
            <p><strong>Catatan:</strong> Setelah library terinstall, fitur export PDF akan bekerja secara otomatis.</p>
            <p><a href="programs.php">← Kembali ke Halaman Program</a></p>
        </div>
    </body>
    </html>
    <?php
    exit;
}
?>
