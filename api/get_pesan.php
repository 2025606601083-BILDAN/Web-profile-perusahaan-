<?php
/**
 * API: get_pesan.php
 * Endpoint untuk mengambil daftar pesan (hanya admin)
 * Dibuat oleh: Kelompok 2
 *
 * Method : GET
 * URL    : api/get_pesan.php[?page=1&limit=20&status=baru]
 * Auth   : PHP Session (admin harus login)
 */

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config.php';

// Hanya admin yang bisa akses
requireAuth();

// Hanya terima GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(false, 'Method tidak diizinkan.');
}

// ============================================================
// PARAMETER QUERY
// ============================================================
$page   = max(1, (int)($_GET['page']  ?? 1));
$limit  = min(100, max(5, (int)($_GET['limit'] ?? 20)));
$status = $_GET['status'] ?? '';  // '', 'baru', 'dibaca', 'dibalas'
$offset = ($page - 1) * $limit;

$where  = '1=1';
$params = [];
if (in_array($status, ['baru', 'dibaca', 'dibalas'])) {
    $where  .= ' AND status = ?';
    $params[] = $status;
}

// ============================================================
// QUERY DATABASE
// ============================================================
try {
    $db = getDB();

    // Total pesan
    $countStmt = $db->prepare("SELECT COUNT(*) FROM pesan WHERE {$where}");
    $countStmt->execute($params);
    $total = (int)$countStmt->fetchColumn();

    // Data pesan dengan paginasi
    $stmt = $db->prepare(
        "SELECT id, nama, email, telepon, layanan, pesan, status,
                DATE_FORMAT(tanggal, '%d/%m/%Y %H:%i') AS tanggal
         FROM pesan
         WHERE {$where}
         ORDER BY tanggal DESC
         LIMIT ? OFFSET ?"
    );
    $stmt->execute(array_merge($params, [$limit, $offset]));
    $pesan = $stmt->fetchAll();

    // Statistik ringkas
    $statStmt = $db->query(
        "SELECT 
           COUNT(*) AS total,
           SUM(status='baru') AS baru,
           SUM(status='dibaca') AS dibaca,
           SUM(status='dibalas') AS dibalas
         FROM pesan"
    );
    $stats = $statStmt->fetch();

} catch (PDOException $e) {
    jsonResponse(false, 'Gagal mengambil data pesan.');
}

jsonResponse(true, 'OK', [
    'data'  => $pesan,
    'stats' => $stats,
    'meta'  => [
        'total'       => $total,
        'page'        => $page,
        'limit'       => $limit,
        'total_pages' => (int)ceil($total / $limit),
    ]
]);
