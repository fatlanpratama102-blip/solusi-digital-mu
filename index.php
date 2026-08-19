[18.30, 19/8/2026] -: <?php
// Mengatur bahasa ke Indonesia
header('Content-Type: text/html; charset=UTF-8');

// Ambil data dari form
$nama = $_POST['nama'] ?? '';
$wa = $_POST['wa'] ?? '';
$jenis = $_POST['jenis'] ?? '';
$cerita = $_POST['cerita'] ?? '';

// Validasi sederhana
if (empty($nama) || empty($wa) || empty($jenis) || empty($cerita)) {
    echo "<script>alert('Mohon lengkapi semua kolom!'); history.back();</script>";
    exit;
}

// Bersihkan data dari karakter berbahaya
$nama = htmlspecialchars($nama);
$wa = htmlspecialchars($wa);
$jenis = htmlspecialchars($jenis);
$cerita = htmlspecialchars($cerita);

// Simpan pesan ke file teks (bisa dibuka kapan saja)
$isiPesan = "=== PESAN BARU ===\n";
$isiPesan .= "Tanggal: " . date('d-m-Y H:i:s') . "\n";
$isiPesan .= "Nama: $nama\n";
$isiPesan .= "WhatsApp: $wa\n";
$isiPesan .= "Layanan: $jenis\n";
$isiPesan .= "Keterangan: $cerita\n";
$isiPesan .= "==================\n\n";

file_put_contents('pesan_masuk.txt', $isiPesan, FILE_APPEND);

// Tampilkan pesan sukses dan buka WhatsApp
echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Pesan Terkirim</title>";
echo "<style>body{font-family:Arial,sans-serif;display:flex;flex-direction:column;align-items:center;justify-content:center;height:100vh;background:#f0f9ff;color:#1e40af;text-align:center;padding:20px;}";
echo ".kotak{background:white;padding:40px;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.1);max-width:400px;}";
echo "a{display:inline-block;margin-top:20px;padding:12px 24px;background:#2563eb;color:white;border-radius:6px;text-decoration:none;font-weight:bold;}";
echo "a:hover{background:#1d4ed8;}</style></head><body>";
echo "<div class='kotak'>";
echo "<h2>✅ Pesan Berhasil Terkirim!</h2>";
echo "<p>Terima kasih <strong>$nama</strong>! Pesan kamu sudah tersimpan di sistem kami.</p>";
echo "<p>Silakan klik tombol di bawah untuk melanjutkan ke WhatsApp:</p>";

// Susun pesan untuk WhatsApp
$pesanWA = "Halo! Saya ingin memesan layananmu.%0A%0ANama: $nama%0AWhatsApp: $wa%0ALayanan: $jenis%0AKeterangan: $cerita";
$nomorWA = '6281234567890'; // Ganti dengan nomor WA kamu

echo "<a href='https://wa.me/$nomorWA?text=$pesanWA' target='_blank'>Buka WhatsApp</a>";
echo "<br><br><a href='index.html' style='background:#64748b;'>Kembali ke Beranda</a>";
echo "</div></body></html>";
exit;
?>
[18.38, 19/8/2026] -: <?php
// 1. CEK: Apakah form sudah dikirim?
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Kalau tombol diklik → jalankan semua kode di bawah ini

    // 2. AMBIL data dari form pakai nama "name" di atas
    $nama   = $_POST['nama'];    // ambil isi kolom nama
    $wa     = $_POST['wa'];      // ambil isi kolom wa
    $jenis  = $_POST['jenis'];   // ambil pilihan layanan
    $cerita = $_POST['cerita'];  // ambil isi cerita

    // 3. CEK: Apakah ada yang kosong?
    if (empty($nama) || empty($wa) || empty($jenis) || empty($cerita)) {
        echo "<script>alert('Lengkapi semua kolom!'); history.back();</script>";
        exit; // BERHENTI di sini kalau ada yang kosong
    }

    // 4. BERSIHKAN data dari kode berbahaya (keamanan)
    $nama   = htmlspecialchars($nama);
    $wa     = htmlspecialchars($wa);
    $jenis  = htmlspecialchars($jenis);
    $cerita = htmlspecialchars($cerita);

    // 5. SUSUN pesan untuk DISIMPAN
    $isiPesan = "=== PESAN BARU ===\n";
    $isiPesan .= "Tanggal: " . date('d-m-Y H:i:s') . "\n";
    $isiPesan .= "Nama: $nama\n";
    $isiPesan .= "WhatsApp: $wa\n";
    $isiPesan .= "Layanan: $jenis\n";
    $isiPesan .= "Keterangan: $cerita\n";
    $isiPesan .= "==================\n\n";

    // 6. SIMPAN pesan ke file bernama "pesan_masuk.txt"
    file_put_contents('pesan_masuk.txt', $isiPesan, FILE_APPEND);
    // FILE_APPEND = tambahkan di bawah, JANGAN hapus pesan lama

    // 7. SUSUN pesan untuk KIRIM ke WhatsApp
    $pesanWA = "Halo! Saya ingin memesan layananmu.%0A%0ANama: $nama%0AWhatsApp: $wa%0ALayanan: $jenis%0AKeterangan: $cerita";
    // %0A = ganti baris di WhatsApp

    // 8. NOMOR WA TUJUAN → GANTI INI DENGAN NOMOR KAMU!
    $nomorWA = '082170688691';

    // 9. TAMPILKAN pesan sukses + tombol WhatsApp
    echo "<div class='kotak' style='background:#dcfce7; padding:30px; border-radius:8px; margin-bottom:20px;'>
        <h3 style='color:#166534; margin-top:0;'>✅ Pesan Berhasil Terkirim!</h3>
        <p>Terima kasih <strong>$nama</strong>! Pesan sudah tersimpan.</p>
        <a href='https://wa.me/$nomorWA?text=$pesanWA' target='_blank' style='display:inline-block; background:#25d366; color:white; padding:10px 20px; border-radius:6px; text-decoration:none; font-weight:bold;'>💬 Buka WhatsApp</a>
        </div>";
}
?>