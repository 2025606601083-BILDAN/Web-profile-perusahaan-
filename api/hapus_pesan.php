<?php
/**
 * API: hapus_pesan.php
 * Endpoint untuk menghapus pesan (hanya admin)
 * Dibuat oleh: Kelompok 2
 *
 * Method : POST
 * Body   : id (int)  — hapus satu pesan
 *          ids (array) — hapus banyak sekaligus (bulk delete)
 */

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config.php';

requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Method tidak diizinkan.');
}

$db = getDB();

// ---- Bulk delete ----
if (!empty($_POST['ids']) && is_array($_POST['ids'])) {
    $ids = array_map('intval', $_POST['ids']);
    $ids = array_filter($ids, fn($v) => $v > 0);
    if (empty($ids)) jsonResponse(false, 'ID tidak valid.');

    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    try {
        $stmt = $db->prepare("DELETE FROM pesan WHERE id IN ({$placeholders})");
        $stmt->execute($ids);
        jsonResponse(true, count($ids) . ' pesan berhasil dihapus.', [
            'deleted' => $stmt->rowCount()
        ]);
    } catch (PDOException $e) {
        jsonResponse(false, 'Gagal menghapus pesan.');
    }
}

// ---- Hapus satu ----
$id = (int)($_POST['id'] ?? 0);
if ($id < 1) jsonResponse(false, 'ID tidak valid.');

try {
    $stmt = $db->prepare("DELETE FROM pesan WHERE id = ?");
    $stmt->execute([$id]);
    if ($stmt->rowCount() === 0) jsonResponse(false, 'Pesan tidak ditemukan.');
    jsonResponse(true, 'Pesan berhasil dihapus.');
} catch (PDOException $e) {
    jsonResponse(false, 'Gagal menghapus pesan.');
}
