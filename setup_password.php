<?php
/**
 * SETUP PASSWORD – setup_password.php
 * ⚠️  HAPUS FILE INI SETELAH DIGUNAKAN!
 *
 * Dibuat oleh: Kelompok 2
 *
 * Cara pakai:
 * 1. Upload file ini ke hosting
 * 2. Akses: https://domain-anda.com/setup_password.php
 * 3. Salin hash yang dihasilkan
 * 4. Jalankan query SQL: UPDATE admin SET password='HASH_DI_SINI' WHERE username='admin';
 * 5. HAPUS file ini dari hosting segera!
 */

// Ganti password di sini sebelum upload
$password_baru = 'GantiPasswordIniSekarang!2025';

$hash = password_hash($password_baru, PASSWORD_BCRYPT, ['cost' => 12]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Setup Password – KMJ Admin</title>
  <style>
    body { font-family: monospace; max-width: 700px; margin: 60px auto; padding: 24px; background: #f8fafc; }
    .box { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 28px; }
    h2 { color: #0F172A; margin-bottom: 20px; }
    .hash { background: #f1f5f9; padding: 16px; border-radius: 8px; word-break: break-all; font-size: 13px; color: #083852; border: 1px solid #cbd5e1; }
    .warn { background: #fee2e2; color: #dc2626; padding: 12px 16px; border-radius: 8px; margin-top: 20px; font-weight: bold; }
    .sql { background: #0F172A; color: #FFC157; padding: 14px; border-radius: 8px; font-size: 13px; margin-top: 16px; word-break: break-all; }
  </style>
</head>
<body>
  <div class="box">
    <h2>🔐 Generator Hash Password</h2>
    <p><strong>Password:</strong> <?= htmlspecialchars($password_baru) ?></p>
    <p style="margin-top:12px;"><strong>Hash bcrypt:</strong></p>
    <div class="hash"><?= htmlspecialchars($hash) ?></div>

    <p style="margin-top:20px;"><strong>Jalankan query SQL berikut di phpMyAdmin:</strong></p>
    <div class="sql">
      UPDATE `admin` SET `password` = '<?= htmlspecialchars($hash) ?>' WHERE `username` = 'admin';
    </div>

    <div class="warn">
      ⚠️ PENTING: Hapus file ini dari hosting Anda segera setelah digunakan!<br/>
      File ini mengekspos hash password dan harus dihapus untuk keamanan.
    </div>
  </div>
</body>
</html>
