<?php
/**
 * PT. KARYA MADINA JAYA GROUP – Konfigurasi Database & Konstanta
 * Dibuat oleh: Kelompok 2
 *
 * PETUNJUK DEPLOY KE INFINITYFREE:
 * 1. Upload semua file ke folder htdocs/ atau public_html/
 * 2. Buat database MySQL di panel InfinityFree
 * 3. Sesuaikan DB_HOST, DB_NAME, DB_USER, DB_PASS di bawah
 * 4. Import database.sql via phpMyAdmin InfinityFree
 * 5. Akses site Anda melalui subdomain InfinityFree
 */

// ============================================================
// KONFIGURASI DATABASE – SESUAIKAN SEBELUM DEPLOY
// ============================================================
define('DB_HOST', '127.0.0.1');          // InfinityFree: biasanya sql*.infinityfree.com
define('DB_NAME', 'web_perusahaan');            // Nama database Anda di panel InfinityFree
define('DB_USER', 'root');              // Username MySQL (InfinityFree: sama dengan nama akun)
define('DB_PASS', 'root');                  // Password MySQL Anda
define('DB_CHARSET', 'utf8mb4');

// ============================================================
// KONFIGURASI APLIKASI
// ============================================================
define('APP_NAME',    'PT. Bildan Berjaya Group');
define('APP_VERSION', '2.0.0');
define('APP_ENV',     'production');    // 'development' | 'production'

// ============================================================
// KONFIGURASI SESSION
// ============================================================
define('SESSION_NAME',   'kmj_session');
define('SESSION_MAXAGE', 3600);        // 1 jam (detik)

// ============================================================
// KONFIGURASI WHATSAPP API (Fonnte)
// Daftar di: https://fonnte.com
// ============================================================
define('WA_ENABLED',   false);         // Set true setelah daftar Fonnte
define('WA_TOKEN',     'GANTI_DENGAN_TOKEN_FONNTE_ANDA');
define('WA_NOTIF_NO',  '628xxxxxxxxxx'); // Nomor WA admin untuk terima notifikasi
define('WA_API_URL',   'https://api.fonnte.com/send');

// ============================================================
// KONFIGURASI UPLOAD GAMBAR (untuk galeri & layanan)
// ============================================================
define('UPLOAD_DIR',     __DIR__ . '/images/uploads/');
define('UPLOAD_URL',     'images/uploads/');
define('MAX_FILE_SIZE',  5 * 1024 * 1024); // 5 MB
define('ALLOWED_TYPES',  ['image/jpeg', 'image/png', 'image/webp']);

// ============================================================
// TIMEZONE
// ============================================================
date_default_timezone_set('Asia/Jakarta');

// ============================================================
// ERROR REPORTING (matikan di production)
// ============================================================
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// ============================================================
// KONEKSI DATABASE (PDO)
// ============================================================
function getDB(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        DB_HOST, DB_NAME, DB_CHARSET
    );
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        http_response_code(503);
        die(json_encode(['sukses' => false, 'pesan' => 'Koneksi database gagal.']));
    }
    return $pdo;
}

// ============================================================
// INISIALISASI SESSION AMAN
// ============================================================
function initSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_name(SESSION_NAME);
        session_set_cookie_params([
            'lifetime' => SESSION_MAXAGE,
            'path'     => '/',
            'secure'   => isset($_SERVER['HTTPS']), // HTTPS saja di production
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
        session_start();
    }
}

// ============================================================
// CEK AUTENTIKASI ADMIN
// ============================================================
function requireAuth(): void {
    initSession();
    if (empty($_SESSION['admin_id']) || empty($_SESSION['admin_logged'])) {
        header('Location: login.php');
        exit;
    }
    // Validasi batas waktu session
    if (!empty($_SESSION['last_activity'])) {
        if (time() - $_SESSION['last_activity'] > SESSION_MAXAGE) {
            session_unset();
            session_destroy();
            header('Location: login.php?timeout=1');
            exit;
        }
    }
    $_SESSION['last_activity'] = time();
}

// ============================================================
// HEADER JSON HELPER
// ============================================================
function jsonResponse(bool $sukses, string $pesan, array $data = []): void {
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    echo json_encode(array_merge(['sukses' => $sukses, 'pesan' => $pesan], $data));
    exit;
}

// ============================================================
// SANITASI INPUT
// ============================================================
function sanitize(string $input, int $maxLen = 500): string {
    return htmlspecialchars(trim(mb_substr($input, 0, $maxLen)), ENT_QUOTES, 'UTF-8');
}

// ============================================================
// SEND WHATSAPP NOTIFICATION (Fonnte)
// ============================================================
function sendWaNotification(string $nama, string $telepon, string $layanan, string $pesan): bool {
    if (!WA_ENABLED || empty(WA_TOKEN) || WA_TOKEN === 'GANTI_DENGAN_TOKEN_FONNTE_ANDA') {
        return false;
    }
    $tgl  = date('d/m/Y H:i');
    $text = "🔔 *Pesan Baru KMJ Group*\n\n"
          . "📋 *Nama:* {$nama}\n"
          . "📞 *Telepon:* {$telepon}\n"
          . "🔧 *Layanan:* {$layanan}\n"
          . "💬 *Pesan:*\n{$pesan}\n\n"
          . "🕐 *Waktu:* {$tgl}\n"
          . "_Balas pesan ini via panel admin._";

    $ch = curl_init(WA_API_URL);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 10,
        CURLOPT_HTTPHEADER     => ['Authorization: ' . WA_TOKEN],
        CURLOPT_POSTFIELDS     => http_build_query([
            'target'  => WA_NOTIF_NO,
            'message' => $text,
        ]),
    ]);
    $res  = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $code === 200;
}
