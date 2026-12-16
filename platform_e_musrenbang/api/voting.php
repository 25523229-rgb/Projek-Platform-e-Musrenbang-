<?php
declare(strict_types=1);

require_once __DIR__ . '/../api_helpers.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../usulan_repo.php';

$metode = $_SERVER['REQUEST_METHOD'];
$peran = peran_dari_token($env);

if ($metode !== 'POST') {
    header('Allow: POST');
    kirim_json(['error' => 'Metode tidak didukung, gunakan POST'], 405);
}

$raw = baca_json();
$nik = is_string($raw['nik'] ?? null) ? trim($raw['nik']) : '';
$idUsulan = (int) ($raw['id_usulan'] ?? 0);

if (!preg_match('/^\d{16}$/', $nik) || $idUsulan <= 0) {
    kirim_json(['error' => 'NIK (16 digit) dan id_usulan wajib diisi'], 422);
}

// Pastikan usulan ada dan sudah berstatus 'disetujui'
$usulan = usulan_cari($pdo, $idUsulan);
if ($usulan === null) {
    kirim_json(['error' => 'Usulan tidak ditemukan'], 404);
}
if ($usulan['status_verifikasi'] !== 'disetujui') {
    kirim_json(['error' => 'Hanya usulan yang sudah disetujui yang dapat didukung'], 422);
}

try {
    $idVote = voting_tambah($pdo, $nik, $idUsulan);
    kirim_json(['pesan' => 'Dukungan suara berhasil dicatat', 'id_voting' => $idVote], 201);
} catch (PDOException $e) {
    // Kode SQLSTATE 23000 (Error 1062) = pelanggaran UNIQUE (nik, id_usulan)
    if ($e->getCode() === '23000') {
        kirim_json(['error' => 'Warga dengan NIK ini sudah memberikan suara untuk usulan tersebut'], 422);
    }
    throw $e;
}