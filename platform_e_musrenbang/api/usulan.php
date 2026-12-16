<?php
declare(strict_types=1);

require_once __DIR__ . '/../api_helpers.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../usulan_repo.php';
require_once __DIR__ . '/../helpers.php';

$metode = $_SERVER['REQUEST_METHOD'];

// 1. Autentikasi (401)
$peran = peran_dari_token($env);

// 2. Otorisasi (403): Warga hanya boleh GET & POST; Operator boleh semua (termasuk PUT & DELETE)
if (($metode === 'PUT' || $metode === 'DELETE') && $peran !== 'operator') {
    kirim_json(['error' => 'Hanya operator yang berhak memverifikasi atau menghapus usulan'], 403);
}

// 3. Validasi parameter ?id jika ada
$id = null;
if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if ($id === false) {
        kirim_json(['error' => 'Parameter id harus bilangan bulat'], 400);
    }
}

if (($metode === 'PUT' || $metode === 'DELETE') && $id === null) {
    kirim_json(['error' => 'Parameter id wajib diisi'], 400);
}

$usulan = null;
if ($id !== null) {
    $usulan = usulan_cari($pdo, $id);
    if ($usulan === null) {
        kirim_json(['error' => 'Data usulan tidak ditemukan'], 404);
    }
}

// 4. Penanganan metode HTTP
switch ($metode) {
    case 'GET':
        $statusFilter = $_GET['status'] ?? null;
        kirim_json(['data' => $usulan ?? usulan_semua($pdo, $statusFilter)]);

    case 'POST':
        $raw = baca_json();
        $isi = [
            'deskripsi_usulan'  => is_string($raw['deskripsi_usulan'] ?? null) ? trim($raw['deskripsi_usulan']) : '',
            'lokasi_detail'     => is_string($raw['lokasi_detail'] ?? null) ? trim($raw['lokasi_detail']) : '',
            'estimasi_anggaran' => isset($raw['estimasi_anggaran']) && $raw['estimasi_anggaran'] !== '' ? (float) $raw['estimasi_anggaran'] : null,
            'nik'               => is_string($raw['nik'] ?? null) ? trim($raw['nik']) : '',
            'id_kelurahan'      => (int) ($raw['id_kelurahan'] ?? 0),
            'id_kategori'       => (int) ($raw['id_kategori'] ?? 0),
        ];

        $errors = validasi_usulan($isi);
        if ($errors !== []) {
            kirim_json(['error' => 'Validasi gagal', 'rinci' => $errors], 422);
        }

        $baruId = usulan_tambah($pdo, $isi);
        header("Location: usulan.php?id=$baruId");
        kirim_json(['data' => usulan_cari($pdo, $baruId)], 201);

    case 'PUT':
        $raw = baca_json();
        $status = $raw['status_verifikasi'] ?? '';
        if (!in_array($status, ['disetujui', 'ditolak'], true)) {
            kirim_json(['error' => 'Status verifikasi harus disetujui atau ditolak'], 422);
        }

        $idOperator = (int) ($raw['id_operator'] ?? 0);
        if ($idOperator <= 0) {
            kirim_json(['error' => 'id_operator wajib diisi'], 422);
        }

        $anggaran = isset($raw['estimasi_anggaran']) ? (float) $raw['estimasi_anggaran'] : null;
        usulan_verifikasi($pdo, $id, $status, $idOperator, $anggaran);
        kirim_json(['data' => usulan_cari($pdo, $id)]);

    case 'DELETE':
        usulan_hapus($pdo, $id);
        kirim_json(['pesan' => 'Usulan berhasil dihapus']);

    default:
        header('Allow: GET, POST, PUT, DELETE');
        kirim_json(['error' => 'Metode tidak didukung'], 405);
}