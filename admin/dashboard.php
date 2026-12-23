<?php
/**
 * Dashboard Admin – dashboard.php
 * Panel admin produksi dengan CRUD Layanan, Galeri, Pesan
 * Dibuat oleh: Kelompok 2
 */
require_once __DIR__ . '/../api/config.php';
requireAuth();

$adminNama = htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin');
$adminUser = htmlspecialchars($_SESSION['admin_username'] ?? 'admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Admin – bildanGroup</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="../css/style.css" />
  <style>
    body{margin:0;background:#f0f4f8;font-family:'Work Sans',sans-serif;}
    /* Badge & util */
    .badge-new{background:#dcfce7;color:#166534;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;}
    .badge-baru{background:#dbeafe;color:#1e40af;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;}
    .badge-dibaca{background:#fef9c3;color:#854d0e;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;}
    .badge-dibalas{background:#dcfce7;color:#166534;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;}
    .empty-state{text-align:center;padding:48px 24px;color:#94A3B8;font-size:15px;}
    .empty-state i{font-size:40px;display:block;margin-bottom:12px;}
    .alert-box{display:none;align-items:center;gap:8px;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:14px;}
    .alert-box.show{display:flex;}
    .alert-success{background:#dcfce7;border:1px solid #bbf7d0;color:#166534;}
    .alert-danger{background:#fee2e2;border:1px solid #fecaca;color:#dc2626;}
    .topbar-user{display:flex;align-items:center;gap:10px;font-size:14px;font-weight:600;color:#0F172A;}
    .topbar-user .avatar{width:36px;height:36px;border-radius:50%;background:#083852;color:#FFC157;display:flex;align-items:center;justify-content:center;font-size:16px;}
    /* Modal */
    .modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1000;align-items:center;justify-content:center;padding:16px;}
    .modal-overlay.active{display:flex;}
    .modal-box{background:#fff;border-radius:16px;padding:32px;width:100%;max-width:560px;max-height:90vh;overflow-y:auto;position:relative;}
    .modal-box h3{margin:0 0 24px;font-size:20px;color:#0F172A;}
    .modal-close{position:absolute;top:16px;right:16px;background:none;border:none;font-size:20px;cursor:pointer;color:#64748B;}
    .modal-close:hover{color:#0F172A;}
    /* Tabel aksi */
    .btn-aksi{background:none;border:none;cursor:pointer;padding:4px 8px;border-radius:6px;font-size:13px;transition:.15s;}
    .btn-edit{background:#dbeafe;color:#1e40af;}.btn-edit:hover{background:#bfdbfe;}
    .btn-hapus{background:#fee2e2;color:#dc2626;}.btn-hapus:hover{background:#fecaca;}
    /* Gambar thumbnail */
    .thumb{width:56px;height:40px;object-fit:cover;border-radius:6px;vertical-align:middle;}
    /* Tab filter pesan */
    .filter-tabs{display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;}
    .filter-tab{padding:6px 14px;border-radius:20px;border:1px solid #e2e8f0;background:#fff;cursor:pointer;font-family:'Work Sans',sans-serif;font-size:13px;font-weight:600;color:#64748B;transition:.15s;}
    .filter-tab.active{background:#083852;color:#fff;border-color:#083852;}
    /* Upload preview */
    .img-preview{width:100%;max-height:180px;object-fit:cover;border-radius:8px;margin-top:8px;display:none;}
    .img-preview.show{display:block;}
    /* Stat cards tambahan */
    .stat-card__icon--purple{background:#f3e8ff;color:#7c3aed;}
    /* Pagination */
    .pagination{display:flex;gap:6px;align-items:center;justify-content:flex-end;margin-top:16px;flex-wrap:wrap;}
    .page-btn{padding:6px 12px;border-radius:6px;border:1px solid #e2e8f0;background:#fff;cursor:pointer;font-family:'Work Sans',sans-serif;font-size:13px;font-weight:600;color:#0F172A;}
    .page-btn.active{background:#083852;color:#fff;border-color:#083852;}
    .page-btn:disabled{opacity:.4;cursor:not-allowed;}
  </style>
</head>
<body>

<div class="admin-layout">

  <!-- ======================== SIDEBAR ======================== -->
  <aside class="admin-sidebar">
    <div class="sidebar-logo">
      <div class="navbar__logo">
        <div class="logo-icon" style="width:38px;height:38px;font-size:17px;">
          <i class="fas fa-industry"></i>
        </div>
        <div class="logo-text">
          <span class="logo-main" style="font-size:18px;">KMJ</span>
          <span class="logo-sub" style="font-size:9px;">ADMIN PANEL</span>
        </div>
      </div>
    </div>

    <nav class="sidebar-nav">
      <a class="sidebar-link active" data-panel="dashboard" href="#" onclick="showPanel('dashboard');return false;">
        <i class="fas fa-gauge-high"></i> Dashboard
      </a>
      <a class="sidebar-link" data-panel="pesan" href="#" onclick="showPanel('pesan');return false;">
        <i class="fas fa-envelope"></i> Pesan Masuk
        <span class="badge-new" id="pesanBadge" style="margin-left:auto;">0</span>
      </a>
      <a class="sidebar-link" data-panel="layanan" href="#" onclick="showPanel('layanan');return false;">
        <i class="fas fa-cogs"></i> Kelola Layanan
      </a>
      <a class="sidebar-link" data-panel="galeri" href="#" onclick="showPanel('galeri');return false;">
        <i class="fas fa-images"></i> Kelola Galeri
      </a>
      <a class="sidebar-link" data-panel="profil" href="#" onclick="showPanel('profil');return false;">
        <i class="fas fa-building"></i> Edit Profil
      </a>
      <a class="sidebar-link" data-panel="password" href="#" onclick="showPanel('password');return false;">
        <i class="fas fa-key"></i> Ubah Password
      </a>
      <a class="sidebar-link" href="../index.php" target="_blank">
        <i class="fas fa-globe"></i> Lihat Website
      </a>
    </nav>

    <div class="sidebar-logout">
      <a href="logout.php" onclick="return confirm('Yakin ingin keluar?')" class="btn btn--golden btn--sm" style="width:100%;justify-content:center;text-decoration:none;">
        <i class="fas fa-right-from-bracket"></i> Keluar
      </a>
    </div>
  </aside>

  <!-- ======================== MAIN ======================== -->
  <main class="admin-main">
    <div class="admin-topbar">
      <h1 id="pageTitle">Dashboard</h1>
      <div class="topbar-user">
        <div class="avatar"><i class="fas fa-user"></i></div>
        <span><?= $adminNama ?></span>
      </div>
    </div>

    <div class="admin-content">

      <!-- ==================== PANEL: DASHBOARD ==================== -->
      <div class="admin-panel active" id="panel-dashboard">
        <div class="stat-cards">
          <div class="stat-card">
            <div class="stat-card__icon stat-card__icon--blue"><i class="fas fa-envelope"></i></div>
            <div><h3 id="statTotal">–</h3><p>Total Pesan</p></div>
          </div>
          <div class="stat-card">
            <div class="stat-card__icon stat-card__icon--gold"><i class="fas fa-bell"></i></div>
            <div><h3 id="statBaru">–</h3><p>Pesan Baru</p></div>
          </div>
          <div class="stat-card">
            <div class="stat-card__icon stat-card__icon--green"><i class="fas fa-cogs"></i></div>
            <div><h3 id="statLayanan">–</h3><p>Layanan Aktif</p></div>
          </div>
          <div class="stat-card">
            <div class="stat-card__icon stat-card__icon--purple"><i class="fas fa-images"></i></div>
            <div><h3 id="statGaleri">–</h3><p>Foto Galeri</p></div>
          </div>
        </div>

        <div class="admin-table-wrap">
          <h2><i class="fas fa-clock" style="color:#FFC157;margin-right:8px;"></i>Pesan Terbaru (5)</h2>
          <table class="admin-table">
            <thead><tr><th>Nama</th><th>Email</th><th>Layanan</th><th>Status</th><th>Tanggal</th></tr></thead>
            <tbody id="dashPesanBody">
              <tr><td colspan="5"><div class="empty-state"><i class="fas fa-inbox"></i>Memuat…</div></td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- ==================== PANEL: PESAN ==================== -->
      <div class="admin-panel" id="panel-pesan">
        <div class="admin-table-wrap">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;flex-wrap:wrap;gap:12px;">
            <h2 style="margin:0;"><i class="fas fa-envelope" style="color:#FFC157;margin-right:8px;"></i>Pesan Masuk</h2>
            <button onclick="hapusSemua()" class="btn btn--sm" style="background:#fee2e2;color:#dc2626;border:none;cursor:pointer;font-family:'Work Sans',sans-serif;">
              <i class="fas fa-trash"></i> Hapus Semua
            </button>
          </div>
          <div class="filter-tabs">
            <button class="filter-tab active" onclick="setPesanFilter('')">Semua</button>
            <button class="filter-tab" onclick="setPesanFilter('baru')">Baru</button>
            <button class="filter-tab" onclick="setPesanFilter('dibaca')">Dibaca</button>
            <button class="filter-tab" onclick="setPesanFilter('dibalas')">Dibalas</button>
          </div>
          <table class="admin-table">
            <thead><tr><th>#</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Layanan</th><th>Pesan</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody id="pesanTableBody">
              <tr><td colspan="9"><div class="empty-state"><i class="fas fa-inbox"></i>Memuat…</div></td></tr>
            </tbody>
          </table>
          <div class="pagination" id="pesanPagination"></div>
        </div>
      </div>

      <!-- ==================== PANEL: LAYANAN ==================== -->
      <div class="admin-panel" id="panel-layanan">
        <div class="admin-table-wrap">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
            <h2 style="margin:0;"><i class="fas fa-cogs" style="color:#FFC157;margin-right:8px;"></i>Kelola Layanan</h2>
            <button onclick="openLayananModal()" class="btn btn--golden btn--sm">
              <i class="fas fa-plus"></i> Tambah Layanan
            </button>
          </div>
          <div id="alertLayanan" class="alert-box alert-success"></div>
          <table class="admin-table">
            <thead><tr><th>#</th><th>Ikon</th><th>Nama Layanan</th><th>Deskripsi</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody id="layananTableBody">
              <tr><td colspan="7"><div class="empty-state"><i class="fas fa-cogs"></i>Memuat…</div></td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- ==================== PANEL: GALERI ==================== -->
      <div class="admin-panel" id="panel-galeri">
        <div class="admin-table-wrap">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
            <h2 style="margin:0;"><i class="fas fa-images" style="color:#FFC157;margin-right:8px;"></i>Kelola Galeri</h2>
            <button onclick="openGaleriModal()" class="btn btn--golden btn--sm">
              <i class="fas fa-plus"></i> Tambah Foto
            </button>
          </div>
          <div id="alertGaleri" class="alert-box alert-success"></div>
          <table class="admin-table">
            <thead><tr><th>#</th><th>Foto</th><th>Judul</th><th>Kategori</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody id="galeriTableBody">
              <tr><td colspan="7"><div class="empty-state"><i class="fas fa-images"></i>Memuat…</div></td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- ==================== PANEL: PROFIL ==================== -->
      <div class="admin-panel" id="panel-profil">
        <div class="profil-form">
          <h2><i class="fas fa-building" style="color:#FFC157;margin-right:8px;"></i>Edit Profil Perusahaan</h2>
          <div id="alertProfil" class="alert-box alert-success"></div>
          <form id="profilForm" novalidate>
            <div class="form-group"><label>Nama Perusahaan</label><input type="text" id="pNama" /></div>
            <div class="form-group"><label>Tagline / Slogan</label><input type="text" id="pTagline" /></div>
            <div class="form-group"><label>Tahun Berdiri</label><input type="number" id="pTahun" min="1900" max="2099" /></div>
            <div class="form-group"><label>Deskripsi Singkat</label><textarea id="pDeskripsi" rows="3"></textarea></div>
            <div class="form-group"><label>Visi</label><textarea id="pVisi" rows="3"></textarea></div>
            <div class="form-group"><label>Misi</label><textarea id="pMisi" rows="4"></textarea></div>
            <div class="form-group"><label>Alamat Lengkap</label><textarea id="pAlamat" rows="2"></textarea></div>
            <div class="form-group"><label>Nomor Telepon</label><input type="text" id="pTelepon" /></div>
            <div class="form-group"><label>Email</label><input type="email" id="pEmail" /></div>
            <div class="form-group"><label>Nomor WhatsApp (format: 628xxx)</label><input type="text" id="pWhatsapp" /></div>
            <div style="display:flex;gap:12px;flex-wrap:wrap;">
              <button type="submit" class="btn btn--golden"><i class="fas fa-save"></i> Simpan Profil</button>
              <button type="button" onclick="loadProfil()" class="btn btn--ghost"><i class="fas fa-rotate-left"></i> Reset</button>
            </div>
          </form>
        </div>
      </div>

      <!-- ==================== PANEL: PASSWORD ==================== -->
      <div class="admin-panel" id="panel-password">
        <div class="profil-form" style="max-width:480px;">
          <h2><i class="fas fa-key" style="color:#FFC157;margin-right:8px;"></i>Ubah Password Admin</h2>
          <div id="alertPassword" class="alert-box"></div>
          <form id="passwordForm" novalidate>
            <div class="form-group">
              <label>Password Saat Ini</label>
              <input type="password" id="pwdLama" autocomplete="current-password" />
            </div>
            <div class="form-group">
              <label>Password Baru (minimal 8 karakter)</label>
              <input type="password" id="pwdBaru" autocomplete="new-password" />
            </div>
            <div class="form-group">
              <label>Konfirmasi Password Baru</label>
              <input type="password" id="pwdKonfirmasi" autocomplete="new-password" />
            </div>
            <button type="submit" class="btn btn--golden"><i class="fas fa-save"></i> Ubah Password</button>
          </form>
        </div>
      </div>

    </div><!-- /admin-content -->
  </main>
</div><!-- /admin-layout -->

<!-- ===================== MODAL: LAYANAN ===================== -->
<div class="modal-overlay" id="modalLayanan">
  <div class="modal-box">
    <button class="modal-close" onclick="closeModal('modalLayanan')"><i class="fas fa-xmark"></i></button>
    <h3 id="modalLayananTitle">Tambah Layanan</h3>
    <form id="formLayanan" novalidate>
      <input type="hidden" id="lId" value="0" />
      <div class="form-group">
        <label>Nama Layanan *</label>
        <input type="text" id="lNama" placeholder="cth: Sewa Excavator" />
      </div>
      <div class="form-group">
        <label>Deskripsi *</label>
        <textarea id="lDeskripsi" rows="3" placeholder="Deskripsi singkat layanan…"></textarea>
      </div>
      <div class="form-group">
        <label>Ikon Font Awesome (cth: fas fa-tractor)</label>
        <input type="text" id="lIkon" placeholder="fas fa-cogs" />
      </div>
      <div class="form-row" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div class="form-group">
          <label>Urutan Tampil</label>
          <input type="number" id="lUrutan" value="0" min="0" />
        </div>
        <div class="form-group">
          <label>Status</label>
          <select id="lAktif" style="width:100%;padding:12px 16px;border:1px solid #e2e8f0;border-radius:8px;font-family:'Work Sans',sans-serif;font-size:15px;">
            <option value="1">Aktif</option>
            <option value="0">Nonaktif</option>
          </select>
        </div>
      </div>
      <div style="display:flex;gap:12px;margin-top:8px;">
        <button type="submit" class="btn btn--golden"><i class="fas fa-save"></i> Simpan</button>
        <button type="button" onclick="closeModal('modalLayanan')" class="btn btn--ghost">Batal</button>
      </div>
    </form>
  </div>
</div>

<!-- ===================== MODAL: GALERI ===================== -->
<div class="modal-overlay" id="modalGaleri">
  <div class="modal-box">
    <button class="modal-close" onclick="closeModal('modalGaleri')"><i class="fas fa-xmark"></i></button>
    <h3 id="modalGaleriTitle">Tambah Foto Galeri</h3>
    <form id="formGaleri" novalidate enctype="multipart/form-data">
      <input type="hidden" id="gId" value="0" />
      <div class="form-group">
        <label>Judul Foto *</label>
        <input type="text" id="gJudul" placeholder="cth: Proyek Tambang Kalimantan" />
      </div>
      <div class="form-group">
        <label>Deskripsi</label>
        <input type="text" id="gDeskripsi" placeholder="Keterangan singkat…" />
      </div>
      <div class="form-row" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div class="form-group">
          <label>Kategori</label>
          <input type="text" id="gKategori" placeholder="Tambang / Konstruksi…" />
        </div>
        <div class="form-group">
          <label>Urutan Tampil</label>
          <input type="number" id="gUrutan" value="0" min="0" />
        </div>
      </div>
      <div class="form-group">
        <label>URL Gambar (Unsplash / CDN)</label>
        <input type="url" id="gUrlGambar" placeholder="https://images.unsplash.com/…" />
      </div>
      <div class="form-group">
        <label>– atau – Upload Gambar Lokal (JPEG/PNG/WebP, maks 5 MB)</label>
        <input type="file" id="gFile" accept="image/jpeg,image/png,image/webp"
          style="width:100%;font-size:14px;padding:8px 0;" />
        <img id="gPreview" class="img-preview" alt="Preview" />
      </div>
      <div class="form-group">
        <label>Status</label>
        <select id="gAktif" style="width:100%;padding:12px 16px;border:1px solid #e2e8f0;border-radius:8px;font-family:'Work Sans',sans-serif;font-size:15px;">
          <option value="1">Aktif</option>
          <option value="0">Nonaktif</option>
        </select>
      </div>
      <div style="display:flex;gap:12px;margin-top:8px;">
        <button type="submit" class="btn btn--golden"><i class="fas fa-save"></i> Simpan</button>
        <button type="button" onclick="closeModal('modalGaleri')" class="btn btn--ghost">Batal</button>
      </div>
    </form>
  </div>
</div>

<!-- ===================== MODAL: DETAIL PESAN ===================== -->
<div class="modal-overlay" id="modalPesan">
  <div class="modal-box">
    <button class="modal-close" onclick="closeModal('modalPesan')"><i class="fas fa-xmark"></i></button>
    <h3>Detail Pesan</h3>
    <div id="detailPesanContent"></div>
  </div>
</div>

<script>
// ============================================================
// PANEL NAVIGATION
// ============================================================
const PANELS = ['dashboard','pesan','layanan','galeri','profil','password'];

function showPanel(name) {
  PANELS.forEach(p => {
    document.getElementById('panel-'+p)?.classList.remove('active');
    document.querySelector(`[data-panel="${p}"]`)?.classList.remove('active');
  });
  document.getElementById('panel-'+name)?.classList.add('active');
  document.querySelector(`[data-panel="${name}"]`)?.classList.add('active');
  const titles = {
    dashboard:'Dashboard',pesan:'Pesan Masuk',layanan:'Kelola Layanan',
    galeri:'Kelola Galeri',profil:'Edit Profil Perusahaan',password:'Ubah Password'
  };
  document.getElementById('pageTitle').textContent = titles[name] || name;
  if (name === 'pesan')    loadPesan();
  if (name === 'layanan')  loadLayanan();
  if (name === 'galeri')   loadGaleri();
  if (name === 'profil')   loadProfil();
  if (name === 'dashboard') loadDashboard();
}

// ============================================================
// MODAL HELPERS
// ============================================================
function openModal(id)  { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }
document.querySelectorAll('.modal-overlay').forEach(m => {
  m.addEventListener('click', e => { if (e.target === m) m.classList.remove('active'); });
});

function showAlert(elId, msg, type='success') {
  const el = document.getElementById(elId);
  if (!el) return;
  el.className = `alert-box alert-${type} show`;
  el.innerHTML = `<i class="fas fa-${type==='success'?'circle-check':'circle-exclamation'}"></i> ${msg}`;
  setTimeout(()=>el.classList.remove('show'), 4000);
}

function esc(s) {
  return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}

// ============================================================
// FETCH HELPER
// ============================================================
async function apiFetch(url, options={}) {
  const res  = await fetch(url, options);
  return res.json();
}

// ============================================================
// DASHBOARD
// ============================================================
async function loadDashboard() {
  // Stats pesan
  try {
    const d = await apiFetch('../api/get_pesan.php?limit=5');
    if (d.sukses) {
      document.getElementById('statTotal').textContent  = d.stats.total  ?? '–';
      document.getElementById('statBaru').textContent   = d.stats.baru   ?? '0';
      document.getElementById('pesanBadge').textContent = d.stats.baru   ?? '0';
      // 5 pesan terbaru
      const tbody = document.getElementById('dashPesanBody');
      if (!d.data.length) {
        tbody.innerHTML = '<tr><td colspan="5"><div class="empty-state"><i class="fas fa-inbox"></i>Belum ada pesan.</div></td></tr>';
      } else {
        tbody.innerHTML = d.data.slice(0,5).map(p=>`
          <tr>
            <td>${esc(p.nama)}</td>
            <td>${esc(p.email)}</td>
            <td>${esc(p.layanan)}</td>
            <td><span class="badge-${esc(p.status)}">${esc(p.status)}</span></td>
            <td style="white-space:nowrap;">${esc(p.tanggal)}</td>
          </tr>`).join('');
      }
    }
  } catch(_) {}

  // Stats layanan
  try {
    const l = await apiFetch('../api/crud_layanan.php?action=list&aktif=1');
    if (l.sukses) document.getElementById('statLayanan').textContent = l.data.length;
  } catch(_) {}

  // Stats galeri
  try {
    const g = await apiFetch('../api/crud_galeri.php?action=list');
    if (g.sukses) document.getElementById('statGaleri').textContent = g.data.length;
  } catch(_) {}
}

// ============================================================
// PESAN MASUK
// ============================================================
let pesanPage=1, pesanStatus='';

function setPesanFilter(s) {
  pesanStatus = s;
  pesanPage   = 1;
  document.querySelectorAll('.filter-tab').forEach(t=>{
    const val = t.textContent.trim().toLowerCase().replace('semua','');
    t.classList.toggle('active', s===val || (s===''&&val==='semua')||
      (s==='baru'&&val==='baru')||(s==='dibaca'&&val==='dibaca')||(s==='dibalas'&&val==='dibalas'));
  });
  loadPesan();
}

async function loadPesan(page=1) {
  pesanPage = page;
  const url = `../api/get_pesan.php?page=${page}&limit=15${pesanStatus?'&status='+pesanStatus:''}`;
  try {
    const d = await apiFetch(url);
    const tbody = document.getElementById('pesanTableBody');
    if (!d.sukses || !d.data.length) {
      tbody.innerHTML = '<tr><td colspan="9"><div class="empty-state"><i class="fas fa-inbox"></i>Tidak ada pesan.</div></td></tr>';
      document.getElementById('pesanPagination').innerHTML = '';
      return;
    }
    tbody.innerHTML = d.data.map((p,i)=>`
      <tr id="pesanRow-${p.id}">
        <td>${(page-1)*15+i+1}</td>
        <td>${esc(p.nama)}</td>
        <td style="font-size:13px;">${esc(p.email)}</td>
        <td style="font-size:13px;">${esc(p.telepon)}</td>
        <td>${esc(p.layanan)}</td>
        <td style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="${esc(p.pesan)}">${esc(p.pesan.substring(0,40))}…</td>
        <td><span class="badge-${esc(p.status)}">${esc(p.status)}</span></td>
        <td style="white-space:nowrap;font-size:13px;">${esc(p.tanggal)}</td>
        <td>
          <button class="btn-aksi btn-edit" onclick="detailPesan(${JSON.stringify(p).replace(/"/g,'&quot;')})" title="Detail"><i class="fas fa-eye"></i></button>
          <button class="btn-aksi btn-hapus" onclick="hapusPesan(${p.id})" title="Hapus"><i class="fas fa-trash"></i></button>
        </td>
      </tr>`).join('');

    // Pagination
    const meta = d.meta;
    const pg   = document.getElementById('pesanPagination');
    let html = '';
    if (meta.total_pages > 1) {
      html += `<button class="page-btn" onclick="loadPesan(${meta.page-1})" ${meta.page<=1?'disabled':''}>‹</button>`;
      for (let x=1;x<=meta.total_pages;x++) {
        html += `<button class="page-btn ${x===meta.page?'active':''}" onclick="loadPesan(${x})">${x}</button>`;
      }
      html += `<button class="page-btn" onclick="loadPesan(${meta.page+1})" ${meta.page>=meta.total_pages?'disabled':''}>›</button>`;
    }
    pg.innerHTML = html;

    document.getElementById('pesanBadge').textContent = d.stats?.baru ?? 0;
    document.getElementById('statBaru').textContent   = d.stats?.baru ?? 0;
  } catch(_) {
    document.getElementById('pesanTableBody').innerHTML =
      '<tr><td colspan="9"><div class="empty-state"><i class="fas fa-exclamation-circle"></i>Gagal memuat pesan.</div></td></tr>';
  }
}

function detailPesan(p) {
  document.getElementById('detailPesanContent').innerHTML = `
    <table style="width:100%;border-collapse:collapse;font-size:15px;">
      <tr><td style="padding:8px 0;font-weight:700;width:120px;">Nama</td><td>${esc(p.nama)}</td></tr>
      <tr><td style="padding:8px 0;font-weight:700;">Email</td><td>${esc(p.email)}</td></tr>
      <tr><td style="padding:8px 0;font-weight:700;">Telepon</td><td>${esc(p.telepon)}</td></tr>
      <tr><td style="padding:8px 0;font-weight:700;">Layanan</td><td>${esc(p.layanan)}</td></tr>
      <tr><td style="padding:8px 0;font-weight:700;">Pesan</td><td style="white-space:pre-wrap;">${esc(p.pesan)}</td></tr>
      <tr><td style="padding:8px 0;font-weight:700;">Tanggal</td><td>${esc(p.tanggal)}</td></tr>
      <tr><td style="padding:8px 0;font-weight:700;">Status</td><td><span class="badge-${esc(p.status)}">${esc(p.status)}</span></td></tr>
    </table>
    <div style="margin-top:20px;display:flex;gap:10px;">
      <a href="mailto:${esc(p.email)}" class="btn btn--golden btn--sm"><i class="fas fa-envelope"></i> Balas Email</a>
      <a href="https://wa.me/${esc(p.telepon.replace(/\D/g,''))}" target="_blank" class="btn btn--ghost btn--sm" style="background:#dcfce7;color:#166534;border-color:#bbf7d0;"><i class="fab fa-whatsapp"></i> WhatsApp</a>
    </div>`;
  openModal('modalPesan');
}

async function hapusPesan(id) {
  if (!confirm('Hapus pesan ini?')) return;
  const fd = new FormData();
  fd.append('id', id);
  const d = await apiFetch('../api/hapus_pesan.php', { method:'POST', body:fd });
  if (d.sukses) { document.getElementById('pesanRow-'+id)?.remove(); }
  else alert(d.pesan);
}

async function hapusSemua() {
  if (!confirm('Hapus SEMUA pesan? Tindakan ini tidak dapat dibatalkan.')) return;
  const rows = document.querySelectorAll('[id^="pesanRow-"]');
  const ids  = Array.from(rows).map(r=>r.id.replace('pesanRow-',''));
  if (!ids.length) return;
  const fd = new FormData();
  ids.forEach(id=>fd.append('ids[]',id));
  const d = await apiFetch('../api/hapus_pesan.php', { method:'POST', body:fd });
  if (d.sukses) loadPesan(); else alert(d.pesan);
}

// ============================================================
// LAYANAN CRUD
// ============================================================
async function loadLayanan() {
  try {
    const d = await apiFetch('../api/crud_layanan.php?action=list');
    const tbody = document.getElementById('layananTableBody');
    if (!d.sukses || !d.data.length) {
      tbody.innerHTML = '<tr><td colspan="7"><div class="empty-state"><i class="fas fa-cogs"></i>Belum ada layanan.</div></td></tr>';
      return;
    }
    tbody.innerHTML = d.data.map((l,i)=>`
      <tr id="layananRow-${l.id}">
        <td>${i+1}</td>
        <td><i class="${esc(l.ikon)}" style="font-size:20px;color:#FFC157;"></i></td>
        <td style="font-weight:600;">${esc(l.nama)}</td>
        <td style="font-size:13px;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="${esc(l.deskripsi)}">${esc(l.deskripsi.substring(0,60))}…</td>
        <td>${esc(l.urutan)}</td>
        <td><span class="badge-${l.aktif?'new':'dibaca'}">${l.aktif?'Aktif':'Nonaktif'}</span></td>
        <td>
          <button class="btn-aksi btn-edit" onclick='editLayanan(${JSON.stringify(l).replace(/'/g,"\\'")})'><i class="fas fa-pen"></i></button>
          <button class="btn-aksi btn-hapus" onclick="hapusLayanan(${l.id})"><i class="fas fa-trash"></i></button>
        </td>
      </tr>`).join('');
  } catch(_) {}
}

function openLayananModal(data=null) {
  document.getElementById('modalLayananTitle').textContent = data ? 'Edit Layanan' : 'Tambah Layanan';
  document.getElementById('lId').value        = data?.id || 0;
  document.getElementById('lNama').value      = data?.nama || '';
  document.getElementById('lDeskripsi').value = data?.deskripsi || '';
  document.getElementById('lIkon').value      = data?.ikon || 'fas fa-cogs';
  document.getElementById('lUrutan').value    = data?.urutan || 0;
  document.getElementById('lAktif').value     = data?.aktif ?? 1;
  openModal('modalLayanan');
}

function editLayanan(l) { openLayananModal(l); }

document.getElementById('formLayanan').addEventListener('submit', async function(e) {
  e.preventDefault();
  const fd = new FormData();
  fd.append('action',     'save');
  fd.append('id',         document.getElementById('lId').value);
  fd.append('nama',       document.getElementById('lNama').value);
  fd.append('deskripsi',  document.getElementById('lDeskripsi').value);
  fd.append('ikon',       document.getElementById('lIkon').value);
  fd.append('urutan',     document.getElementById('lUrutan').value);
  fd.append('aktif',      document.getElementById('lAktif').value);
  const d = await apiFetch('../api/crud_layanan.php', { method:'POST', body:fd });
  if (d.sukses) {
    closeModal('modalLayanan');
    showAlert('alertLayanan', d.pesan);
    loadLayanan();
  } else {
    showAlert('alertLayanan', d.pesan, 'danger');
  }
});

async function hapusLayanan(id) {
  if (!confirm('Hapus layanan ini?')) return;
  const fd = new FormData();
  fd.append('action','hapus'); fd.append('id',id);
  const d = await apiFetch('../api/crud_layanan.php', { method:'POST', body:fd });
  if (d.sukses) { showAlert('alertLayanan', d.pesan); loadLayanan(); }
  else showAlert('alertLayanan', d.pesan, 'danger');
}

// ============================================================
// GALERI CRUD
// ============================================================
async function loadGaleri() {
  try {
    const d = await apiFetch('../api/crud_galeri.php?action=list');
    const tbody = document.getElementById('galeriTableBody');
    if (!d.sukses || !d.data.length) {
      tbody.innerHTML = '<tr><td colspan="7"><div class="empty-state"><i class="fas fa-images"></i>Belum ada foto galeri.</div></td></tr>';
      return;
    }
    tbody.innerHTML = d.data.map((g,i)=>`
      <tr id="galeriRow-${g.id}">
        <td>${i+1}</td>
        <td><img class="thumb" src="${esc(g.url_gambar)}" alt="${esc(g.judul)}" onerror="this.src='https://via.placeholder.com/56x40?text=?'"/></td>
        <td style="font-weight:600;">${esc(g.judul)}</td>
        <td>${esc(g.kategori)}</td>
        <td>${esc(g.urutan)}</td>
        <td><span class="badge-${g.aktif?'new':'dibaca'}">${g.aktif?'Aktif':'Nonaktif'}</span></td>
        <td>
          <button class="btn-aksi btn-edit" onclick='editGaleri(${JSON.stringify(g).replace(/'/g,"\\'")})'><i class="fas fa-pen"></i></button>
          <button class="btn-aksi btn-hapus" onclick="hapusGaleri(${g.id})"><i class="fas fa-trash"></i></button>
        </td>
      </tr>`).join('');
  } catch(_) {}
}

function openGaleriModal(data=null) {
  document.getElementById('modalGaleriTitle').textContent = data ? 'Edit Foto Galeri' : 'Tambah Foto Galeri';
  document.getElementById('gId').value         = data?.id || 0;
  document.getElementById('gJudul').value      = data?.judul || '';
  document.getElementById('gDeskripsi').value  = data?.deskripsi || '';
  document.getElementById('gKategori').value   = data?.kategori || '';
  document.getElementById('gUrutan').value     = data?.urutan || 0;
  document.getElementById('gUrlGambar').value  = data?.url_gambar || '';
  document.getElementById('gAktif').value      = data?.aktif ?? 1;
  document.getElementById('gFile').value       = '';
  const prev = document.getElementById('gPreview');
  if (data?.url_gambar) { prev.src=data.url_gambar; prev.classList.add('show'); }
  else prev.classList.remove('show');
  openModal('modalGaleri');
}

function editGaleri(g) { openGaleriModal(g); }

document.getElementById('gFile').addEventListener('change', function() {
  const file = this.files[0];
  if (!file) return;
  const prev = document.getElementById('gPreview');
  prev.src = URL.createObjectURL(file);
  prev.classList.add('show');
  document.getElementById('gUrlGambar').value = ''; // clear URL jika upload file
});

document.getElementById('formGaleri').addEventListener('submit', async function(e) {
  e.preventDefault();
  const fd = new FormData();
  fd.append('action',     'save');
  fd.append('id',         document.getElementById('gId').value);
  fd.append('judul',      document.getElementById('gJudul').value);
  fd.append('deskripsi',  document.getElementById('gDeskripsi').value);
  fd.append('kategori',   document.getElementById('gKategori').value);
  fd.append('urutan',     document.getElementById('gUrutan').value);
  fd.append('aktif',      document.getElementById('gAktif').value);
  fd.append('url_gambar', document.getElementById('gUrlGambar').value);
  const fileInput = document.getElementById('gFile');
  if (fileInput.files[0]) fd.append('gambar', fileInput.files[0]);

  const d = await apiFetch('../api/crud_galeri.php', { method:'POST', body:fd });
  if (d.sukses) {
    closeModal('modalGaleri');
    showAlert('alertGaleri', d.pesan);
    loadGaleri();
  } else {
    showAlert('alertGaleri', d.pesan, 'danger');
  }
});

async function hapusGaleri(id) {
  if (!confirm('Hapus foto galeri ini?')) return;
  const fd = new FormData();
  fd.append('action','hapus'); fd.append('id',id);
  const d = await apiFetch('../api/crud_galeri.php', { method:'POST', body:fd });
  if (d.sukses) { showAlert('alertGaleri', d.pesan); loadGaleri(); }
  else showAlert('alertGaleri', d.pesan, 'danger');
}

// ============================================================
// PROFIL
// ============================================================
async function loadProfil() {
  try {
    const d = await apiFetch('../api/profil.php');
    if (!d.sukses) return;
    const p = d.data;
    document.getElementById('pNama').value      = p.nama      || '';
    document.getElementById('pTagline').value   = p.tagline   || '';
    document.getElementById('pTahun').value     = p.tahun     || '';
    document.getElementById('pDeskripsi').value = p.deskripsi || '';
    document.getElementById('pVisi').value      = p.visi      || '';
    document.getElementById('pMisi').value      = p.misi      || '';
    document.getElementById('pAlamat').value    = p.alamat    || '';
    document.getElementById('pTelepon').value   = p.telepon   || '';
    document.getElementById('pEmail').value     = p.email     || '';
    document.getElementById('pWhatsapp').value  = p.whatsapp  || '';
  } catch(_) {}
}

document.getElementById('profilForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const fd = new FormData();
  ['nama','tagline','tahun','deskripsi','visi','misi','alamat','telepon','email','whatsapp'].forEach(f => {
    fd.append(f, document.getElementById('p'+f.charAt(0).toUpperCase()+f.slice(1))?.value || '');
  });
  const d = await apiFetch('../api/profil.php', { method:'POST', body:fd });
  showAlert('alertProfil', d.pesan, d.sukses?'success':'danger');
});

// ============================================================
// UBAH PASSWORD
// ============================================================
document.getElementById('passwordForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const lama    = document.getElementById('pwdLama').value;
  const baru    = document.getElementById('pwdBaru').value;
  const konfirm = document.getElementById('pwdKonfirmasi').value;

  if (baru.length < 8) {
    showAlert('alertPassword', 'Password baru minimal 8 karakter.', 'danger'); return;
  }
  if (baru !== konfirm) {
    showAlert('alertPassword', 'Konfirmasi password tidak cocok.', 'danger'); return;
  }

  const fd = new FormData();
  fd.append('action','ubah_password');
  fd.append('lama',lama); fd.append('baru',baru);
  const d = await apiFetch('../api/ubah_password.php', { method:'POST', body:fd });
  showAlert('alertPassword', d.pesan, d.sukses?'success':'danger');
  if (d.sukses) this.reset();
});

// ============================================================
// INISIALISASI
// ============================================================
loadDashboard();
</script>
</body>
</html>
