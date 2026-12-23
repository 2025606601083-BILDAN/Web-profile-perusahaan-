<?php
/**
 * RESET PASSWORD ADMIN – reset_password.php
 * Dibuat oleh: Kelompok 2
 *
 * ⚠️  HAPUS FILE INI SETELAH DIGUNAKAN!
 *
 * Cara pakai:
 * 1. Upload file ini ke folder kmj-production/ di hosting/localhost
 * 2. Akses di browser: http://192.168.1.6:8080/kmj-production/reset_password.php
 * 3. Isi username & password baru → klik Reset
 * 4. HAPUS file ini setelah berhasil!
 */

$pesan   = '';
$sukses  = false;
$preview = '';

// ── Proses form submit ──────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password']      ?? '';
    $konfirm  = $_POST['konfirm']       ?? '';

    if (empty($username) || empty($password)) {
        $pesan = 'Username dan password wajib diisi.';
    } elseif (strlen($password) < 6) {
        $pesan = 'Password minimal 6 karakter.';
    } elseif ($password !== $konfirm) {
        $pesan = 'Konfirmasi password tidak cocok.';
    } else {
        // Generate bcrypt hash
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);

        // Coba koneksi database langsung
        $db_connected = false;
        $db_error     = '';

        // Coba load config jika ada
        $config_path = __DIR__ . '/api/config.php';
        if (file_exists($config_path)) {
            // Ambil konstanta DB tanpa execute requireAuth/session
            $config_content = file_get_contents($config_path);
            preg_match("/define\('DB_HOST',\s*'([^']+)'\)/", $config_content, $m1);
            preg_match("/define\('DB_NAME',\s*'([^']+)'\)/", $config_content, $m2);
            preg_match("/define\('DB_USER',\s*'([^']+)'\)/", $config_content, $m3);
            preg_match("/define\('DB_PASS',\s*'([^']*)'\)/", $config_content, $m4);

            $host = $m1[1] ?? 'localhost';
            $name = $m2[1] ?? 'kmj_db';
            $user = $m3[1] ?? 'root';
            $pass = $m4[1] ?? '';

            try {
                $pdo = new PDO(
                    "mysql:host={$host};dbname={$name};charset=utf8mb4",
                    $user, $pass,
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                );

                // Cek apakah username sudah ada
                $cek = $pdo->prepare("SELECT id FROM admin WHERE username = ?");
                $cek->execute([$username]);

                if ($cek->rowCount() > 0) {
                    // Update password
                    $upd = $pdo->prepare("UPDATE admin SET password = ? WHERE username = ?");
                    $upd->execute([$hash, $username]);
                    $db_connected = true;
                    $sukses       = true;
                    $pesan        = "✅ Password untuk '<strong>{$username}</strong>' berhasil direset! Silakan login sekarang.";
                } else {
                    // Insert admin baru
                    $ins = $pdo->prepare("INSERT INTO admin (username, password, nama) VALUES (?, ?, 'Administrator')");
                    $ins->execute([$username, $hash]);
                    $db_connected = true;
                    $sukses       = true;
                    $pesan        = "✅ Akun admin '<strong>{$username}</strong>' berhasil dibuat! Silakan login.";
                }
            } catch (PDOException $e) {
                $db_error = $e->getMessage();
            }
        }

        // Jika DB gagal → tampilkan hash & query SQL untuk dijalankan manual
        if (!$db_connected) {
            $preview = $hash;
            $sukses  = true;
            if ($db_error) {
                $pesan = "⚠️ Koneksi DB gagal: <code>{$db_error}</code><br>Gunakan hash di bawah untuk update manual.";
            } else {
                $pesan = "ℹ️ config.php tidak ditemukan. Gunakan hash di bawah untuk update manual di phpMyAdmin.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width,initial-scale=1.0" />
<title>Reset Password Admin – KMJ Group</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    min-height: 100vh;
    background: linear-gradient(135deg, #0F172A 0%, #083852 100%);
    display: flex; align-items: center; justify-content: center;
    font-family: 'Segoe UI', sans-serif;
    padding: 24px;
  }
  .card {
    background: #fff;
    border-radius: 20px;
    padding: 40px 36px;
    width: 100%; max-width: 460px;
    box-shadow: 0 25px 60px rgba(0,0,0,.35);
  }
  .icon-wrap {
    width: 68px; height: 68px;
    background: linear-gradient(135deg, #083852, #0F172A);
    border-radius: 18px;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 20px;
    font-size: 30px;
  }
  h2 { text-align: center; color: #0F172A; font-size: 22px; margin-bottom: 6px; }
  .subtitle { text-align: center; color: #64748B; font-size: 14px; margin-bottom: 28px; }
  label { display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 7px; }
  input[type=text], input[type=password] {
    width: 100%; padding: 13px 16px;
    border: 1.5px solid #E2E8F0; border-radius: 10px;
    font-size: 15px; font-family: inherit;
    outline: none; transition: border .2s;
    margin-bottom: 18px;
  }
  input:focus { border-color: #083852; }
  .pwd-wrap { position: relative; }
  .pwd-wrap input { margin-bottom: 0; padding-right: 44px; }
  .eye-btn {
    position: absolute; right: 13px; top: 50%;
    transform: translateY(-50%);
    background: none; border: none; cursor: pointer;
    color: #94A3B8; font-size: 16px; padding: 4px;
  }
  .pwd-wrap { margin-bottom: 18px; }
  .btn {
    width: 100%; padding: 14px;
    background: linear-gradient(135deg, #083852, #0F4C75);
    color: #FFC157; border: none; border-radius: 10px;
    font-size: 16px; font-weight: 700; font-family: inherit;
    cursor: pointer; transition: opacity .2s; letter-spacing: .3px;
  }
  .btn:hover { opacity: .9; }
  .alert {
    padding: 13px 16px; border-radius: 10px;
    font-size: 14px; margin-bottom: 20px;
    display: flex; gap: 10px; align-items: flex-start;
    line-height: 1.5;
  }
  .alert-danger  { background: #FEE2E2; color: #DC2626; border: 1px solid #FECACA; }
  .alert-success { background: #DCFCE7; color: #166534; border: 1px solid #BBF7D0; }
  .alert-warn    { background: #FEF9C3; color: #854D0E; border: 1px solid #FDE68A; }

  /* SQL Box */
  .sql-box {
    margin-top: 24px;
    background: #F8FAFC;
    border: 1.5px solid #E2E8F0;
    border-radius: 12px;
    padding: 20px;
  }
  .sql-box h3 { font-size: 14px; color: #0F172A; margin-bottom: 12px; }
  .sql-box p  { font-size: 13px; color: #475569; margin-bottom: 10px; line-height: 1.6; }
  .hash-block {
    background: #0F172A;
    color: #FFC157;
    padding: 12px 14px;
    border-radius: 8px;
    font-family: monospace;
    font-size: 12px;
    word-break: break-all;
    margin-bottom: 14px;
    cursor: pointer;
    position: relative;
  }
  .hash-block:hover::after {
    content: '📋 Klik untuk salin';
    position: absolute; top: -28px; left: 50%;
    transform: translateX(-50%);
    background: #333; color: #fff;
    padding: 4px 8px; border-radius: 6px;
    font-size: 11px; white-space: nowrap;
    font-family: sans-serif;
  }
  .query-block {
    background: #1E293B;
    color: #7DD3FC;
    padding: 12px 14px;
    border-radius: 8px;
    font-family: monospace;
    font-size: 12px;
    line-height: 1.7;
    white-space: pre-wrap;
    word-break: break-all;
    cursor: pointer;
  }
  .copied-toast {
    display: none;
    text-align: center;
    margin-top: 10px;
    font-size: 13px;
    color: #166534;
    font-weight: 600;
  }
  .warn-del {
    margin-top: 24px;
    background: #FFF3CD;
    border: 1px solid #FFC107;
    border-radius: 10px;
    padding: 13px 16px;
    font-size: 13px;
    color: #856404;
    line-height: 1.6;
  }
  .back-link {
    display: block; text-align: center;
    margin-top: 20px; font-size: 14px;
    color: #083852; font-weight: 600;
    text-decoration: none;
  }
  .back-link:hover { text-decoration: underline; }
  .divider { height: 1px; background: #E2E8F0; margin: 24px 0; }
  .step { font-size: 13px; color: #475569; padding-left: 18px; }
  .step li { margin-bottom: 6px; }
</style>
</head>
<body>
<div class="card">
  <div class="icon-wrap">🔐</div>
  <h2>Reset Password Admin</h2>
  <p class="subtitle">KMJ Group – Kelompok 2</p>

  <?php if ($pesan): ?>
  <div class="alert <?= $sukses ? ($preview ? 'alert-warn' : 'alert-success') : 'alert-danger' ?>">
    <?= $pesan ?>
  </div>
  <?php endif; ?>

  <?php if (!$sukses): ?>
  <form method="POST">
    <div>
      <label for="username">Username Admin</label>
      <input type="text" id="username" name="username"
             value="<?= htmlspecialchars($_POST['username'] ?? 'admin') ?>"
             placeholder="admin" autocomplete="off" />
    </div>
    <div>
      <label for="password">Password Baru</label>
      <div class="pwd-wrap">
        <input type="password" id="password" name="password"
               placeholder="Minimal 6 karakter" />
        <button type="button" class="eye-btn" onclick="togglePwd('password',this)">👁</button>
      </div>
    </div>
    <div>
      <label for="konfirm">Konfirmasi Password</label>
      <div class="pwd-wrap">
        <input type="password" id="konfirm" name="konfirm"
               placeholder="Ulangi password baru" />
        <button type="button" class="eye-btn" onclick="togglePwd('konfirm',this)">👁</button>
      </div>
    </div>
    <button type="submit" class="btn">🔑 Reset Password</button>
  </form>
  <?php endif; ?>

  <?php if ($sukses && $preview): ?>
  <!-- DB gagal → tampilkan hash untuk manual update -->
  <div class="sql-box">
    <h3>📋 Langkah Manual via phpMyAdmin</h3>
    <p><strong>1. Salin hash bcrypt ini:</strong></p>
    <div class="hash-block" onclick="salin(this, '<?= addslashes($preview) ?>')"><?= htmlspecialchars($preview) ?></div>

    <p><strong>2. Jalankan query SQL ini di phpMyAdmin:</strong></p>
    <div class="query-block" onclick="salin(this, `<?= addslashes("UPDATE admin SET password='{$preview}' WHERE username='" . htmlspecialchars($_POST['username'] ?? 'admin') . "';") ?>")">-- Tempel di tab SQL phpMyAdmin:
UPDATE admin
SET password = '<?= htmlspecialchars($preview) ?>'
WHERE username = '<?= htmlspecialchars($_POST['username'] ?? 'admin') ?>';</div>

    <div class="copied-toast" id="copiedMsg">✅ Disalin!</div>

    <div class="divider"></div>
    <p><strong>Cara buka phpMyAdmin di XAMPP/localhost:</strong></p>
    <ol class="step">
      <li>Buka browser → <code>http://localhost/phpmyadmin</code></li>
      <li>Pilih database <strong>kmj_db</strong></li>
      <li>Klik tab <strong>SQL</strong></li>
      <li>Paste query di atas → klik <strong>Go</strong></li>
      <li>Coba login kembali ✓</li>
    </ol>
  </div>
  <?php endif; ?>

  <?php if ($sukses && !$preview): ?>
  <!-- DB berhasil diupdate langsung -->
  <a href="admin/login.php" class="btn" style="display:block;text-align:center;text-decoration:none;margin-top:4px;">
    → Login Sekarang
  </a>
  <?php endif; ?>

  <div class="warn-del">
    ⚠️ <strong>PENTING:</strong> Hapus file <code>reset_password.php</code> dari server setelah selesai digunakan untuk keamanan!
  </div>

  <a href="admin/login.php" class="back-link">← Kembali ke Login Admin</a>
</div>

<script>
function togglePwd(id, btn) {
  const inp = document.getElementById(id);
  inp.type  = inp.type === 'password' ? 'text' : 'password';
  btn.textContent = inp.type === 'password' ? '👁' : '🙈';
}
function salin(el, teks) {
  navigator.clipboard.writeText(teks).then(function() {
    document.getElementById('copiedMsg').style.display = 'block';
    el.style.outline = '2px solid #22c55e';
    setTimeout(function() {
      document.getElementById('copiedMsg').style.display = 'none';
      el.style.outline = '';
    }, 2000);
  });
}
</script>
</body>
</html>
