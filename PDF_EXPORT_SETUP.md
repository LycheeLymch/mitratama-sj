# Setup Export PDF untuk Jadwal Pelatihan

## Instalasi Library PDF

Untuk fitur export PDF berfungsi dengan baik, Anda perlu menginstall library PDF. Kami menggunakan **mPDF** yang mudah diinstall.

### Cara Install (Pilih salah satu):

#### Opsi 1: Menggunakan Installer Otomatis (Paling Mudah)
1. Buka browser dan akses: `http://localhost:8080/mitratama/install_pdf_library.php`
2. Klik tombol "Install Library PDF"
3. Tunggu proses instalasi selesai
4. Selesai! Fitur export PDF sudah siap digunakan

#### Opsi 2: Install Manual dengan Composer
1. Pastikan Composer sudah terinstall di sistem Anda
2. Buka terminal/command prompt di folder website (`C:\laragon\www\mitratama`)
3. Jalankan perintah:
   ```bash
   composer require mpdf/mpdf
   ```
4. Tunggu proses download selesai
5. Selesai!

#### Opsi 3: Download Manual (Jika tidak ada Composer)
1. Download mPDF dari: https://github.com/mpdf/mpdf/releases
2. Download versi terbaru (misalnya: `mpdf-8.x.x.zip`)
3. Extract file zip
4. Copy folder hasil extract ke: `vendor/mpdf/mpdf` di root website
5. Pastikan struktur folder: `vendor/mpdf/mpdf/src/Mpdf.php` ada

## Verifikasi Instalasi

Setelah install, coba akses:
- `http://localhost:8080/mitratama/export_schedules_pdf.php`

Jika berhasil, file PDF akan langsung terdownload. Jika masih error, pastikan library sudah terinstall dengan benar.

## Troubleshooting

**Error: Class 'Mpdf\Mpdf' not found**
- Pastikan library sudah terinstall di folder `vendor/mpdf/mpdf`
- Pastikan file `vendor/autoload.php` ada

**Error: Composer not found**
- Install Composer dari: https://getcomposer.org/download/
- Atau gunakan Opsi 3 (Download Manual)

## Fitur Export PDF

Setelah library terinstall, Anda bisa:
- Export semua jadwal ke PDF
- Export jadwal per program ke PDF
- File PDF akan langsung terdownload dengan format yang rapi
- Tabel dengan alignment center untuk semua kolom

