<?php
/**
 * API: save_pesan.php
 * Endpoint untuk menyimpan pesan dari form kontak ke MySQL
 * Dibuat oleh: Kelompok 2
 *
 * Method : POST
 * URL    : api/save_pesan.php
 * Body   : nama, email, telepon, layanan, pesan
 */

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config.php';

// Hanya terima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Method tidak diizinkan.', ['code' => 405]);
}

// ============================================================
// VALIDASI INPUT
// ============================================================
$nama    = sanitize($_POST['nama']    ?? '', 150);
$email   = sanitize($_POST['email']   ?? '', 200);
$telepon = sanitize($_POST['telepon'] ?? '', 30);
$layanan = sanitize($_POST['layanan'] ?? '-', 100);
$pesan   = sanitize($_POST['pesan']   ?? '', 2000);
$ip      = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '';

$errors = [];

if (mb_strlen($nama) < 3)    $errors[] = 'Nama minimal 3 karakter.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
if (!preg_match('/^[\d\s\+\-\(\)]{9,20}$/', $telepon)) $errors[] = 'Nomor telepon tidak valid.';
if (mb_strlen($pesan) < 15)  $errors[] = 'Pesan minimal 15 karakter.';

if (!empty($errors)) {
    jsonResponse(false, implode(' ', $errors));
}

// ============================================================
// RATE LIMITING SEDERHANA (5 pesan per IP per jam)
// ============================================================
try {
    $db = getDB();
    $stmt = $db->prepare(
        "SELECT COUNT(*) FROM pesan 
         WHERE ip_address = ? AND tanggal > DATE_SUB(NOW(), INTERVAL 1 HOUR)"
    );
    $stmt->execute([$ip]);
    if ((int)$stmt->fetchColumn() >= 5) {
        jsonResponse(false, 'Terlalu banyak permintaan. Coba lagi dalam 1 jam.');
    }
} catch (PDOException $e) {
    jsonResponse(false, 'Gagal memverifikasi permintaan.');
}

// ============================================================
// SIMPAN KE DATABASE
// ============================================================
try {
    $stmt = $db->prepare(
        "INSERT INTO pesan (nama, email, telepon, layanan, pesan, ip_address)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->execute([$nama, $email, $telepon, $layanan, $pesan, $ip]);
    $newId = $db->lastInsertId();
} catch (PDOException $e) {
    jsonResponse(false, 'Gagal menyimpan pesan. Silakan coba lagi.');
}

// ============================================================
// KIRIM NOTIFIKASI WHATSAPP (jika diaktifkan)
// ============================================================
sendWaNotification($nama, $telepon, $layanan, $pesan);

jsonResponse(true, 'Pesan berhasil dikirim! Tim kami akan menghubungi Anda segera.', [
    'id' => (int)$newId
]);
