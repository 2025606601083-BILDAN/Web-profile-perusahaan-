<?php
/**
 * API: profil.php
 * Kelola data profil perusahaan (key-value)
 * Dibuat oleh: Kelompok 2
 *
 * GET  → ambil semua profil (publik)
 * POST → update profil (admin only)
 */

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';

$db     = getDB();
$method = $_SERVER['REQUEST_METHOD'];

// GET: publik
if ($method === 'GET') {
    $stmt = $db->query("SELECT kunci, nilai FROM profil ORDER BY id");
    $rows = $stmt->fetchAll();
    $data = [];
    foreach ($rows as $r) $data[$r['kunci']] = $r['nilai'];
    jsonResponse(true, 'OK', ['data' => $data]);
}

// POST: hanya admin
if ($method === 'POST') {
    requireAuth();

    $fields = [
        'nama', 'tagline', 'tahun', 'deskripsi',
        'visi', 'misi', 'alamat', 'telepon', 'email', 'whatsapp'
    ];

    try {
        $stmt = $db->prepare(
            "INSERT INTO profil (kunci, nilai) VALUES (?,?)
             ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)"
        );
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                $stmt->execute([$field, sanitize($_POST[$field], 2000)]);
            }
        }
        jsonResponse(true, 'Profil perusahaan berhasil disimpan.');
    } catch (PDOException $e) {
        jsonResponse(false, 'Gagal menyimpan profil.');
    }
}

jsonResponse(false, 'Method tidak diizinkan.');
