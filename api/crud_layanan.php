<?php
/**
 * API: crud_layanan.php
 * CRUD Layanan dari Dashboard Admin
 * Dibuat oleh: Kelompok 2
 *
 * GET  ?action=list           → ambil semua layanan
 * POST action=save            → simpan (tambah/edit) layanan
 * POST action=hapus&id=N      → hapus layanan
 * POST action=urutan          → update urutan (drag & drop)
 */

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';
requireAuth();

$db     = getDB();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// ---- LIST ----
if ($method === 'GET' && $action === 'list') {
    $aktif = isset($_GET['aktif']) ? (int)$_GET['aktif'] : -1;
    $where = $aktif >= 0 ? 'WHERE aktif = ?' : '';
    $stmt  = $db->prepare("SELECT * FROM layanan {$where} ORDER BY urutan ASC, id ASC");
    $stmt->execute($aktif >= 0 ? [$aktif] : []);
    jsonResponse(true, 'OK', ['data' => $stmt->fetchAll()]);
}

// ---- SAVE (tambah / edit) ----
if ($method === 'POST' && $action === 'save') {
    $id        = (int)($_POST['id']        ?? 0);
    $nama      = sanitize($_POST['nama']      ?? '', 200);
    $deskripsi = sanitize($_POST['deskripsi'] ?? '', 1000);
    $ikon      = sanitize($_POST['ikon']      ?? 'fas fa-cogs', 100);
    $urutan    = (int)($_POST['urutan']    ?? 0);
    $aktif     = (int)($_POST['aktif']     ?? 1);

    if (mb_strlen($nama) < 3)      jsonResponse(false, 'Nama layanan minimal 3 karakter.');
    if (mb_strlen($deskripsi) < 10) jsonResponse(false, 'Deskripsi minimal 10 karakter.');

    try {
        if ($id > 0) {
            $stmt = $db->prepare(
                "UPDATE layanan SET nama=?,deskripsi=?,ikon=?,urutan=?,aktif=? WHERE id=?"
            );
            $stmt->execute([$nama, $deskripsi, $ikon, $urutan, $aktif, $id]);
            jsonResponse(true, 'Layanan berhasil diperbarui.');
        } else {
            $stmt = $db->prepare(
                "INSERT INTO layanan (nama,deskripsi,ikon,urutan,aktif) VALUES (?,?,?,?,?)"
            );
            $stmt->execute([$nama, $deskripsi, $ikon, $urutan, $aktif]);
            jsonResponse(true, 'Layanan berhasil ditambahkan.', ['id' => (int)$db->lastInsertId()]);
        }
    } catch (PDOException $e) {
        jsonResponse(false, 'Gagal menyimpan layanan.');
    }
}

// ---- HAPUS ----
if ($method === 'POST' && $action === 'hapus') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id < 1) jsonResponse(false, 'ID tidak valid.');
    try {
        $stmt = $db->prepare("DELETE FROM layanan WHERE id=?");
        $stmt->execute([$id]);
        jsonResponse(true, 'Layanan berhasil dihapus.');
    } catch (PDOException $e) {
        jsonResponse(false, 'Gagal menghapus layanan.');
    }
}

jsonResponse(false, 'Action tidak dikenal.');
