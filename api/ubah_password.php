<?php
/**
 * API: ubah_password.php
 * Mengubah password admin dengan verifikasi password lama
 * Dibuat oleh: Kelompok 2
 */
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';
requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(false, 'Method tidak diizinkan.');

$lama = $_POST['lama'] ?? '';
$baru = $_POST['baru'] ?? '';

if (strlen($lama) < 1) jsonResponse(false, 'Password lama wajib diisi.');
if (strlen($baru) < 8) jsonResponse(false, 'Password baru minimal 8 karakter.');

try {
    $db   = getDB();
    $stmt = $db->prepare("SELECT password FROM admin WHERE id=? LIMIT 1");
    $stmt->execute([$_SESSION['admin_id']]);
    $admin = $stmt->fetch();

    if (!$admin || !password_verify($lama, $admin['password'])) {
        jsonResponse(false, 'Password lama tidak sesuai.');
    }

    $hash = password_hash($baru, PASSWORD_BCRYPT, ['cost' => 12]);
    $db->prepare("UPDATE admin SET password=? WHERE id=?")->execute([$hash, $_SESSION['admin_id']]);
    jsonResponse(true, 'Password berhasil diubah. Silakan login ulang.');
} catch (PDOException $e) {
    jsonResponse(false, 'Gagal mengubah password.');
}
