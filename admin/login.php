<?php
/**
 * Admin Login – login.php
 * Autentikasi PHP Session + bcrypt password hash
 * Dibuat oleh: Kelompok 2
 *
 * Fitur:
 * - Password hash bcrypt (PASSWORD_BCRYPT, cost=12)
 * - Rate limiting: max 5 percobaan per IP per 15 menit
 * - Regenerasi Session ID setelah login (session fixation protection)
 * - Cookie aman (HttpOnly, SameSite=Strict)
 */

require_once __DIR__ . '/../api/config.php';
initSession();

// Sudah login → langsung ke dashboard
if (!empty($_SESSION['admin_id']) && !empty($_SESSION['admin_logged'])) {
    header('Location: dashboard.php');
    exit;
}

$error   = '';
$timeout = isset($_GET['timeout']);

// ============================================================
// PROSES LOGIN (POST)
// ============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $ip       = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '';

    // Rate limiting sederhana via session
    $rl_key = 'login_attempt_' . md5($ip);
    if (empty($_SESSION[$rl_key])) {
        $_SESSION[$rl_key] = ['count' => 0, 'first' => time()];
    }
    $rl = &$_SESSION[$rl_key];

    // Reset window setelah 15 menit
    if (time() - $rl['first'] > 900) {
        $rl = ['count' => 0, 'first' => time()];
    }

    if ($rl['count'] >= 5) {
        $wait = 900 - (time() - $rl['first']);
        $error = "Terlalu banyak percobaan login. Coba lagi dalam " . ceil($wait/60) . " menit.";
    } elseif (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi.';
        $rl['count']++;
    } else {
        try {
            $db   = getDB();
            $stmt = $db->prepare("SELECT id, username, password, nama FROM admin WHERE username = ? LIMIT 1");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                // Login berhasil
                $rl = ['count' => 0, 'first' => time()]; // reset rate limit

                // Regenerasi session ID (cegah session fixation)
                session_regenerate_id(true);

                $_SESSION['admin_id']      = $admin['id'];
                $_SESSION['admin_username']= $admin['username'];
                $_SESSION['admin_nama']    = $admin['nama'];
                $_SESSION['admin_logged']  = true;
                $_SESSION['last_activity'] = time();

                // Update last_login
                $db->prepare("UPDATE admin SET last_login=NOW() WHERE id=?")
                   ->execute([$admin['id']]);

                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Username atau password salah.';
                $rl['count']++;
            }
        } catch (PDOException $e) {
            $error = 'Terjadi kesalahan sistem. Coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Admin – KMJ Group</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="../css/style.css" />
  <style>
    body { margin:0; }
    .login-icon-wrap {
      width:64px;height:64px;
      background:linear-gradient(135deg,#083852,#0F172A);
      border-radius:16px;display:flex;align-items:center;
      justify-content:center;margin:0 auto 16px;
      font-size:28px;color:#FFC157;
    }
    .login-err { display:none; }
    .login-err.show { display:flex; }
    .login-timeout {
      background:#FFF3CD;border:1px solid #FFC107;border-radius:8px;
      padding:10px 16px;margin-bottom:16px;font-size:14px;color:#856404;
    }
  </style>
</head>
<body class="admin-login-page">
  <div class="login-card">
    <div class="logo-wrap">
      <div class="login-icon-wrap"><i class="fas fa-industry"></i></div>
      <h2>KMJ Group Admin</h2>
      <p>Masukkan kredensial Anda untuk mengakses panel admin.</p>
    </div>

    <?php if ($timeout): ?>
    <div class="login-timeout">
      <i class="fas fa-clock"></i> Sesi Anda telah berakhir. Silakan login kembali.
    </div>
    <?php endif; ?>

    <?php if ($error): ?>
    <div class="login-err show">
      <i class="fas fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST" id="loginForm" novalidate>
      <div class="form-group" style="margin-bottom:16px;">
        <label for="username" style="font-size:14px;font-weight:700;color:#0F172A;display:block;margin-bottom:8px;">Username</label>
        <input type="text" id="username" name="username"
          placeholder="Masukkan username" autocomplete="username"
          value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
          style="width:100%;font-family:'Work Sans',sans-serif;font-size:15px;padding:12px 16px;border:1px solid #E5E7EB;border-radius:8px;outline:none;box-sizing:border-box;" />
      </div>
      <div class="form-group" style="margin-bottom:24px;position:relative;">
        <label for="password" style="font-size:14px;font-weight:700;color:#0F172A;display:block;margin-bottom:8px;">Password</label>
        <input type="password" id="password" name="password"
          placeholder="Masukkan password" autocomplete="current-password"
          style="width:100%;font-family:'Work Sans',sans-serif;font-size:15px;padding:12px 44px 12px 16px;border:1px solid #E5E7EB;border-radius:8px;outline:none;box-sizing:border-box;" />
        <button type="button" id="togglePwd" aria-label="Tampilkan password"
          style="position:absolute;right:12px;bottom:12px;background:none;border:none;cursor:pointer;color:#64748B;font-size:16px;">
          <i class="fas fa-eye" id="eyeIcon"></i>
        </button>
      </div>
      <button type="submit" class="btn btn--primary btn--full" id="loginBtn">
        <i class="fas fa-right-to-bracket"></i> Masuk
      </button>
    </form>
    <p style="text-align:center;margin-top:20px;font-size:13px;color:#94A3B8;">
      <a href="../index.php" style="color:#083852;font-weight:600;">
        <i class="fas fa-arrow-left"></i> Kembali ke Website
      </a>
    </p>
  </div>

  <script>
    document.getElementById('togglePwd').addEventListener('click', function() {
      const pwd = document.getElementById('password');
      const eye = document.getElementById('eyeIcon');
      if (pwd.type === 'password') {
        pwd.type = 'text';
        eye.classList.replace('fa-eye','fa-eye-slash');
      } else {
        pwd.type = 'password';
        eye.classList.replace('fa-eye-slash','fa-eye');
      }
    });
    document.getElementById('loginForm').addEventListener('submit', function() {
      const btn = document.getElementById('loginBtn');
      btn.disabled = true;
      btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memverifikasi...';
    });
  </script>
</body>
</html>
