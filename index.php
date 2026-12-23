<?php
/**
 * Halaman Utama – index.php
 * PT. KARYA MADINA JAYA GROUP – Versi Produksi (PHP/MySQL)
 * Dibuat oleh: Kelompok 2
 */
require_once __DIR__ . '/api/config.php';

// ---- Ambil data dari database ----
$db = getDB();

// Profil perusahaan
$profStmt = $db->query("SELECT kunci, nilai FROM profil ORDER BY id");
$profRows = $profStmt->fetchAll();
$profil   = [];
foreach ($profRows as $r) $profil[$r['kunci']] = $r['nilai'];

// Layanan aktif
$layStmt  = $db->query("SELECT * FROM layanan WHERE aktif=1 ORDER BY urutan ASC, id ASC");
$layanan  = $layStmt->fetchAll();

// Galeri aktif
$galStmt  = $db->query("SELECT * FROM galeri WHERE aktif=1 ORDER BY urutan ASC, id ASC LIMIT 12");
$galeri   = $galStmt->fetchAll();

// Shorthand & escape helpers
function p(string $key, array &$profil, string $def=''): string {
    return htmlspecialchars($profil[$key] ?? $def, ENT_QUOTES, 'UTF-8');
}
function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

$tahunBerdiri = (int)($profil['tahun'] ?? 2015);
$pengalaman   = date('Y') - $tahunBerdiri;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= p('nama',$profil,'PT. BILDAN BERJAYA') ?> – Logistik & Pembelian, Sewa Alat Berat</title>
  <meta name="description" content="<?= p('tagline',$profil) ?>" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

  <!-- ==============================  NAVBAR  ============================== -->
  <header class="navbar" id="navbar">
    <div class="container navbar__inner">
      <a href="index.php" class="navbar__logo">
        <div class="logo-icon"><i class="fas fa-industry"></i></div>
        <div class="logo-text">
          <span class="logo-main">BDN</span>
          <span class="logo-sub">GROUP</span>
        </div>
      </a>
      <nav class="navbar__menu" id="navMenu">
        <a href="#beranda"    class="nav-link">Beranda</a>
        <a href="#profil"     class="nav-link">Profil</a>
        <a href="#layanan"    class="nav-link">Layanan</a>
        <a href="#keunggulan" class="nav-link">Keunggulan</a>
        <a href="#galeri"     class="nav-link">Galeri</a>
        <a href="#kontak"     class="nav-link">Kontak</a>
        <a href="admin/login.php" class="nav-link nav-link--admin"><i class="fas fa-lock"></i> Admin</a>
      </nav>
      <div class="navbar__actions">
        <button class="dark-toggle" id="darkToggle" aria-label="Toggle dark mode">
          <i class="fas fa-sun" id="darkIcon"></i>
        </button>
        <button class="hamburger" id="hamburger" aria-label="Toggle menu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- ==============================  HERO  ============================== -->
  <section class="hero" id="beranda">
    <div class="hero__overlay"></div>
    <div class="hero__grid"></div>
    <div class="container hero__content">
      <div class="hero__badge" data-aos="fade-down" data-aos-delay="100">
        <i class="fas fa-shield-halved"></i> Terpercaya Sejak <?= $tahunBerdiri ?>
      </div>
      <h1 class="hero__title" data-aos="fade-up" data-aos-delay="200">
        <?php
          $tag = p('tagline',$profil,'Solusi Logistik & Alat Berat Terbaik Indonesia');
          $parts = explode('&', $tag);
          echo $parts[0];
          if (count($parts) > 1) echo ' &amp;<br /><span class="text-gold">'.trim($parts[1]).'</span>';
        ?>
      </h1>
      <p class="hero__desc" data-aos="fade-up" data-aos-delay="350">
        <?= p('deskripsi', $profil) ?>
      </p>
      <div class="hero__cta" data-aos="fade-up" data-aos-delay="500">
        <a href="#kontak" class="btn btn--golden">Hubungi Kami <i class="fas fa-arrow-right"></i></a>
        <a href="#layanan" class="btn btn--ghost">Lihat Layanan</a>
      </div>
      <div class="hero__stats" data-aos="fade-up" data-aos-delay="650">
        <div class="stat-item">
          <span class="stat-number"><?= $pengalaman ?>+</span>
          <span class="stat-label">Tahun Pengalaman</span>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
          <span class="stat-number">500+</span>
          <span class="stat-label">Proyek Selesai</span>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
          <span class="stat-number">120+</span>
          <span class="stat-label">Unit Armada</span>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
          <span class="stat-number">34</span>
          <span class="stat-label">Provinsi</span>
        </div>
      </div>
    </div>
    <a href="#profil" class="hero__scroll" aria-label="Scroll down">
      <i class="fas fa-chevron-down"></i>
    </a>
  </section>

  <!-- ==============================  PROFIL  ============================== -->
  <section class="section profil" id="profil">
    <div class="container">
      <div class="section-header" data-aos="fade-up">
        <span class="section-label">Tentang Kami</span>
        <h2 class="section-title">Profil Perusahaan</h2>
        <p class="section-desc">Lebih dari dua dekade kami hadir sebagai mitra andal industri logistik dan konstruksi di Indonesia.</p>
      </div>
      <div class="profil__grid">
        <div class="profil__visual" data-aos="fade-right" data-aos-delay="100">
          <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=600&q=80"
               alt="Operasional Bildan Group" loading="lazy" class="profil__img" />
          <div class="profil__badge-wrap">
            <div class="profil__badge"><i class="fas fa-award"></i><div><strong>ISO 9001:2015</strong><span>Sertifikasi Mutu</span></div></div>
            <div class="profil__badge"><i class="fas fa-shield-halved"></i><div><strong>K3 Kemnaker RI</strong><span>Sertifikasi K3</span></div></div>
          </div>
        </div>
        <div class="profil__info" data-aos="fade-left" data-aos-delay="150">
          <h3><?= p('nama',$profil) ?></h3>
          <p><?= p('deskripsi',$profil) ?></p>
          <div class="profil__vm">
            <div class="vm-card">
              <h4><i class="fas fa-eye"></i> Visi</h4>
              <p><?= p('visi',$profil) ?></p>
            </div>
            <div class="vm-card">
              <h4><i class="fas fa-bullseye"></i> Misi</h4>
              <p><?= p('misi',$profil) ?></p>
            </div>
          </div>
          <div class="profil__struktur">
            <h4>Struktur Organisasi</h4>
            <div class="struktur__grid">
              <div class="struktur-card"><div class="struktur-card__avatar"><i class="fas fa-user-tie"></i></div><div><h5>Direktur Utama</h5><span>Ir. Bildan Ferly Nugaraha, M.T.</span></div></div>
              <div class="struktur-card"><div class="struktur-card__avatar"><i class="fas fa-user"></i></div><div><h5>Dir. Operasional</h5><span>Budi Santoso, S.T.</span></div></div>
              <div class="struktur-card"><div class="struktur-card__avatar"><i class="fas fa-user"></i></div><div><h5>Dir. Keuangan</h5><span>Sari Indah, S.E., M.M.</span></div></div>
              <div class="struktur-card"><div class="struktur-card__avatar"><i class="fas fa-user"></i></div><div><h5>Manajer Logistik</h5><span>Hendra Wijaya, S.T.</span></div></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==============================  LAYANAN (dari DB)  ============================== -->
  <section class="section layanan" id="layanan">
    <div class="container">
      <div class="section-header" data-aos="fade-up">
        <span class="section-label">Apa yang Kami Tawarkan</span>
        <h2 class="section-title">Layanan Kami</h2>
        <p class="section-desc">Kami menyediakan layanan menyeluruh untuk mendukung setiap tahap proyek industri dan konstruksi Anda.</p>
      </div>
      <div class="layanan__grid">
        <?php foreach ($layanan as $idx => $lay): $delay = ($idx % 6 + 1) * 100; ?>
        <div class="layanan-card" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
          <div class="layanan-card__icon"><i class="<?= e($lay['ikon']) ?>"></i></div>
          <h3 class="layanan-card__title"><?= e($lay['nama']) ?></h3>
          <p class="layanan-card__desc"><?= e($lay['deskripsi']) ?></p>
          <a href="#kontak" class="layanan-card__link">Hubungi Kami <i class="fas fa-chevron-right"></i></a>
        </div>
        <?php endforeach; ?>
        <?php if (empty($layanan)): ?>
        <p style="color:#64748B;text-align:center;grid-column:1/-1;padding:32px 0;">
          Informasi layanan sedang diperbarui.
        </p>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- ==============================  KEUNGGULAN  ============================== -->
  <section class="section keunggulan" id="keunggulan">
    <div class="keunggulan__bg"></div>
    <div class="container">
      <div class="section-header section-header--light" data-aos="fade-up">
        <span class="section-label">Mengapa Memilih Kami</span>
        <h2 class="section-title">Keunggulan BIDLAN BERJAYA</h2>
        <p class="section-desc">Kami bukan sekadar penyedia layanan — kami adalah mitra strategis yang berkomitmen pada kesuksesan proyek Anda.</p>
      </div>
      <div class="keunggulan__grid">
        <div class="keunggulan-card" data-aos="zoom-in" data-aos-delay="100"><div class="keunggulan-card__icon"><i class="fas fa-truck-fast"></i></div><h3>Armada Modern & Terawat</h3><p>Seluruh unit diproduksi setelah 2018 dengan perawatan berkala terjadwal.</p></div>
        <div class="keunggulan-card" data-aos="zoom-in" data-aos-delay="200"><div class="keunggulan-card__icon"><i class="fas fa-tags"></i></div><h3>Harga Kompetitif</h3><p>Struktur harga transparan dan fleksibel, disesuaikan kebutuhan proyek Anda.</p></div>
        <div class="keunggulan-card" data-aos="zoom-in" data-aos-delay="300"><div class="keunggulan-card__icon"><i class="fas fa-headset"></i></div><h3>Dukungan 24/7</h3><p>Tim support siap dihubungi kapan saja untuk solusi cepat di lapangan.</p></div>
        <div class="keunggulan-card" data-aos="zoom-in" data-aos-delay="400"><div class="keunggulan-card__icon"><i class="fas fa-medal"></i></div><h3><?= $pengalaman ?> Tahun Berpengalaman</h3><p>Rekam jejak panjang bersama ratusan klien korporat dan BUMN nasional.</p></div>
        <div class="keunggulan-card" data-aos="zoom-in" data-aos-delay="500"><div class="keunggulan-card__icon"><i class="fas fa-certificate"></i></div><h3>Bersertifikasi ISO</h3><p>Sertifikasi ISO 9001:2015 dan K3 Kemnaker RI sebagai jaminan mutu tertinggi.</p></div>
        <div class="keunggulan-card" data-aos="zoom-in" data-aos-delay="600"><div class="keunggulan-card__icon"><i class="fas fa-map-location-dot"></i></div><h3>Jangkauan Nasional</h3><p>Kantor di 8 kota besar dan mitra di 34 provinsi Indonesia.</p></div>
      </div>
    </div>
  </section>

  <!-- ==============================  GALERI (dari DB)  ============================== -->
  <section class="section galeri" id="galeri">
    <div class="container">
      <div class="section-header" data-aos="fade-up">
        <span class="section-label">Portofolio Kami</span>
        <h2 class="section-title">Galeri Proyek</h2>
        <p class="section-desc">Dokumentasi sebagian proyek yang telah berhasil kami selesaikan bersama klien terpercaya.</p>
      </div>
      <div class="galeri__grid">
        <?php foreach ($galeri as $idx => $foto):
          $isLarge = $idx === 0 || $idx === 5;
          $delay   = ($idx % 6) * 50 + 100;
        ?>
        <div class="galeri-item <?= $isLarge ? 'galeri-item--large' : '' ?>" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
          <img src="<?= e($foto['url_gambar']) ?>" alt="<?= e($foto['judul']) ?>" loading="lazy"
               onerror="this.src='https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=600&q=80'" />
          <div class="galeri-item__overlay">
            <span class="galeri-item__tag"><?= e($foto['kategori']) ?></span>
            <h4><?= e($foto['judul']) ?></h4>
            <?php if ($foto['deskripsi']): ?>
            <p><?= e($foto['deskripsi']) ?></p>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($galeri)): ?>
        <p style="color:#64748B;text-align:center;grid-column:1/-1;padding:32px 0;">
          Galeri sedang diperbarui.
        </p>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- ==============================  KLIEN  ============================== -->
  <section class="section klien">
    <div class="container">
      <div class="section-header" data-aos="fade-up">
        <span class="section-label">Kepercayaan Klien</span>
        <h2 class="section-title">Mitra & Klien Kami</h2>
      </div>
      <div class="klien__track" data-aos="fade-up" data-aos-delay="100">
        <div class="klien__inner">
          <?php
          $klien = ['PLN Persero','Waskita Karya','Pertamina EP','Adaro Energy','Hutama Karya','Bukit Asam','Wijaya Karya','Semen Padang'];
          foreach (array_merge($klien, $klien) as $k):
          ?><div class="klien-logo"><?= e($k) ?></div><?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ==============================  KONTAK  ============================== -->
  <section class="section kontak" id="kontak">
    <div class="container">
      <div class="section-header" data-aos="fade-up">
        <span class="section-label">Hubungi Kami</span>
        <h2 class="section-title">Konsultasikan Kebutuhan Anda</h2>
        <p class="section-desc">Tim kami siap merespons dalam 1×24 jam. Sampaikan kebutuhan proyek Anda, dan kami akan memberikan penawaran terbaik.</p>
      </div>
      <div class="kontak__grid">
        <div class="kontak__form-wrap" data-aos="fade-right" data-aos-delay="100">
          <form class="kontak-form" id="kontakForm" novalidate>
            <div class="form-row">
              <div class="form-group">
                <label for="nama">Nama Lengkap <span>*</span></label>
                <input type="text" id="nama" name="nama" placeholder="Masukkan nama Anda" autocomplete="name" />
                <span class="form-error" id="err-nama"></span>
              </div>
              <div class="form-group">
                <label for="telepon">Nomor Telepon <span>*</span></label>
                <input type="tel" id="telepon" name="telepon" placeholder="+62 8xx xxxx xxxx" autocomplete="tel" />
                <span class="form-error" id="err-telepon"></span>
              </div>
            </div>
            <div class="form-group">
              <label for="email">Email <span>*</span></label>
              <input type="email" id="email" name="email" placeholder="email@perusahaan.com" autocomplete="email" />
              <span class="form-error" id="err-email"></span>
            </div>
            <div class="form-group">
              <label for="layanan">Jenis Layanan</label>
              <select id="layanan" name="layanan">
                <option value="">-- Pilih Layanan --</option>
                <?php foreach ($layanan as $lay): ?>
                <option value="<?= e($lay['nama']) ?>"><?= e($lay['nama']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label for="pesan">Pesan / Deskripsi Proyek <span>*</span></label>
              <textarea id="pesan" name="pesan" rows="5" placeholder="Ceritakan kebutuhan proyek Anda secara singkat..."></textarea>
              <span class="form-error" id="err-pesan"></span>
            </div>
            <button type="submit" class="btn btn--primary btn--full">
              <i class="fas fa-paper-plane"></i> Kirim Pesan
            </button>
          </form>
        </div>
        <div class="kontak__info" data-aos="fade-left" data-aos-delay="200">
          <div class="info-card">
            <div class="info-item">
              <div class="info-icon"><i class="fas fa-location-dot"></i></div>
              <div><h4>Kantor Pusat</h4><p><?= p('alamat',$profil) ?></p></div>
            </div>
            <div class="info-item">
              <div class="info-icon"><i class="fas fa-phone"></i></div>
              <div><h4>Telepon</h4><p><?= p('telepon',$profil) ?></p></div>
            </div>
            <div class="info-item">
              <div class="info-icon"><i class="fas fa-envelope"></i></div>
              <div><h4>Email</h4><p><?= p('email',$profil) ?></p></div>
            </div>
            <div class="info-item">
              <div class="info-icon"><i class="fas fa-clock"></i></div>
              <div><h4>Jam Operasional</h4><p>Senin – Jumat: 08:00–17:00 WIB<br />Sabtu: 08:00–13:00 WIB</p></div>
            </div>
          </div>
          <?php
            $wa  = preg_replace('/\D/','',$profil['whatsapp'] ?? '6281234567890');
            $msg = urlencode('Halo Bildan Group, saya ingin bertanya tentang layanan Anda.');
          ?>
          <a href="https://wa.me/<?= e($wa) ?>?text=<?= $msg ?>"
             class="btn btn--golden" style="width:100%;justify-content:center;text-decoration:none;margin-top:16px;"
             target="_blank" rel="noopener">
            <i class="fab fa-whatsapp"></i> Chat WhatsApp
          </a>
          <div class="kontak__map" style="margin-top:20px;">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3972.4!2d105.2673!3d-5.3971!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sBandar+Lampung!5e0!3m2!1sid!2sid!4v1"
              width="100%" height="220" style="border:0;border-radius:12px;" allowfullscreen="" loading="lazy"
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==============================  FOOTER  ============================== -->
  <footer class="footer">
    <div class="container footer__inner">
      <div class="footer__top">
        <div class="footer__brand">
          <div class="navbar__logo" style="margin-bottom:16px;">
            <div class="logo-icon"><i class="fas fa-industry"></i></div>
            <div class="logo-text"><span class="logo-main">BDN</span><span class="logo-sub">GROUP</span></div>
          </div>
          <p class="footer__tagline">Mitra logistik dan alat berat terpercaya sejak <?= $tahunBerdiri ?>. Kami menggerakkan Indonesia.</p>
          <div class="footer__socials">
            <?php $wa2 = preg_replace('/\D/','',$profil['whatsapp'] ?? '6281234567890'); ?>
            <a href="https://wa.me/<?= e($wa2) ?>" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
          </div>
        </div>
        <div class="footer__nav">
          <h4>Navigasi</h4>
          <ul>
            <li><a href="#beranda">Beranda</a></li>
            <li><a href="#profil">Profil</a></li>
            <li><a href="#keunggulan">Keunggulan</a></li>
            <li><a href="#galeri">Galeri</a></li>
            <li><a href="#kontak">Kontak</a></li>
          </ul>
        </div>
        <div class="footer__nav">
          <h4>Layanan</h4>
          <ul>
            <?php foreach (array_slice($layanan,0,6) as $lay): ?>
            <li><a href="#layanan"><?= e($lay['nama']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="footer__contact">
          <h4>Kontak</h4>
          <p><i class="fas fa-location-dot"></i> <?= p('alamat',$profil) ?></p>
          <p><i class="fas fa-phone"></i> <?= p('telepon',$profil) ?></p>
          <p><i class="fas fa-envelope"></i> <?= p('email',$profil) ?></p>
        </div>
      </div>
      <div class="footer__bottom">
        <p>&copy; <?= date('Y') ?> <?= p('nama',$profil,'PT. BILDAN Berajaya Group') ?>. Semua hak dilindungi.</p>
        <p class="footer__credits">Dibuat dengan <i class="fas fa-heart text-gold"></i> oleh <strong>Kelompok 2</strong> – Program Studi Sistem Teknologi Informasi</p>
      </div>
    </div>
  </footer>

  <!-- Toast Notifikasi -->
  <div class="toast" id="toast"></div>
  <!-- Back to Top -->
  <button class="back-to-top" id="backToTop" aria-label="Kembali ke atas">
    <i class="fas fa-chevron-up"></i>
  </button>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script src="js/main.js"></script>
</body>
</html>
