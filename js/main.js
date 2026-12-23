/**
 * PT. KARYA MADINA JAYA GROUP – MAIN JAVASCRIPT (Versi Produksi)
 * Dibuat oleh: Kelompok 2
 * Catatan: Form kontak mengirim ke API PHP/MySQL (bukan localStorage)
 */

// ============================================================
// 1. AOS INIT
// ============================================================
document.addEventListener('DOMContentLoaded', function () {
  AOS.init({ duration: 700, easing: 'ease-out-cubic', once: true, offset: 60 });
});

// ============================================================
// 2. DARK MODE
// ============================================================
const darkToggle = document.getElementById('darkToggle');
const darkIcon   = document.getElementById('darkIcon');
const body       = document.body;

function applyDarkMode(isDark) {
  body.classList.toggle('dark-mode', isDark);
  if (darkIcon) {
    darkIcon.className = isDark ? 'fas fa-moon' : 'fas fa-sun';
  }
}

const savedTheme = localStorage.getItem('kmj-theme');
applyDarkMode(savedTheme === 'dark');

if (darkToggle) {
  darkToggle.addEventListener('click', function () {
    const isDark = body.classList.contains('dark-mode');
    applyDarkMode(!isDark);
    localStorage.setItem('kmj-theme', !isDark ? 'dark' : 'light');
  });
}

// ============================================================
// 3. NAVBAR STICKY
// ============================================================
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', function () {
  if (navbar) navbar.classList.toggle('scrolled', window.scrollY > 30);
  const backToTop = document.getElementById('backToTop');
  if (backToTop) backToTop.classList.toggle('visible', window.scrollY > 400);
  highlightActiveNav();
});

// ============================================================
// 4. ACTIVE NAV
// ============================================================
function highlightActiveNav() {
  const sections  = document.querySelectorAll('section[id]');
  const navLinks  = document.querySelectorAll('.nav-link');
  const scrollPos = window.scrollY + 120;
  sections.forEach(function (s) {
    if (scrollPos >= s.offsetTop && scrollPos < s.offsetTop + s.offsetHeight) {
      navLinks.forEach(l => {
        l.classList.remove('active');
        if (l.getAttribute('href') === '#' + s.id) l.classList.add('active');
      });
    }
  });
}

// ============================================================
// 5. HAMBURGER MENU
// ============================================================
const hamburger = document.getElementById('hamburger');
const navMenu   = document.getElementById('navMenu');
if (hamburger && navMenu) {
  hamburger.addEventListener('click', function () {
    hamburger.classList.toggle('active');
    navMenu.classList.toggle('open');
    body.style.overflow = navMenu.classList.contains('open') ? 'hidden' : '';
  });
  navMenu.querySelectorAll('.nav-link').forEach(l => {
    l.addEventListener('click', function () {
      hamburger.classList.remove('active');
      navMenu.classList.remove('open');
      body.style.overflow = '';
    });
  });
}

// ============================================================
// 6. BACK TO TOP
// ============================================================
const backToTopBtn = document.getElementById('backToTop');
if (backToTopBtn) {
  backToTopBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}

// ============================================================
// 7. FORM KONTAK → KIRIM KE API PHP (PRODUKSI)
// ============================================================
const kontakForm = document.getElementById('kontakForm');

function setError(fieldId, errId, msg) {
  const field = document.getElementById(fieldId);
  const err   = document.getElementById(errId);
  if (field) field.classList.toggle('error', !!msg);
  if (err)   err.textContent = msg || '';
}

function isValidEmail(e) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e); }
function isValidPhone(p) { return /^[\d\s\+\-\(\)]{9,20}$/.test(p); }

if (kontakForm) {
  kontakForm.addEventListener('submit', async function (e) {
    e.preventDefault();

    const nama    = document.getElementById('nama')?.value.trim()    || '';
    const email   = document.getElementById('email')?.value.trim()   || '';
    const telepon = document.getElementById('telepon')?.value.trim() || '';
    const pesan   = document.getElementById('pesan')?.value.trim()   || '';
    const layanan = document.getElementById('layanan')?.value || '-';

    let valid = true;
    ['nama','email','telepon','pesan'].forEach(f => setError(f,'err-'+f,''));

    if (!nama || nama.length < 3)          { setError('nama',    'err-nama',    'Nama minimal 3 karakter.');         valid = false; }
    if (!email || !isValidEmail(email))    { setError('email',   'err-email',   'Format email tidak valid.');        valid = false; }
    if (!telepon || !isValidPhone(telepon)){ setError('telepon', 'err-telepon', 'Nomor telepon tidak valid.');       valid = false; }
    if (!pesan || pesan.length < 15)       { setError('pesan',   'err-pesan',   'Pesan minimal 15 karakter.');       valid = false; }

    if (!valid) return;

    const submitBtn = kontakForm.querySelector('[type="submit"]');
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim…';
    }

    try {
      // Kirim ke API backend PHP/MySQL
      const fd = new FormData();
      fd.append('nama',    nama);
      fd.append('email',   email);
      fd.append('telepon', telepon);
      fd.append('layanan', layanan);
      fd.append('pesan',   pesan);

      const res  = await fetch('api/save_pesan.php', { method: 'POST', body: fd });
      const data = await res.json();

      if (data.sukses) {
        kontakForm.reset();
        showToast('✓ ' + data.pesan, 'success');
      } else {
        showToast('✗ ' + data.pesan, 'error');
      }
    } catch (_) {
      showToast('✗ Gagal menghubungi server. Periksa koneksi Anda.', 'error');
    } finally {
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Kirim Pesan';
      }
    }
  });
}

// ============================================================
// 8. TOAST NOTIFIKASI
// ============================================================
function showToast(msg, type) {
  const toast = document.getElementById('toast');
  if (!toast) return;
  toast.textContent = msg;
  toast.className   = 'toast show ' + (type || '');
  setTimeout(() => toast.classList.remove('show'), 4500);
}

// ============================================================
// 9. SMOOTH SCROLL
// ============================================================
document.querySelectorAll('a[href^="#"]').forEach(function (a) {
  a.addEventListener('click', function (e) {
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      e.preventDefault();
      const navH = navbar ? navbar.offsetHeight : 80;
      window.scrollTo({ top: target.getBoundingClientRect().top + window.scrollY - navH, behavior: 'smooth' });
    }
  });
});

// ============================================================
// 10. COUNTER ANIMASI
// ============================================================
function animateCounter(el) {
  const target  = parseInt(el.textContent.replace(/\D/g, ''), 10);
  const suffix  = el.textContent.replace(/[\d]/g, '');
  let   current = 0;
  const step    = Math.ceil(target / 60);
  const timer   = setInterval(function () {
    current += step;
    if (current >= target) { current = target; clearInterval(timer); }
    el.textContent = current + suffix;
  }, 25);
}

const statNumbers    = document.querySelectorAll('.stat-number');
let   counterStarted = false;
const counterObs     = new IntersectionObserver(function (entries) {
  entries.forEach(function (entry) {
    if (entry.isIntersecting && !counterStarted) {
      counterStarted = true;
      statNumbers.forEach(animateCounter);
    }
  });
}, { threshold: 0.5 });

const heroStats = document.querySelector('.hero__stats');
if (heroStats) counterObs.observe(heroStats);
