=====================================================================
  PT. KARYA MADINA JAYA GROUP – VERSI PRODUKSI
  README & Panduan Deploy ke InfinityFree
  Dibuat oleh: Kelompok 2 – Program Studi Sistem Teknologi Informasi
=====================================================================

STRUKTUR FOLDER (PRODUKSI)
----------------------------
kmj-production/
├── index.php               ← Halaman utama (data dari MySQL)
├── .htaccess               ← Keamanan & optimasi Apache
├── setup_password.php      ← ⚠️  Hapus setelah dipakai!
├── database.sql            ← Script SQL (import di phpMyAdmin)
│
├── api/
│   ├── config.php          ← Konfigurasi DB & fungsi helper
│   ├── save_pesan.php      ← Simpan pesan kontak ke MySQL
│   ├── get_pesan.php       ← Ambil pesan (admin only)
│   ├── hapus_pesan.php     ← Hapus pesan (admin only)
│   ├── crud_layanan.php    ← CRUD layanan dari dashboard
│   ├── crud_galeri.php     ← CRUD galeri + upload gambar
│   ├── profil.php          ← Ambil/simpan profil perusahaan
│   └── ubah_password.php   ← Ubah password admin
│
├── admin/
│   ├── login.php           ← Login aman (PHP session + bcrypt)
│   ├── logout.php          ← Logout & destroy session
│   └── dashboard.php       ← Panel admin (CRUD layanan,galeri,pesan)
│
├── css/
│   └── style.css           ← Semua styling + admin + responsive
│
├── js/
│   └── main.js             ← JavaScript produksi (form → API PHP)
│
└── images/
    └── uploads/            ← Folder upload gambar galeri (chmod 755)

=====================================================================
LANGKAH DEPLOY KE INFINITYFREE
=====================================================================

LANGKAH 1 – DAFTAR & BUAT AKUN HOSTING
-----------------------------------------
1. Buka https://infinityfree.com
2. Klik "Register" → daftar akun gratis
3. Setelah login → klik "Create Account" di dashboard
4. Pilih nama subdomain, misal: kmjgroup.rf.gd
5. Klik "Create Account" dan tunggu aktivasi (1–5 menit)

LANGKAH 2 – BUAT DATABASE MYSQL
----------------------------------
1. Di panel InfinityFree → klik domain Anda
2. Klik "MySQL Databases"
3. Buat database baru, catat:
   • Nama database : ifx_xxxxxxxx_kmj  (diisi otomatis InfinityFree)
   • Username DB   : ifx_xxxxxxxx      (sama dengan nama akun)
   • Password DB   : password yang Anda buat
   • Host DB       : sql.infinityfree.com atau sql305.infinityfree.com
                     (cek di halaman MySQL Database)

LANGKAH 3 – IMPORT DATABASE
------------------------------
1. Di panel → klik "phpMyAdmin"
2. Pilih database yang baru dibuat
3. Klik tab "Import"
4. Klik "Choose File" → pilih file database.sql
5. Klik "Go" / "Import"
6. Pastikan semua tabel berhasil dibuat

LANGKAH 4 – EDIT KONFIGURASI
--------------------------------
Buka file api/config.php dan ubah bagian ini:

  define('DB_HOST', 'sql305.infinityfree.com');  ← sesuaikan
  define('DB_NAME', 'ifx_xxxxxxxx_kmj');          ← nama database Anda
  define('DB_USER', 'ifx_xxxxxxxx');              ← username DB Anda
  define('DB_PASS', 'password_db_anda');          ← password DB Anda

LANGKAH 5 – UPLOAD FILE
--------------------------
Cara 1 – File Manager (mudah):
1. Di panel InfinityFree → klik "Online File Manager"
2. Masuk ke folder htdocs/
3. Hapus file default (index.html bawaan)
4. Upload semua file dari folder kmj-production/ ke sini
   (drag & drop atau klik Upload)
5. Pastikan struktur folder sesuai (css/, js/, api/, admin/, images/)

Cara 2 – FTP (disarankan untuk banyak file):
1. Download FileZilla: https://filezilla-project.org
2. Di panel InfinityFree → klik "FTP Accounts"
3. Catat: FTP Host, Username, Password
4. Di FileZilla: File → Site Manager → New Site
   • Host: [FTP Host dari panel]
   • Protocol: FTP
   • Logon Type: Normal
   • User/Pass: [dari panel]
5. Connect → drag folder kmj-production/ ke htdocs/

LANGKAH 6 – ATUR PERMISSION FOLDER UPLOAD
--------------------------------------------
1. Di File Manager → masuk ke images/uploads/
2. Klik kanan → "Change Permissions" → set ke 755
3. Jika folder belum ada, buat manual

LANGKAH 7 – GENERATE & SET PASSWORD ADMIN
--------------------------------------------
1. Upload setup_password.php ke root hosting
2. Akses: https://subdomain-anda.rf.gd/setup_password.php
3. Salin hash bcrypt yang muncul
4. Di phpMyAdmin → jalankan:
   UPDATE admin SET password='HASH_DI_SINI' WHERE username='admin';
5. HAPUS setup_password.php dari hosting segera!

LANGKAH 8 – TEST WEBSITE
--------------------------
1. Buka: https://subdomain-anda.rf.gd
   ✓ Halaman utama tampil dengan data dari MySQL
   ✓ Form kontak bisa dikirim
2. Buka: https://subdomain-anda.rf.gd/admin/login.php
   ✓ Login dengan username: admin, password yang sudah di-set
   ✓ Dashboard admin bisa akses
   ✓ Pesan masuk tampil
   ✓ CRUD Layanan & Galeri berfungsi

=====================================================================
FITUR VERSI PRODUKSI (vs Versi Demo)
=====================================================================

FITUR                    | DEMO (localStorage) | PRODUKSI (PHP+MySQL)
-------------------------|---------------------|----------------------
Form kontak              | ✓ Simulasi          | ✓ Tersimpan di DB
Autentikasi admin        | ✗ Plaintext JS      | ✓ PHP Session + bcrypt
Pesan masuk              | ✓ Browser only      | ✓ Database MySQL
Edit profil              | ✓ Browser only      | ✓ Tersimpan di DB
CRUD Layanan             | ✗ Tidak ada         | ✓ Tambah/Edit/Hapus
CRUD Galeri              | ✗ Tidak ada         | ✓ + Upload Gambar
Filter pesan             | ✗ Tidak ada         | ✓ (Baru/Dibaca/Dibalas)
Notifikasi WhatsApp      | ✗ Tidak ada         | ✓ via Fonnte API
Rate limiting            | ✗ Tidak ada         | ✓ (5x per IP/jam)
Keamanan SQL injection   | ✗ Tidak ada         | ✓ PDO Prepared Stmt
Keamanan XSS             | ✗ Terbatas          | ✓ htmlspecialchars
Session timeout          | ✗ Tidak ada         | ✓ (1 jam)
Paginasi pesan           | ✗ Tidak ada         | ✓ (15 per halaman)
Hapus massal pesan       | ✓ Sederhana         | ✓ Bulk delete DB
Upload gambar            | ✗ Tidak ada         | ✓ JPEG/PNG/WebP 5MB
Copyright                | Grup STI umum       | ✓ Kelompok 2

=====================================================================
AKTIVASI NOTIFIKASI WHATSAPP (Fonnte)
=====================================================================

1. Daftar di https://fonnte.com (bisa uji coba gratis)
2. Hubungkan nomor WhatsApp Anda via QR code di dashboard Fonnte
3. Salin token API dari dashboard
4. Edit api/config.php:
   define('WA_ENABLED', true);
   define('WA_TOKEN',   'token-dari-fonnte-anda');
   define('WA_NOTIF_NO','628xxxxxxxxxx'); ← nomor WA admin penerima notif

Setiap ada pesan masuk dari form kontak, Anda akan terima notif WA:
"🔔 Pesan Baru KMJ Group – Nama: ... Telepon: ... Layanan: ..."

=====================================================================
KEAMANAN YANG DIIMPLEMENTASIKAN
=====================================================================

1. PASSWORD HASH bcrypt (cost=12)
   - Tidak tersimpan plaintext di manapun
   - Tidak bisa di-reverse meski database bocor

2. PHP SESSION AMAN
   - HttpOnly cookie (tidak bisa diakses JavaScript)
   - SameSite=Strict (proteksi CSRF)
   - Session regeneration setelah login (anti session fixation)
   - Timeout otomatis 1 jam tidak aktif

3. PDO PREPARED STATEMENTS
   - 100% proteksi SQL Injection
   - Semua input di-escape otomatis

4. XSS PREVENTION
   - htmlspecialchars() di semua output PHP
   - sanitize() di semua input sebelum masuk DB

5. RATE LIMITING
   - Maksimal 5 pesan kontak per IP per jam
   - Maksimal 5 percobaan login per IP per 15 menit

6. UPLOAD KEAMANAN
   - Validasi MIME type (bukan hanya ekstensi)
   - Batas ukuran 5 MB
   - Nama file di-randomize (tidak bisa ditebak)

7. .htaccess SECURITY HEADERS
   - X-Frame-Options: SAMEORIGIN
   - X-Content-Type-Options: nosniff
   - X-XSS-Protection
   - Blokir akses langsung ke .sql, .env, .log

=====================================================================
KREDIT & ATRIBUSI
=====================================================================

Backend    : PHP 8.x + PDO MySQL
Frontend   : HTML5, CSS3, JavaScript ES6 (Vanilla)
Font       : Work Sans – Wei Huang (Open Font License)
Icon       : Font Awesome 6.5 (MIT License)
Animasi    : AOS – Michał Sajnóg (MIT License)
Gambar     : Unsplash.com (Unsplash License)
WA API     : Fonnte (https://fonnte.com)
Hosting    : InfinityFree (https://infinityfree.com)

=====================================================================
  © 2025 PT. Karya Madina Jaya Group
  Dibuat oleh: Kelompok 2
  Program Studi Sistem Teknologi Informasi
  (Untuk keperluan tugas akhir / akademik)
=====================================================================
