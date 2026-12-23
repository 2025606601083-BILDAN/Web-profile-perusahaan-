<?php
/**
 * API: crud_galeri.php
 * CRUD Galeri dari Dashboard Admin (dengan upload gambar)
 * Dibuat oleh: Kelompok 2
 *
 * GET  ?action=list           → ambil semua galeri
 * POST action=save            → simpan (tambah/edit) + upload gambar
 * POST action=hapus&id=N      → hapus galeri + file gambar
 */

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';
requireAuth();

$db     = getDB();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Pastikan folder upload ada
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

// ---- LIST ----
if ($method === 'GET' && $action === 'list') {
    $stmt = $db->prepare("SELECT * FROM galeri ORDER BY urutan ASC, id ASC");
    $stmt->execute();
    jsonResponse(true, 'OK', ['data' => $stmt->fetchAll()]);
}

// ---- SAVE ----
if ($method === 'POST' && $action === 'save') {
    $id        = (int)($_POST['id']        ?? 0);
    $judul     = sanitize($_POST['judul']     ?? '', 200);
    $deskripsi = sanitize($_POST['deskripsi'] ?? '', 300);
    $kategori  = sanitize($_POST['kategori']  ?? 'Umum', 100);
    $urutan    = (int)($_POST['urutan']    ?? 0);
    $aktif     = (int)($_POST['aktif']     ?? 1);
    $url_gambar = sanitize($_POST['url_gambar'] ?? '', 500); // URL eksternal

    if (mb_strlen($judul) < 3) jsonResponse(false, 'Judul minimal 3 karakter.');

    // Handle upload file gambar (jika ada)
    if (!empty($_FILES['gambar']['tmp_name'])) {
        $file = $_FILES['gambar'];
        if ($file['size'] > MAX_FILE_SIZE) {
            jsonResponse(false, 'Ukuran gambar maksimal 5 MB.');
        }
        $finfo    = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mimeType, ALLOWED_TYPES)) {
            jsonResponse(false, 'Format gambar harus JPEG, PNG, atau WebP.');
        }
        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = 'galeri_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . strtolower($ext);
        if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $fileName)) {
            jsonResponse(false, 'Gagal mengupload gambar.');
        }
        // Hapus gambar lama jika edit dan gambar lama adalah file upload lokal
        if ($id > 0) {
            $old = $db->prepare("SELECT url_gambar FROM galeri WHERE id=?");
            $old->execute([$id]);
            $oldRow = $old->fetch();
            if ($oldRow && str_starts_with($oldRow['url_gambar'], UPLOAD_URL)) {
                $oldFile = __DIR__ . '/../' . $oldRow['url_gambar'];
                if (file_exists($oldFile)) @unlink($oldFile);
            }
        }
        $url_gambar = UPLOAD_URL . $fileName;
    }

    if (empty($url_gambar)) jsonResponse(false, 'URL atau file gambar wajib diisi.');

    try {
        if ($id > 0) {
            $stmt = $db->prepare(
                "UPDATE galeri SET judul=?,deskripsi=?,url_gambar=?,kategori=?,urutan=?,aktif=? WHERE id=?"
            );
            $stmt->execute([$judul, $deskripsi, $url_gambar, $kategori, $urutan, $aktif, $id]);
            jsonResponse(true, 'Galeri berhasil diperbarui.');
        } else {
            $stmt = $db->prepare(
                "INSERT INTO galeri (judul,deskripsi,url_gambar,kategori,urutan,aktif) VALUES (?,?,?,?,?,?)"
            );
            $stmt->execute([$judul, $deskripsi, $url_gambar, $kategori, $urutan, $aktif]);
            jsonResponse(true, 'Foto galeri berhasil ditambahkan.', ['id' => (int)$db->lastInsertId()]);
        }
    } catch (PDOException $e) {
        jsonResponse(false, 'Gagal menyimpan data galeri.');
    }
}

// ---- HAPUS ----
if ($method === 'POST' && $action === 'hapus') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id < 1) jsonResponse(false, 'ID tidak valid.');
    try {
        // Hapus file gambar jika upload lokal
        $row = $db->prepare("SELECT url_gambar FROM galeri WHERE id=?");
        $row->execute([$id]);
        $data = $row->fetch();
        if ($data && str_starts_with($data['url_gambar'], UPLOAD_URL)) {
            $filePath = __DIR__ . '/../' . $data['url_gambar'];
            if (file_exists($filePath)) @unlink($filePath);
        }
        $stmt = $db->prepare("DELETE FROM galeri WHERE id=?");
        $stmt->execute([$id]);
        jsonResponse(true, 'Foto galeri berhasil dihapus.');
    } catch (PDOException $e) {
        jsonResponse(false, 'Gagal menghapus foto galeri.');
    }
}

jsonResponse(false, 'Action tidak dikenal.');
