-- ============================================================
-- PT. KARYA MADINA JAYA GROUP – Database Setup
-- Dibuat oleh: Kelompok 2
-- ============================================================

CREATE DATABASE IF NOT EXISTS kmj_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kmj_db;

-- ============================================================
-- TABEL: admin (autentikasi)
-- ============================================================
CREATE TABLE IF NOT EXISTS admin (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,           -- bcrypt hash
  nama     VARCHAR(150) NOT NULL,
  last_login DATETIME DEFAULT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Password default: admin123 (di-hash dengan password_hash PHP)
INSERT INTO admin (username, password, nama) VALUES
('admin', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator KMJ');
-- Ganti hash ini dengan: password_hash('admin123', PASSWORD_BCRYPT, ['cost'=>12])
-- Jalankan: php -r "echo password_hash('admin123', PASSWORD_BCRYPT, ['cost'=>12]);"

-- ============================================================
-- TABEL: pesan (pesan masuk dari form kontak)
-- ============================================================
CREATE TABLE IF NOT EXISTS pesan (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  nama       VARCHAR(150) NOT NULL,
  email      VARCHAR(200) NOT NULL,
  telepon    VARCHAR(30)  NOT NULL,
  layanan    VARCHAR(100) DEFAULT '-',
  pesan      TEXT NOT NULL,
  status     ENUM('baru','dibaca','dibalas') DEFAULT 'baru',
  ip_address VARCHAR(45)  DEFAULT NULL,
  tanggal    DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABEL: profil (key-value company profile)
-- ============================================================
CREATE TABLE IF NOT EXISTS profil (
  id    INT AUTO_INCREMENT PRIMARY KEY,
  kunci VARCHAR(100) NOT NULL UNIQUE,
  nilai TEXT NOT NULL,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO profil (kunci, nilai) VALUES
('nama',      'PT. Karya Madina Jaya Group'),
('tagline',   'Solusi Logistik & Alat Berat Terbaik Indonesia'),
('tahun',     '2005'),
('deskripsi', 'PT. Karya Madina Jaya menghadirkan layanan logistik terintegrasi dan penyewaan alat berat berteknologi tinggi untuk mendukung proyek industri Anda dari Sabang sampai Merauke.'),
('visi',      'Menjadi perusahaan logistik dan alat berat terdepan di Indonesia dengan standar layanan kelas dunia.'),
('misi',      'Memberikan solusi logistik terpadu yang efisien, andal, dan inovatif untuk mendukung pertumbuhan industri nasional.'),
('alamat',    'Jl. Soekarno Hatta No. 123, Bandar Lampung, Lampung 35145'),
('telepon',   '+62 721 456-7890'),
('email',     'info@karyamadinajaya.co.id'),
('whatsapp',  '6281234567890')
ON DUPLICATE KEY UPDATE nilai = VALUES(nilai);

-- ============================================================
-- TABEL: layanan (CRUD dari dashboard)
-- ============================================================
CREATE TABLE IF NOT EXISTS layanan (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  nama        VARCHAR(200) NOT NULL,
  deskripsi   TEXT NOT NULL,
  ikon        VARCHAR(100) DEFAULT 'fas fa-cogs',
  urutan      INT DEFAULT 0,
  aktif       TINYINT(1) DEFAULT 1,
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO layanan (nama, deskripsi, ikon, urutan) VALUES
('Sewa Excavator',      'Armada excavator modern kapasitas 20–50 ton dengan operator berpengalaman untuk proyek tambang & konstruksi.', 'fas fa-tractor', 1),
('Transportasi Darat',  'Armada truk & trailer berteknologi GPS untuk pengiriman aman ke seluruh pulau Sumatera & Jawa.',              'fas fa-truck',   2),
('Logistik Gudang',     'Fasilitas gudang bonded 5.000 m² dengan sistem WMS digital untuk manajemen inventori real-time.',            'fas fa-warehouse',3),
('Konsultasi Proyek',   'Tim konsultan berpengalaman membantu perencanaan logistik dan mobilisasi alat berat proyek besar.',           'fas fa-clipboard-list', 4),
('Pengiriman Laut',     'Jasa pengiriman kargo via jalur laut ke seluruh kepulauan Indonesia dengan armada kapal bersertifikat.',      'fas fa-ship',    5),
('Maintenance & Servis','Bengkel dan teknisi tersertifikasi untuk perawatan rutin dan perbaikan alat berat di lapangan.',               'fas fa-wrench',  6);

-- ============================================================
-- TABEL: galeri (CRUD dari dashboard)
-- ============================================================
CREATE TABLE IF NOT EXISTS galeri (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  judul       VARCHAR(200) NOT NULL,
  deskripsi   VARCHAR(300) DEFAULT '',
  url_gambar  TEXT NOT NULL,
  kategori    VARCHAR(100) DEFAULT 'Umum',
  urutan      INT DEFAULT 0,
  aktif       TINYINT(1) DEFAULT 1,
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO galeri (judul, deskripsi, url_gambar, kategori, urutan) VALUES
('Proyek Tambang Batubara Kalimantan', 'Mobilisasi 12 unit excavator untuk proyek tambang seluas 300 Ha', 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=600&q=80', 'Tambang', 1),
('Armada Truk Logistik',               'Fleet 80+ unit truk siap beroperasi 24/7',                         'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?w=600&q=80', 'Transportasi', 2),
('Gudang Pusat Bandar Lampung',         'Gudang bonded 5.000 m² dilengkapi sistem otomasi',                 'https://images.unsplash.com/photo-1565793298595-6a879b1d9492?w=600&q=80', 'Gudang', 3),
('Pengiriman Laut Antar Pulau',         'Layanan kargo laut ke Kalimantan, Sulawesi, Papua',                'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=600&q=80', 'Laut', 4),
('Konstruksi Infrastruktur Jalan',      'Proyek pembangunan jalan tol sepanjang 45 km',                     'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=600&q=80', 'Konstruksi', 5),
('Sertifikasi ISO & K3',                'Komitmen keselamatan kerja bertaraf internasional',                'https://images.unsplash.com/photo-1577962917302-cd874c4e31d2?w=600&q=80', 'Sertifikasi', 6);

-- ============================================================
-- INDEX untuk performa query
-- ============================================================
CREATE INDEX idx_pesan_tanggal ON pesan(tanggal DESC);
CREATE INDEX idx_pesan_status  ON pesan(status);
CREATE INDEX idx_layanan_urutan ON layanan(urutan, aktif);
CREATE INDEX idx_galeri_urutan  ON galeri(urutan, aktif);
